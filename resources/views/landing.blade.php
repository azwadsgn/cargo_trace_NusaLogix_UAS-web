<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaLogix &mdash; Platform Visibilitas Kargo Maritim & Elektronik</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            user-select: none;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100vh;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            position: relative;
            background-color: #f0fdf4;
        }

        /* Latar Belakang Kapal Kargo Kontainer Maritim Terang dengan Animasi Berlayar */
        .cargo-scene-bg {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(135deg, rgba(255, 255, 255, 0.82) 0%, rgba(240, 253, 244, 0.88) 55%, rgba(220, 252, 231, 0.94) 100%),
                url('https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1920&q=85');
            background-size: cover;
            background-position: center 45%;
            transform: scale(1.03);
            animation: kenBurnsCargo 22s infinite alternate ease-in-out;
            z-index: 1;
        }

        @keyframes kenBurnsCargo {
            0% { transform: scale(1.03) translate(0, 0); }
            100% { transform: scale(1.09) translate(-14px, -8px); }
        }

        /* Overlay SVG Garis Sirkuit Elektronik & Aliran Data Beranimasi */
        .electronics-circuit-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            pointer-events: none;
            opacity: 0.9;
        }

        /* Titik Aliran Sinyal Elektronik Bergerak */
        .circuit-pulse {
            stroke-dasharray: 14, 160;
            animation: flowCircuit 5s linear infinite;
        }

        @keyframes flowCircuit {
            from { stroke-dashoffset: 348; }
            to { stroke-dashoffset: 0; }
        }

        /* Kartu Transportasi Mengambang (Floating Transport Cards) */
        .floating-element {
            position: absolute;
            z-index: 4;
            pointer-events: auto;
            animation: floatObj 6s ease-in-out infinite;
            transition: transform 0.25s ease;
        }

        .floating-element:hover {
            transform: translateY(-6px) scale(1.03) !important;
            z-index: 5;
        }

        @keyframes floatObj {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(1.5deg); }
        }

        .transport-card-box {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.08), 0 4px 10px rgba(0, 0, 0, 0.03);
            border-radius: 18px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        /* Avatar Ikon Transportasi & Elektronik Bergradasi Nyata */
        .transport-avatar {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
            color: #ffffff !important;
        }

        .transport-avatar.ship {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
        }

        .transport-avatar.plane {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.35);
        }

        .transport-avatar.truck {
            background: linear-gradient(135deg, #16a34a, #15803d);
            box-shadow: 0 6px 16px rgba(22, 163, 74, 0.35);
        }

        .transport-avatar.chip {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        /* Kontainer Konten Utama (LANGSUNG TANPA KARTU BACKGROUND) */
        .main-content-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            text-align: center;
        }

        /* Logo Emblem NusaLogix */
        .brand-emblem-wrap {
            position: relative;
            margin-bottom: 18px;
        }

        .brand-icon {
            width: 76px;
            height: 76px;
            background: linear-gradient(135deg, #16a34a, #10b981);
            border-radius: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 2.2rem;
            box-shadow: 0 12px 30px rgba(22, 163, 74, 0.32), 0 0 0 8px rgba(255, 255, 255, 0.7);
            animation: iconPulse 3.5s ease-in-out infinite;
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Judul NusaLogix & Deskripsi */
        .brand-title {
            font-size: 3.3rem;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -1px;
            margin-bottom: 8px;
            text-shadow: 0 2px 12px rgba(255, 255, 255, 0.9);
        }

        .brand-title span {
            color: #16a34a;
        }

        .brand-tagline {
            font-size: 1.15rem;
            color: #334155;
            font-weight: 500;
            max-width: 600px;
            line-height: 1.55;
            margin-bottom: 24px;
            text-shadow: 0 1px 4px rgba(255, 255, 255, 0.95);
        }

        /* Badge Status Realtime */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 20px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #bbf7d0;
            border-radius: 50px;
            font-size: 0.84rem;
            font-weight: 600;
            color: #15803d;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.14);
            margin-bottom: 34px;
        }

        .live-pulse-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background-color: #16a34a;
            box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7);
            animation: pulseDot 1.8s infinite;
        }

        @keyframes pulseDot {
            0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(22, 163, 74, 0); }
            100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
        }

        /* TOMBOL SEJAJAR HORIZONTAL TANPA KARTU */
        .button-group-horizontal {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            width: 100%;
            max-width: 440px;
        }

        .btn-action-masuk {
            flex: 1;
            background: linear-gradient(135deg, #16a34a, #15803d);
            border: 2px solid #16a34a;
            color: #ffffff !important;
            font-weight: 700;
            padding: 14px 28px;
            font-size: 1.05rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 24px rgba(22, 163, 74, 0.35);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-action-masuk:hover {
            color: #ffffff !important;
            background: linear-gradient(135deg, #15803d, #14532d);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 28px rgba(22, 163, 74, 0.45);
        }

        .btn-action-daftar {
            flex: 1;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border: 2px solid #16a34a;
            color: #15803d !important;
            font-weight: 700;
            padding: 14px 28px;
            font-size: 1.05rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-action-daftar:hover {
            background: #f0fdf4;
            color: #14532d !important;
            border-color: #15803d;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 22px rgba(22, 163, 74, 0.2);
        }

        /* Footer Copyright Melayang */
        .bottom-tagline {
            position: absolute;
            bottom: 24px;
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 500;
            text-shadow: 0 1px 3px rgba(255, 255, 255, 0.9);
        }

        @media (max-width: 576px) {
            .brand-title {
                font-size: 2.4rem;
            }
            .brand-tagline {
                font-size: 0.95rem;
            }
            .button-group-horizontal {
                flex-direction: column;
                max-width: 320px;
            }
            .btn-action-masuk, .btn-action-daftar {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Latar Belakang Pemandangan Kapal Kargo Maritim Cerah Beranimasi -->
    <div class="cargo-scene-bg"></div>

    <!-- Canvas Animasi Garis Sirkuit & Partikel Elektronik -->
    <svg class="electronics-circuit-canvas" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="circuitGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#16a34a" stop-opacity="0.3" />
                <stop offset="50%" stop-color="#0284c7" stop-opacity="0.4" />
                <stop offset="100%" stop-color="#10b981" stop-opacity="0.3" />
            </linearGradient>
            <linearGradient id="pulseGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#22c55e" stop-opacity="1" />
                <stop offset="100%" stop-color="#38bdf8" stop-opacity="1" />
            </linearGradient>
        </defs>

        <!-- Garis Sirkuit Elektronik Kiri Atas -->
        <path d="M-50,180 L180,180 L260,260 L420,260" fill="none" stroke="url(#circuitGrad)" stroke-width="2.5" />
        <path d="M-50,180 L180,180 L260,260 L420,260" fill="none" stroke="url(#pulseGrad)" stroke-width="3" class="circuit-pulse" />
        <circle cx="420" cy="260" r="4.5" fill="#16a34a" />

        <!-- Garis Sirkuit Elektronik Kanan Bawah -->
        <path d="M1200,600 L1020,600 L940,520 L760,520" fill="none" stroke="url(#circuitGrad)" stroke-width="2.5" />
        <path d="M1200,600 L1020,600 L940,520 L760,520" fill="none" stroke="url(#pulseGrad)" stroke-width="3" class="circuit-pulse" style="animation-delay: -2.5s;" />
        <circle cx="760" cy="520" r="4.5" fill="#0284c7" />

        <!-- Titik Bus Data Tambahan -->
        <path d="M220,500 L340,500 L390,550 L520,550" fill="none" stroke="url(#circuitGrad)" stroke-width="2" />
        <path d="M850,220 L960,220 L1020,280 L1150,280" fill="none" stroke="url(#circuitGrad)" stroke-width="2" />
    </svg>

    <!-- Elemen 1: Kapal Kontainer Maritim Samudra (Kiri Atas) -->
    <div class="floating-element d-none d-md-block" style="top: 14%; left: 7%; animation-delay: 0s;">
        <div class="transport-card-box">
            <div class="transport-avatar ship">
                <i class="fa-solid fa-ship"></i>
            </div>
            <div class="text-start">
                <strong class="d-block text-dark fw-bold" style="font-size: 0.88rem;">Kapal Kargo Maritim</strong>
                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5" style="font-size: 0.7rem;">
                    <i class="fa-solid fa-satellite me-1"></i>Satelit GPS Live Feed
                </span>
            </div>
        </div>
    </div>

    <!-- Elemen 2: Pesawat Kargo Aviasi (Kanan Atas) -->
    <div class="floating-element d-none d-lg-block" style="top: 16%; right: 8%; animation-delay: -2s;">
        <div class="transport-card-box">
            <div class="transport-avatar plane">
                <i class="fa-solid fa-plane-departure"></i>
            </div>
            <div class="text-start">
                <strong class="d-block text-dark fw-bold" style="font-size: 0.88rem;">Air Cargo Aviasi</strong>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 0.7rem;">
                    <i class="fa-solid fa-bolt me-1"></i>Ekspres Semikonduktor
                </span>
            </div>
        </div>
    </div>

    <!-- Elemen 3: Truk Kontainer Logistik Darat (Kiri Bawah) -->
    <div class="floating-element d-none d-md-block" style="bottom: 15%; left: 9%; animation-delay: -3.5s;">
        <div class="transport-card-box">
            <div class="transport-avatar truck">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div class="text-start">
                <strong class="d-block text-dark fw-bold" style="font-size: 0.88rem;">Truk Kontainer Darat</strong>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 0.7rem;">
                    <i class="fa-solid fa-route me-1"></i>Armada Pelabuhan Hub
                </span>
            </div>
        </div>
    </div>

    <!-- Elemen 4: Kargo Elektronik & Sensor IoT (Kanan Bawah) -->
    <div class="floating-element d-none d-lg-block" style="bottom: 17%; right: 9%; animation-delay: -1.5s;">
        <div class="transport-card-box">
            <div class="transport-avatar chip">
                <i class="fa-solid fa-microchip"></i>
            </div>
            <div class="text-start">
                <strong class="d-block text-dark fw-bold" style="font-size: 0.88rem;">Kargo Elektronik</strong>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5" style="font-size: 0.7rem;">
                    <i class="fa-solid fa-shield-halved me-1"></i>Sensor 0.08 G &bull; 20.4&deg;C
                </span>
            </div>
        </div>
    </div>

    <!-- KONTEN UTAMA DI TENGAH: LANGSUNG TANPA KARTU BACKGROUND -->
    <div class="main-content-wrapper">
        <!-- Logo Emblem -->
        <div class="brand-emblem-wrap">
            <div class="brand-icon">
                <i class="fa-solid fa-ship"></i>
            </div>
        </div>

        <!-- Nama Brand & Tagline -->
        <h1 class="brand-title">Nusa<span>Logix</span></h1>
        <p class="brand-tagline">
            Platform Visibilitas Kargo Maritim & Transportasi Logistik Elektronik Presisi
        </p>

        <!-- Status Live Sinyal -->
        <div class="status-pill">
            <span class="live-pulse-dot"></span>
            <span>Live GPS Satelit &bull; Telemetri IoT Kontainer Terhubung</span>
        </div>

        <!-- TOMBOL SEJAJAR HORIZONTAL: MASUK & DAFTAR -->
        @if(Auth::check())
            @php
                $dashUrl = match(Auth::user()->role) {
                    'admin' => route('admin.dashboard'),
                    'logistics_operator' => route('operator.dashboard'),
                    'customer' => route('customer.dashboard'),
                    default => route('login')
                };
            @endphp
            <div class="button-group-horizontal">
                <a href="{{ $dashUrl }}" class="btn-action-masuk w-100">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Buka Dashboard ({{ Auth::user()->name }})</span>
                </a>
            </div>
        @else
            <div class="button-group-horizontal">
                <a href="{{ route('login') }}" class="btn-action-masuk">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk</span>
                </a>
                <a href="{{ route('register') }}" class="btn-action-daftar">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Daftar</span>
                </a>
            </div>
        @endif

        <!-- Copyright Bawah Melayang -->
        <div class="bottom-tagline">
            &copy; {{ date('Y') }} NusaLogix &bull; Maritime & High-Tech Cargo System
        </div>
    </div>

</body>
</html>
