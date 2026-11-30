<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GlobalHubController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SearchController;

// Halaman awal: Landing Page Publik NusaLogix (Visualisasi Kapal Maritim & Kargo Elektronik)
Route::get('/', function (\Illuminate\Http\Request $request) {
    if ($request->filled('track_number')) {
        $trackNum = trim($request->track_number);
        if (Auth::check()) {
            $shipment = \App\Models\Shipment::where('shipment_number', $trackNum)->first();
            if ($shipment) {
                return match (Auth::user()->role) {
                    'admin' => redirect()->route('admin.shipments.show', $shipment->id),
                    'logistics_operator' => redirect()->route('operator.shipments.show', $shipment->id),
                    'customer' => redirect()->route('customer.shipments.track', $shipment->id),
                    default => redirect()->route('tracking.map', ['shipment_id' => $shipment->id]),
                };
            }
        } else {
            session(['pending_track_number' => $trackNum]);
            return redirect()->route('login')->with('info', "Silakan masuk untuk memantau status resi '{$trackNum}'.");
        }
    }

    $activeShipmentsCount = \App\Models\Shipment::count();
    $inTransitCount = \App\Models\Shipment::where('status', 'IN_TRANSIT')->count();

    return view('landing', compact('activeShipmentsCount', 'inTransitCount'));
})->name('home');

// Autentikasi Pengguna
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Notifikasi Sistem Real-time (Polling & Status Baca)
    Route::get('/notifications/live-feed', [NotificationController::class, 'liveFeed'])->name('notifications.live_feed');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark_all_read');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.mark_read');

    // Live Autocomplete Search Bar
    Route::get('/search/autocomplete', [SearchController::class, 'autocomplete'])->name('search.autocomplete');

    // ==========================================
    // FITUR BERSAMA: LIVE TRACKING MAP & GLOBAL INTELLIGENCE (Cuaca, Kurs, Berita)
    // ==========================================
    Route::get('/tracking/map', [GlobalHubController::class, 'trackingMap'])->name('tracking.map');
    Route::get('/global-hub', [GlobalHubController::class, 'globalIntelligence'])->name('global.hub');
    Route::get('/global-hub/rates-api', [GlobalHubController::class, 'getLiveRatesJson'])->name('global.hub.rates_api');

    // ==========================================
    // 1. ROLE: ADMINISTRATOR (Admin)
    // ==========================================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Master Pengguna (Users)
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        // Master Perusahaan Logistik (Carriers)
        Route::get('/carriers', [AdminController::class, 'carriers'])->name('carriers');
        Route::post('/carriers', [AdminController::class, 'storeCarrier'])->name('carriers.store');
        Route::delete('/carriers/{id}', [AdminController::class, 'destroyCarrier'])->name('carriers.destroy');

        // Master Titik Lokasi Gudang / Wilayah (Locations)
        Route::get('/locations', [AdminController::class, 'locations'])->name('locations');
        Route::post('/locations', [AdminController::class, 'storeLocation'])->name('locations.store');
        Route::delete('/locations/{id}', [AdminController::class, 'destroyLocation'])->name('locations.destroy');

        // Monitoring Seluruh Pengiriman (All Shipments)
        Route::get('/shipments', [AdminController::class, 'shipments'])->name('shipments');
        Route::get('/shipments/export', [AdminController::class, 'exportShipments'])->name('shipments.export');
        Route::get('/shipments/{id}', [AdminController::class, 'showShipment'])->name('shipments.show');

        // Catatan Aktivitas Sistem (Audit Logs)
        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit_logs');
    });

    // ==========================================
    // 2. ROLE: LOGISTICS OPERATOR
    // ==========================================
    Route::middleware('role:logistics_operator')->prefix('operator')->name('operator.')->group(function () {
        Route::get('/dashboard', [OperatorController::class, 'dashboard'])->name('dashboard');

        // Operasional Pengiriman
        Route::get('/shipments', [OperatorController::class, 'shipments'])->name('shipments.index');
        Route::get('/shipments/export', [OperatorController::class, 'exportShipments'])->name('shipments.export');
        Route::get('/shipments/create', [OperatorController::class, 'createShipment'])->name('shipments.create');
        Route::post('/shipments', [OperatorController::class, 'storeShipment'])->name('shipments.store');
        Route::get('/shipments/{id}', [OperatorController::class, 'showShipment'])->name('shipments.show');

        // Transisi Status Lifecycle & Tracking Events Lapangan
        Route::post('/shipments/{id}/status', [OperatorController::class, 'updateStatus'])->name('shipments.update_status');
        Route::post('/shipments/{id}/tracking', [OperatorController::class, 'storeTrackingEvent'])->name('shipments.store_tracking');
        
        // Pencatatan & Penanganan Kendala (Exceptions)
        Route::post('/shipments/{id}/exceptions', [OperatorController::class, 'storeException'])->name('shipments.store_exception');
        Route::post('/exceptions/{id}/status', [OperatorController::class, 'updateExceptionStatus'])->name('exceptions.update_status');
        Route::get('/exceptions', [OperatorController::class, 'exceptions'])->name('exceptions.index');
    });

    // ==========================================
    // 3. ROLE: CUSTOMER (Pelanggan)
    // ==========================================
    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
        Route::get('/track-timeline', [CustomerController::class, 'trackLatest'])->name('track.latest');
        Route::get('/shipments/export', [CustomerController::class, 'exportShipments'])->name('shipments.export');
        Route::get('/shipments/{id}/track', [CustomerController::class, 'track'])->name('shipments.track');
    });
});
