@php
    $temp = 20.4;
    $humidity = 43;
    $shockG = 0.08;
    $tilt = 0.5;
    $battery = 97;
    $deviceId = 'IOT-CTX-' . strtoupper(substr(md5($shipment->shipment_number ?? 'SHP-2024'), 0, 6));
    $sealNumber = $shipment->security_seal_number ?? 'SEAL-' . strtoupper(substr(crc32($shipment->shipment_number ?? 'SEAL'), 0, 8));
@endphp

<div class="metric-card mb-4" id="iotTelemetryCard" style="border-radius: 16px; border: 1px solid #e2e8f0; background: #ffffff;">
    <!-- Header Telemetri IoT -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pb-3 mb-3 border-bottom">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <span class="badge text-white fw-bold py-1 px-2" style="background: linear-gradient(135deg, #14532d, #16a34a); font-size: 0.72rem; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-satellite-dish me-1"></i> SMART IOT SENSOR
                </span>
                <span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2" style="font-size: 0.7rem; font-weight: 700;">
                    <span class="live-pulse-dot me-1"></span> LIVE SATELLITE TELEMETRY
                </span>
                <span class="badge bg-light text-secondary border py-1 px-2 small">
                    <i class="fa-solid fa-battery-three-quarters text-success me-1"></i>Baterai: {{ $battery }}%
                </span>
            </div>
            <h5 class="fw-bold text-dark mb-0">
                Pemantauan Lingkungan & Sensor Guncangan Kontainer
            </h5>
            <small class="text-secondary">
                Protokol kargo elektronik presisi &bull; Device ID: <code class="text-dark fw-bold bg-light px-1 rounded">{{ $deviceId }}</code> &bull; Sinyal: <strong class="text-success"><i class="fa-solid fa-signal me-1"></i>Iridium SatLink (4G LTE)</strong>
            </small>
        </div>
        <div>
            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold text-secondary shadow-xs" id="btnRefreshIoT" onclick="refreshIoTTelemetry()" title="Ping sensor kontainer terkini">
                <i class="fa-solid fa-rotate text-success me-1" id="iconRefreshIoT"></i> Ping Sensor
            </button>
        </div>
    </div>

    <!-- 4 Indikator Sensor Lingkungan & Fisik Utama (2 Kolom di Tablet, 4 Kolom di Layar Lebar) -->
    <div class="row g-3">
        <!-- Sensor 1: Suhu Internal Kontainer -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between" style="background-color: #fafbfc;">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
                        <span class="fw-semibold text-secondary small text-nowrap">
                            <i class="fa-solid fa-temperature-three-quarters text-danger me-1"></i> Suhu Kontainer
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle text-nowrap" style="font-size: 0.65rem;" id="iotTempBadge">OPTIMAL</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-1 my-1">
                        <h3 class="fw-bold text-dark mb-0" id="iotTempValue">{{ $temp }}</h3>
                        <span class="text-muted fw-bold">&deg;C</span>
                    </div>
                    <small class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Batas: 18.0&deg;C &ndash; 22.0&deg;C (ESD Safe)</small>
                </div>
                <!-- Mini SVG Sparkline Visualizer Suhu -->
                <div class="pt-2 mt-2 border-top">
                    <svg viewBox="0 0 120 28" class="w-100" style="height: 28px; overflow: visible;">
                        <polyline fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                            points="0,18 20,16 40,20 60,15 80,14 100,16 120,13" />
                        <circle cx="120" cy="13" r="3.5" fill="#16a34a" />
                    </svg>
                    <div class="d-flex justify-content-between text-muted" style="font-size: 0.65rem;">
                        <span>-12 Jam</span>
                        <span class="text-success fw-semibold">Stabil</span>
                        <span>Sekarang</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sensor 2: Kelembaban Relatif (Relative Humidity) -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between" style="background-color: #fafbfc;">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
                        <span class="fw-semibold text-secondary small text-nowrap">
                            <i class="fa-solid fa-droplet text-primary me-1"></i> Kelembaban (RH)
                        </span>
                        <span class="badge bg-info-subtle text-info border border-info-subtle text-nowrap" style="font-size: 0.65rem;" id="iotHumidityBadge">SAFE</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-1 my-1">
                        <h3 class="fw-bold text-dark mb-0" id="iotHumidityValue">{{ $humidity }}</h3>
                        <span class="text-muted fw-bold">% RH</span>
                    </div>
                    <small class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Ambang: &lt; 50% Anti-Oksidasi</small>
                </div>
                <!-- Progress Bar Visualizer Kelembaban -->
                <div class="pt-2 mt-2 border-top">
                    <div class="progress" style="height: 8px; border-radius: 4px; background-color: #e2e8f0;">
                        <div class="progress-bar bg-info" id="iotHumidityBar" role="progressbar" style="width: {{ $humidity }}%;" aria-valuenow="{{ $humidity }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted mt-1" style="font-size: 0.65rem;">
                        <span>0%</span>
                        <span class="fw-semibold text-info" id="iotHumidityPct">{{ $humidity }}% Safe</span>
                        <span>100%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sensor 3: G-Force Shock & Vibration Sensor -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between" style="background-color: #fafbfc;">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
                        <span class="fw-semibold text-secondary small text-nowrap">
                            <i class="fa-solid fa-bolt-lightning text-warning me-1"></i> Guncangan
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle text-nowrap" style="font-size: 0.65rem;" id="iotShockBadge">NORMAL</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-1 my-1">
                        <h3 class="fw-bold text-dark mb-0" id="iotShockValue">{{ $shockG }}</h3>
                        <span class="text-muted fw-bold">G</span>
                    </div>
                    <small class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Batas Fragile: &lt; 0.50 G</small>
                </div>
                <!-- Progress Bar Visualizer Guncangan -->
                <div class="pt-2 mt-2 border-top">
                    <div class="progress" style="height: 8px; border-radius: 4px; background-color: #e2e8f0;">
                        <div class="progress-bar bg-success" id="iotShockBar" role="progressbar" style="width: {{ ($shockG / 0.50) * 100 }}%;" aria-valuenow="{{ $shockG }}" aria-valuemin="0" aria-valuemax="0.5"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted mt-1" style="font-size: 0.65rem;">
                        <span>0.0 G</span>
                        <span class="fw-semibold text-success">Tanpa Benturan</span>
                        <span>0.5 G</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sensor 4: Segel Digital & Kemiringan Kontainer -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between" style="background-color: #fafbfc;">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
                        <span class="fw-semibold text-secondary small text-nowrap">
                            <i class="fa-solid fa-lock text-success me-1"></i> Segel & Posisi
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle text-nowrap" style="font-size: 0.65rem;">AMAN</span>
                    </div>
                    <div class="my-1">
                        <code class="fw-bold text-dark bg-white border px-2 py-0.5 rounded d-inline-block text-nowrap font-monospace" style="font-size: 0.8rem; letter-spacing: 0.5px;">{{ $sealNumber }}</code>
                    </div>
                    <small class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Kemiringan: <strong class="text-dark" id="iotTiltValue">{{ $tilt }}&deg; Upright</strong></small>
                </div>
                <!-- Status Segel Anti-Tamper -->
                <div class="pt-2 mt-2 border-top d-flex align-items-center justify-content-between">
                    <span class="small text-muted" style="font-size: 0.72rem;"><i class="fa-solid fa-shield-check text-success me-1"></i>Anti-Tamper:</span>
                    <span class="badge bg-success text-white py-0.5 px-2 text-nowrap" style="font-size: 0.68rem;"><i class="fa-solid fa-check me-1"></i>UTUH</span>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Linimasa Audit Log IoT 12 Jam Terakhir (Collapsible) -->
    <div class="mt-3 pt-3 border-top">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-secondary fw-semibold">
                <i class="fa-solid fa-clock-rotate-left me-1 text-muted"></i> Log Telemetri Otomatis Kontainer (12 Jam Terakhir)
            </small>
            <button class="btn btn-sm btn-link text-decoration-none text-success p-0 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#iotLogCollapse" aria-expanded="false" aria-controls="iotLogCollapse" style="font-size: 0.75rem;">
                Lihat Linimasa Sensor &darr;
            </button>
        </div>

        <div class="collapse mt-2" id="iotLogCollapse">
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0 small text-center align-middle" style="font-size: 0.75rem;">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu (UTC)</th>
                            <th>Suhu (&deg;C)</th>
                            <th>Kelembaban (%RH)</th>
                            <th>Guncangan (G)</th>
                            <th>Kemiringan</th>
                            <th>Status Lingkungan</th>
                        </tr>
                    </thead>
                    <tbody id="iotTableBody">
                        <tr>
                            <td>1 jam lalu</td>
                            <td class="fw-bold text-success">20.4&deg;C</td>
                            <td>43%</td>
                            <td>0.08 G</td>
                            <td>0.5&deg; Upright</td>
                            <td><span class="badge bg-success-subtle text-success">Optimal &bull; Pasifik Transit</span></td>
                        </tr>
                        <tr>
                            <td>3 jam lalu</td>
                            <td class="fw-bold text-success">20.2&deg;C</td>
                            <td>42%</td>
                            <td>0.07 G</td>
                            <td>0.4&deg; Upright</td>
                            <td><span class="badge bg-success-subtle text-success">Optimal &bull; Navigasi Normal</span></td>
                        </tr>
                        <tr>
                            <td>6 jam lalu</td>
                            <td class="fw-bold text-success">20.6&deg;C</td>
                            <td>44%</td>
                            <td>0.12 G</td>
                            <td>0.6&deg; Upright</td>
                            <td><span class="badge bg-success-subtle text-success">Optimal &bull; Slight Wave Swell</span></td>
                        </tr>
                        <tr>
                            <td>9 jam lalu</td>
                            <td class="fw-bold text-success">20.1&deg;C</td>
                            <td>41%</td>
                            <td>0.06 G</td>
                            <td>0.3&deg; Upright</td>
                            <td><span class="badge bg-success-subtle text-success">Optimal &bull; Departure Terminal</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi Interaktif: Simulasi Ping Sensor Realtime
    function refreshIoTTelemetry() {
        const btn = document.getElementById('btnRefreshIoT');
        const icon = document.getElementById('iconRefreshIoT');
        if (icon) icon.classList.add('fa-spin');

        setTimeout(() => {
            const randomTemp = (20.0 + (Math.random() * 0.8)).toFixed(1);
            const randomHumidity = Math.floor(42 + (Math.random() * 4));
            const randomShock = (0.05 + (Math.random() * 0.06)).toFixed(2);
            const randomTilt = (0.3 + (Math.random() * 0.4)).toFixed(1);

            document.getElementById('iotTempValue').textContent = randomTemp;
            document.getElementById('iotHumidityValue').textContent = randomHumidity;
            document.getElementById('iotHumidityPct').textContent = randomHumidity + '% Safe';
            document.getElementById('iotHumidityBar').style.width = randomHumidity + '%';
            document.getElementById('iotShockValue').textContent = randomShock;
            document.getElementById('iotShockBar').style.width = ((randomShock / 0.50) * 100) + '%';
            document.getElementById('iotTiltValue').textContent = randomTilt + '° Upright';

            if (icon) icon.classList.remove('fa-spin');
        }, 600);
    }
</script>
