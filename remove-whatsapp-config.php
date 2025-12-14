<?php
/**
 * Script untuk menghapus konfigurasi WhatsApp dari .env
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Remove WhatsApp configuration lines
$lines = explode("\n", $content);
$newLines = [];
$inWhatsAppSection = false;
$removed = false;

foreach ($lines as $line) {
    // Check if we're entering WhatsApp section
    if (strpos($line, '# WhatsApp') !== false || strpos($line, '#WhatsApp') !== false) {
        $inWhatsAppSection = true;
        $removed = true;
        continue; // Skip the comment line
    }
    
    // Check if line is WhatsApp config
    if (strpos($line, 'WHATSAPP_') === 0) {
        $removed = true;
        continue; // Skip WhatsApp config lines
    }
    
    // If we hit a non-empty line that's not WhatsApp, we're out of the section
    if ($inWhatsAppSection && trim($line) !== '' && strpos($line, '#') !== 0) {
        $inWhatsAppSection = false;
    }
    
    $newLines[] = $line;
}

if ($removed) {
    file_put_contents($envFile, implode("\n", $newLines));
    echo "✅ Konfigurasi WhatsApp berhasil dihapus dari .env!\n";
} else {
    echo "ℹ️  Konfigurasi WhatsApp tidak ditemukan di .env.\n";
}

