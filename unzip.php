<?php
/**
 * Unzip Helper for Shared Hosting (InfinityFree / cPanel)
 * Script ini mengekstrak file ZIP langsung di server tanpa batas upload MonstaFTP.
 */
ini_set('max_execution_time', 600);
ini_set('memory_limit', '256M');

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace Installer - InfinityFree</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f0fdf4; color: #1e293b; padding: 40px 20px; }
        .card { max-width: 650px; margin: 0 auto; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); padding: 30px; }
        h1 { color: #16a34a; font-size: 24px; margin-top: 0; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 14px; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-error { background: #fee2e2; color: #b91c1c; }
        .log-box { background: #0f172a; color: #38bdf8; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 13px; line-height: 1.6; margin: 20px 0; max-height: 250px; overflow-y: auto; }
        .btn { display: inline-block; padding: 10px 20px; background: #16a34a; color: white; border-radius: 6px; text-decoration: none; font-weight: 600; margin-top: 15px; }
        .btn:hover { background: #15803d; }
        .alert { background: #fef9c3; border-left: 4px solid #ca8a04; padding: 12px; margin: 15px 0; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h1>📦 CargoTrace Server Unzipper</h1>
    <p>Mengekstrak file ZIP aplikasi langsung di server InfinityFree.</p>

    <?php
    $zipFile = __DIR__ . '/cargotrace_FULL.zip';

    if (!file_exists($zipFile)) {
        echo "<div class='badge badge-error'>❌ GAGAL</div>";
        echo "<p style='color: #dc2626; font-weight: bold;'>File <code>cargotrace_FULL.zip</code> tidak ditemukan di folder <code>htdocs</code>!</p>";
        echo "<p>Pastikan Anda sudah mengunggah file <code>cargotrace_FULL.zip</code> bersamaan dengan file <code>unzip.php</code> ini ke dalam folder <b>htdocs</b> di File Manager InfinityFree.</p>";
        exit;
    }

    $zip = new ZipArchive();
    $res = $zip->open($zipFile);

    if ($res === true) {
        echo "<div class='log-box'>";
        echo "[INFO] Membuka cargotrace_FULL.zip...<br>";
        echo "[INFO] Jumlah file dalam ZIP: " . $zip->numFiles . "<br>";
        echo "[INFO] Sedang mengekstrak seluruh file ke htdocs...<br>";
        
        $zip->extractTo(__DIR__);
        $zip->close();

        // Pastikan folder storage dapat ditulis
        $storageDirs = [
            __DIR__ . '/storage',
            __DIR__ . '/storage/app',
            __DIR__ . '/storage/framework',
            __DIR__ . '/storage/framework/cache',
            __DIR__ . '/storage/framework/sessions',
            __DIR__ . '/storage/framework/views',
            __DIR__ . '/storage/logs',
            __DIR__ . '/bootstrap/cache',
        ];

        foreach ($storageDirs as $dir) {
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            @chmod($dir, 0775);
        }

        echo "[SUCCESS] Ekstraksi selesai 100%! Semua folder dan dependensi vendor terpasang.<br>";
        echo "</div>";

        echo "<div class='badge badge-success'>✅ BERHASIL DIEKSTRAK!</div>";
        
        echo "<div class='alert'>";
        echo "<strong>⚠️ Langkah Keamanan Penting:</strong><br>";
        echo "Demi keamanan dan menghemat kapasitas hosting, silakan <b>HAPUS</b> file <code>cargotrace_FULL.zip</code> dan file <code>unzip.php</code> ini dari File Manager setelah selesai!";
        echo "</div>";

        echo "<p>Aplikasi Anda sekarang sudah siap digunakan.</p>";
        echo "<a href='./' class='btn'>Buka Aplikasi CargoTrace &rarr;</a>";

    } else {
        echo "<div class='badge badge-error'>❌ GAGAL MEMBUKA ZIP</div>";
        echo "<p style='color:#dc2626;'>Error Code: {$res}. Pastikan file ZIP terunggah dengan sempurna (tidak korup).</p>";
    }
    ?>
</div>

</body>
</html>
