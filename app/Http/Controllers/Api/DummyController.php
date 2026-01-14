<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DummyController extends Controller
{
    public function reading(Request $request)
    {
        $sensor = $request->query('sensor', 'suhu');
        $time = now()->format('H:i');

        switch ($sensor) {
            case 'suhu':
                $value = rand(250, 350) / 10;
                break;

            case 'humidity':
                $value = rand(40, 90);
                break;

            case 'kelembapan':
                $value = rand(40, 90);
                break;

            case 'cahaya':
                $value = rand(300, 1500);
                break;

            default:
                $value = 0;
        }

        return response()->json([
            'sensor' => $sensor,
            'value'  => $value,
            'time'   => $time,
        ]);
    }

    public function timeseries(Request $request)
    {
        $sensor = $request->query('sensor', 'suhu');
        $points = (int) $request->query('points', 24);
        $points = max(1, min(288, $points));

        $labels = [];
        $now = Carbon::now();
        for ($i = $points; $i >= 1; $i--) {
            $labels[] = $now->clone()->subMinutes(($i - 1) * 5)->format('H:i');
        }

        $values = [];
        for ($i = 0; $i < $points; $i++) {
            switch ($sensor) {
                case 'suhu':
                    $values[] = rand(250, 350) / 10;
                    break;
                case 'humidity':
                    $values[] = rand(40, 90);
                    break;
                case 'kelembapan':
                    $values[] = rand(40, 90);
                    break;
                case 'cahaya':
                    $values[] = rand(300, 1500);
                    break;
                default:
                    $values[] = 0;
            }
        }

        return response()->json([
            'sensor' => $sensor,
            'labels' => $labels,
            'values' => $values,
        ]);
    }
}
