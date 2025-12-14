<?php
/**
 * Script untuk restore APP_KEY di .env
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Generate APP_KEY
$key = 'base64:' . base64_encode(random_bytes(32));

// Check if APP_KEY already exists
if (strpos($content, 'APP_KEY=') !== false) {
    // Update existing
    $content = preg_replace('/^APP_KEY=.*/m', 'APP_KEY=' . $key, $content);
    echo "✅ APP_KEY berhasil di-update!\n";
} else {
    // Add new
    if (strpos($content, 'APP_NAME=') !== false) {
        // Add after APP_NAME
        $content = preg_replace('/^(APP_NAME=.*)$/m', '$1' . "\nAPP_KEY=" . $key, $content);
    } else {
        // Add at the beginning
        $content = "APP_KEY={$key}\n" . $content;
    }
    echo "✅ APP_KEY berhasil ditambahkan!\n";
}

file_put_contents($envFile, $content);

echo "APP_KEY={$key}\n\n";
echo "Jangan lupa clear config cache:\n";
echo "php artisan config:clear\n";

