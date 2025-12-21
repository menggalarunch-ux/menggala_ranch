<?php

/**
 * Script untuk reset password admin atau membuat admin baru
 * 
 * Usage: php reset-admin-password.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

echo "=== Reset Admin Password ===\n\n";

// Cari atau buat admin dengan ID 1
$admin = Admin::find(1);

if (!$admin) {
    // Buat admin baru jika belum ada
    $admin = Admin::create([
        'ID_Admin' => 1,
        'Nama_Admin' => 'Administrator',
        'Username' => 'admin',
        'Password' => Hash::make('admin123'),
    ]);
    echo "✅ Admin baru berhasil dibuat!\n\n";
} else {
    // Reset password dan update username/nama jika perlu
    echo "Admin yang ada:\n";
    echo "  ID: {$admin->ID_Admin}\n";
    echo "  Username: {$admin->Username}\n";
    echo "  Nama: {$admin->Nama_Admin}\n\n";
    
    // Update ke default
    $admin->Username = 'admin';
    $admin->Nama_Admin = 'Administrator';
    echo "✅ Username dan Nama diupdate ke default!\n\n";
}

// Reset password
$newPassword = 'admin123';
$admin->Password = Hash::make($newPassword);
$admin->save();

echo "✅ Password berhasil direset!\n\n";
echo "=== Kredensial Login ===\n";
echo "  Username: admin\n";
echo "  Password: {$newPassword}\n\n";
echo "⚠️  PENTING: Ganti password setelah login untuk keamanan!\n";
echo "\nSilakan login di: http://127.0.0.1:8000/admin/login\n";

