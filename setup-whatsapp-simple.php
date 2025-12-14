<?php
/**
 * Script sederhana untuk setup WhatsApp configuration
 * Menambahkan konfigurasi jika belum ada, atau update jika sudah ada
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Default values
$apiUrl = 'https://api.fonnte.com';
$apiToken = 'B5kavtZeCyNFavh6ddyj';
$ownerNumber = '628876634529'; // Default, bisa diganti

// Check and update/add config
$patterns = [
    '/^WHATSAPP_API_URL=.*/m' => "WHATSAPP_API_URL={$apiUrl}",
    '/^WHATSAPP_API_TOKEN=.*/m' => "WHATSAPP_API_TOKEN={$apiToken}",
    '/^WHATSAPP_OWNER_NUMBER=.*/m' => "WHATSAPP_OWNER_NUMBER={$ownerNumber}",
];

$updated = false;
foreach ($patterns as $pattern => $replacement) {
    if (preg_match($pattern, $content)) {
        $content = preg_replace($pattern, $replacement, $content);
        $updated = true;
    } else {
        // Add if not exists
        if (strpos($content, 'WHATSAPP_API_URL') === false) {
            $content .= "\n# WhatsApp Gateway Configuration (Fonnte)\n";
        }
        $content .= $replacement . "\n";
        $updated = true;
    }
}

if ($updated) {
    file_put_contents($envFile, $content);
    echo "✅ Konfigurasi WhatsApp berhasil di-update!\n";
    echo "WHATSAPP_API_URL={$apiUrl}\n";
    echo "WHATSAPP_API_TOKEN={$apiToken}\n";
    echo "WHATSAPP_OWNER_NUMBER={$ownerNumber}\n";
} else {
    echo "ℹ️  Konfigurasi sudah ada dan tidak perlu di-update.\n";
}

