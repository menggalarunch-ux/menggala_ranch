<?php
/**
 * Script untuk verifikasi konfigurasi Google OAuth
 */

echo "========================================\n";
echo "Verifikasi Konfigurasi Google OAuth\n";
echo "========================================\n\n";

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// Cek konfigurasi yang diperlukan
$required = [
    'GOOGLE_CLIENT_ID' => 'Google Client ID',
    'GOOGLE_CLIENT_SECRET' => 'Google Client Secret',
];

$allOk = true;
$config = [];

foreach ($required as $key => $label) {
    if (preg_match("/^{$key}=(.+)$/m", $content, $matches)) {
        $value = trim($matches[1]);
        if (empty($value) || 
            $value === 'YOUR_GOOGLE_CLIENT_ID' || 
            $value === 'YOUR_GOOGLE_CLIENT_SECRET' ||
            strpos($value, 'your-') === 0 ||
            strpos($value, 'YOUR_') === 0) {
            echo "⚠️  {$label}: Belum di-set atau masih placeholder\n";
            $allOk = false;
        } else {
            $preview = strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value;
            echo "✅ {$label}: {$preview}\n";
            $config[$key] = $value;
        }
    } else {
        echo "❌ {$label}: Tidak ditemukan di .env\n";
        $allOk = false;
    }
}

// Cek GOOGLE_REDIRECT_URI (optional, karena ada default)
if (preg_match("/^GOOGLE_REDIRECT_URI=(.+)$/m", $content, $matches)) {
    $redirectUri = trim($matches[1]);
    echo "✅ GOOGLE_REDIRECT_URI: {$redirectUri}\n";
    $config['GOOGLE_REDIRECT_URI'] = $redirectUri;
} else {
    echo "ℹ️  GOOGLE_REDIRECT_URI: Menggunakan default dari config/services.php\n";
}

echo "\n";

// Verifikasi format Client ID
if (isset($config['GOOGLE_CLIENT_ID'])) {
    if (strpos($config['GOOGLE_CLIENT_ID'], '.apps.googleusercontent.com') !== false) {
        echo "✅ Format Client ID valid\n";
    } else {
        echo "⚠️  Format Client ID mungkin tidak valid (harus berakhiran .apps.googleusercontent.com)\n";
    }
}

// Verifikasi format Client Secret
if (isset($config['GOOGLE_CLIENT_SECRET'])) {
    if (strlen($config['GOOGLE_CLIENT_SECRET']) >= 20) {
        echo "✅ Format Client Secret valid\n";
    } else {
        echo "⚠️  Format Client Secret mungkin tidak valid (terlalu pendek)\n";
    }
}

echo "\n";

// Cek config/services.php
$servicesFile = __DIR__ . '/config/services.php';
if (file_exists($servicesFile)) {
    $servicesContent = file_get_contents($servicesFile);
    if (strpos($servicesContent, "'google'") !== false && 
        strpos($servicesContent, 'GOOGLE_CLIENT_ID') !== false) {
        echo "✅ Konfigurasi di config/services.php sudah benar\n";
    } else {
        echo "❌ Konfigurasi di config/services.php belum lengkap\n";
        $allOk = false;
    }
} else {
    echo "❌ File config/services.php tidak ditemukan\n";
    $allOk = false;
}

echo "\n";

// Cek routes
$routesFile = __DIR__ . '/routes/web.php';
if (file_exists($routesFile)) {
    $routesContent = file_get_contents($routesFile);
    if (strpos($routesContent, '/auth/google') !== false) {
        echo "✅ Routes Google OAuth sudah ada\n";
    } else {
        echo "❌ Routes Google OAuth belum ditemukan\n";
        $allOk = false;
    }
} else {
    echo "❌ File routes/web.php tidak ditemukan\n";
    $allOk = false;
}

echo "\n";
echo "========================================\n";

if ($allOk) {
    echo "✅ Semua konfigurasi sudah benar!\n";
    echo "\n";
    echo "📋 Langkah selanjutnya:\n";
    echo "1. Pastikan Authorized redirect URI di Google Cloud Console:\n";
    if (isset($config['GOOGLE_REDIRECT_URI'])) {
        echo "   {$config['GOOGLE_REDIRECT_URI']}\n";
    } else {
        echo "   http://localhost:8000/auth/google/callback\n";
    }
    echo "2. Clear config cache: php artisan config:clear\n";
    echo "3. Test login dengan Google di: http://localhost:8000/login\n";
} else {
    echo "⚠️  Beberapa konfigurasi belum lengkap!\n";
    echo "\n";
    echo "📋 Langkah perbaikan:\n";
    echo "1. Edit file .env dan pastikan GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET sudah diisi\n";
    echo "2. Atau jalankan: php setup-google-oauth.php\n";
}

echo "========================================\n";

