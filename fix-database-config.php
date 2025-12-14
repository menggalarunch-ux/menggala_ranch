<?php
/**
 * Script untuk fix konfigurasi database di .env
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Default XAMPP database configuration
$dbConfig = [
    'DB_CONNECTION' => 'mysql',
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => '3306',
    'DB_DATABASE' => 'menggala_ranch', // Ganti dengan nama database yang benar
    'DB_USERNAME' => 'root',
    'DB_PASSWORD' => '', // XAMPP default tanpa password
];

// Update each database config
foreach ($dbConfig as $key => $value) {
    if (strpos($content, $key . '=') !== false) {
        // Update existing
        $content = preg_replace('/^' . $key . '=.*/m', $key . '=' . $value, $content);
    } else {
        // Add new - find where to add (after APP_KEY or at the end)
        if (strpos($content, 'APP_KEY=') !== false) {
            $content = preg_replace('/(APP_KEY=.*\n)/', '$1' . $key . '=' . $value . "\n", $content, 1);
        } else {
            $content .= $key . '=' . $value . "\n";
        }
    }
}

file_put_contents($envFile, $content);

echo "✅ Konfigurasi database berhasil di-update!\n\n";
echo "Konfigurasi yang digunakan:\n";
foreach ($dbConfig as $key => $value) {
    echo "{$key}={$value}\n";
}
echo "\n⚠️  PENTING: Pastikan nama database '{$dbConfig['DB_DATABASE']}' sudah benar.\n";
echo "Jika berbeda, edit manual di file .env\n\n";
echo "Jangan lupa clear config cache:\n";
echo "php artisan config:clear\n";

