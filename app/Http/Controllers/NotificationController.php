<?php

namespace App\Http\Controllers;

use App\Models\SgNotification;
use App\Models\SgNotificationRead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $onlyUnread = $request->boolean('unread');

        $q = SgNotification::query()
            ->forUser($user)
            ->select('sg_notifications.*')
            ->selectRaw(
                'EXISTS(SELECT 1 FROM sg_notification_reads r WHERE r.notification_id = sg_notifications.id AND r.user_id = ?) AS is_read_for_me',
                [$user->id]
            )
            ->orderByDesc('created_at');

        if ($onlyUnread) {
            $q->whereRaw(
                'NOT EXISTS(SELECT 1 FROM sg_notification_reads r WHERE r.notification_id = sg_notifications.id AND r.user_id = ?)',
                [$user->id]
            );
        }

        $notifications = $q->paginate(20)->withQueryString();

        return view('pages.notifications.index', compact('notifications'));
    }

    public function markRead($id)
    {
        $user = Auth::user();

        $notif = SgNotification::query()
            ->forUser($user)
            ->where('id', $id)
            ->firstOrFail();

        SgNotificationRead::updateOrCreate(
            ['notification_id' => $notif->id, 'user_id' => $user->id],
            ['read_at' => now()]
        );

        return back();
    }

    public function markAllRead()
    {
        $user = Auth::user();

        $ids = SgNotification::query()
            ->forUser($user)
            ->whereRaw(
                'NOT EXISTS(SELECT 1 FROM sg_notification_reads r WHERE r.notification_id = sg_notifications.id AND r.user_id = ?)',
                [$user->id]
            )
            ->pluck('id');

        if ($ids->isNotEmpty()) {
            $now = now();
            $rows = $ids->map(fn($id) => [
                'notification_id' => $id,
                'user_id' => $user->id,
                'read_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

            SgNotificationRead::upsert(
                $rows,
                ['notification_id', 'user_id'],
                ['read_at', 'updated_at']
            );
        }

        return back();
    }

    public function readAndGo($id)
    {
        $user = Auth::user();

        $notif = SgNotification::query()
            ->forUser($user)
            ->where('id', $id)
            ->firstOrFail();

        SgNotificationRead::updateOrCreate(
            ['notification_id' => $notif->id, 'user_id' => $user->id],
            ['read_at' => now()]
        );

        $type = (string) $notif->type;
        $meta = is_array($notif->meta) ? $notif->meta : [];

        if (!empty($meta['url'])) {
            return redirect($meta['url']);
        }
        if (!empty($meta['route'])) {
            try {
                return redirect()->route($meta['route']);
            } catch (\Throwable $e) {
                // ignore
            }
        }

        if (str_contains($type, 'temp') || str_contains($type, 'suhu') || str_contains($type, 'humid')) {
            return redirect()->route('suhu');
        }
        if (str_contains($type, 'lux') || str_contains($type, 'cahaya') || str_contains($type, 'light')) {
            return redirect()->route('cahaya');
        }
        if (str_contains($type, 'soil') || str_contains($type, 'tanah')) {
            return redirect()->route('kelembapan');
        }
        if (str_contains($type, 'actuator') || str_contains($type, 'pump') || str_contains($type, 'pompa')) {
            return redirect()->route('pompa');
        }

        return redirect()->route('notifications.index');
    }

    public function poll()
    {
        $user = Auth::user();

        $items = SgNotification::query()
            ->forUser($user)
            ->select('sg_notifications.*')
            ->selectRaw(
                'EXISTS(SELECT 1 FROM sg_notification_reads r WHERE r.notification_id = sg_notifications.id AND r.user_id = ?) AS is_read_for_me',
                [$user->id]
            )
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        $unread = SgNotification::query()
            ->forUser($user)
            ->whereRaw(
                'NOT EXISTS(SELECT 1 FROM sg_notification_reads r WHERE r.notification_id = sg_notifications.id AND r.user_id = ?)',
                [$user->id]
            )
            ->count();

        $latestId = SgNotification::query()
    ->forUser($user)
    ->max('id');

        return response()->json([
    'unread' => $unread,
    'latest_id' => (int) ($latestId ?? 0),
    'items' => $items->map(function ($n) {
        return [
            'id' => $n->id,
            'title' => (string) ($n->title ?? 'Notifikasi'),
            'time' => optional($n->created_at)->diffForHumans(),
            'is_read' => (bool) ($n->is_read_for_me ?? false),
            'go_url' => route('notifications.go', $n->id),
        ];
    }),
]);

    }
}
