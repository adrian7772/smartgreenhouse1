<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SuhuReading;
use App\Models\HumidityReading;
use App\Models\CahayaReading;
use App\Models\KelembapanTanahReading;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SensorController extends Controller
{
    public function storeSuhu(Request $request)
    {
        $data = $request->validate([
            'value' => 'required|numeric',
        ]);

        $reading = SuhuReading::create([
            'value' => $data['value'],
        ]);

        return response()->json([
            'status' => 'ok',
            'sensor' => 'suhu',
            'data'   => [
                'id'         => $reading->id,
                'value'      => $reading->value,
                'created_at' => $reading->created_at,
            ],
        ]);
    }

    public function storeHumidity(Request $request)
    {
        $data = $request->validate([
            'value' => 'required|numeric',
        ]);

        $reading = HumidityReading::create([
            'value' => $data['value'],
        ]);

        return response()->json([
            'status' => 'ok',
            'sensor' => 'humidity',
            'data'   => [
                'id'         => $reading->id,
                'value'      => $reading->value,
                'created_at' => $reading->created_at,
            ],
        ]);
    }

    public function storeCahaya(Request $request)
    {
        $data = $request->validate([
            'value' => 'required|numeric',
        ]);

        $reading = CahayaReading::create([
            'value' => $data['value'],
        ]);

        return response()->json([
            'status' => 'ok',
            'sensor' => 'cahaya',
            'data'   => [
                'id'         => $reading->id,
                'value'      => $reading->value,
                'created_at' => $reading->created_at,
            ],
        ]);
    }

    public function storeKelembapanTanah(Request $request)
    {
        $data = $request->validate([
            'value' => 'required|numeric',
        ]);

        $reading = KelembapanTanahReading::create([
            'value' => $data['value'],
        ]);

        return response()->json([
            'status' => 'ok',
            'sensor' => 'kelembapan_tanah',
            'data'   => [
                'id'         => $reading->id,
                'value'      => $reading->value,
                'created_at' => $reading->created_at,
            ],
        ]);
    }
    public function storeBatch(Request $request)
{

    $data = $request->validate([
        'suhu'     => 'nullable|numeric',
        'humidity' => 'nullable|numeric',
        'cahaya'   => 'nullable|numeric',
        'soil'     => 'nullable|numeric',
    ]);

    $created = [];

    if (array_key_exists('suhu', $data) && $data['suhu'] !== null) {
        $r = SuhuReading::create(['value' => $data['suhu']]);
        $created['suhu'] = ['id' => $r->id, 'value' => $r->value, 'created_at' => $r->created_at];
    }

    if (array_key_exists('humidity', $data) && $data['humidity'] !== null) {
        $r = HumidityReading::create(['value' => $data['humidity']]);
        $created['humidity'] = ['id' => $r->id, 'value' => $r->value, 'created_at' => $r->created_at];
    }

    if (array_key_exists('cahaya', $data) && $data['cahaya'] !== null) {
        $r = CahayaReading::create(['value' => $data['cahaya']]);
        $created['cahaya'] = ['id' => $r->id, 'value' => $r->value, 'created_at' => $r->created_at];
    }

    if (array_key_exists('soil', $data) && $data['soil'] !== null) {
        $r = KelembapanTanahReading::create(['value' => $data['soil']]);
        $created['soil'] = ['id' => $r->id, 'value' => $r->value, 'created_at' => $r->created_at];
    }

    if (empty($created)) {
        return response()->json([
            'status' => 'ignored',
            'reason' => 'no numeric values',
        ]);
    }

    return response()->json([
        'status'  => 'ok',
        'created' => $created,
    ]);
}


    public function latest(Request $request)
    {
        $sensor = $request->query('sensor', 'suhu');

        if ($sensor === 'suhu') {
            $latest = SuhuReading::orderByDesc('created_at')->first();
        } elseif ($sensor === 'humidity') {
            $latest = HumidityReading::orderByDesc('created_at')->first();
        } elseif ($sensor === 'cahaya') {
            $latest = CahayaReading::orderByDesc('created_at')->first();
        } elseif ($sensor === 'kelembapan_tanah') {
            $latest = KelembapanTanahReading::orderByDesc('created_at')->first();
        } else {
            return response()->json([
                'sensor' => $sensor,
                'value'  => 0,
                'time'   => now()->format('H:i'),
            ]);
        }

        if (!$latest) {
            return response()->json([
                'sensor' => $sensor,
                'value'  => 0,
                'time'   => now()->format('H:i'),
            ]);
        }

        return response()->json([
            'sensor' => $sensor,
            'value'  => $latest->value,
            'time'   => Carbon::parse($latest->created_at)->format('H:i'),
        ]);
    }

    public function timeseries(Request $request)
    {
        $sensor = $request->query('sensor', 'suhu');
        $points = (int) $request->query('points', 24);
        $points = max(1, min(288, $points));

        if ($sensor === 'suhu') {
            $rows = SuhuReading::orderByDesc('created_at')->take($points)->get();
        } elseif ($sensor === 'humidity') {
            $rows = HumidityReading::orderByDesc('created_at')->take($points)->get();
        } elseif ($sensor === 'cahaya') {
            $rows = CahayaReading::orderByDesc('created_at')->take($points)->get();
        } elseif ($sensor === 'kelembapan_tanah') {
            $rows = KelembapanTanahReading::orderByDesc('created_at')->take($points)->get();
        } else {
            return response()->json([
                'sensor' => $sensor,
                'labels' => [],
                'values' => [],
            ]);
        }

        $rows = $rows->sortBy('created_at')->values();

        $labels = [];
        $values = [];

        foreach ($rows as $row) {
            $labels[] = Carbon::parse($row->created_at)->format('H:i');
            $values[] = $row->value;
        }

        return response()->json([
            'sensor' => $sensor,
            'labels' => $labels,
            'values' => $values,
        ]);
    }

      private function minutesToHuman(?int $minutes): string
    {
        if ($minutes === null) return 'belum pernah mengirim data';
        if ($minutes <= 0) return 'baru saja';

        $days = intdiv($minutes, 60 * 24);
        $rem  = $minutes % (60 * 24);

        $hours = intdiv($rem, 60);
        $mins  = $rem % 60;

        $parts = [];
        if ($days > 0)  $parts[] = $days . ' hari';
        if ($hours > 0) $parts[] = $hours . ' jam';
        $parts[] = $mins . ' menit';

        return implode(' ', $parts);
    }

    public function health(Request $request)
    {
$staleMinutes = (int) ($request->query('stale_minutes', 3));
$staleMinutes = max(1, $staleMinutes);


        $now = now();

        $def = [
            'suhu'             => SuhuReading::class,
            'humidity'         => HumidityReading::class,
            'cahaya'           => CahayaReading::class,
            'kelembapan_tanah' => KelembapanTanahReading::class,
        ];

        $labels = [
            'suhu'             => 'Suhu',
            'humidity'         => 'Kelembapan',
            'cahaya'           => 'Cahaya',
            'kelembapan_tanah' => 'Kelembapan tanah',
        ];

        $sensors = [];
        $staleList = [];
        $anyStale = false;

        foreach ($def as $key => $modelClass) {
            $last = $modelClass::query()->latest('created_at')->first();
            $lastAt = $last ? Carbon::parse($last->created_at) : null;

            $minutesSince = null;
            $isNever = false;
            $stale = true;

            if (!$lastAt) {
                $isNever = true;
                $stale = true;
            } else {
                $minutesSince = (int) $lastAt->diffInMinutes($now);
                $stale = $minutesSince >= $staleMinutes;
            }

            $anyStale = $anyStale || $stale;

            $lastAtWib = $lastAt ? $lastAt->copy()->timezone('Asia/Jakarta') : null;

            $payload = [
                'key'                => $key,
                'label'              => $labels[$key] ?? $key,
                'stale'              => $stale,
                'is_never'           => $isNever,

                'last_at'            => $lastAt ? $lastAt->toISOString() : null,
                'minutes_since_last' => $minutesSince,

                'stale_for_human'    => $this->minutesToHuman($minutesSince),
                'last_at_local'      => $lastAtWib ? $lastAtWib->translatedFormat('d M Y H:i') . ' WIB' : null,
            ];

            $sensors[$key] = $payload;

            if ($stale) {
                $staleList[] = $payload;
            }
        }

        $summary = $anyStale
            ? 'Ada sensor yang tidak mengirim data sesuai batas waktu.'
            : 'Semua sensor aktif dan mengirim data.';

        return response()->json([
            'status'        => 'ok',
            'summary'       => $summary,
            'stale_minutes' => $staleMinutes,
            'any_stale'     => $anyStale,
            'stale_sensors' => $staleList,
            'sensors'       => $sensors,
        ]);
    }
}
