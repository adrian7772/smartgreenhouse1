<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActuatorController extends Controller
{
    public function getState(Request $request)
    {
        $device = $request->query('device');
        $row = DB::table('actuator_states')->where('device', $device)->first();

        if(!$row){
            return response()->json(['message'=>'device not found'], 404);
        }
        return response()->json($row);
    }
    public function getStates(Request $request)
{

    $devices = $request->query('devices');
    if (is_string($devices) && trim($devices) !== '') {
        $list = array_filter(array_map('trim', explode(',', $devices)));

        $devices = array_values(array_intersect($list, ['fan','lamp','pump']));
    } else {
        $devices = ['fan','lamp','pump'];
    }

    $rows = DB::table('actuator_states')
        ->whereIn('device', $devices)
        ->get();

    $map = [];
    foreach ($rows as $r) {
        $map[$r->device] = $r;
    }

    return response()->json([
        'data' => $map,
        'devices' => $devices,
    ]);
}


    public function setState(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'unauthorized'], 401);
        }
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'forbidden (admin only)'], 403);
        }

        $data = $request->validate([
            'device' => 'required|in:fan,lamp,pump',

            'mode' => 'nullable|in:auto,manual',
            'manual_override' => 'nullable|boolean',
            'threshold' => 'nullable|numeric',
            'last_decision' => 'nullable|boolean',
            'is_on' => 'nullable|boolean',

            'source' => 'nullable|string',
        ]);

        $device = $data['device'];

        $before = DB::table('actuator_states')->where('device', $device)->first();
        if (!$before) {
            return response()->json(['message' => 'device not found'], 404);
        }

        $source = $data['source'] ?? null;
        $sourceLower = strtolower((string)$source);

        $actorType = 'admin';
        $actorId   = auth()->id();

        $beforeMode = strtolower((string)($before->mode ?? 'auto'));
        $isAutoSource = str_contains($sourceLower, 'auto');
        $isChangingState = array_key_exists('is_on', $data);

        if ($isChangingState && $beforeMode === 'auto' && $isAutoSource) {
            $actorType = 'system';
            $actorId   = null;
        }

        $fields = ['mode', 'manual_override', 'threshold', 'last_decision', 'is_on'];

        $update = [];
        foreach ($fields as $k) {
            if (array_key_exists($k, $data)) {
                $update[$k] = $data[$k];
            }
        }

        if (empty($update)) {
            return response()->json(['message' => 'no fields to update'], 422);
        }

        $update['updated_by_type'] = $actorType;
        $update['updated_by_user_id'] = $actorId;
        $update['updated_at'] = now();

        DB::table('actuator_states')->where('device', $device)->update($update);

        $after = DB::table('actuator_states')->where('device', $device)->first();

        $beforeArr = json_decode(json_encode($before), true);
        $afterArr  = json_decode(json_encode($after), true);

        $changes = [];

        if (array_key_exists('threshold', $update) && (float)$beforeArr['threshold'] !== (float)$afterArr['threshold']) {
            $changes[] = ['action' => 'threshold_changed', 'key' => 'threshold'];
        }

        if (array_key_exists('mode', $update) && (string)$beforeArr['mode'] !== (string)$afterArr['mode']) {
            $changes[] = ['action' => 'mode_changed', 'key' => 'mode'];
        }

        if (array_key_exists('manual_override', $update) && (bool)$beforeArr['manual_override'] !== (bool)$afterArr['manual_override']) {
            $changes[] = ['action' => 'manual_override_changed', 'key' => 'manual_override'];
        }

        if (array_key_exists('is_on', $update) && (bool)$beforeArr['is_on'] !== (bool)$afterArr['is_on']) {
            $changes[] = ['action' => 'state_changed', 'key' => 'is_on'];
        }

        if (!empty($changes)) {
            foreach ($changes as $c) {

                $logActorType = $actorType;
                $logActorId   = $actorId;

                $modeNow = strtolower((string)($afterArr['mode'] ?? $beforeArr['mode'] ?? 'auto'));
                if ($c['action'] === 'state_changed' && $modeNow === 'auto' && $isAutoSource) {
                    $logActorType = 'system';
                    $logActorId   = null;
                }

                DB::table('actuator_logs')->insert([
                    'device' => $device,
                    'action' => $c['action'],
                    'from' => json_encode($beforeArr),
                    'to' => json_encode($afterArr),
                    'actor_type' => $logActorType,
                    'actor_user_id' => $logActorId,
                    'source' => $source,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return response()->json($after);
    }

    public function latestAudit(Request $request)
    {
        $limit = (int) $request->query('limit', 50);
        if ($limit < 1) $limit = 1;
        if ($limit > 200) $limit = 200;

        $rows = DB::table('actuator_logs')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(function ($r) {
                return [
                    'id'         => $r->id,
                    'device'     => $r->device,
                    'action'     => $r->action,
                    'from'       => $r->from ? json_decode($r->from, true) : null,
                    'to'         => $r->to ? json_decode($r->to, true) : null,
                    'actor_type' => $r->actor_type,
                    'source'     => $r->source,
                    'created_at' => $r->created_at,
                ];
            });

        return response()->json(['data' => $rows]);
    }
}
