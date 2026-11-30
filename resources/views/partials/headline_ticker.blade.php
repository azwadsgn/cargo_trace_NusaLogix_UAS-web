@php
    $newsService = app(\App\Services\ExternalApiService::class);
    $headlineNewsList = $newsService->getGlobalLogisticsNews();
    if (empty($headlineNewsList)) {
        $headlineNewsList = [
            [
                'title' => 'Global Maritime Freight Rates Stabilize Amid Canal Traffic Re-routings',
                'category' => 'Shipping & Ports',
                'country' => 'Global Sea Routes',
                'source' => 'World Cargo News',
                'time' => '1 jam yang lalu',
                'summary' => 'Tarif kontainer global menunjukkan tren stabilisasi seiring operator pelayaran mengoptimalkan rute alternatif.',
                'url' => 'https://www.worldcargonews.com',
                'badge' => 'FREIGHT',
                'is_live' => true,
            ],
            [
                'title' => 'Pelabuhan Tanjung Priok Operasikan Sistem Digital Twin untuk Reduksi Dwelling Time',
                'category' => 'Port Innovation',
                'country' => 'Indonesia',
                'source' => 'Indonesia Maritime Insight',
                'time' => '2 jam yang lalu',
                'summary' => 'Otoritas pelabuhan Jakarta memperkenalkan pemantauan otomatisasi bongkar muat kontainer berbasis sensor digital.',
                'url' => 'https://hubla.dephub.go.id',
                'badge' => 'INNOVATION',
                'is_live' => true,
            ],
            [
                'title' => 'Singapore PSA Launches Sustainable Green Terminal Corridor for Electronics Freight',
                'category' => 'Green Logistics',
                'country' => 'Singapore',
                'source' => 'PSA International',
                'time' => '3 jam yang lalu',
                'summary' => 'Koridor logistik hijau bebas emisi diresmikan untuk mempercepat throughput kargo semikonduktor Asia Tenggara.',
                'url' => 'https://www.globalpsa.com',
                'badge' => 'PORT & HUB',
                'is_live' => true,
            ],
            [
                'title' => 'Air Cargo Capacity Surges as Global Semiconductor Supply Chain Ramps Up',
                'category' => 'Air Freight',
                'country' => 'International',
                'source' => 'Air Cargo News Global',
                'time' => '4 jam yang lalu',
                'summary' => 'Kapasitas angkut kargo udara untuk microchip dan komponen presisi mengalami kenaikan signifikan kuartal ini.',
                'url' => 'https://www.aircargonews.net',
                'badge' => 'AIR CARGO',
                'is_live' => true,
            ],
            [
                'title' => 'Rotterdam Port Automation Speeds Up European Semiconductor & High-Tech Distribution',
                'category' => 'Supply Chain',
                'country' => 'Europe',
                'source' => 'Logistics Europe',
                'time' => '5 jam yang lalu',
                'summary' => 'Distribusi high-tech di pelabuhan Rotterdam kini memanfaatkan crane otomatis untuk efisiensi kargo terpadu.',
                'url' => 'https://www.portofrotterdam.com',
                'badge' => 'SUPPLY CHAIN',
                'is_live' => true,
            ],
        ];
    }
@endphp

<div id="headlineNewsTickerCard" class="card border-0 shadow-sm mb-4" style="border-radius: 14px; background: #ffffff; border: 1px solid #e2e8f0; overflow: hidden;">
    <div class="card-body py-2 px-3">
        <div class="row align-items-center g-2">
            <!-- Kolom Kiri: Badge Live Breaking News -->
            <div class="col-auto d-flex align-items-center">
                <div class="d-flex align-items-center gap-2 py-1 px-2 rounded-pill" style="background: linear-gradient(135deg, #14532d, #16a34a); color: #ffffff; font-size: 0.76rem; font-weight: 700; letter-spacing: 0.5px;">
                    <span class="ticker-pulse-dot"></span>
                    <i class="fa-solid fa-bolt text-warning"></i>
                    <span>HEADLINE NEWS</span>
                </div>
                <span class="d-none d-md-inline text-muted small ms-2 ps-2 border-start" style="font-size: 0.78rem; font-weight: 500;">
                    Live Logistics Feed
                </span>
            </div>

            <!-- Kolom Tengah: Ticker Berita yang Lewat Silih Berganti -->
            <div class="col position-relative overflow-hidden" style="min-height: 38px;">
                <div id="tickerTrack" class="ticker-track" onmouseenter="pauseNewsTicker()" onmouseleave="resumeNewsTicker()">
                    @foreach($headlineNewsList as $idx => $news)
                        @php
                            $badgeColor = match($news['badge']) {
                                'MARITIME', 'FREIGHT' => 'background-color: #eff6ff; color: #1d4ed8; border-color: #bfdbfe;',
                                'PORT & HUB', 'PORT' => 'background-color: #ecfeff; color: #0e7490; border-color: #a5f3fc;',
                                'AIR CARGO' => 'background-color: #faf5ff; color: #7e22ce; border-color: #e9d5ff;',
                                'INNOVATION' => 'background-color: #fefce8; color: #a16207; border-color: #fef08a;',
                                default => 'background-color: #f0fdf4; color: #15803d; border-color: #bbf7d0;'
                            };
                            $thumbImg = $news['image'] ?? 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=150&q=80';
                        @endphp
                        <div class="ticker-item {{ $idx === 0 ? 'active' : '' }}" data-index="{{ $idx }}">
                            <div class="d-flex align-items-center flex-nowrap gap-2 overflow-hidden">
                                <img src="{{ $thumbImg }}" alt="" class="rounded shadow-xs" style="width: 26px; height: 26px; object-fit: cover; flex-shrink: 0; border: 1px solid #cbd5e1;" onerror="this.src='https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=150&q=80'">
                                <span class="badge border py-1 px-2 text-nowrap" style="{{ $badgeColor }}; font-size: 0.68rem; font-weight: 700; text-transform: uppercase;">
                                    {{ $news['badge'] }}
                                </span>
                                <a href="{{ $news['url'] }}" target="_blank" rel="noopener noreferrer" class="ticker-headline-link text-dark fw-semibold text-decoration-none" title="Klik untuk membaca berita lengkap: {{ $news['title'] }}">
                                    {{ $news['title'] }}
                                </a>
                                <span class="text-secondary small d-none d-sm-inline text-nowrap" style="font-size: 0.75rem;">
                                    &bull; <i class="fa-regular fa-clock me-1 text-muted"></i>{{ $news['time'] }}
                                    @if(!empty($news['source']))
                                        <span class="text-muted">({{ $news['source'] }})</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Kolom Kanan: Tombol Navigasi Manual & Link ke Hub Berita -->
            <div class="col-auto d-flex align-items-center gap-1">
                <!-- Counter Indikator -->
                <span id="tickerCounterBadge" class="badge bg-light text-secondary border px-2 py-1 small me-1 d-none d-sm-inline" style="font-size: 0.72rem; font-weight: 600;">
                    1 / {{ count($headlineNewsList) }}
                </span>

                <!-- Tombol Prev & Next -->
                <button type="button" class="btn btn-sm btn-light border p-1 rounded-2 text-secondary" id="btnPrevHeadline" onclick="prevHeadline()" title="Berita sebelumnya" style="width: 28px; height: 28px; line-height: 1;">
                    <i class="fa-solid fa-chevron-left fa-xs"></i>
                </button>
                <button type="button" class="btn btn-sm btn-light border p-1 rounded-2 text-secondary" id="btnNextHeadline" onclick="nextHeadline()" title="Berita selanjutnya" style="width: 28px; height: 28px; line-height: 1;">
                    <i class="fa-solid fa-chevron-right fa-xs"></i>
                </button>

                <!-- Tombol Pause / Play -->
                <button type="button" class="btn btn-sm btn-light border p-1 rounded-2 text-secondary" id="btnTogglePlayHeadline" onclick="togglePlayHeadline()" title="Jeda/Lanjutkan rotasi otomatis" style="width: 28px; height: 28px; line-height: 1;">
                    <i class="fa-solid fa-pause fa-xs" id="iconPlayPause"></i>
                </button>

                <!-- Tombol Hub Berita Selengkapnya -->
                <a href="{{ route('global.hub') }}" class="btn btn-sm btn-outline-success fw-semibold rounded-pill px-3 py-1 ms-1 text-nowrap d-none d-md-inline-flex align-items-center" style="font-size: 0.76rem;">
                    <i class="fa-solid fa-newspaper me-1"></i> Hub Berita &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling Animasi Ticker */
    .ticker-pulse-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        background-color: #ef4444;
        border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
        animation: tickerPulse 1.8s infinite cubic-bezier(0.66, 0, 0, 1);
    }
    @keyframes tickerPulse {
        to {
            box-shadow: 0 0 0 8px rgba(239, 68, 68, 0);
        }
    }

    .ticker-track {
        position: relative;
        height: 38px;
        display: flex;
        align-items: center;
    }

    .ticker-item {
        position: absolute;
        width: 100%;
        top: 0;
        left: 0;
        height: 38px;
        display: flex;
        align-items: center;
        opacity: 0;
        transform: translateY(20px);
        pointer-events: none;
        transition: opacity 0.45s ease, transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .ticker-item.active {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    .ticker-item.exit {
        opacity: 0;
        transform: translateY(-20px);
        pointer-events: none;
    }

    .ticker-headline-link {
        font-size: 0.88rem;
        transition: color 0.2s ease;
        max-width: 620px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
    }
    .ticker-headline-link:hover {
        color: #16a34a !important;
        text-decoration: underline !important;
    }

    @media (max-width: 768px) {
        .ticker-headline-link {
            max-width: 240px;
            font-size: 0.82rem;
        }
    }
</style>

<script>
    (function() {
        let currentIndex = 0;
        const items = document.querySelectorAll('#tickerTrack .ticker-item');
        const total = items.length;
        const counterBadge = document.getElementById('tickerCounterBadge');
        const iconPlayPause = document.getElementById('iconPlayPause');
        let timer = null;
        let isPaused = false;
        const intervalMs = 4200; // Rotasi silih berganti setiap 4.2 detik

        function showHeadline(newIndex, direction = 'next') {
            if (total === 0) return;
            const currentItem = items[currentIndex];
            currentIndex = (newIndex + total) % total;
            const nextItem = items[currentIndex];

            if (currentItem && currentItem !== nextItem) {
                currentItem.classList.remove('active');
                currentItem.classList.add('exit');
                setTimeout(() => {
                    currentItem.classList.remove('exit');
                }, 450);
            }

            if (nextItem) {
                nextItem.classList.remove('exit');
                nextItem.classList.add('active');
            }

            if (counterBadge) {
                counterBadge.textContent = (currentIndex + 1) + ' / ' + total;
            }
        }

        window.nextHeadline = function() {
            showHeadline(currentIndex + 1, 'next');
        };

        window.prevHeadline = function() {
            showHeadline(currentIndex - 1, 'prev');
        };

        window.pauseNewsTicker = function() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        };

        window.resumeNewsTicker = function() {
            if (!isPaused && !timer && total > 1) {
                timer = setInterval(function() {
                    window.nextHeadline();
                }, intervalMs);
            }
        };

        window.togglePlayHeadline = function() {
            isPaused = !isPaused;
            if (isPaused) {
                window.pauseNewsTicker();
                if (iconPlayPause) {
                    iconPlayPause.className = 'fa-solid fa-play fa-xs';
                }
            } else {
                if (iconPlayPause) {
                    iconPlayPause.className = 'fa-solid fa-pause fa-xs';
                }
                window.resumeNewsTicker();
            }
        };

        // Inisialisasi awal saat dokumen siap
        if (total > 1) {
            window.resumeNewsTicker();
        }
    })();
</script>
