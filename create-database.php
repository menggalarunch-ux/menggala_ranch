<?php
/**
 * Script untuk membuat database menggala_db jika belum ada
 */

try {
    // Connect to MySQL without selecting database
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE 'menggala_db'");
    $exists = $stmt->rowCount() > 0;
    
    if ($exists) {
        echo "✅ Database 'menggala_db' sudah ada.\n";
    } else {
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `menggala_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "✅ Database 'menggala_db' berhasil dibuat!\n";
    }
    
    echo "\nDatabase siap digunakan.\n";
    echo "Jangan lupa clear config cache:\n";
    echo "php artisan config:clear\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "\n⚠️  Pastikan:\n";
    echo "1. MySQL/XAMPP sudah running\n";
    echo "2. Username: root\n";
    echo "3. Password: (kosong untuk XAMPP default)\n";
    echo "\nAtau buat database manual di phpMyAdmin:\n";
    echo "1. Buka http://localhost/phpmyadmin\n";
    echo "2. Klik 'New' atau 'Baru'\n";
    echo "3. Nama database: menggala_db\n";
    echo "4. Collation: utf8mb4_unicode_ci\n";
    echo "5. Klik 'Create' atau 'Buat'\n";
}

