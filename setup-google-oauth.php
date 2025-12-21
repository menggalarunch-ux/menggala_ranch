<?php
/**
 * Script untuk setup Google OAuth credentials di .env
 * 
 * ⚠️ PENTING: 
 * 1. Dapatkan Client ID dan Client Secret dari Google Cloud Console
 * 2. Pastikan Authorized redirect URI sudah di-set di Google Cloud Console
 * 3. Redirect URI untuk local: http://localhost:8000/auth/google/callback
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die("❌ File .env tidak ditemukan!\n");
}

$content = file_get_contents($envFile);

// ⚠️ GANTI DENGAN CREDENTIALS YANG SEBENARNYA DARI GOOGLE CLOUD CONSOLE
// Edit baris di bawah ini dengan Client ID dan Client Secret dari Google Cloud Console
$clientId = 'YOUR_GOOGLE_CLIENT_ID'; // Ganti dengan Client ID dari Google Cloud Console
$clientSecret = 'YOUR_GOOGLE_CLIENT_SECRET'; // Ganti dengan Client Secret dari Google Cloud Console
$redirectUri = 'http://localhost:8000/auth/google/callback'; // Default untuk local

echo "========================================\n";
echo "Setup Google OAuth untuk Local Testing\n";
echo "========================================\n\n";

// Update atau add GOOGLE_CLIENT_ID
if (strpos($content, 'GOOGLE_CLIENT_ID=') !== false) {
    if (strpos($content, 'GOOGLE_CLIENT_ID=YOUR_GOOGLE_CLIENT_ID') !== false || 
        strpos($content, 'GOOGLE_CLIENT_ID=your-google-client-id') !== false ||
        preg_match('/^GOOGLE_CLIENT_ID=\s*$/m', $content)) {
        $content = preg_replace('/^GOOGLE_CLIENT_ID=.*/m', 'GOOGLE_CLIENT_ID=' . $clientId, $content);
        echo "✅ GOOGLE_CLIENT_ID di-update\n";
    } else {
        echo "ℹ️  GOOGLE_CLIENT_ID sudah ada, tidak diubah\n";
    }
} else {
    // Add after APP_URL or at the end
    if (strpos($content, 'APP_URL=') !== false) {
        $content = preg_replace('/(APP_URL=.*\n)/', '$1' . "\n# Google OAuth Configuration\nGOOGLE_CLIENT_ID={$clientId}\n", $content);
    } else {
        $content .= "\n# Google OAuth Configuration\n";
        $content .= "GOOGLE_CLIENT_ID={$clientId}\n";
    }
    echo "✅ GOOGLE_CLIENT_ID ditambahkan\n";
}

// Update atau add GOOGLE_CLIENT_SECRET
if (strpos($content, 'GOOGLE_CLIENT_SECRET=') !== false) {
    if (strpos($content, 'GOOGLE_CLIENT_SECRET=YOUR_GOOGLE_CLIENT_SECRET') !== false || 
        strpos($content, 'GOOGLE_CLIENT_SECRET=your-google-client-secret') !== false ||
        preg_match('/^GOOGLE_CLIENT_SECRET=\s*$/m', $content)) {
        $content = preg_replace('/^GOOGLE_CLIENT_SECRET=.*/m', 'GOOGLE_CLIENT_SECRET=' . $clientSecret, $content);
        echo "✅ GOOGLE_CLIENT_SECRET di-update\n";
    } else {
        echo "ℹ️  GOOGLE_CLIENT_SECRET sudah ada, tidak diubah\n";
    }
} else {
    if (strpos($content, 'GOOGLE_CLIENT_ID=') !== false) {
        $content = preg_replace('/(GOOGLE_CLIENT_ID=.*\n)/', '$1GOOGLE_CLIENT_SECRET=' . $clientSecret . "\n", $content);
    } else {
        $content .= "GOOGLE_CLIENT_SECRET={$clientSecret}\n";
    }
    echo "✅ GOOGLE_CLIENT_SECRET ditambahkan\n";
}

// Update atau add GOOGLE_REDIRECT_URI (optional, karena sudah ada default di config/services.php)
if (strpos($content, 'GOOGLE_REDIRECT_URI=') !== false) {
    $content = preg_replace('/^GOOGLE_REDIRECT_URI=.*/m', 'GOOGLE_REDIRECT_URI=' . $redirectUri, $content);
    echo "✅ GOOGLE_REDIRECT_URI di-update\n";
} else {
    if (strpos($content, 'GOOGLE_CLIENT_SECRET=') !== false) {
        $content = preg_replace('/(GOOGLE_CLIENT_SECRET=.*\n)/', '$1GOOGLE_REDIRECT_URI=' . $redirectUri . "\n", $content);
    } else {
        $content .= "GOOGLE_REDIRECT_URI={$redirectUri}\n";
    }
    echo "✅ GOOGLE_REDIRECT_URI ditambahkan\n";
}

file_put_contents($envFile, $content);

echo "\n";
echo "========================================\n";
echo "Setup Selesai!\n";
echo "========================================\n\n";
echo "⚠️  PENTING: Edit file setup-google-oauth.php dan ganti:\n";
echo "   - YOUR_GOOGLE_CLIENT_ID dengan Client ID dari Google Cloud Console\n";
echo "   - YOUR_GOOGLE_CLIENT_SECRET dengan Client Secret dari Google Cloud Console\n\n";
echo "Lalu jalankan script ini lagi untuk update .env\n\n";
echo "📋 Langkah selanjutnya:\n";
echo "1. Buka Google Cloud Console: https://console.cloud.google.com/\n";
echo "2. Buat project baru atau pilih project yang sudah ada\n";
echo "3. Enable Google+ API\n";
echo "4. Buat OAuth 2.0 Client ID\n";
echo "5. Set Authorized redirect URI: {$redirectUri}\n";
echo "6. Copy Client ID dan Client Secret ke script ini\n";
echo "7. Jalankan script ini lagi\n";
echo "8. Clear config cache: php artisan config:clear\n";
echo "9. Test login dengan Google di: http://localhost:8000/login\n\n";

