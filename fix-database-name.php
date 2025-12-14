<?php
/**
 * Script untuk fix nama database ke menggala_db
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Update DB_DATABASE ke nama yang benar
$correctDbName = 'menggala_db';

if (strpos($content, 'DB_DATABASE=') !== false) {
    $content = preg_replace('/^DB_DATABASE=.*/m', 'DB_DATABASE=' . $correctDbName, $content);
    echo "✅ Nama database berhasil di-update ke: {$correctDbName}\n";
} else {
    // Add if not exists
    $content .= "\nDB_DATABASE={$correctDbName}\n";
    echo "✅ Nama database berhasil ditambahkan: {$correctDbName}\n";
}

file_put_contents($envFile, $content);

echo "\nJangan lupa clear config cache:\n";
echo "php artisan config:clear\n";

