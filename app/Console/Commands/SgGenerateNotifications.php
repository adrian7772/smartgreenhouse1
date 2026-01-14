<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\SgNotification;
use Carbon\Carbon;

class SgGenerateNotifications extends Command
{
    protected $signature = 'sg:notify';
    protected $description = 'Generate notifikasi otomatis Smart Greenhouse (alerts cepat, summary 10m & 1h, durasi aktuator, stale+recovery).';

    private int $STALE_MINUTES = 3;
    private int $SPAM_SUMMARY_10M = 9;
    private int $SPAM_SUMMARY_1H  = 59;
    private int $SPAM_ALERT_MIN   = 20;
    private int $SPAM_STALE_MIN   = 30;
    private int $SPAM_RECOVER_MIN = 30;
    private float $TEMP_HIGH = 32.0;
    private float $TEMP_LOW  = 18.0;
    private float $HUMID_HIGH = 90.0;
    private float $HUMID_LOW  = 40.0;
    private float $LUX_LOW = 200.0;
    private float $SOIL_LOW = 25.0;
    private float $STABLE_TEMP_DELTA  = 0.5;
    private float $STABLE_HUMID_DELTA = 3.0;
    private float $STABLE_LUX_DELTA   = 50.0;
    private float $STABLE_SOIL_DELTA  = 2.0;

    public function handle()
    {
        $this->sensorThresholdAlerts();
        $this->sensorOfflineAndRecovery();

        $this->sensorSummaryPeriod(10, 'sensor.summary.10m', $this->SPAM_SUMMARY_10M);
        $this->sensorSummaryPeriod(60, 'sensor.summary.1h', $this->SPAM_SUMMARY_1H);

        $this->actuatorHourlySummaryWithDuration($this->SPAM_SUMMARY_1H);

        return self::SUCCESS;
    }

    private function sensorThresholdAlerts(): void
    {
        // Suhu
        $mTemp = $this->minutesSinceLast('suhu_readings');
        if ($this->isFreshMinutes($mTemp)) {
            $temp = $this->latestValue('suhu_readings');
            if ($temp !== null) {
                if ($temp >= $this->TEMP_HIGH && !$this->recentExists('alert.temp.high', $this->SPAM_ALERT_MIN)) {
                    $this->createNotif(
                        'alert.temp.high',
                        'Suhu tinggi',
                        "Suhu {$temp}°C melewati batas {$this->TEMP_HIGH}°C.",
                        'danger',
                        ['value' => $temp, 'threshold' => $this->TEMP_HIGH, 'minutes_since_last' => $mTemp]
                    );
                } elseif ($temp <= $this->TEMP_LOW && !$this->recentExists('alert.temp.low', $this->SPAM_ALERT_MIN)) {
                    $this->createNotif(
                        'alert.temp.low',
                        'Suhu rendah',
                        "Suhu {$temp}°C lebih rendah dari batas {$this->TEMP_LOW}°C.",
                        'warning',
                        ['value' => $temp, 'threshold' => $this->TEMP_LOW, 'minutes_since_last' => $mTemp]
                    );
                }
            }
        }

        // Kelembapan udara
        $mHum = $this->minutesSinceLast('humidity_readings');
        if ($this->isFreshMinutes($mHum)) {
            $hum = $this->latestValue('humidity_readings');
            if ($hum !== null) {
                if ($hum >= $this->HUMID_HIGH && !$this->recentExists('alert.humid.high', $this->SPAM_ALERT_MIN)) {
                    $this->createNotif(
                        'alert.humid.high',
                        'Kelembapan tinggi',
                        "Kelembapan {$hum}% melewati batas {$this->HUMID_HIGH}%.",
                        'warning',
                        ['value' => $hum, 'threshold' => $this->HUMID_HIGH, 'minutes_since_last' => $mHum]
                    );
                } elseif ($hum <= $this->HUMID_LOW && !$this->recentExists('alert.humid.low', $this->SPAM_ALERT_MIN)) {
                    $this->createNotif(
                        'alert.humid.low',
                        'Kelembapan rendah',
                        "Kelembapan {$hum}% lebih rendah dari batas {$this->HUMID_LOW}%.",
                        'warning',
                        ['value' => $hum, 'threshold' => $this->HUMID_LOW, 'minutes_since_last' => $mHum]
                    );
                }
            }
        }

        // Cahaya
        $mLux = $this->minutesSinceLast('cahaya_readings');
        if ($this->isFreshMinutes($mLux)) {
            $lux = $this->latestValue('cahaya_readings');
            if ($lux !== null) {
                if ($lux <= $this->LUX_LOW && !$this->recentExists('alert.lux.low', $this->SPAM_ALERT_MIN)) {
                    $this->createNotif(
                        'alert.lux.low',
                        'Cahaya rendah',
                        "Cahaya {$lux} lux lebih rendah dari batas {$this->LUX_LOW} lux.",
                        'info',
                        ['value' => $lux, 'threshold' => $this->LUX_LOW, 'minutes_since_last' => $mLux]
                    );
                }
            }
        }

        // Kelembapan tanah
        $mSoil = $this->minutesSinceLast('kelembapan_tanah_readings');
        if ($this->isFreshMinutes($mSoil)) {
            $soil = $this->latestValue('kelembapan_tanah_readings');
            if ($soil !== null) {
                if ($soil <= $this->SOIL_LOW && !$this->recentExists('alert.soil.low', $this->SPAM_ALERT_MIN)) {
                    $this->createNotif(
                        'alert.soil.low',
                        'Tanah kering',
                        "Kelembapan tanah {$soil}% lebih rendah dari batas {$this->SOIL_LOW}%.",
                        'danger',
                        ['value' => $soil, 'threshold' => $this->SOIL_LOW, 'minutes_since_last' => $mSoil]
                    );
                }
            }
        }
    }

    private function isFreshMinutes(?int $minutesSinceLast): bool
    {
        if ($minutesSinceLast === null) return false;
        return $minutesSinceLast < $this->STALE_MINUTES;
    }

    private function sensorOfflineAndRecovery(): void
    {
        $this->offlineAndRecoveryOne('suhu_readings', 'Suhu', 'temperature');
        $this->offlineAndRecoveryOne('humidity_readings', 'Kelembapan', 'humidity');
        $this->offlineAndRecoveryOne('cahaya_readings', 'Cahaya', 'light');
        $this->offlineAndRecoveryOne('kelembapan_tanah_readings', 'Kelembapan tanah', 'soil');
    }

    private function offlineAndRecoveryOne(string $table, string $label, string $key): void
    {
        $last = DB::table($table)->orderByDesc('created_at')->first(['created_at', 'value']);
        if (!$last) return;

        $lastAt = Carbon::parse($last->created_at);

        $minutesSince = $lastAt->diffInMinutes(now(), false);
        $minutesSince = max(0, (int) round($minutesSince));

        $offlineType = "sensor.offline.{$key}";
        $recoverType = "sensor.recovery.{$key}";

        $incidentState = $this->latestIncidentState($offlineType, $recoverType);

        if ($minutesSince >= $this->STALE_MINUTES) {
            if ($incidentState !== 'offline' && !$this->recentExists($offlineType, $this->SPAM_STALE_MIN)) {
                $this->createNotif(
                    $offlineType,
                    "{$label} terputus",
                    "{$label} tidak mengirim data baru selama {$minutesSince} menit (stale ≥ {$this->STALE_MINUTES} menit).",
                    'danger',
                    [
                        'sensor_key' => $key,
                        'table' => $table,
                        'last_at' => $lastAt->toDateTimeString(),
                        'last_value' => (float) $last->value,
                        'minutes_since_last' => $minutesSince,
                        'stale_minutes' => $this->STALE_MINUTES,
                        'clock_skew' => $lastAt->isFuture(),
                    ]
                );
            }
            return;
        }

        if ($incidentState === 'offline' && !$this->recentExists($recoverType, $this->SPAM_RECOVER_MIN)) {
            $this->createNotif(
                $recoverType,
                "{$label} kembali normal",
                "{$label} kembali mengirim data. Data terakhir {$minutesSince} menit yang lalu.",
                'success',
                [
                    'sensor_key' => $key,
                    'table' => $table,
                    'last_at' => $lastAt->toDateTimeString(),
                    'last_value' => (float) $last->value,
                    'minutes_since_last' => $minutesSince,
                    'clock_skew' => $lastAt->isFuture(),
                ]
            );
        }
    }

    private function sensorSummaryPeriod(int $minutes, string $type, int $spamGuardMinutes): void
    {
        if ($this->recentExists($type, $spamGuardMinutes)) return;

        $since = now()->subMinutes($minutes);
        $title = $minutes === 10 ? 'Ringkasan sensor (10 menit)' : 'Ringkasan sensor (1 jam)';

        $statsSuhu = $this->getStats('suhu_readings', $since);
        $statsHum  = $this->getStats('humidity_readings', $since);
        $statsLux  = $this->getStats('cahaya_readings', $since);
        $statsSoil = $this->getStats('kelembapan_tanah_readings', $since);

        $lines = [];
        $lines[] = $this->formatStatsLine('Suhu', '°C', $statsSuhu, $this->STABLE_TEMP_DELTA);
        $lines[] = $this->formatStatsLine('Kelembapan', '%', $statsHum, $this->STABLE_HUMID_DELTA);
        $lines[] = $this->formatStatsLine('Cahaya', 'lux', $statsLux, $this->STABLE_LUX_DELTA);
        $lines[] = $this->formatStatsLine('Kelembapan tanah', '%', $statsSoil, $this->STABLE_SOIL_DELTA);

        $message = implode("\n", $lines);

        $this->createNotif($type, $title, $message, 'info', [
            'minutes' => $minutes,
            'period_start' => $since->toDateTimeString(),
            'period_end' => now()->toDateTimeString(),
            'suhu' => $statsSuhu,
            'humidity' => $statsHum,
            'lux' => $statsLux,
            'soil' => $statsSoil,
        ]);
    }

    private function actuatorHourlySummaryWithDuration(int $spamGuardMinutes): void
    {
        $type = 'actuator.summary';
        if ($this->recentExists($type, $spamGuardMinutes)) return;

        $periodStart = now()->subHour();
        $periodEnd   = now();

        $devices = ['fan' => 'Kipas', 'lamp' => 'Lampu', 'pump' => 'Pompa'];

        $logs = DB::table('actuator_logs')
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->where('action', 'state_changed')
            ->orderBy('created_at')
            ->get(['device', 'to', 'created_at']);

        $byDevice = [];
        foreach ($logs as $r) {
            $byDevice[$r->device][] = $r;
        }

        $counts = [];
        $onSeconds = [];
        foreach ($devices as $dev => $label) {
            $counts[$dev] = ['on' => 0, 'off' => 0];
            $onSeconds[$dev] = 0;
        }

        foreach ($devices as $dev => $label) {
            $baseline = DB::table('actuator_logs')
                ->where('device', $dev)
                ->where('action', 'state_changed')
                ->where('created_at', '<', $periodStart)
                ->orderByDesc('created_at')
                ->first(['to', 'created_at']);

            $baselineIsOn = false;
            if ($baseline && $baseline->to) {
                $to = json_decode($baseline->to, true) ?: [];
                $baselineIsOn = (bool)($to['is_on'] ?? false);
            }

            $lastOnAt = $baselineIsOn ? Carbon::parse($periodStart) : null;

            $events = $byDevice[$dev] ?? [];
            foreach ($events as $e) {
                $to = $e->to ? json_decode($e->to, true) : [];
                $isOn = (bool)($to['is_on'] ?? false);

                if ($isOn) {
                    $counts[$dev]['on']++;
                    if ($lastOnAt === null) $lastOnAt = Carbon::parse($e->created_at);
                } else {
                    $counts[$dev]['off']++;
                    if ($lastOnAt !== null) {
                        $onSeconds[$dev] += max(0, Carbon::parse($e->created_at)->diffInSeconds($lastOnAt));
                        $lastOnAt = null;
                    }
                }
            }

            if ($lastOnAt !== null) {
                $onSeconds[$dev] += max(0, Carbon::parse($periodEnd)->diffInSeconds($lastOnAt));
            }
        }

        $durMin = [];
        foreach ($onSeconds as $dev => $sec) {
            $durMin[$dev] = (int) round($sec / 60);
        }

        $totalChanges = 0;
        foreach ($counts as $dev => $c) {
            $totalChanges += ($c['on'] + $c['off']);
        }

        if ($totalChanges === 0) {
            $message = 'Tidak ada perubahan status aktuator dalam 1 jam terakhir.';
        } else {
            $parts = [];
            foreach ($devices as $dev => $label) {
                $parts[] = "{$label}: ON {$counts[$dev]['on']}x, OFF {$counts[$dev]['off']}x, durasi ON {$durMin[$dev]} menit";
            }
            $message = 'Ringkasan aktuator 1 jam terakhir: ' . implode(' | ', $parts) . '.';
        }

        $this->createNotif($type, 'Ringkasan aktuator (1 jam)', $message, 'info', [
            'period_start' => $periodStart->toDateTimeString(),
            'period_end' => $periodEnd->toDateTimeString(),
            'total_changes' => $totalChanges,
            'counts' => $counts,
            'on_seconds' => $onSeconds,
            'on_minutes' => $durMin,
        ]);
    }

    private function recentExists(string $type, int $minutes): bool
    {
        return SgNotification::where('type', $type)
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->exists();
    }

    private function latestIncidentState(string $offlineType, string $recoverType): string
    {
        $latest = SgNotification::whereIn('type', [$offlineType, $recoverType])
            ->orderByDesc('created_at')
            ->first(['type']);

        if (!$latest) return 'none';
        return $latest->type === $offlineType ? 'offline' : 'online';
    }

    private function createNotif(string $type, string $title, string $message, string $level, array $meta = []): void
    {
        SgNotification::create([
            'user_id' => null,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'level'   => $level,
            'meta'    => $meta,
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    private function latestValue(string $table): ?float
    {
        $row = DB::table($table)->orderByDesc('created_at')->first(['value']);
        if (!$row) return null;
        return (float) $row->value;
    }

    private function minutesSinceLast(string $table): ?int
    {
        $lastAtRaw = DB::table($table)->orderByDesc('created_at')->value('created_at');
        if (!$lastAtRaw) return null;

        $lastAt = Carbon::parse($lastAtRaw);
        $minutes = $lastAt->diffInMinutes(now(), false);
        return max(0, (int) round($minutes));
    }

    private function getStats(string $table, $since): array
    {
        $row = DB::table($table)
            ->where('created_at', '>=', $since)
            ->selectRaw('COUNT(*) as count, AVG(value) as avg, MIN(value) as min, MAX(value) as max')
            ->first();

        $count = (int)($row->count ?? 0);
        if ($count === 0) {
            return ['count'=>0,'avg'=>null,'min'=>null,'max'=>null,'delta'=>null,'stable'=>null];
        }

        $min = (float)$row->min;
        $max = (float)$row->max;
        $avg = (float)$row->avg;
        $delta = $max - $min;

        return [
            'count' => $count,
            'avg'   => round($avg, 2),
            'min'   => round($min, 2),
            'max'   => round($max, 2),
            'delta' => round($delta, 2),
            'stable'=> null,
        ];
    }

    private function formatStatsLine(string $label, string $unit, array $stats, float $stableDelta): string
    {
        if (($stats['count'] ?? 0) === 0) return "{$label}: belum ada data.";

        $delta = (float)($stats['delta'] ?? 0.0);
        $stable = $delta <= $stableDelta;

        $avg = $stats['avg'];
        $min = $stats['min'];
        $max = $stats['max'];

        $st = $stable ? "stabil (Δ{$delta}{$unit})" : "fluktuatif (Δ{$delta}{$unit})";
        return "{$label}: rata-rata {$avg}{$unit} (min {$min}, max {$max}) — {$st}.";
    }
}
