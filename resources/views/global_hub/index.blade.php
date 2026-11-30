@extends('layouts.app')

@section('title', 'Global Logistics Hub - NusaLogix')
@section('page_title', 'Global Logistics Hub')

@push('styles')
<style>
    .hover-primary:hover {
        color: #16a34a !important;
        text-decoration: underline !important;
    }
    .live-pulse-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        background-color: #16a34a;
        border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7);
        animation: livePulseGreen 1.8s infinite;
    }
    @keyframes livePulseGreen {
        0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7); }
        70% { box-shadow: 0 0 0 7px rgba(22, 163, 74, 0); }
        100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
    }
    .rate-card-updated {
        animation: highlightCard 1.2s ease-out;
    }
    @keyframes highlightCard {
        0% { background-color: #dcfce7; }
        100% { background-color: #f8fafc; }
    }
    .valas-card-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 0.95rem 1.05rem;
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .valas-card-item:hover {
        background: #ffffff;
        border-color: #86efac;
        box-shadow: 0 6px 18px rgba(22, 163, 74, 0.08);
        transform: translateY(-2px);
    }
    .valas-preset-btn {
        transition: all 0.18s ease;
        background-color: #ffffff;
        border-color: #e2e8f0;
    }
    .valas-preset-btn:hover {
        background-color: #dcfce7 !important;
        border-color: #86efac !important;
        color: #15803d !important;
        transform: translateY(-1px);
    }
    .news-card-box {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border-radius: 14px;
        overflow: hidden;
    }
    .news-card-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -6px rgba(0, 0, 0, 0.1), 0 6px 12px -4px rgba(0, 0, 0, 0.05) !important;
    }
    .news-thumb-img {
        transition: transform 0.4s ease;
    }
    .news-card-box:hover .news-thumb-img {
        transform: scale(1.06);
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- Banner Header (Tema Hijau Elegan) -->
    <div class="metric-card mb-4" style="background: linear-gradient(135deg, #14532d, #15803d); color: white; border: 1px solid #166534;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-white fw-bold mb-2 shadow-sm" style="color: #15803d; font-size: 0.74rem;">
                    <i class="fa-solid fa-satellite-dish me-1 text-success"></i> REAL-TIME SATELLITE & FINANCIAL FEEDS
                </span>
                <h4 class="fw-bold mb-1 text-white">Layanan Cuaca Maritim, Kurs Mata Uang & Berita Global</h4>
                <p class="text-white opacity-90 small mb-0">Integrasi API eksternal realtime untuk mendukung keputusan logistik internasional, kalkulasi biaya valuta asing, dan navigasi pelayaran.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('tracking.map') }}" class="btn btn-white rounded-pill px-4 py-2 fw-bold shadow-sm" style="background-color: #ffffff; color: #15803d;">
                    <i class="fa-solid fa-map-location-dot me-1"></i> Buka Peta Pelacakan
                </a>
            </div>
        </div>
    </div>

    <!-- SEKSI 1: KURS MATA UANG REALTIME & KALKULATOR KONVERSI BIAYA KARGO DUA ARAH -->
    <div class="row g-4 mb-4 align-items-stretch">
        <!-- Live Exchange Rates Grid -->
        <div class="col-12 col-xl-6">
            <div class="metric-card h-100 d-flex flex-column justify-content-between p-4" style="border-radius: 16px;">
                <!-- Header Kartu Kurs -->
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="metric-icon" style="background-color: #dcfce7; color: #16a34a; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-money-bill-trend-up"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Kurs Valas Real-Time</h5>
                            <small class="text-secondary" style="font-size: 0.78rem;">Basis Referensi: <strong>USD ($)</strong></small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1.5" id="badgeLiveStatus" style="font-size: 0.72rem; font-weight: 700;">
                            <span class="live-pulse-dot"></span> Live FX
                        </span>
                        <span id="lblLastUpdate" class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-pill d-none d-sm-inline-flex align-items-center gap-1" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-circle-check text-success"></i>Terupdate: {{ now()->format('H:i:s') }} WIB
                        </span>
                    </div>
                </div>

                <!-- Grid 6 Kartu Kurs Valas yang Rapi dan Simetris -->
                <div class="row g-2.5 flex-grow-1">
                    <!-- USD / IDR -->
                    <div class="col-6">
                        <div class="valas-card-item h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark small">USD / IDR</span>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0.5" style="font-size: 0.65rem; font-weight: 600;">IDR</span>
                            </div>
                            <div class="my-2">
                                <h5 class="fw-bold text-dark mb-0" id="rateCard_IDR" style="letter-spacing: -0.3px;">Rp {{ number_format($currencyData['rates']['IDR'] ?? 15950.00, 2, ',', '.') }}</h5>
                            </div>
                            <div class="d-flex align-items-center text-muted" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-anchor text-success me-1.5" style="font-size: 0.68rem;"></i>
                                <span class="text-truncate">Koridor Logistik Domestik</span>
                            </div>
                        </div>
                    </div>
                    <!-- USD / EUR -->
                    <div class="col-6">
                        <div class="valas-card-item h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark small">USD / EUR</span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-0.5" style="font-size: 0.65rem; font-weight: 600;">EUR</span>
                            </div>
                            <div class="my-2">
                                <h5 class="fw-bold text-dark mb-0" id="rateCard_EUR" style="letter-spacing: -0.3px;">&euro; {{ number_format($currencyData['rates']['EUR'] ?? 0.945, 3) }}</h5>
                            </div>
                            <div class="d-flex align-items-center text-muted" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-ship text-primary me-1.5" style="font-size: 0.68rem;"></i>
                                <span class="text-truncate">Uni Eropa & Rotterdam</span>
                            </div>
                        </div>
                    </div>
                    <!-- USD / SGD -->
                    <div class="col-6">
                        <div class="valas-card-item h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark small">USD / SGD</span>
                                <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2 py-0.5" style="font-size: 0.65rem; font-weight: 600;">SGD</span>
                            </div>
                            <div class="my-2">
                                <h5 class="fw-bold text-dark mb-0" id="rateCard_SGD" style="letter-spacing: -0.3px;">S$ {{ number_format($currencyData['rates']['SGD'] ?? 1.342, 3) }}</h5>
                            </div>
                            <div class="d-flex align-items-center text-muted" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-compass text-info me-1.5" style="font-size: 0.68rem;"></i>
                                <span class="text-truncate">Hub Maritim Selat Malaka</span>
                            </div>
                        </div>
                    </div>
                    <!-- USD / CNY -->
                    <div class="col-6">
                        <div class="valas-card-item h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark small">USD / CNY</span>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2 py-0.5" style="font-size: 0.65rem; font-weight: 600;">CNY</span>
                            </div>
                            <div class="my-2">
                                <h5 class="fw-bold text-dark mb-0" id="rateCard_CNY" style="letter-spacing: -0.3px;">&yen; {{ number_format($currencyData['rates']['CNY'] ?? 7.235, 3) }}</h5>
                            </div>
                            <div class="d-flex align-items-center text-muted" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-boxes-packing text-warning me-1.5" style="font-size: 0.68rem;"></i>
                                <span class="text-truncate">Pusat Rantai Pasok Asia</span>
                            </div>
                        </div>
                    </div>
                    <!-- USD / JPY -->
                    <div class="col-6">
                        <div class="valas-card-item h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark small">USD / JPY</span>
                                <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2 py-0.5" style="font-size: 0.65rem; font-weight: 600;">JPY</span>
                            </div>
                            <div class="my-2">
                                <h5 class="fw-bold text-dark mb-0" id="rateCard_JPY" style="letter-spacing: -0.3px;">&yen; {{ number_format($currencyData['rates']['JPY'] ?? 154.3, 2) }}</h5>
                            </div>
                            <div class="d-flex align-items-center text-muted" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-microchip text-secondary me-1.5" style="font-size: 0.68rem;"></i>
                                <span class="text-truncate">Semikonduktor Pasifik</span>
                            </div>
                        </div>
                    </div>
                    <!-- USD / MYR -->
                    <div class="col-6">
                        <div class="valas-card-item h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark small">USD / MYR</span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.65rem; font-weight: 600;">MYR</span>
                            </div>
                            <div class="my-2">
                                <h5 class="fw-bold text-dark mb-0" id="rateCard_MYR" style="letter-spacing: -0.3px;">RM {{ number_format($currencyData['rates']['MYR'] ?? 4.45, 3) }}</h5>
                            </div>
                            <div class="d-flex align-items-center text-muted" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-truck-fast text-success me-1.5" style="font-size: 0.68rem;"></i>
                                <span class="text-truncate">Koridor Logistik ASEAN</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interactive Two-Way Currency Converter -->
        <div class="col-12 col-xl-6">
            <div class="metric-card h-100 d-flex flex-column justify-content-between p-4" style="border-radius: 16px;">
                <!-- Header Kartu Konversi -->
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="metric-icon" style="background-color: #ecfdf5; color: #059669; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-calculator"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Kalkulator Valas Dua Arah</h5>
                            <small class="text-secondary" style="font-size: 0.78rem;">Simulasi Kurs & Estimasi Biaya Kargo</small>
                        </div>
                    </div>
                    <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1.5" style="font-size: 0.72rem;">
                        <i class="fa-solid fa-arrows-rotate text-success"></i> Konversi Otomatis
                    </span>
                </div>

                <!-- Input Nominal & Pilihan Cepat -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary mb-1.5 d-flex align-items-center gap-1.5">
                        <i class="fa-solid fa-wallet text-success" style="font-size: 0.8rem;"></i> Jumlah Nominal yang Dikonversi
                    </label>
                    <div class="input-group mb-2 shadow-xs">
                        <span class="input-group-text bg-white border-end-0 text-success fw-bold ps-3"><i class="fa-solid fa-coins"></i></span>
                        <input type="number" id="convertAmount" class="form-control form-control-lg fw-bold border-start-0 ps-2" value="1500" min="0" step="any" oninput="runCurrencyConversion()" style="font-size: 1.15rem; background-color: #ffffff;" placeholder="Masukkan nilai...">
                    </div>
                    <!-- Pilihan Cepat sebagai Chips Rapi di Bawah Input -->
                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                        <span class="text-muted small me-1" style="font-size: 0.72rem;">Pilihan Cepat:</span>
                        <button type="button" class="btn btn-sm btn-light border py-0.5 px-2.5 rounded-pill text-secondary fw-semibold valas-preset-btn" style="font-size: 0.72rem;" onclick="setPresetAmount(100)">100</button>
                        <button type="button" class="btn btn-sm btn-light border py-0.5 px-2.5 rounded-pill text-secondary fw-semibold valas-preset-btn" style="font-size: 0.72rem;" onclick="setPresetAmount(500)">500</button>
                        <button type="button" class="btn btn-sm btn-light border py-0.5 px-2.5 rounded-pill text-secondary fw-semibold valas-preset-btn" style="font-size: 0.72rem;" onclick="setPresetAmount(1500)">1.500</button>
                        <button type="button" class="btn btn-sm btn-light border py-0.5 px-2.5 rounded-pill text-secondary fw-semibold valas-preset-btn" style="font-size: 0.72rem;" onclick="setPresetAmount(5000)">5.000</button>
                        <button type="button" class="btn btn-sm btn-light border py-0.5 px-2.5 rounded-pill text-secondary fw-semibold valas-preset-btn" style="font-size: 0.72rem;" onclick="setPresetAmount(1000000)">1 Jt</button>
                    </div>
                </div>

                <!-- Pilihan Mata Uang Dua Arah dengan Tombol Swap yang Simetris -->
                <div class="row g-2 align-items-center mb-3">
                    <div class="col">
                        <label class="form-label small fw-semibold text-secondary mb-1">Dari (From)</label>
                        <select id="fromCurrency" class="form-select fw-semibold py-2 rounded-3 shadow-xs" onchange="runCurrencyConversion()" style="font-size: 0.88rem; background-color: #ffffff;">
                            <option value="USD" selected>USD ($) - Dolar AS</option>
                            <option value="IDR">IDR (Rp) - Rupiah ID</option>
                            <option value="EUR">EUR (&euro;) - Euro Eropa</option>
                            <option value="SGD">SGD (S$) - Dolar Singapura</option>
                            <option value="CNY">CNY (&yen;) - Yuan China</option>
                            <option value="JPY">JPY (&yen;) - Yen Jepang</option>
                            <option value="GBP">GBP (&pound;) - Poundsterling</option>
                            <option value="AUD">AUD (A$) - Dolar Australia</option>
                            <option value="MYR">MYR (RM) - Ringgit Malaysia</option>
                        </select>
                    </div>
                    <div class="col-auto text-center px-1" style="margin-top: 1.45rem;">
                        <button type="button" class="btn btn-outline-success rounded-circle shadow-xs bg-white" onclick="swapCurrencies()" title="Tukar Posisi Mata Uang (Swap)" style="width: 38px; height: 38px; padding: 0; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s ease;">
                            <i class="fa-solid fa-arrow-right-arrow-left"></i>
                        </button>
                    </div>
                    <div class="col">
                        <label class="form-label small fw-semibold text-secondary mb-1">Ke (To)</label>
                        <select id="toCurrency" class="form-select fw-semibold py-2 rounded-3 shadow-xs" onchange="runCurrencyConversion()" style="font-size: 0.88rem; background-color: #ffffff;">
                            <option value="USD">USD ($) - Dolar AS</option>
                            <option value="IDR" selected>IDR (Rp) - Rupiah ID</option>
                            <option value="EUR">EUR (&euro;) - Euro Eropa</option>
                            <option value="SGD">SGD (S$) - Dolar Singapura</option>
                            <option value="CNY">CNY (&yen;) - Yuan China</option>
                            <option value="JPY">JPY (&yen;) - Yen Jepang</option>
                            <option value="GBP">GBP (&pound;) - Poundsterling</option>
                            <option value="AUD">AUD (A$) - Dolar Australia</option>
                            <option value="MYR">MYR (RM) - Ringgit Malaysia</option>
                        </select>
                    </div>
                </div>

                <!-- Kartu Hasil Konversi Utama (Desain Modern Elegan) -->
                <div class="p-3 rounded-3 border mt-auto position-relative overflow-hidden" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border-color: #bbf7d0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-semibold text-secondary d-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                            <i class="fa-solid fa-chart-pie text-success"></i> Hasil Estimasi Nilai Tukar:
                        </span>
                        <span class="badge bg-white text-success border border-success-subtle shadow-xs py-1 px-2.5 rounded-pill fw-semibold" style="font-size: 0.72rem;" id="badgeConversionFormula">
                            1 USD = 18.350,06 IDR
                        </span>
                    </div>

                    <div class="my-2">
                        <h3 class="fw-bold mb-0" id="mainConversionResult" style="letter-spacing: -0.5px; color: #14532d !important; font-size: 1.65rem;">
                            Rp 27.525.090,00
                        </h3>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center small pt-2 border-top gap-1" style="border-top-color: rgba(22, 163, 74, 0.2) !important; font-size: 0.75rem;">
                        <div class="text-secondary">
                            <span>Kurs Balik: </span>
                            <strong id="lblInverseRate" class="text-dark">1 IDR = 0,000054 USD</strong>
                        </div>
                        <div class="text-sm-end text-success fw-semibold">
                            <i class="fa-solid fa-bolt text-warning me-1"></i>Live Forex Realtime
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SEKSI 2: CUACA MARITIM & PELABUHAN UTAMA DUNIA REAL-TIME -->
    <div class="metric-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-cloud-sun-rain text-primary me-2"></i>Radar Cuaca Pelabuhan & Terminal Utama Dunia
                </h5>
                <p class="text-secondary small mb-0">Dipantau langsung dari stasiun meteorologi Open-Meteo API secara realtime untuk mitigasi resiko keterlambatan (*Weather Delay*).</p>
            </div>
            <span class="badge bg-light text-secondary border px-3 py-2 small">
                <i class="fa-solid fa-tower-broadcast text-info me-1"></i> Real-time Sensor Data
            </span>
        </div>

        <div class="row g-3">
            @foreach($portsWeather as $port)
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="p-3 rounded-3 border bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $port['name'] }}</h6>
                                <small class="text-secondary">{{ $port['city'] }}, {{ $port['country'] }}</small>
                            </div>
                            <div class="metric-icon" style="background-color: #f0fdf4; width: 40px; height: 40px;">
                                <i class="fa-solid {{ $port['icon'] }} fa-lg"></i>
                            </div>
                        </div>

                        <div class="d-flex align-items-baseline gap-2 my-2">
                            <h3 class="fw-bold text-dark mb-0">{{ $port['temperature'] }}&deg;C</h3>
                            <span class="small fw-semibold text-secondary">{{ $port['condition'] }}</span>
                        </div>
                    </div>

                    <div class="pt-2 border-top mt-2 d-flex justify-content-between align-items-center small">
                        <span class="text-muted"><i class="fa-solid fa-wind me-1 text-primary"></i>Angin: {{ $port['windspeed'] }} km/h</span>
                        @if($port['is_extreme'])
                            <span class="badge bg-danger">Waspada Badai</span>
                        @else
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Aman Berlayar</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- SEKSI 3: BERITA LOGISTIK & PERDAGANGAN INTERNASIONAL (GLOBAL NEWS) -->
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-newspaper text-danger me-2"></i>Berita Logistik & Perdagangan Maritim Global
                </h5>
                <p class="text-secondary small mb-0">Informasi aktual seputar pergerakan armada kargo, regulasi kepabeanan, dan kondisi jalur pelayaran dunia.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-secondary border px-3 py-2 small">
                    <i class="fa-solid fa-rss text-danger me-1"></i> Live News API Feed
                </span>
            </div>
        </div>

        <div class="row g-4">
            @foreach($newsList as $news)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 h-100 d-flex flex-column justify-content-between bg-white shadow-sm news-card-box" style="border: 1px solid #e2e8f0;">
                    <div>
                        <!-- Thumbnail Foto Berita Logistik -->
                        <div class="position-relative overflow-hidden" style="height: 185px; background-color: #f1f5f9;">
                            <img src="{{ $news['image'] ?? 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=700&q=80' }}" 
                                 alt="{{ $news['title'] }}" 
                                 class="w-100 h-100 object-fit-cover news-thumb-img"
                                 loading="lazy"
                                 onerror="this.src='https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=700&q=80'">
                            
                            <!-- Badge Kategori Overlaid di Atas Foto -->
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge shadow-sm" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(4px); color: #ffffff; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.4px;">
                                    <i class="fa-solid fa-tag text-success me-1"></i>{{ $news['badge'] }}
                                </span>
                            </div>

                            <!-- Waktu Rilis Overlaid di Bawah Foto -->
                            <div class="position-absolute bottom-0 end-0 m-2">
                                <span class="badge shadow-sm bg-dark bg-opacity-75 text-white" style="font-size: 0.7rem; font-weight: 500;">
                                    <i class="fa-regular fa-clock me-1"></i>{{ $news['time'] }}
                                </span>
                            </div>
                        </div>

                        <!-- Konten Judul & Ringkasan Berita -->
                        <div class="p-3">
                            <h6 class="fw-bold text-dark mb-2" style="line-height: 1.45; font-size: 0.95rem;">
                                @if(!empty($news['url']) && $news['url'] !== '#')
                                    <a href="{{ $news['url'] }}" target="_blank" rel="noopener noreferrer" class="text-dark text-decoration-none hover-primary">
                                        {{ $news['title'] }} <i class="fa-solid fa-arrow-up-right-from-square small text-muted ms-1" style="font-size: 0.7rem;"></i>
                                    </a>
                                @else
                                    {{ $news['title'] }}
                                @endif
                            </h6>
                            <p class="small text-secondary mb-0" style="line-height: 1.5; font-size: 0.82rem;">
                                {{ $news['summary'] }}
                            </p>
                        </div>
                    </div>

                    <!-- Footer Kartu: Sumber & Lokasi -->
                    <div class="p-3 pt-2 border-top d-flex justify-content-between align-items-center small text-muted" style="background-color: #fafbfc;">
                        <span><i class="fa-solid fa-location-pin me-1 text-danger"></i>{{ $news['country'] }}</span>
                        <span class="fw-bold text-dark"><i class="fa-regular fa-newspaper me-1 text-success"></i>{{ $news['source'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Database Kurs Live Terkini (Acuan Basis USD)
    let liveRates = {
        'USD': 1.0,
        'IDR': {{ (float)($currencyData['rates']['IDR'] ?? 15950.0) }},
        'EUR': {{ (float)($currencyData['rates']['EUR'] ?? 0.945) }},
        'SGD': {{ (float)($currencyData['rates']['SGD'] ?? 1.342) }},
        'CNY': {{ (float)($currencyData['rates']['CNY'] ?? 7.235) }},
        'JPY': {{ (float)($currencyData['rates']['JPY'] ?? 154.3) }},
        'GBP': {{ (float)($currencyData['rates']['GBP'] ?? 0.789) }},
        'AUD': {{ (float)($currencyData['rates']['AUD'] ?? 1.54) }},
        'MYR': {{ (float)($currencyData['rates']['MYR'] ?? 4.45) }},
        'SAR': {{ (float)($currencyData['rates']['SAR'] ?? 3.75) }},
        'AED': {{ (float)($currencyData['rates']['AED'] ?? 3.67) }},
        'CAD': {{ (float)($currencyData['rates']['CAD'] ?? 1.39) }}
    };

    const currencySymbols = {
        'USD': '$',
        'IDR': 'Rp',
        'EUR': '€',
        'SGD': 'S$',
        'CNY': '¥',
        'JPY': '¥',
        'GBP': '£',
        'AUD': 'A$',
        'MYR': 'RM',
        'SAR': '﷼',
        'AED': 'AED',
        'CAD': 'C$'
    };

    // Fungsi Utama: Hitung Konversi Dua Arah (Any Currency to Any Currency)
    function runCurrencyConversion() {
        const amountInput = document.getElementById('convertAmount');
        const fromCurr = document.getElementById('fromCurrency').value;
        const toCurr = document.getElementById('toCurrency').value;
        
        let amount = parseFloat(amountInput.value);
        if (isNaN(amount) || amount < 0) {
            amount = 0;
        }

        const rateFromInUSD = liveRates[fromCurr] || 1.0;
        const rateToInUSD = liveRates[toCurr] || 1.0;

        // 1 [fromCurr] = berapa [toCurr]
        const unitRate = rateToInUSD / rateFromInUSD;
        const totalConverted = amount * unitRate;

        // Format angka hasil sesuai karakteristik mata uang
        const symbol = currencySymbols[toCurr] || toCurr;
        let formattedResult = '';

        if (toCurr === 'IDR') {
            formattedResult = 'Rp ' + totalConverted.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        } else if (toCurr === 'JPY') {
            formattedResult = '¥ ' + Math.round(totalConverted).toLocaleString('ja-JP');
        } else {
            formattedResult = symbol + ' ' + totalConverted.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: (unitRate < 0.01 ? 6 : 2)
            });
        }

        // Tampilkan hasil utama
        document.getElementById('mainConversionResult').innerText = formattedResult;

        // Tampilkan rumus konversi
        let formulaStr = `1 ${fromCurr} = `;
        if (toCurr === 'IDR') {
            formulaStr += `${unitRate.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} IDR`;
        } else {
            formulaStr += `${unitRate.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: (unitRate < 0.01 ? 6 : 4) })} ${toCurr}`;
        }
        document.getElementById('badgeConversionFormula').innerText = formulaStr;

        // Tampilkan kurs balik (Inverse Rate)
        const inverseRate = 1 / unitRate;
        let inverseStr = `1 ${toCurr} = `;
        if (fromCurr === 'IDR') {
            inverseStr += `${Math.round(inverseRate).toLocaleString('id-ID')} IDR`;
        } else {
            inverseStr += `${inverseRate.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: (inverseRate < 0.01 ? 6 : 4) })} ${fromCurr}`;
        }
        document.getElementById('lblInverseRate').innerText = inverseStr;
    }

    // Tukar Posisi (Swap From and To)
    function swapCurrencies() {
        const fromSelect = document.getElementById('fromCurrency');
        const toSelect = document.getElementById('toCurrency');

        const temp = fromSelect.value;
        fromSelect.value = toSelect.value;
        toSelect.value = temp;

        runCurrencyConversion();
    }

    // Set Preset Nominal Cepat
    function setPresetAmount(val) {
        document.getElementById('convertAmount').value = val;
        runCurrencyConversion();
    }

    // Fungsi Sinkronisasi Otomatis Kurs Live Realtime (100% Otomatis Tanpa Tombol Manual)
    async function autoSyncExchangeRates(isManual = false) {
        const statusBadge = document.getElementById('badgeLiveStatus');

        try {
            // Prioritas 1: Ambil langsung dari live API provider di browser (real-time tanpa cache server)
            let data = null;
            try {
                const res = await fetch('https://api.exchangerate-api.com/v4/latest/USD', { cache: 'no-cache' });
                if (res.ok) {
                    data = await res.json();
                }
            } catch (err) {
                console.warn('Direct ExchangeRate-API failed, trying open.er-api...', err);
            }

            // Prioritas 2: Fallback direct open.er-api
            if (!data || !data.rates) {
                try {
                    const res2 = await fetch('https://open.er-api.com/v6/latest/USD', { cache: 'no-cache' });
                    if (res2.ok) {
                        data = await res2.json();
                    }
                } catch (err2) {
                    console.warn('Open.er-api failed, trying backend endpoint...', err2);
                }
            }

            // Prioritas 3: Fallback ke endpoint internal backend jika browser offline
            if (!data || !data.rates) {
                const internalRes = await fetch('{{ route("global.hub.rates_api") }}?base=USD&refresh=1');
                if (internalRes.ok) {
                    data = await internalRes.json();
                }
            }

            if (data && data.rates) {
                // Update tabel live rates di memori
                for (const [curr, rate] of Object.entries(data.rates)) {
                    liveRates[curr] = parseFloat(rate);
                }

                // Update kartu-kartu mata uang di UI dengan nilai live riil murni
                const cards = [
                    { id: 'rateCard_IDR', text: 'Rp ' + Number(liveRates['IDR']).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) },
                    { id: 'rateCard_EUR', text: '€ ' + Number(liveRates['EUR']).toFixed(3) },
                    { id: 'rateCard_SGD', text: 'S$ ' + Number(liveRates['SGD']).toFixed(3) },
                    { id: 'rateCard_CNY', text: '¥ ' + Number(liveRates['CNY']).toFixed(3) },
                    { id: 'rateCard_JPY', text: '¥ ' + Number(liveRates['JPY']).toFixed(2) },
                    { id: 'rateCard_MYR', text: 'RM ' + Number(liveRates['MYR']).toFixed(3) }
                ];

                cards.forEach(c => {
                    const el = document.getElementById(c.id);
                    if (el) {
                        el.innerText = c.text;
                    }
                });

                const now = new Date();
                const timeStr = now.toLocaleTimeString('id-ID') + ' WIB';
                const lblUpdate = document.getElementById('lblLastUpdate');
                if (lblUpdate) {
                    lblUpdate.innerHTML = `<i class="fa-solid fa-circle-check me-1"></i>Terupdate: ${timeStr}`;
                }

                if (statusBadge) {
                    statusBadge.className = 'badge bg-success-subtle text-success border border-success-subtle px-2 py-1 text-nowrap';
                    statusBadge.innerHTML = '<span class="live-pulse-dot me-1"></span> Live FX';
                }

                // Hitung ulang konverter dua arah secara otomatis
                runCurrencyConversion();
            }
        } catch (e) {
            console.error('Auto sync rates error:', e);
            if (statusBadge) {
                statusBadge.className = 'badge bg-light text-secondary border px-2 py-1';
                statusBadge.innerHTML = '<i class="fa-solid fa-circle-check text-success me-1"></i> Mode Offline';
            }
        }
    }

    // Alias untuk tombol manual jika ingin sinkronisasi seketika
    window.refreshLiveRates = function() {
        autoSyncExchangeRates(true);
    };

    // Jalankan otomatis kalkulasi & sinkronisasi live saat halaman dibuka
    document.addEventListener('DOMContentLoaded', function() {
        runCurrencyConversion();

        // 1. Langsung sinkronisasi otomatis seketika saat halaman selesai dimuat (tanpa perlu klik manual)
        autoSyncExchangeRates(false);

        // 2. Terus update otomatis di latar belakang setiap 30 detik
        setInterval(function() {
            autoSyncExchangeRates(false);
        }, 30000);
    });
</script>
@endpush
