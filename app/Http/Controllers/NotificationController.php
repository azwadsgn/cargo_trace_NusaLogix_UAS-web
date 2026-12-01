<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\Shipment;

class NotificationController extends Controller
{
    /**
     * Memastikan setiap user memiliki notifikasi awal berbasis database
     */
    public static function ensureUserNotifications($user)
    {
        try {
            if (!$user) return;
            $count = Notification::where('user_id', $user->id)->count();
            if ($count > 0) return;

            if ($user->role === 'customer') {
                $shipments = Shipment::with(['destination', 'exceptions'])
                    ->where('customer_id', $user->id)
                    ->latest()
                    ->take(4)
                    ->get();

                foreach ($shipments as $shp) {
                    $hasExp = $shp->exceptions ? $shp->exceptions->where('status', 'OPEN')->isNotEmpty() : false;
                    $type = $hasExp ? 'EXCEPTION' : ($shp->status === 'DELIVERED' ? 'DELIVERED' : ($shp->status === 'IN_TRANSIT' ? 'IN_TRANSIT' : 'BOOKED'));
                    $title = ($hasExp ? 'Kendala Rute: ' : 'Status Kargo: ') . $shp->shipment_number;
                    $msg = $hasExp ? 'Peringatan delay di rute ' . ($shp->destination->city ?? 'Tujuan') . '. Klik untuk cek linimasa.' : "Kargo berstatus {$shp->status} menuju " . ($shp->destination->city ?? 'Tujuan');

                    Notification::create([
                        'user_id' => $user->id,
                        'title' => $title,
                        'message' => $msg,
                        'link_url' => route('customer.shipments.track', $shp->id, false),
                        'type' => $type,
                        'is_read' => false,
                    ]);
                }
            } elseif ($user->role === 'admin') {
                $expShp = Shipment::whereHas('exceptions', fn($q) => $q->where('status', 'OPEN'))->first();
                if ($expShp) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Weather/Route Delay: ' . $expShp->shipment_number,
                        'message' => 'Terdeteksi delay di rute ' . ($expShp->destination->city ?? 'Tujuan') . '.',
                        'link_url' => route('admin.shipments.show', $expShp->id, false),
                        'type' => 'EXCEPTION',
                        'is_read' => false,
                    ]);
                }

                $delivShp = Shipment::where('status', 'DELIVERED')->latest()->first();
                if ($delivShp) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Pengiriman Selesai: ' . $delivShp->shipment_number,
                        'message' => 'Kargo telah DELIVERED di ' . ($delivShp->destination->city ?? 'Tujuan') . '.',
                        'link_url' => route('admin.shipments.show', $delivShp->id, false),
                        'type' => 'DELIVERED',
                        'is_read' => false,
                    ]);
                }

                $transitShp = Shipment::where('status', 'IN_TRANSIT')->latest()->first();
                if ($transitShp) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Live Radar: ' . $transitShp->shipment_number,
                        'message' => 'Armada kargo aktif bergerak di peta pelacakan.',
                        'link_url' => route('tracking.map', ['shipment_id' => $transitShp->id], false),
                        'type' => 'IN_TRANSIT',
                        'is_read' => false,
                    ]);
                }
            } else {
                $opExp = Shipment::whereHas('exceptions', fn($q) => $q->where('status', 'OPEN'))->first();
                if ($opExp) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Kendala Operasional: ' . $opExp->shipment_number,
                        'message' => 'Perlu tindakan update status & mitigasi delay.',
                        'link_url' => route('operator.shipments.show', $opExp->id, false),
                        'type' => 'EXCEPTION',
                        'is_read' => false,
                    ]);
                }

                $opTransit = Shipment::where('status', 'IN_TRANSIT')->first();
                if ($opTransit) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Perjalanan Kargo: ' . $opTransit->shipment_number,
                        'message' => 'Pantau navigasi posisi armada di rute laut/darat.',
                        'link_url' => route('tracking.map', ['shipment_id' => $opTransit->id], false),
                        'type' => 'IN_TRANSIT',
                        'is_read' => false,
                    ]);
                }

                $opNew = Shipment::latest()->first();
                if ($opNew) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Checkpoint Kargo: ' . $opNew->shipment_number,
                        'message' => 'Buka detail kargo untuk input checkpoint linimasa.',
                        'link_url' => route('operator.shipments.show', $opNew->id, false),
                        'type' => 'CHECKPOINT',
                        'is_read' => false,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Abaikan kegagalan notifikasi agar proses request utama tidak pernah crash
        }
    }

    /**
     * Endpoint Polling Real-time untuk Navbar Bell & Toast Alert
     */
    public function liveFeed(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['unread_count' => 0, 'notifications' => []]);
        }

        self::ensureUserNotifications($user);

        // Ambil notifikasi dari tabel database
        $dbNotifs = Notification::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $notifications = [];

        foreach ($dbNotifs as $n) {
            $icon = match($n->type) {
                'DELIVERED' => 'fa-solid fa-circle-check text-success',
                'IN_TRANSIT', 'PICKED_UP' => 'fa-solid fa-truck-fast text-success',
                'EXCEPTION', 'DELAY' => 'fa-solid fa-triangle-exclamation text-danger',
                'CHECKPOINT' => 'fa-solid fa-location-dot text-primary',
                default => 'fa-solid fa-bell text-primary',
            };

            $badge = match($n->type) {
                'DELIVERED' => 'Delivered',
                'IN_TRANSIT' => 'In Transit',
                'PICKED_UP' => 'Picked Up',
                'BOOKED' => 'Booked',
                'CREATED' => 'Baru',
                'EXCEPTION' => 'Kendala',
                'CHECKPOINT' => 'Checkpoint',
                default => 'Info',
            };

            $notifications[] = [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'url' => $n->link_url,
                'icon' => $icon,
                'badge' => $badge,
                'is_read' => (bool)$n->is_read,
                'time_ago' => $n->created_at ? $n->created_at->diffForHumans() : 'Baru saja',
            ];
        }

        $unreadCount = Notification::where('user_id', $user->id)->where('is_read', false)->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'notifications' => $notifications,
            'latest_id' => !empty($notifications) ? $notifications[0]['id'] : null,
        ]);
    }

    /**
     * Tandai Satu Notifikasi Telah Dibaca (Klik Per Item)
     */
    public function markAsRead(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'unread_count' => 0], 401);
        }

        Notification::where('user_id', $user->id)
            ->where('id', $id)
            ->update(['is_read' => true]);

        $unreadCount = Notification::where('user_id', $user->id)->where('is_read', false)->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'marked_id' => (int)$id,
        ]);
    }

    /**
     * Tandai Semua Notifikasi Telah Dibaca
     */
    public function markAllRead(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            Notification::where('user_id', $user->id)->update(['is_read' => true]);
        }

        return response()->json([
            'success' => true,
            'unread_count' => 0,
        ]);
    }
}
