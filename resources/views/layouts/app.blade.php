<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NusaLogix') - Maritime & Cargo Visibility Platform</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --sidebar-bg: #ffffff;
            --sidebar-hover: #f0fdf4;
            --primary-accent: #16a34a;
            --primary-hover: #15803d;
            --secondary-bg: #f8fafc;
            --card-radius: 16px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--secondary-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Override Global Primary Button to Green Theme */
        .btn-primary {
            background-color: var(--primary-accent) !important;
            border-color: var(--primary-accent) !important;
            color: #ffffff !important;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
        }
        .btn-outline-primary {
            color: var(--primary-accent) !important;
            border-color: var(--primary-accent) !important;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-accent) !important;
            color: #ffffff !important;
        }
        .text-primary {
            color: var(--primary-accent) !important;
        }

        /* Sidebar Styling (Clean White & Green) */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            color: #475569;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .brand-logo {
            padding: 22px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #0f172a;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            text-decoration: none;
            border-bottom: 1px solid #f1f5f9;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #16a34a, #10b981);
            background-color: #16a34a;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .nav-section-title {
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.8px;
            color: #94a3b8;
            padding: 16px 24px 6px;
        }

        .sidebar .nav-link {
            color: #475569;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 10px 18px;
            margin: 3px 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .sidebar .nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
            color: #64748b;
            transition: color 0.2s ease;
        }

        .sidebar .nav-link:hover {
            color: #16a34a;
            background-color: var(--sidebar-hover);
        }

        .sidebar .nav-link:hover i {
            color: #16a34a;
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: #16a34a;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.35);
        }

        .sidebar .nav-link.active i {
            color: #ffffff;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid #f1f5f9;
        }

        /* Top Navbar */
        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        .top-navbar {
            background-color: #ffffff;
            height: 70px;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .page-heading {
            min-width: 0;
            flex-shrink: 0;
        }

        .page-heading h4 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.3px;
            white-space: nowrap;
        }

        /* Search Box & Live Autocomplete Dropdown */
        .search-box {
            position: relative;
            width: 240px;
            transition: width 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .search-box:focus-within {
            width: 320px;
        }

        .search-box input {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 8px 65px 8px 38px;
            font-size: 0.88rem;
            color: #334155;
            transition: all 0.2s;
            width: 100%;
        }

        .search-box input:focus {
            background-color: #ffffff;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
            outline: none;
        }

        .search-icon-left {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.9rem;
            pointer-events: none;
        }

        .search-kbd-badge {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .search-clear-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.85rem;
            cursor: pointer;
        }
        .search-clear-btn:hover {
            color: #ef4444;
        }

        .search-spinner {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.85rem;
        }

        .navbar-search-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            width: 380px;
            max-height: 440px;
            overflow-y: auto;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 14px 35px -5px rgba(0, 0, 0, 0.15), 0 8px 12px -6px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            z-index: 1060;
        }

        .search-category-header {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
            padding: 6px 8px 4px;
        }

        .search-result-item {
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.15s ease;
            background: transparent;
            border: 1px solid transparent;
        }

        .search-result-item:hover, .search-result-item.highlighted {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
        }

        .search-icon-box {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            flex-shrink: 0;
        }

        .notification-btn {
            position: relative;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s;
        }

        .notification-btn:hover {
            background: #f0fdf4;
            color: #16a34a;
        }

        .notification-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 17px;
            height: 17px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }

        .user-profile-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 12px;
            border-left: 1px solid #e2e8f0;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #16a34a, #059669);
            color: white;
            font-weight: 700;
            font-size: 0.95rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(22, 163, 74, 0.25);
        }

        /* Card Customization (Clean White with Green Polish) */
        .metric-card {
            background: #ffffff;
            border-radius: var(--card-radius);
            padding: 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
        }

        .metric-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        /* Content Area */
        .content-area {
            padding: 28px 32px 48px;
            flex: 1;
        }

        /* Badge status styling */
        .badge-status {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            display: inline-block;
        }

        .badge-status.in-transit { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-status.delivered { background-color: #dcfce7; color: #16a34a; border: 1px solid #86efac; }
        .badge-status.delayed { background-color: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
        .badge-status.picked-up { background-color: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
        .badge-status.booked { background-color: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .badge-status.created { background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        /* Custom Live Vehicle Animated Marker for Leaflet Maps */
        .custom-vehicle-icon {
            background: transparent !important;
            border: none !important;
        }
        .vehicle-marker-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff !important;
            font-size: 1.2rem;
            position: relative;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
            border: 3px solid #ffffff;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .vehicle-marker-icon:hover {
            transform: scale(1.15);
        }
        .vehicle-marker-ship {
            background: linear-gradient(135deg, #0284c7, #0369a1);
        }
        .vehicle-marker-truck {
            background: linear-gradient(135deg, #16a34a, #15803d);
        }
        .vehicle-marker-plane {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        }
        /* Pulsing Radar Beacon Ring */
        .vehicle-marker-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid currentColor;
            top: -2px;
            left: -2px;
            animation: vehicleBeaconPulse 2s infinite cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }
        @keyframes vehicleBeaconPulse {
            0% { transform: scale(1); opacity: 0.9; }
            100% { transform: scale(2.4); opacity: 0; }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }
        ::-webkit-scrollbar-track {
            background: #f8fafc;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #16a34a;
        }

        /* Responsive Mobile Sidebar & Hamburger Styles */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 1060;
                box-shadow: none;
            }
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            }
            .main-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }
            .top-navbar {
                padding: 0 16px;
                height: 64px;
            }
            .content-area {
                padding: 16px !important;
            }
            .page-heading h4 {
                font-size: 1.12rem;
            }
            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(15, 23, 42, 0.55);
                backdrop-filter: blur(2px);
                z-index: 1050;
                display: none;
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            .sidebar-backdrop.show {
                display: block;
                opacity: 1;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Backdrop Overlay untuk Mobile Sidebar -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="appSidebar">
        <div class="brand-logo justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-icon">
                    <i class="fa-solid fa-ship"></i>
                </div>
                <span>NusaLogix</span>
            </div>
            <!-- Tombol Tutup Sidebar di Mobile -->
            <button type="button" class="btn-close d-lg-none" id="sidebarCloseBtn" aria-label="Close"></button>
        </div>

        @php
            $role = Auth::user()->role ?? 'guest';
            $currentRoute = Route::currentRouteName();
        @endphp

        <div class="overflow-y-auto flex-grow-1 py-2">
            @if($role === 'admin')
                <!-- MENU ADMINISTRATOR -->
                <div class="nav-section-title">ADMINISTRATOR</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ $currentRoute == 'admin.dashboard' ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.shipments') }}" class="nav-link {{ str_starts_with($currentRoute, 'admin.shipments') ? 'active' : '' }}">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>All Shipments</span>
                </a>
                <a href="{{ route('admin.users') }}" class="nav-link {{ $currentRoute == 'admin.users' ? 'active' : '' }}">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>Users Management</span>
                </a>
                <a href="{{ route('admin.carriers') }}" class="nav-link {{ $currentRoute == 'admin.carriers' ? 'active' : '' }}">
                    <i class="fa-solid fa-truck"></i>
                    <span>Carriers</span>
                </a>
                <a href="{{ route('admin.locations') }}" class="nav-link {{ $currentRoute == 'admin.locations' ? 'active' : '' }}">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Locations</span>
                </a>
                <a href="{{ route('admin.audit_logs') }}" class="nav-link {{ $currentRoute == 'admin.audit_logs' ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Audit Logs</span>
                </a>

            @elseif($role === 'logistics_operator')
                <!-- MENU OPERATOR LOGISTIK -->
                <div class="nav-section-title">OPERASIONAL</div>
                <a href="{{ route('operator.dashboard') }}" class="nav-link {{ $currentRoute == 'operator.dashboard' ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard Ops</span>
                </a>
                <a href="{{ route('operator.shipments.index') }}" class="nav-link {{ $currentRoute == 'operator.shipments.index' ? 'active' : '' }}">
                    <i class="fa-solid fa-box"></i>
                    <span>Shipments</span>
                </a>
                <a href="{{ route('operator.shipments.create') }}" class="nav-link {{ $currentRoute == 'operator.shipments.create' ? 'active' : '' }}">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Create Shipment</span>
                </a>
                <a href="{{ route('operator.exceptions.index') }}" class="nav-link {{ $currentRoute == 'operator.exceptions.index' ? 'active' : '' }}">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Exceptions</span>
                </a>

            @elseif($role === 'customer')
                <!-- MENU CUSTOMER / PELANGGAN -->
                <div class="nav-section-title">PELANGGAN</div>
                <a href="{{ route('customer.dashboard') }}" class="nav-link {{ $currentRoute == 'customer.dashboard' ? 'active' : '' }}">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Paket Kargo Saya</span>
                </a>
                <a href="{{ route('customer.track.latest') }}" class="nav-link {{ str_contains($currentRoute, 'customer.shipments.track') || $currentRoute == 'customer.track.latest' ? 'active' : '' }}">
                    <i class="fa-solid fa-route"></i>
                    <span>Lacak & Linimasa</span>
                </a>
            @endif

            <!-- FITUR BERSAMA / GLOBAL SERVICES -->
            <div class="nav-section-title">INTELLIGENCE & MAPS</div>
            <a href="{{ route('tracking.map') }}" class="nav-link {{ $currentRoute == 'tracking.map' ? 'active' : '' }}">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Live Tracking Map</span>
            </a>
            <a href="{{ route('global.hub') }}" class="nav-link {{ $currentRoute == 'global.hub' ? 'active' : '' }}">
                <i class="fa-solid fa-cloud-bolt"></i>
                <span>Cuaca, Kurs & Berita</span>
            </a>
        </div>

        <!-- Logout Bottom Section -->
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start text-danger p-2 m-0" style="color: #ef4444 !important;">
                    <i class="fa-solid fa-power-off text-danger"></i>
                    <span class="fw-semibold">Keluar Sistem (Log Out)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper Content -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <!-- Hamburger Menu Button untuk Layar Mobile -->
                <button type="button" class="btn btn-light d-lg-none rounded-3 border p-2" id="sidebarToggleBtn" aria-label="Toggle Navigation" style="width: 40px; height: 40px;">
                    <i class="fa-solid fa-bars fa-lg text-dark"></i>
                </button>
                <div class="page-heading">
                    <h4>@yield('page_title', 'Dashboard')</h4>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                <!-- Live Autocomplete Search Box -->
                <div class="search-box d-none d-md-block" id="navbarSearchWrapper">
                    <i class="fa-solid fa-magnifying-glass search-icon-left"></i>
                    <input type="text" id="navbarSearchInput" class="form-control" placeholder="Cari kargo, rute, ekspedisi..." autocomplete="off">
                    <span class="search-kbd-badge" id="navbarSearchKbd">
                        <kbd class="bg-white text-secondary border shadow-xs" style="font-size: 0.65rem; padding: 2px 5px;">Ctrl K</kbd>
                    </span>
                    <button type="button" class="btn btn-link p-0 search-clear-btn d-none" id="navbarSearchClearBtn" title="Hapus pencarian">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <i class="fa-solid fa-spinner fa-spin text-success search-spinner d-none" id="navbarSearchSpinner"></i>

                    <!-- Dropdown Hasil Pencarian Melayang (Live Autocomplete) -->
                    <div id="navbarSearchResultsDropdown" class="navbar-search-dropdown shadow-lg border p-2 d-none">
                        <div id="navbarSearchDropdownContent">
                            <!-- Populated dynamically via JS -->
                        </div>
                    </div>
                </div>

                <!-- Notification Bell (Real-time & Role-Aware) -->
                @php
                    $navAuthUser = Auth::user();
                    $systemNotifications = collect();
                    $unreadCount = 0;

                    if ($navAuthUser) {
                        \App\Http\Controllers\NotificationController::ensureUserNotifications($navAuthUser);
                        $systemNotifications = \App\Models\Notification::where('user_id', $navAuthUser->id)
                            ->latest()
                            ->take(8)
                            ->get();
                        $unreadCount = \App\Models\Notification::where('user_id', $navAuthUser->id)
                            ->where('is_read', false)
                            ->count();
                    }
                @endphp

                <div class="dropdown">
                    <button class="notification-btn position-relative" id="mainNotificationBtn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi Sistem Realtime">
                        <i class="fa-regular fa-bell" id="mainNotificationBellIcon"></i>
                        <span class="notification-badge {{ $unreadCount > 0 ? '' : 'd-none' }}" id="mainNotificationBadge">{{ $unreadCount }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2" style="width: 340px; font-size: 0.85rem; border-color: #e2e8f0;">
                        <li class="px-2 py-1 fw-bold text-dark border-bottom mb-2 d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-bell text-success me-1"></i> Notifikasi Sistem</span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-light text-secondary border small" id="notifCountBadgeHeader">{{ $unreadCount }} Baru</span>
                                <button type="button" class="btn btn-link p-0 text-success fw-semibold text-decoration-none" onclick="markAllNotificationsRead(event)" style="font-size: 0.72rem;">
                                    Tandai Dibaca
                                </button>
                            </div>
                        </li>
                        <div id="mainNotificationItemsContainer" style="max-height: 360px; overflow-y: auto;">
                            @forelse($systemNotifications as $notif)
                                @php
                                    $nIcon = match($notif->type) {
                                        'DELIVERED' => 'fa-solid fa-circle-check text-success',
                                        'IN_TRANSIT', 'PICKED_UP' => 'fa-solid fa-truck-fast text-success',
                                        'EXCEPTION', 'DELAY' => 'fa-solid fa-triangle-exclamation text-danger',
                                        'CHECKPOINT' => 'fa-solid fa-location-dot text-primary',
                                        default => 'fa-solid fa-bell text-primary',
                                    };
                                    $nBadge = match($notif->type) {
                                        'DELIVERED' => 'Delivered',
                                        'IN_TRANSIT' => 'In Transit',
                                        'PICKED_UP' => 'Picked Up',
                                        'BOOKED' => 'Booked',
                                        'CREATED' => 'Baru',
                                        'EXCEPTION' => 'Kendala',
                                        'CHECKPOINT' => 'Checkpoint',
                                        default => 'Info',
                                    };
                                @endphp
                                <li>
                                    <a class="dropdown-item rounded py-2 px-2 d-flex align-items-start gap-2 text-wrap notif-item-link {{ $notif->is_read ? 'opacity-75' : 'bg-light-subtle' }}" 
                                       href="{{ $notif->link_url }}" 
                                       data-id="{{ $notif->id }}" 
                                       data-read="{{ $notif->is_read ? '1' : '0' }}"
                                       onclick="handleSingleNotifClick(event, this)">
                                        <div class="mt-1 position-relative" style="font-size: 1rem;">
                                            <i class="{{ $nIcon }}"></i>
                                            @if(!$notif->is_read)
                                                <span class="notif-item-dot position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1" style="line-height: 1.3;">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <strong class="{{ $notif->is_read ? 'text-secondary fw-normal' : 'text-dark fw-bold' }}" style="font-size: 0.82rem;">{{ $notif->title }}</strong>
                                                <span class="badge {{ $notif->is_read ? 'bg-light text-muted' : 'bg-light text-secondary' }} border" style="font-size: 0.65rem;">{{ $nBadge }}</span>
                                            </div>
                                            <div class="text-secondary small mt-1" style="font-size: 0.76rem;">{{ $notif->message }}</div>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li class="px-3 py-3 text-center text-muted small" id="emptyNotifNotice">
                                    <i class="fa-regular fa-bell-slash fa-2x mb-2 d-block text-secondary opacity-50"></i>
                                    Tidak ada notifikasi baru saat ini.
                                </li>
                            @endforelse
                        </div>
                        <li class="border-top mt-2 pt-1 text-center">
                            @if(Auth::check() && Auth::user()->role === 'customer')
                                <a href="{{ route('customer.dashboard') }}" class="small text-success text-decoration-none fw-semibold">
                                    <i class="fa-solid fa-boxes-stacked me-1"></i> Lihat Semua Kargo Saya &rarr;
                                </a>
                            @elseif(Auth::check() && Auth::user()->role === 'admin')
                                <a href="{{ route('admin.shipments') }}" class="small text-success text-decoration-none fw-semibold">
                                    <i class="fa-solid fa-boxes-stacked me-1"></i> Buka Manajemen Pengiriman &rarr;
                                </a>
                            @else
                                <a href="{{ route('operator.shipments.index') }}" class="small text-success text-decoration-none fw-semibold">
                                    <i class="fa-solid fa-boxes-stacked me-1"></i> Buka Monitoring Pengiriman &rarr;
                                </a>
                            @endif
                        </li>
                    </ul>
                </div>

                <!-- User Profile Badge -->
                <div class="user-profile-badge">
                    @php
                        $user = Auth::user();
                        $initials = $user ? strtoupper(substr($user->name, 0, 2)) : 'US';
                        $roleBadgeColor = match($user->role ?? '') {
                            'admin' => 'bg-danger-subtle text-danger border-danger-subtle',
                            'logistics_operator' => 'bg-success-subtle text-success border-success-subtle',
                            'customer' => 'bg-success-subtle text-success border-success-subtle',
                            default => 'bg-secondary'
                        };
                        $roleLabel = match($user->role ?? '') {
                            'admin' => 'Administrator',
                            'logistics_operator' => 'Operator Logistik',
                            'customer' => 'Customer',
                            default => 'Guest'
                        };
                    @endphp
                    <div class="user-avatar">{{ $initials }}</div>
                    <div class="d-none d-sm-block text-start">
                        <div class="fw-bold text-dark" style="font-size: 0.92rem; line-height: 1.2;">{{ $user->name ?? 'User' }}</div>
                        <span class="badge border {{ $roleBadgeColor }}" style="font-size: 0.7rem; font-weight: 600;">{{ $roleLabel }}</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="content-area">
            <!-- Headline News Realtime Ticker (Ditampilkan di Dashboard) -->
            @if(request()->routeIs('*dashboard*') || request()->is('*/dashboard*') || request()->routeIs('*.dashboard') || request()->is('admin') || request()->is('operator') || request()->is('customer'))
                @include('partials.headline_ticker')
            @endif

            <!-- Flash Message Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert" style="background-color: #e0f2fe; color: #0369a1;">
                    <i class="fa-solid fa-circle-info me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i>Terdapat kesalahan input:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Leaflet.js CDN -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Mobile Sidebar Responsive Hamburger Navigation JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('appSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                if (sidebar) sidebar.classList.add('show');
                if (backdrop) backdrop.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('show');
                if (backdrop) backdrop.classList.remove('show');
                document.body.style.overflow = '';
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);

            // Tutup sidebar otomatis saat link menu diklik di layar smartphone
            const navLinks = sidebar ? sidebar.querySelectorAll('.nav-link') : [];
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        closeSidebar();
                    }
                });
            });

            // Tutup jika tombol Escape keyboard ditekan
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeSidebar();
                }
            });
        });
    </script>

    <!-- Floating Real-time Notification Toast Container -->
    <div id="realtimeNotificationToastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 99999; pointer-events: none;"></div>

    <style>
        @keyframes bellShake {
            0% { transform: rotate(0); }
            15% { transform: rotate(20deg); }
            30% { transform: rotate(-20deg); }
            45% { transform: rotate(14deg); }
            60% { transform: rotate(-14deg); }
            75% { transform: rotate(6deg); }
            100% { transform: rotate(0); }
        }
        .bell-ringing-active {
            animation: bellShake 0.65s ease-in-out 3;
            color: #16a34a !important;
        }
        .realtime-live-toast {
            pointer-events: auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 5px solid #16a34a;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.12), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 0.75rem;
            animation: slideInToast 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideInToast {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>

    <!-- Real-time Polling & Automatic Notification Engine -->
    <script>
        (function() {
            let lastKnownLatestId = null;
            let isFirstLoad = true;

            // Audio Chime Synthesizer via Web Audio API (Ringan, Tanpa File Eksternal)
            function playNotificationChime() {
                try {
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContext) return;
                    const ctx = new AudioContext();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();

                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
                    osc.frequency.exponentialRampToValueAtTime(880, ctx.currentTime + 0.15); // A5

                    gain.gain.setValueAtTime(0.15, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);

                    osc.connect(gain);
                    gain.connect(ctx.destination);

                    osc.start();
                    osc.stop(ctx.currentTime + 0.35);
                } catch(e) {
                    console.log('Audio autoplay prevented', e);
                }
            }

            // Tampilkan Toast Notifikasi Mengambang
            function showLiveToast(notif) {
                const container = document.getElementById('realtimeNotificationToastContainer');
                if (!container) return;

                const toastEl = document.createElement('div');
                toastEl.className = 'realtime-live-toast p-3';
                toastEl.style.width = '340px';

                toastEl.innerHTML = `
                    <div class="d-flex align-items-start gap-2">
                        <div class="mt-1" style="font-size: 1.15rem;">
                            <i class="${notif.icon || 'fa-solid fa-bell text-success'}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem; font-weight: 700;">
                                    ${notif.badge || 'LIVE UPDATE'}
                                </span>
                                <small class="text-muted" style="font-size: 0.72rem;">Baru saja</small>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.86rem; line-height: 1.3;">${notif.title}</h6>
                            <p class="small text-secondary mb-2" style="font-size: 0.78rem; line-height: 1.35;">${notif.message}</p>
                            <div class="d-flex justify-content-between align-items-center pt-1 border-top">
                                <a href="${notif.url}" class="btn btn-sm btn-primary rounded-pill py-1 px-3 fw-semibold" style="font-size: 0.75rem;">
                                    Buka Pelacakan &rarr;
                                </a>
                                <button type="button" class="btn btn-sm btn-light border py-1 px-2 rounded-2 text-secondary close-toast-btn" style="font-size: 0.72rem;">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                toastEl.querySelector('.close-toast-btn').addEventListener('click', function() {
                    toastEl.remove();
                });

                container.appendChild(toastEl);

                // Hilang otomatis setelah 8 detik
                setTimeout(function() {
                    if (toastEl.parentNode) {
                        toastEl.style.opacity = '0';
                        toastEl.style.transform = 'translateX(100%)';
                        setTimeout(() => toastEl.remove(), 350);
                    }
                }, 8000);
            }

            // Polling Realtime ke Server Setiap 6 Detik
            async function pollNotifications() {
                try {
                    const response = await fetch('{{ route("notifications.live_feed") }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) return;
                    const data = await response.json();

                    if (data && data.success) {
                        const badgeEl = document.getElementById('mainNotificationBadge');
                        const headerBadge = document.getElementById('notifCountBadgeHeader');
                        const bellIcon = document.getElementById('mainNotificationBellIcon');
                        const itemsContainer = document.getElementById('mainNotificationItemsContainer');

                        // Update angka badge
                        if (badgeEl) {
                            if (data.unread_count > 0) {
                                badgeEl.textContent = data.unread_count;
                                badgeEl.classList.remove('d-none');
                            } else {
                                badgeEl.classList.add('d-none');
                            }
                        }

                        if (headerBadge) {
                            headerBadge.textContent = `${data.unread_count} Baru`;
                        }

                        // Deteksi jika ada notifikasi baru masuk setelah load awal
                        if (!isFirstLoad && data.latest_id && lastKnownLatestId && data.latest_id !== lastKnownLatestId) {
                            // Mainkan suara & getarkan lonceng
                            playNotificationChime();
                            if (bellIcon) {
                                bellIcon.classList.add('bell-ringing-active');
                                setTimeout(() => bellIcon.classList.remove('bell-ringing-active'), 2500);
                            }

                            // Tampilkan Toast untuk notifikasi paling baru
                            if (data.notifications && data.notifications.length > 0) {
                                showLiveToast(data.notifications[0]);
                            }
                        }

                        lastKnownLatestId = data.latest_id;
                        isFirstLoad = false;

                        // Perbarui isi dropdown secara dinamis jika ada data
                        if (itemsContainer && data.notifications && data.notifications.length > 0) {
                            let html = '';
                            data.notifications.forEach(notif => {
                                const isRead = notif.is_read;
                                const dotHtml = !isRead ? `<span class="notif-item-dot position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>` : '';
                                const titleClass = isRead ? 'text-secondary fw-normal' : 'text-dark fw-bold';
                                const itemClass = isRead ? 'opacity-75' : 'bg-light-subtle';

                                html += `
                                    <li>
                                        <a class="dropdown-item rounded py-2 px-2 d-flex align-items-start gap-2 text-wrap notif-item-link ${itemClass}" 
                                           href="${notif.url}" 
                                           data-id="${notif.id}" 
                                           data-read="${isRead ? '1' : '0'}"
                                           onclick="handleSingleNotifClick(event, this)">
                                            <div class="mt-1 position-relative" style="font-size: 1rem;">
                                                <i class="${notif.icon}"></i>
                                                ${dotHtml}
                                            </div>
                                            <div class="flex-grow-1" style="line-height: 1.3;">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <strong class="${titleClass}" style="font-size: 0.82rem;">${notif.title}</strong>
                                                    ${notif.badge ? `<span class="badge ${isRead ? 'bg-light text-muted' : 'bg-light text-secondary'} border" style="font-size: 0.65rem;">${notif.badge}</span>` : ''}
                                                </div>
                                                <div class="text-secondary small mt-1" style="font-size: 0.76rem;">${notif.message}</div>
                                            </div>
                                        </a>
                                    </li>
                                `;
                            });
                            itemsContainer.innerHTML = html;
                        }
                    }
                } catch(err) {
                    console.debug('Notification poll idle', err);
                }
            }

            // Fungsi Klik Satu Notifikasi: Kurangi 1 bubble lalu navigasi ke halaman tujuan
            window.handleSingleNotifClick = async function(event, el) {
                if (event) event.preventDefault();
                const notifId = el.getAttribute('data-id');
                const targetUrl = el.getAttribute('href');
                const isRead = el.getAttribute('data-read') === '1';

                if (!isRead && notifId) {
                    // 1. Kurangi angka bubble secara instan di UI
                    const badgeEl = document.getElementById('mainNotificationBadge');
                    const headerBadge = document.getElementById('notifCountBadgeHeader');
                    
                    let currentCount = parseInt(badgeEl ? badgeEl.textContent : '0') || 0;
                    currentCount = Math.max(0, currentCount - 1);

                    if (badgeEl) {
                        if (currentCount > 0) {
                            badgeEl.textContent = currentCount;
                            badgeEl.classList.remove('d-none');
                        } else {
                            badgeEl.textContent = '0';
                            badgeEl.classList.add('d-none');
                        }
                    }
                    if (headerBadge) {
                        headerBadge.textContent = `${currentCount} Baru`;
                    }

                    // Tandai tampilan elemen sebagai terbaca
                    el.setAttribute('data-read', '1');
                    el.classList.add('opacity-75');
                    el.classList.remove('bg-light-subtle');
                    const dot = el.querySelector('.notif-item-dot');
                    if (dot) dot.remove();
                    const titleEl = el.querySelector('strong');
                    if (titleEl) {
                        titleEl.classList.remove('fw-bold', 'text-dark');
                        titleEl.classList.add('fw-normal', 'text-secondary');
                    }

                    // 2. Kirim update status baca ke server
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        await fetch(`/notifications/${notifId}/read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            keepalive: true
                        });
                    } catch(err) {
                        console.warn('Single mark read sync background', err);
                    }
                }

                // 3. Arahkan pengguna ke halaman tujuan
                if (targetUrl && targetUrl !== '#' && targetUrl !== 'javascript:void(0)') {
                    window.location.href = targetUrl;
                }
            };

            // Fungsi tandai semua dibaca
            window.markAllNotificationsRead = async function(e) {
                if (e) e.preventDefault();
                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    await fetch('{{ route("notifications.mark_all_read") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        }
                    });

                    const badgeEl = document.getElementById('mainNotificationBadge');
                    const headerBadge = document.getElementById('notifCountBadgeHeader');
                    if (badgeEl) badgeEl.classList.add('d-none');
                    if (headerBadge) headerBadge.textContent = '0 Baru';

                    document.querySelectorAll('.notif-item-link').forEach(link => {
                        link.setAttribute('data-read', '1');
                        link.classList.add('opacity-75');
                        link.classList.remove('bg-light-subtle');
                        const dot = link.querySelector('.notif-item-dot');
                        if (dot) dot.remove();
                        const titleEl = link.querySelector('strong');
                        if (titleEl) {
                            titleEl.classList.remove('fw-bold', 'text-dark');
                            titleEl.classList.add('fw-normal', 'text-secondary');
                        }
                    });
                } catch(err) {
                    console.error('Error mark read', err);
                }
            };

            // Mulai polling saat DOM siap
            document.addEventListener('DOMContentLoaded', function() {
                pollNotifications();
                // Interval pengecekan setiap 6 detik
                setInterval(pollNotifications, 6000);
            });
        })();
        // ==========================================
        // LIVE AUTOCOMPLETE NAVBAR SEARCH ENGINE
        // ==========================================
        (function() {
            const input = document.getElementById('navbarSearchInput');
            const wrapper = document.getElementById('navbarSearchWrapper');
            const dropdown = document.getElementById('navbarSearchResultsDropdown');
            const content = document.getElementById('navbarSearchDropdownContent');
            const spinner = document.getElementById('navbarSearchSpinner');
            const clearBtn = document.getElementById('navbarSearchClearBtn');
            const kbdBadge = document.getElementById('navbarSearchKbd');
            let debounceTimer = null;
            let currentSelectedIndex = -1;

            if (!input || !dropdown) return;

            // Global shortcut Ctrl+K atau Slash (/) untuk fokus pencarian
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    input.focus();
                    input.select();
                } else if (e.key === '/' && document.activeElement !== input && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
                    e.preventDefault();
                    input.focus();
                } else if (e.key === 'Escape') {
                    closeDropdown();
                }
            });

            // Input listener with debouncing
            input.addEventListener('input', function() {
                const q = input.value.trim();
                if (q.length > 0) {
                    if (clearBtn) clearBtn.classList.remove('d-none');
                    if (kbdBadge) kbdBadge.classList.add('d-none');
                } else {
                    if (clearBtn) clearBtn.classList.add('d-none');
                    if (kbdBadge) kbdBadge.classList.remove('d-none');
                }

                if (q.length < 2) {
                    closeDropdown();
                    return;
                }

                if (spinner) spinner.classList.remove('d-none');
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    performSearch(q);
                }, 220);
            });

            input.addEventListener('focus', function() {
                if (input.value.trim().length >= 2) {
                    performSearch(input.value.trim());
                }
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', function() {
                    input.value = '';
                    clearBtn.classList.add('d-none');
                    if (kbdBadge) kbdBadge.classList.remove('d-none');
                    closeDropdown();
                    input.focus();
                });
            }

            // Click outside to close
            document.addEventListener('click', function(e) {
                if (wrapper && !wrapper.contains(e.target)) {
                    closeDropdown();
                }
            });

            // Keyboard navigation (Up/Down/Enter)
            input.addEventListener('keydown', function(e) {
                const items = dropdown.querySelectorAll('.search-result-item');
                if (items.length === 0 || dropdown.classList.contains('d-none')) return;

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    currentSelectedIndex = (currentSelectedIndex + 1) % items.length;
                    highlightItem(items, currentSelectedIndex);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    currentSelectedIndex = (currentSelectedIndex - 1 + items.length) % items.length;
                    highlightItem(items, currentSelectedIndex);
                } else if (e.key === 'Enter') {
                    if (currentSelectedIndex >= 0 && items[currentSelectedIndex]) {
                        e.preventDefault();
                        items[currentSelectedIndex].click();
                    }
                }
            });

            function highlightItem(items, index) {
                items.forEach((item, idx) => {
                    if (idx === index) {
                        item.classList.add('highlighted');
                        item.scrollIntoView({ block: 'nearest' });
                    } else {
                        item.classList.remove('highlighted');
                    }
                });
            }

            function closeDropdown() {
                if (dropdown) dropdown.classList.add('d-none');
                if (spinner) spinner.classList.add('d-none');
                currentSelectedIndex = -1;
            }

            async function performSearch(query) {
                try {
                    const res = await fetch(`{{ route('search.autocomplete') }}?q=${encodeURIComponent(query)}`, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) throw new Error('Search request failed');
                    const data = await res.json();
                    renderResults(data, query);
                } catch(err) {
                    console.warn('Autocomplete search error', err);
                } finally {
                    if (spinner) spinner.classList.add('d-none');
                }
            }

            function renderResults(data, query) {
                if (!content) return;
                currentSelectedIndex = -1;

                if (!data || data.total_count === 0) {
                    content.innerHTML = `
                        <div class="text-center py-4 text-muted small">
                            <i class="fa-solid fa-magnifying-glass fa-2x mb-2 d-block text-secondary opacity-50"></i>
                            Tidak ada hasil ditemukan untuk "<strong>${escapeHtml(query)}</strong>"
                        </div>
                    `;
                    dropdown.classList.remove('d-none');
                    return;
                }

                let html = '';

                // Kategori: Shipments
                if (data.results.shipments && data.results.shipments.length > 0) {
                    html += `<div class="search-category-header"><i class="fa-solid fa-box text-success me-1"></i> PENGIRIMAN KARGO (${data.results.shipments.length})</div>`;
                    data.results.shipments.forEach(s => {
                        const statusBadge = `<span class="badge badge-status ${s.status.toLowerCase().replace('_', '-')}" style="font-size: 0.65rem; padding: 2px 6px;">${s.status}</span>`;
                        html += `
                            <a href="${s.url}" class="search-result-item d-flex align-items-center justify-content-between p-2 mb-1">
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <div class="search-icon-box bg-success-subtle text-success">
                                        <i class="fa-solid fa-truck-moving"></i>
                                    </div>
                                    <div class="text-truncate">
                                        <div class="d-flex align-items-center gap-2">
                                            <strong class="text-dark" style="font-size: 0.85rem;">${s.number}</strong>
                                            ${statusBadge}
                                        </div>
                                        <div class="small text-secondary text-truncate" style="font-size: 0.76rem;">
                                            ${s.route} &bull; <span class="text-muted">${s.cargo}</span>
                                        </div>
                                    </div>
                                </div>
                                <i class="fa-solid fa-chevron-right text-muted small ms-2"></i>
                            </a>
                        `;
                    });
                }

                // Kategori: Carriers
                if (data.results.carriers && data.results.carriers.length > 0) {
                    html += `<div class="search-category-header mt-2"><i class="fa-solid fa-truck text-primary me-1"></i> EKSPEDISI / CARRIER (${data.results.carriers.length})</div>`;
                    data.results.carriers.forEach(c => {
                        html += `
                            <a href="${c.url}" class="search-result-item d-flex align-items-center justify-content-between p-2 mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="search-icon-box bg-primary-subtle text-primary">
                                        <i class="fa-solid fa-ship"></i>
                                    </div>
                                    <div>
                                        <strong class="text-dark" style="font-size: 0.85rem;">${c.name}</strong>
                                        <div class="small text-muted" style="font-size: 0.76rem;">Moda: ${c.mode || 'Multimodal'}</div>
                                    </div>
                                </div>
                                <span class="badge bg-light text-secondary border small">Lihat Carrier &rarr;</span>
                            </a>
                        `;
                    });
                }

                // Kategori: Locations
                if (data.results.locations && data.results.locations.length > 0) {
                    html += `<div class="search-category-header mt-2"><i class="fa-solid fa-location-dot text-danger me-1"></i> LOKASI & TERMINAL (${data.results.locations.length})</div>`;
                    data.results.locations.forEach(l => {
                        html += `
                            <a href="${l.url}" class="search-result-item d-flex align-items-center justify-content-between p-2 mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="search-icon-box bg-danger-subtle text-danger">
                                        <i class="fa-solid fa-warehouse"></i>
                                    </div>
                                    <div>
                                        <strong class="text-dark" style="font-size: 0.85rem;">${l.name}</strong>
                                        <div class="small text-muted" style="font-size: 0.76rem;">${l.city}, ${l.country}</div>
                                    </div>
                                </div>
                                <span class="badge bg-light text-secondary border small">Detail Lokasi &rarr;</span>
                            </a>
                        `;
                    });
                }

                content.innerHTML = html;
                dropdown.classList.remove('d-none');
            }

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }
        })();

            </script>
    @stack('scripts')
</body>
</html>
