<?php
/**
 * Script untuk fix Midtrans placeholder dengan nilai dummy yang valid format
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Dummy values dengan format yang valid (tapi tidak akan bekerja untuk transaksi real)
$dummyServerKey = 'SB-Mid-server-dummy-key-for-development-only';
$dummyClientKey = 'SB-Mid-client-dummy-key-for-development-only';

// Update Midtrans keys jika masih placeholder
$updated = false;

if (strpos($content, 'MIDTRANS_SERVER_KEY=your-midtrans-server-key-here') !== false) {
    $content = str_replace('MIDTRANS_SERVER_KEY=your-midtrans-server-key-here', 'MIDTRANS_SERVER_KEY=' . $dummyServerKey, $content);
    $updated = true;
}

if (strpos($content, 'MIDTRANS_CLIENT_KEY=your-midtrans-client-key-here') !== false) {
    $content = str_replace('MIDTRANS_CLIENT_KEY=your-midtrans-client-key-here', 'MIDTRANS_CLIENT_KEY=' . $dummyClientKey, $content);
    $updated = true;
}

if ($updated) {
    file_put_contents($envFile, $content);
    echo "✅ Midtrans keys sudah di-update dengan nilai dummy!\n";
    echo "⚠️  PENTING: Nilai ini hanya untuk membuat aplikasi bisa jalan.\n";
    echo "Anda masih perlu mengganti dengan nilai yang benar dari Midtrans Dashboard.\n\n";
} else {
    echo "ℹ️  Midtrans keys sudah ada atau tidak dalam format placeholder.\n";
}

