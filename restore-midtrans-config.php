<?php
/**
 * Script untuk restore konfigurasi Midtrans di .env
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Check if Midtrans config already exists
if (strpos($content, 'MIDTRANS_SERVER_KEY') !== false) {
    echo "ℹ️  Konfigurasi Midtrans sudah ada di .env\n";
    echo "Jika masih error, pastikan nilai MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY sudah benar.\n";
    exit(0);
}

// Add Midtrans configuration
$config = "\n# Midtrans Payment Gateway Configuration (Sandbox)\n";
$config .= "MIDTRANS_SERVER_KEY=your-midtrans-server-key-here\n";
$config .= "MIDTRANS_CLIENT_KEY=your-midtrans-client-key-here\n";

file_put_contents($envFile, $config, FILE_APPEND);

echo "✅ Konfigurasi Midtrans berhasil ditambahkan ke .env!\n\n";
echo "⚠️  PENTING: Anda perlu mengisi nilai yang benar:\n";
echo "1. MIDTRANS_SERVER_KEY=your-midtrans-server-key-here\n";
echo "2. MIDTRANS_CLIENT_KEY=your-midtrans-client-key-here\n\n";
echo "Dapatkan key dari: https://dashboard.midtrans.com/settings/config_info\n";
echo "Pastikan menggunakan Sandbox keys (untuk development).\n\n";

