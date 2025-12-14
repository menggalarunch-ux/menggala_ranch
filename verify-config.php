<?php
/**
 * Script untuk verify semua konfigurasi penting
 */

echo "========================================\n";
echo "Verifikasi Konfigurasi Aplikasi\n";
echo "========================================\n\n";

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Check required configs
$required = [
    'APP_KEY' => 'Application Key',
    'DB_CONNECTION' => 'Database Connection',
    'DB_HOST' => 'Database Host',
    'DB_DATABASE' => 'Database Name',
    'DB_USERNAME' => 'Database Username',
    'MIDTRANS_SERVER_KEY' => 'Midtrans Server Key',
    'MIDTRANS_CLIENT_KEY' => 'Midtrans Client Key',
];

$allOk = true;
foreach ($required as $key => $label) {
    if (preg_match("/^{$key}=(.+)$/m", $content, $matches)) {
        $value = trim($matches[1]);
        if (empty($value) || $value === 'your-' || strpos($value, 'your-') === 0) {
            echo "⚠️  {$label}: Belum di-set atau masih placeholder\n";
            $allOk = false;
        } else {
            $preview = strlen($value) > 30 ? substr($value, 0, 30) . '...' : $value;
            echo "✅ {$label}: {$preview}\n";
        }
    } else {
        echo "❌ {$label}: Tidak ditemukan di .env\n";
        $allOk = false;
    }
}

echo "\n";

// Test database connection
try {
    $dbName = 'menggala_db';
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SHOW DATABASES LIKE '{$dbName}'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Database '{$dbName}' ada dan bisa diakses\n";
    } else {
        echo "❌ Database '{$dbName}' tidak ditemukan\n";
        $allOk = false;
    }
} catch (PDOException $e) {
    echo "❌ Error koneksi database: " . $e->getMessage() . "\n";
    $allOk = false;
}

echo "\n";

if ($allOk) {
    echo "✅ Semua konfigurasi sudah benar!\n";
    echo "Aplikasi seharusnya bisa jalan sekarang.\n";
} else {
    echo "⚠️  Ada beberapa konfigurasi yang perlu diperbaiki.\n";
}

