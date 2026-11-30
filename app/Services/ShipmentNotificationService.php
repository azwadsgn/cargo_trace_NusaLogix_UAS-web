<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use App\Models\User;

class ShipmentNotificationService
{
    /**
     * Notifikasi saat pengiriman kargo baru dibuat
     */
    public static function notifyShipmentCreated(Shipment $shipment): void
    {
        // 1. Notifikasi ke Customer pemilik kargo
        if ($shipment->customer_id) {
            Notification::create([
                'user_id' => $shipment->customer_id,
                'title' => "Kargo Baru Terdaftar: {$shipment->shipment_number}",
                'message' => "Pengiriman kargo {$shipment->cargo_type} telah terdaftar dan menunggu proses berikutnya.",
                'link_url' => route('customer.shipments.track', $shipment->id, false),
                'type' => 'CREATED',
                'is_read' => false,
            ]);
        }

        // 2. Notifikasi ke seluruh Admin & Operator sistem
        $staff = User::whereIn('role', ['admin', 'logistics_operator'])->get();
        foreach ($staff as $user) {
            $link = $user->role === 'admin' 
                ? route('admin.shipments.show', $shipment->id, false) 
                : route('operator.shipments.show', $shipment->id, false);

            Notification::create([
                'user_id' => $user->id,
                'title' => "Kargo Baru: {$shipment->shipment_number}",
                'message' => "Resi baru terdaftar untuk muatan {$shipment->cargo_type}.",
                'link_url' => $link,
                'type' => 'CREATED',
                'is_read' => false,
            ]);
        }
    }

    /**
     * Notifikasi saat status siklus kargo diperbarui (CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED)
     */
    public static function notifyStatusUpdated(Shipment $shipment, string $oldStatus, string $newStatus, string $locationName): void
    {
        $statusLabels = [
            'BOOKED' => 'Telah Dikonfirmasi (BOOKED)',
            'PICKED_UP' => 'Telah Dijemput Armada (PICKED_UP)',
            'IN_TRANSIT' => 'Sedang Dalam Perjalanan (IN_TRANSIT)',
            'DELIVERED' => 'Telah Sukses Terkirim (DELIVERED)',
        ];

        $statusText = $statusLabels[$newStatus] ?? $newStatus;

        // 1. Notifikasi ke Customer
        if ($shipment->customer_id) {
            Notification::create([
                'user_id' => $shipment->customer_id,
                'title' => "Update Status: {$shipment->shipment_number}",
                'message' => "Status kargo Anda kini {$statusText} di {$locationName}.",
                'link_url' => route('customer.shipments.track', $shipment->id, false),
                'type' => $newStatus,
                'is_read' => false,
            ]);
        }

        // 2. Notifikasi ke Admin & Operator
        $staff = User::whereIn('role', ['admin', 'logistics_operator'])->get();
        foreach ($staff as $user) {
            $link = $user->role === 'admin' 
                ? route('admin.shipments.show', $shipment->id, false) 
                : route('operator.shipments.show', $shipment->id, false);

            Notification::create([
                'user_id' => $user->id,
                'title' => "Status {$shipment->shipment_number}: {$newStatus}",
                'message' => "Pengiriman telah berganti status dari {$oldStatus} ke {$newStatus} di {$locationName}.",
                'link_url' => $link,
                'type' => $newStatus,
                'is_read' => false,
            ]);
        }
    }

    /**
     * Notifikasi saat checkpoint pelacakan perjalanan baru ditambahkan
     */
    public static function notifyTrackingEventAdded(Shipment $shipment, TrackingEvent $event): void
    {
        // 1. Notifikasi ke Customer
        if ($shipment->customer_id) {
            Notification::create([
                'user_id' => $shipment->customer_id,
                'title' => "Checkpoint Baru: {$shipment->shipment_number}",
                'message' => "Kargo transit di {$event->location_name}: {$event->description}",
                'link_url' => route('customer.shipments.track', $shipment->id, false),
                'type' => 'CHECKPOINT',
                'is_read' => false,
            ]);
        }

        // 2. Notifikasi ke Admin & Operator
        $staff = User::whereIn('role', ['admin', 'logistics_operator'])->get();
        foreach ($staff as $user) {
            $link = $user->role === 'admin' 
                ? route('admin.shipments.show', $shipment->id, false) 
                : route('operator.shipments.show', $shipment->id, false);

            Notification::create([
                'user_id' => $user->id,
                'title' => "Posisi Kargo {$shipment->shipment_number}",
                'message' => "Checkpoint tercatat di {$event->location_name}: {$event->description}",
                'link_url' => $link,
                'type' => 'CHECKPOINT',
                'is_read' => false,
            ]);
        }
    }

    /**
     * Notifikasi saat kendala / delay rute dilaporkan
     */
    public static function notifyExceptionReported(Shipment $shipment, ShipmentException $exception): void
    {
        // 1. Notifikasi ke Customer
        if ($shipment->customer_id) {
            Notification::create([
                'user_id' => $shipment->customer_id,
                'title' => "Peringatan Kendala: {$shipment->shipment_number}",
                'message' => "[{$exception->exception_type}] Terdeteksi kendala delay: {$exception->notes}",
                'link_url' => route('customer.shipments.track', $shipment->id, false),
                'type' => 'EXCEPTION',
                'is_read' => false,
            ]);
        }

        // 2. Notifikasi ke Admin & Operator
        $staff = User::whereIn('role', ['admin', 'logistics_operator'])->get();
        foreach ($staff as $user) {
            $link = $user->role === 'admin' 
                ? route('admin.shipments.show', $shipment->id, false) 
                : route('operator.shipments.show', $shipment->id, false);

            Notification::create([
                'user_id' => $user->id,
                'title' => "Kendala Kargo: {$shipment->shipment_number}",
                'message' => "Kendala tingkat {$exception->severity} ({$exception->exception_type}): {$exception->notes}",
                'link_url' => $link,
                'type' => 'EXCEPTION',
                'is_read' => false,
            ]);
        }
    }

    /**
     * Notifikasi saat kendala berhasil diselesaikan / termitigasi (Resolved)
     */
    public static function notifyExceptionResolved(Shipment $shipment, ShipmentException $exception): void
    {
        // 1. Notifikasi ke Customer
        if ($shipment->customer_id) {
            Notification::create([
                'user_id' => $shipment->customer_id,
                'title' => "Kendala Selesai: {$shipment->shipment_number}",
                'message' => "Kendala [{$exception->exception_type}] telah berhasil diselesaikan oleh tim operasional. Kargo kembali bergerak normal.",
                'link_url' => route('customer.shipments.track', $shipment->id, false),
                'type' => 'RESOLVED',
                'is_read' => false,
            ]);
        }

        // 2. Notifikasi ke Admin & Operator
        $staff = User::whereIn('role', ['admin', 'logistics_operator'])->get();
        foreach ($staff as $user) {
            $link = $user->role === 'admin' 
                ? route('admin.shipments.show', $shipment->id, false) 
                : route('operator.shipments.show', $shipment->id, false);

            Notification::create([
                'user_id' => $user->id,
                'title' => "Kendala Selesai: {$shipment->shipment_number}",
                'message' => "Kendala {$exception->exception_type} pada resi {$shipment->shipment_number} telah ditandai RESOLVED.",
                'link_url' => $link,
                'type' => 'RESOLVED',
                'is_read' => false,
            ]);
        }
    }
}
