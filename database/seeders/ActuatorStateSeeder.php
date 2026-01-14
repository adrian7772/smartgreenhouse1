<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActuatorStateSeeder extends Seeder
{
    public function run(): void
    {
        $devices = [
            [
                'device' => 'fan',
                'mode' => 'auto',
                'manual_override' => false,
                'threshold' => 30,
                'last_decision' => false,
                'is_on' => false,
            ],
            [
                'device' => 'lamp',
                'mode' => 'auto',
                'manual_override' => false,
                'threshold' => 500,
                'last_decision' => false,
                'is_on' => false,
            ],
            [
                'device' => 'pump',
                'mode' => 'auto',
                'manual_override' => false,
                'threshold' => 50,
                'last_decision' => false,
                'is_on' => false,
            ],
        ];

        foreach ($devices as $device) {
            DB::table('actuator_states')->updateOrInsert(
                ['device' => $device['device']],
                array_merge($device, [
                    'updated_by_type' => 'system',
                    'updated_by_user_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
