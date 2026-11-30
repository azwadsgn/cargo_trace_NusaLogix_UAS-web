<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShipmentExportService
{
    /**
     * Ekspor koleksi data pengiriman kargo ke format Excel (.xls) atau CSV (.csv)
     *
     * @param Collection|\Illuminate\Database\Eloquent\Collection $shipments
     * @param string $format 'excel' | 'csv'
     * @param string $reportTitle
     * @return \Illuminate\Http\Response|StreamedResponse
     */
    public function export($shipments, string $format = 'excel', string $reportTitle = 'Laporan Data Pengiriman Kargo')
    {
        $format = strtolower($format);
        $timestamp = now()->format('Ymd_His');

        if ($format === 'csv') {
            return $this->exportCsv($shipments, "NusaLogix_Kargo_{$timestamp}.csv");
        }

        return $this->exportExcel($shipments, "NusaLogix_Laporan_Kargo_{$timestamp}.xls", $reportTitle);
    }

    /**
     * Ekspor ke format CSV dengan UTF-8 BOM agar langsung terbaca rapi di Microsoft Excel Windows
     */
    protected function exportCsv($shipments, string $filename): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($shipments) {
            $handle = fopen('php://output', 'w');

            // Tulis UTF-8 BOM agar Excel di Windows tidak merusak karakter huruf
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom CSV
            fputcsv($handle, [
                'No.',
                'Nomor Resi',
                'Nama Customer',
                'Email Customer',
                'Ekspedisi / Carrier',
                'Lokasi Asal',
                'Kota & Negara Asal',
                'Lokasi Tujuan',
                'Kota & Negara Tujuan',
                'Jenis Kargo / Komoditas',
                'Instruksi Khusus (Handling)',
                'No. Segel Digital (Security Seal)',
                'Berat (kg)',
                'Volume (m3)',
                'Perkiraan Berangkat (ETD)',
                'Perkiraan Tiba (ETA)',
                'Status Lifecycle',
                'Ketepatan Waktu',
                'Jumlah Kendala (Exceptions)',
                'Tanggal Dibuat',
            ]);

            $no = 1;
            foreach ($shipments as $s) {
                $isDelayed = $s->status !== 'DELIVERED' && $s->expected_arrival && Carbon::parse($s->expected_arrival)->isPast();
                $delayStatus = $s->status === 'DELIVERED' ? 'Terkirim' : ($isDelayed ? 'DELAYED (Terlambat)' : 'On Schedule (Tepat Waktu)');

                fputcsv($handle, [
                    $no++,
                    $s->shipment_number,
                    $s->customer->name ?? '-',
                    $s->customer->email ?? '-',
                    $s->carrier->name ?? '-',
                    $s->origin->name ?? '-',
                    ($s->origin->city ?? '') . ', ' . ($s->origin->country ?? ''),
                    $s->destination->name ?? '-',
                    ($s->destination->city ?? '') . ', ' . ($s->destination->country ?? ''),
                    $s->cargo_type ?? '-',
                    $s->handling_instructions ?? 'Standard Cargo',
                    $s->security_seal_number ?? '-',
                    $s->weight ? number_format($s->weight, 2, ',', '.') : '0,00',
                    $s->volume ? number_format($s->volume, 2, ',', '.') : '0,00',
                    $s->expected_departure ? Carbon::parse($s->expected_departure)->format('d/m/Y H:i') : '-',
                    $s->expected_arrival ? Carbon::parse($s->expected_arrival)->format('d/m/Y H:i') : '-',
                    $s->status,
                    $delayStatus,
                    $s->exceptions ? $s->exceptions->count() : 0,
                    $s->created_at ? Carbon::parse($s->created_at)->format('d/m/Y H:i') : '-',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Ekspor ke format Microsoft Excel XML/HTML (.xls) dengan styling tabel hijau khas CargoTrace
     */
    protected function exportExcel($shipments, string $filename, string $reportTitle)
    {
        $user = auth()->user();
        $printDate = now()->translatedFormat('d F Y, H:i:s') . ' WIB';
        $totalRows = $shipments->count();

        // Render template dokumen spreadsheet Excel berformat HTML terstruktur
        $content = view('exports.shipments_excel', [
            'shipments' => $shipments,
            'reportTitle' => $reportTitle,
            'printDate' => $printDate,
            'printedBy' => ($user->name ?? 'User') . ' (' . ucfirst($user->role ?? 'Guest') . ')',
            'totalRows' => $totalRows,
        ])->render();

        return response($content, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }
}
