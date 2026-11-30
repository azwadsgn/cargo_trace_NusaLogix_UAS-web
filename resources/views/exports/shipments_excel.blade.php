<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportTitle }}</title>
    <style>
        body, table {
            font-family: 'Segoe UI', Calibri, Arial, sans-serif;
            font-size: 11pt;
            color: #1e293b;
            border-collapse: collapse;
        }
        .header-title {
            font-size: 16pt;
            font-weight: bold;
            color: #15803d;
            padding: 12px 0;
        }
        .header-sub {
            font-size: 10pt;
            color: #64748b;
        }
        .meta-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 8px;
            font-size: 9.5pt;
        }
        th {
            background-color: #16a34a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 10px 8px;
            border: 1px solid #15803d;
            font-size: 10pt;
            vertical-align: middle;
        }
        td {
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
            font-size: 9.5pt;
            vertical-align: middle;
        }
        .row-alt {
            background-color: #f8fafc;
        }
        .badge-delivered {
            background-color: #dcfce7;
            color: #16a34a;
            font-weight: bold;
            text-align: center;
        }
        .badge-intransit {
            background-color: #e0f2fe;
            color: #0284c7;
            font-weight: bold;
            text-align: center;
        }
        .badge-pickedup {
            background-color: #fef3c7;
            color: #d97706;
            font-weight: bold;
            text-align: center;
        }
        .badge-delayed {
            background-color: #fee2e2;
            color: #dc2626;
            font-weight: bold;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
    </style>
</head>
<body>
    <table border="1">
        <!-- Header Dokumen Laporan -->
        <tr>
            <td colspan="19" class="header-title" style="border: none;">
                NUSALOGIX &mdash; {{ strtoupper($reportTitle) }}
            </td>
        </tr>
        <tr>
            <td colspan="19" class="header-sub" style="border: none;">
                Sistem Pemantauan Logistik & Rute Pengiriman Real-Time
            </td>
        </tr>
        <tr>
            <td colspan="19" style="border: none;"></td>
        </tr>

        <!-- Ringkasan Metadata -->
        <tr>
            <td colspan="4" class="meta-box"><strong>Tanggal Ekspor:</strong> {{ $printDate }}</td>
            <td colspan="5" class="meta-box"><strong>Dicetak Oleh:</strong> {{ $printedBy }}</td>
            <td colspan="4" class="meta-box"><strong>Total Data:</strong> {{ $totalRows }} Kargo</td>
            <td colspan="6" class="meta-box"><strong>Status Integrasi:</strong> GPS Satelit & IoT Live</td>
        </tr>
        <tr>
            <td colspan="19" style="border: none;"></td>
        </tr>

        <!-- Header Kolom Tabel -->
        <thead>
            <tr>
                <th style="width: 40px;" class="text-center">No.</th>
                <th style="width: 140px;">Nomor Resi</th>
                <th style="width: 160px;">Nama Customer</th>
                <th style="width: 170px;">Email Customer</th>
                <th style="width: 130px;">Ekspedisi (Carrier)</th>
                <th style="width: 150px;">Lokasi Asal</th>
                <th style="width: 140px;">Kota & Negara Asal</th>
                <th style="width: 150px;">Lokasi Tujuan</th>
                <th style="width: 140px;">Kota & Negara Tujuan</th>
                <th style="width: 220px;">Jenis Kargo / Komoditas</th>
                <th style="width: 150px;">Instruksi Khusus</th>
                <th style="width: 140px;">No. Segel Digital</th>
                <th style="width: 90px;" class="text-right">Berat (kg)</th>
                <th style="width: 90px;" class="text-right">Volume (m&sup3;)</th>
                <th style="width: 130px;" class="text-center">ETD Keberangkatan</th>
                <th style="width: 130px;" class="text-center">ETA Kedatangan</th>
                <th style="width: 120px;" class="text-center">Status Lifecycle</th>
                <th style="width: 130px;" class="text-center">Ketepatan Waktu</th>
                <th style="width: 80px;" class="text-center">Kendala</th>
            </tr>
        </thead>

        <!-- Body Data Pengiriman -->
        <tbody>
            @forelse($shipments as $index => $s)
            @php
                $isDelayed = $s->status !== 'DELIVERED' && $s->expected_arrival && \Carbon\Carbon::parse($s->expected_arrival)->isPast();
                $rowClass = $index % 2 === 1 ? 'row-alt' : '';
                $statusBadgeClass = match($s->status) {
                    'DELIVERED' => 'badge-delivered',
                    'IN_TRANSIT' => 'badge-intransit',
                    'PICKED_UP' => 'badge-pickedup',
                    default => '',
                };
            @endphp
            <tr class="{{ $rowClass }}">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-bold" style="color: #16a34a; font-family: 'Consolas', monospace;">{{ $s->shipment_number }}</td>
                <td>{{ $s->customer->name ?? '-' }}</td>
                <td>{{ $s->customer->email ?? '-' }}</td>
                <td>{{ $s->carrier->name ?? '-' }}</td>
                <td>{{ $s->origin->name ?? '-' }}</td>
                <td>{{ ($s->origin->city ?? '') . ', ' . ($s->origin->country ?? '') }}</td>
                <td>{{ $s->destination->name ?? '-' }}</td>
                <td>{{ ($s->destination->city ?? '') . ', ' . ($s->destination->country ?? '') }}</td>
                <td>{{ $s->cargo_type ?? '-' }}</td>
                <td>{{ $s->handling_instructions ?? 'Standard' }}</td>
                <td style="font-family: 'Consolas', monospace;">{{ $s->security_seal_number ?? '-' }}</td>
                <td class="text-right">{{ $s->weight ? number_format($s->weight, 2, ',', '.') : '0,00' }}</td>
                <td class="text-right">{{ $s->volume ? number_format($s->volume, 2, ',', '.') : '0,00' }}</td>
                <td class="text-center">{{ $s->expected_departure ? \Carbon\Carbon::parse($s->expected_departure)->format('d/m/Y H:i') : '-' }}</td>
                <td class="text-center">{{ $s->expected_arrival ? \Carbon\Carbon::parse($s->expected_arrival)->format('d/m/Y H:i') : '-' }}</td>
                <td class="{{ $statusBadgeClass }}">{{ $s->status }}</td>
                <td class="{{ $isDelayed ? 'badge-delayed' : '' }} text-center">
                    {{ $s->status === 'DELIVERED' ? 'Terkirim Sukses' : ($isDelayed ? 'DELAYED' : 'Tepat Waktu') }}
                </td>
                <td class="text-center">{{ $s->exceptions ? $s->exceptions->count() : 0 }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="19" class="text-center" style="padding: 20px; color: #94a3b8;">
                    Tidak ada data kargo yang ditemukan untuk laporan ini.
                </td>
            </tr>
            @endforelse
        </tbody>

        <!-- Footer Ringkasan -->
        <tr>
            <td colspan="19" style="border: none;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-size: 8.5pt; color: #64748b; border: none;">
                * Laporan resmi ini diekspor secara otomatis melalui NusaLogix Visibility Platform.
            </td>
            <td class="text-right text-bold" style="background-color: #f1f5f9;">
                {{ number_format($shipments->sum('weight'), 2, ',', '.') }} kg
            </td>
            <td class="text-right text-bold" style="background-color: #f1f5f9;">
                {{ number_format($shipments->sum('volume'), 2, ',', '.') }} m&sup3;
            </td>
            <td colspan="5" style="border: none;"></td>
        </tr>
    </table>
</body>
</html>
