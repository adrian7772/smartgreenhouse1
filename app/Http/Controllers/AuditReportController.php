<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class AuditReportController extends Controller
{
    public function index(Request $request)
    {
        [$since, $label, $range] = $this->parseRange($request->query('range', '1h'));
        $now = now();

        $sensor = $this->buildSensorStats($since, $now);
        $act    = $this->buildActuatorSection($since, $now);

        $thresholds = $this->getActuatorThresholds();

        $alertCounts = DB::table('sg_notifications')
            ->whereBetween('created_at', [$since, $now])
            ->where('type', 'like', 'alert.%')
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->orderByDesc('total')
            ->get();

        $desc = $this->buildNarrative($label, $since, $now, $sensor, $act, $alertCounts, $thresholds);

        $interpretation = $this->buildInterpretation($sensor, $act, $thresholds);

        return view('pages.audit_report', [
            'range'          => $range,
            'rangeLabel'     => $label,
            'since'          => $since,
            'now'            => $now,
            'sensor'         => $sensor,
            'act'            => $act,
            'alertCounts'    => $alertCounts,
            'desc'           => $desc,
            'interpretation' => $interpretation,
            'thresholds'     => $thresholds,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        [$since, $label, $range] = $this->parseRange($request->query('range', '1h'));
        $now = now();

        $sensor = $this->buildSensorStats($since, $now);
        $act    = $this->buildActuatorSection($since, $now);
        $thresholds = $this->getActuatorThresholds();

        $filename = 'audit_' . now()->format('Ymd_His') . '_' . $range . '.csv';

        return response()->streamDownload(function () use ($label, $since, $now, $sensor, $act, $thresholds) {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['Audit Export']);
            fputcsv($out, ['Range', $label]);
            fputcsv($out, ['From', (string)$since]);
            fputcsv($out, ['To', (string)$now]);
            fputcsv($out, []);

            fputcsv($out, ['Actuator Thresholds (from actuator_states)']);
            fputcsv($out, ['Device', 'Threshold']);
            foreach (['fan', 'lamp', 'pump'] as $d) {
                fputcsv($out, [$d, $thresholds[$d] ?? '']);
            }
            fputcsv($out, []);

            fputcsv($out, ['Sensor Summary']);
            fputcsv($out, ['Sensor', 'N', 'Avg', 'Min', 'Max']);
            foreach (($sensor['period'] ?? []) as $sensorLabel => $row) {
                fputcsv($out, [
                    $sensorLabel,
                    (int)($row->n ?? 0),
                    $row && $row->avg !== null ? round((float)$row->avg, 2) : '',
                    $row && $row->min !== null ? round((float)$row->min, 2) : '',
                    $row && $row->max !== null ? round((float)$row->max, 2) : '',
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['Actuator ON Duration']);
            fputcsv($out, ['Device', 'ON Seconds', 'ON Minutes']);
            foreach (($act['durations'] ?? []) as $device => $seconds) {
                $seconds = (int)$seconds;
                fputcsv($out, [$device, $seconds, round($seconds / 60, 2)]);
            }
            fputcsv($out, []);

            fputcsv($out, ['Recent Actuator Logs']);
            fputcsv($out, ['created_at', 'device', 'action', 'actor_type', 'source']);
            foreach (($act['logs'] ?? []) as $r) {
                fputcsv($out, [$r->created_at, $r->device, $r->action, $r->actor_type, $r->source]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function parseRange(string $range): array
    {
        $now = now();

        return match ($range) {
            '10m' => [$now->copy()->subMinutes(10), '10 menit terakhir', '10m'],
            '1h'  => [$now->copy()->subHour(), '1 jam terakhir', '1h'],
            '24h' => [$now->copy()->subDay(), '24 jam terakhir', '24h'],
            default => [$now->copy()->subHour(), '1 jam terakhir', '1h'],
        };
    }

    private function getActuatorThresholds(): array
    {
        $rows = DB::table('actuator_states')
            ->whereIn('device', ['fan', 'lamp', 'pump'])
            ->get(['device', 'threshold']);

        $out = ['fan' => null, 'lamp' => null, 'pump' => null];

        foreach ($rows as $r) {
            $out[$r->device] = $r->threshold !== null ? (float)$r->threshold : null;
        }

        return $out;
    }

    private function buildSensorStats($since, $now): array
    {
        $map = [
            'Suhu (°C)'            => 'suhu_readings',
            'Kelembapan (%)'       => 'humidity_readings',
            'Cahaya (lux)'         => 'cahaya_readings',
            'Kelembapan Tanah (%)' => 'kelembapan_tanah_readings',
        ];

        $period = [];
        foreach ($map as $label => $table) {
            $period[$label] = DB::table($table)
                ->whereBetween('created_at', [$since, $now])
                ->selectRaw('COUNT(*) as n, AVG(value) as avg, MIN(value) as min, MAX(value) as max')
                ->first();
        }

        return ['period' => $period];
    }

    private function buildActuatorSection($since, $now): array
    {
        $logs = DB::table('actuator_logs')
            ->whereBetween('created_at', [$since, $now])
            ->whereIn('action', ['state_changed', 'mode_changed', 'threshold_changed', 'manual_override_changed'])
            ->orderByDesc('created_at')
            ->limit(300)
            ->get();

        $durations = $this->computeOnDurations($since, $now);

        return [
            'logs'      => $logs,
            'durations' => $durations,
        ];
    }

    private function computeOnDurations($since, $now): array
    {
        $devices = ['fan', 'lamp', 'pump'];
        $result = array_fill_keys($devices, 0);

        $rows = DB::table('actuator_logs')
            ->whereBetween('created_at', [$since, $now])
            ->where('action', 'state_changed')
            ->orderBy('created_at', 'asc')
            ->get();

        $byDevice = [];
        foreach ($rows as $r) {
            $byDevice[$r->device][] = $r;
        }

        foreach ($devices as $device) {
            $events = $byDevice[$device] ?? [];

            $baseline = DB::table('actuator_logs')
                ->where('device', $device)
                ->where('action', 'state_changed')
                ->where('created_at', '<', $since)
                ->orderByDesc('created_at')
                ->first();

            $isOn = false;
            if ($baseline) {
                $to = $baseline->to ? json_decode($baseline->to, true) : null;
                if (is_array($to) && array_key_exists('is_on', $to)) {
                    $isOn = (bool)$to['is_on'];
                }
            }

            $cursor = Carbon::parse($since);

            foreach ($events as $ev) {
                $at = Carbon::parse($ev->created_at);

                if ($isOn) {
                    $result[$device] += max(0, $cursor->diffInSeconds($at));
                }

                $to = $ev->to ? json_decode($ev->to, true) : null;
                if (is_array($to) && array_key_exists('is_on', $to)) {
                    $isOn = (bool)$to['is_on'];
                }

                $cursor = $at;
            }

            if ($isOn) {
                $result[$device] += max(0, $cursor->diffInSeconds(Carbon::parse($now)));
            }
        }

        return $result;
    }

    private function buildNarrative(
    string $label,
    $since,
    $now,
    array $sensor,
    array $act,
    $alertCounts,
    array $thresholds
): string
{
    $p = $sensor['period'] ?? [];
    $d = $act['durations'] ?? [];

    $fanMin  = round(((int)($d['fan'] ?? 0)) / 60, 1);
    $lampMin = round(((int)($d['lamp'] ?? 0)) / 60, 1);
    $pumpMin = round(((int)($d['pump'] ?? 0)) / 60, 1);

    $totalAlerts = (int) collect($alertCounts)->sum('total');

    $temp = $p['Suhu (°C)'] ?? null;
    $lux  = $p['Cahaya (lux)'] ?? null;
    $soil = $p['Kelembapan Tanah (%)'] ?? null;

    $sensorTexts = [];

    if ($temp && ($temp->n ?? 0) > 0 && $temp->avg !== null) {
        $sensorTexts[] =
            "Suhu rata-rata <b>" . number_format((float)$temp->avg, 1) . "°C</b> "
          . "(min " . number_format((float)$temp->min, 1) . "°C, "
          . "max " . number_format((float)$temp->max, 1) . "°C).";
    }

    if ($lux && ($lux->n ?? 0) > 0 && $lux->avg !== null) {
        $sensorTexts[] =
            "Cahaya rata-rata <b>" . number_format((float)$lux->avg, 0) . " lux</b>.";
    }

    if ($soil && ($soil->n ?? 0) > 0 && $soil->avg !== null) {
        $sensorTexts[] =
            "Kelembapan tanah rata-rata <b>" . number_format((float)$soil->avg, 0) . "%</b>.";
    }

    $paragraphs = [];
    $paragraphs[] =
        "Selama <b>{$label}</b> (dari <b>{$since}</b> sampai <b>{$now}</b>), "
      . "sistem melakukan pemantauan kondisi lingkungan dan aktivitas kontrol secara otomatis.";

    if (!empty($sensorTexts)) {
        $paragraphs[] =
            "Berdasarkan data yang diterima, " . implode(' ', $sensorTexts);
    } else {
        $paragraphs[] =
            "Pada periode ini, <b>data sensor yang masuk belum mencukupi</b> untuk "
          . "menyusun ringkasan suhu, cahaya, maupun kelembapan tanah secara statistik. "
          . "Kondisi ini dapat terjadi karena sensor tidak mengirim data, koneksi terputus, "
          . "atau periode pemantauan terlalu singkat.";
    }

    $paragraphs[] =
        "Aktivitas aktuator tercatat dengan durasi nyala: "
      . "<b>Kipas {$fanMin} menit</b>, "
      . "<b>Lampu {$lampMin} menit</b>, dan "
      . "<b>Pompa {$pumpMin} menit</b>. "
      . "Selama periode ini, sistem menghasilkan <b>{$totalAlerts} alert</b>.";

    return implode("\n\n", $paragraphs);
}


    private function buildInterpretation(array $sensor, array $act, array $thresholds): array
    {
        $lines = [];

        $p = $sensor['period'] ?? [];
        $dur = $act['durations'] ?? [];

        $minText = function ($sec) {
            $m = round(((int)$sec) / 60, 1);
            return $m . ' menit';
        };

        $fanTh  = $thresholds['fan']  ?? null;
        $lampTh = $thresholds['lamp'] ?? null;
        $pumpTh = $thresholds['pump'] ?? null;

        $temp = $p['Suhu (°C)'] ?? null;
        if ($temp && ($temp->n ?? 0) > 0 && $temp->avg !== null) {
            $avg = (float)$temp->avg;
            $min = (float)($temp->min ?? $avg);
            $max = (float)($temp->max ?? $avg);
            $range = $max - $min;

            if ($range < 2.0) {
                $lines[] = "✅ Suhu **stabil** (rata-rata <b>" . number_format($avg, 1) . "°C</b>).";
            } else {
                $lines[] = "⚠️ Suhu **berfluktuasi** (" . number_format($min, 1) . "–" . number_format($max, 1) . "°C).";
            }

            if ($fanTh !== null) {
                if ($avg > (float)$fanTh) {
                    $lines[] = "🔥 Suhu rata-rata **melewati threshold kipas** (<b>" . number_format((float)$fanTh, 1) . "°C</b>).";
                } else {
                    $lines[] = "🟢 Suhu rata-rata **di bawah threshold kipas** (<b>" . number_format((float)$fanTh, 1) . "°C</b>).";
                }
            } else {
                $lines[] = "ℹ️ Threshold kipas belum diatur (fan.threshold kosong).";
            }

            $fanSec = (int)($dur['fan'] ?? 0);
            if ($fanSec > 0) {
                $lines[] = "🌀 Kipas aktif selama <b>{$minText($fanSec)}</b>.";
            }
        } else {
            $lines[] = "ℹ️ Data suhu tidak tersedia pada periode ini.";
        }

        $lux = $p['Cahaya (lux)'] ?? null;
        if ($lux && ($lux->n ?? 0) > 0 && $lux->avg !== null) {
            $avgLux = (float)$lux->avg;

            $luxTh = ($lampTh !== null) ? (float)$lampTh : 300.0;
            $lampSec = (int)($dur['lamp'] ?? 0);

            if ($avgLux < $luxTh) {
                $lines[] = "💡 Cahaya **di bawah threshold lampu** (<b>" . number_format($luxTh, 0) . " lux</b>) → kondisi redup.";
                if ($lampSec > 0) {
                    $lines[] = "💡 Lampu dinyalakan selama <b>{$minText($lampSec)}</b>.";
                } else {
                    $lines[] = "⚠️ Lampu tidak banyak menyala pada periode ini meskipun redup.";
                }
            } else {
                $lines[] = "☀️ Cahaya **cukup** (rata-rata <b>" . number_format($avgLux, 0) . " lux</b>).";
            }
        } else {
            $lines[] = "ℹ️ Data cahaya tidak tersedia pada periode ini.";
        }

        $soil = $p['Kelembapan Tanah (%)'] ?? null;
        if ($soil && ($soil->n ?? 0) > 0 && $soil->avg !== null) {
            $avgSoil = (float)$soil->avg;

            $soilTh = ($pumpTh !== null) ? (float)$pumpTh : 30.0;
            $pumpSec = (int)($dur['pump'] ?? 0);

            if ($avgSoil < $soilTh) {
                $lines[] = "🚿 Kelembapan tanah **di bawah threshold pompa** (<b>" . number_format($soilTh, 0) . "%</b>) → tanah cenderung kering.";
                if ($pumpSec > 0) {
                    $lines[] = "🚿 Pompa aktif selama <b>{$minText($pumpSec)}</b> untuk penyiraman.";
                } else {
                    $lines[] = "⚠️ Pompa tidak aktif pada periode ini meskipun tanah cenderung kering.";
                }
            } else {
                $lines[] = "🌱 Kelembapan tanah **aman** (rata-rata <b>" . number_format($avgSoil, 0) . "%</b>).";
            }
        } else {
            $lines[] = "ℹ️ Data kelembapan tanah tidak tersedia pada periode ini.";
        }

        $hum = $p['Kelembapan (%)'] ?? null;
        if ($hum && ($hum->n ?? 0) > 0 && $hum->avg !== null) {
            $lines[] = "💧 Kelembapan udara rata-rata sekitar <b>" . number_format((float)$hum->avg, 0) . "%</b>.";
        } else {
            $lines[] = "ℹ️ Data kelembapan udara tidak tersedia pada periode ini.";
        }

        $nonInfo = array_filter($lines, fn($t) => !str_starts_with(strip_tags($t), 'ℹ️'));
        if (count($nonInfo) === 0) {
            return ["ℹ️ Tidak ada cukup data pada periode ini untuk membuat interpretasi."];
        }

        return $lines;
    }
}
