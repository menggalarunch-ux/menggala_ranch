<?php
/**
 * Script untuk update Midtrans keys dengan nilai yang benar
 * 
 * ⚠️ PENTING: Ganti placeholder di bawah dengan keys yang sebenarnya!
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// ⚠️ GANTI DENGAN KEYS YANG SEBENARNYA DARI MIDTRANS DASHBOARD
$merchantId = 'YOUR_MIDTRANS_MERCHANT_ID';
$clientKey = 'YOUR_MIDTRANS_CLIENT_KEY';
$serverKey = 'YOUR_MIDTRANS_SERVER_KEY';

// Update atau add MIDTRANS_MERCHANT_ID
if (strpos($content, 'MIDTRANS_MERCHANT_ID=') !== false) {
    $content = preg_replace('/^MIDTRANS_MERCHANT_ID=.*/m', 'MIDTRANS_MERCHANT_ID=' . $merchantId, $content);
} else {
    // Add after Midtrans config section
    if (strpos($content, '# Midtrans Payment Gateway') !== false) {
        $content = preg_replace('/(# Midtrans Payment Gateway Configuration.*\n)/', '$1MIDTRANS_MERCHANT_ID=' . $merchantId . "\n", $content);
    } else {
        $content .= "\n# Midtrans Payment Gateway Configuration\n";
        $content .= "MIDTRANS_MERCHANT_ID={$merchantId}\n";
    }
}

// Update MIDTRANS_CLIENT_KEY
if (strpos($content, 'MIDTRANS_CLIENT_KEY=') !== false) {
    $content = preg_replace('/^MIDTRANS_CLIENT_KEY=.*/m', 'MIDTRANS_CLIENT_KEY=' . $clientKey, $content);
} else {
    $content .= "MIDTRANS_CLIENT_KEY={$clientKey}\n";
}

// Update MIDTRANS_SERVER_KEY
if (strpos($content, 'MIDTRANS_SERVER_KEY=') !== false) {
    $content = preg_replace('/^MIDTRANS_SERVER_KEY=.*/m', 'MIDTRANS_SERVER_KEY=' . $serverKey, $content);
} else {
    $content .= "MIDTRANS_SERVER_KEY={$serverKey}\n";
}

file_put_contents($envFile, $content);

echo "✅ Konfigurasi Midtrans berhasil di-update!\n\n";
echo "MIDTRANS_MERCHANT_ID={$merchantId}\n";
echo "MIDTRANS_CLIENT_KEY={$clientKey}\n";
echo "MIDTRANS_SERVER_KEY={$serverKey}\n\n";
echo "⚠️  PENTING: Pastikan Anda sudah mengganti placeholder dengan keys yang sebenarnya!\n\n";
echo "Jangan lupa clear config cache:\n";
echo "php artisan config:clear\n";
