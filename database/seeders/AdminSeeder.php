<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Cek apakah admin sudah ada
        $existingAdmin = Admin::where('Username', 'admin')->first();
        
        if (!$existingAdmin) {
            Admin::create([
                'ID_Admin' => 1,
                'Nama_Admin' => 'Administrator',
                'Username' => 'admin',
                'Password' => Hash::make('admin123'),
            ]);
            
            $this->command->info('Admin default berhasil dibuat!');
            $this->command->info('Username: admin');
            $this->command->info('Password: admin123');
        } else {
            $this->command->info('Admin default sudah ada.');
        }
    }
}

