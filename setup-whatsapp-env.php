<?php
/**
 * Script untuk setup WhatsApp configuration di .env
 * Jalankan: php setup-whatsapp-env.php
 */

$envFile = __DIR__ . '/.env';
$apiToken = 'B5kavtZeCyNFavh6ddyj';
$apiUrl = 'https://api.fonnte.com';

echo "========================================\n";
echo "Setup WhatsApp Configuration\n";
echo "========================================\n\n";

// Check if .env exists
if (!file_exists($envFile)) {
    echo "❌ File .env tidak ditemukan!\n";
    echo "Silakan copy dari .env.example terlebih dahulu.\n";
    exit(1);
}

// Read .env file
$envContent = file_get_contents($envFile);

// Check if WhatsApp config already exists
if (strpos($envContent, 'WHATSAPP_API_URL') !== false) {
    echo "⚠️  Konfigurasi WhatsApp sudah ada di .env\n";
    echo "Mengupdate konfigurasi yang ada...\n\n";
    
    // Update existing config
    $lines = explode("\n", $envContent);
    $newLines = [];
    $found = false;
    
    foreach ($lines as $line) {
        if (strpos($line, 'WHATSAPP_API_URL') === 0) {
            $newLines[] = "WHATSAPP_API_URL={$apiUrl}";
            $found = true;
        } elseif (strpos($line, 'WHATSAPP_API_TOKEN') === 0) {
            $newLines[] = "WHATSAPP_API_TOKEN={$apiToken}";
            $found = true;
        } elseif (strpos($line, 'WHATSAPP_OWNER_NUMBER') === 0) {
            // Keep existing number or ask for new one
            if (preg_match('/WHATSAPP_OWNER_NUMBER=(.+)/', $line, $matches)) {
                $existingNumber = trim($matches[1]);
                echo "Nomor owner yang ada: {$existingNumber}\n";
                echo "Tekan Enter untuk menggunakan nomor yang sama, atau ketik nomor baru: ";
                $input = trim(fgets(STDIN));
                $number = !empty($input) ? $input : $existingNumber;
            } else {
                echo "Masukkan nomor WhatsApp owner (tanpa + atau 0): ";
                $number = trim(fgets(STDIN));
            }
            $newLines[] = "WHATSAPP_OWNER_NUMBER={$number}";
            $found = true;
        } else {
            $newLines[] = $line;
        }
    }
    
    file_put_contents($envFile, implode("\n", $newLines));
    
} else {
    // Add new config
    echo "Masukkan nomor WhatsApp owner (tanpa + atau 0): ";
    $number = trim(fgets(STDIN));
    
    if (empty($number)) {
        echo "❌ Nomor tidak boleh kosong!\n";
        exit(1);
    }
    
    // Validate number format (should be digits only, starting with country code)
    if (!preg_match('/^[1-9]\d{8,}$/', $number)) {
        echo "⚠️  Peringatan: Format nomor mungkin tidak benar. Pastikan tanpa + atau 0 di depan.\n";
        echo "Contoh: 628876634529\n";
    }
    
    $config = "\n# WhatsApp Gateway Configuration (Fonnte)\n";
    $config .= "WHATSAPP_API_URL={$apiUrl}\n";
    $config .= "WHATSAPP_API_TOKEN={$apiToken}\n";
    $config .= "WHATSAPP_OWNER_NUMBER={$number}\n";
    
    file_put_contents($envFile, $config, FILE_APPEND);
    
    echo "\n✅ Konfigurasi berhasil ditambahkan ke .env!\n\n";
}

echo "Konfigurasi yang digunakan:\n";
echo "WHATSAPP_API_URL={$apiUrl}\n";
echo "WHATSAPP_API_TOKEN={$apiToken}\n";
if (isset($number)) {
    echo "WHATSAPP_OWNER_NUMBER={$number}\n";
}
echo "\n";

echo "Jangan lupa clear config cache dengan:\n";
echo "php artisan config:clear\n";
echo "php artisan cache:clear\n";
echo "\n";

