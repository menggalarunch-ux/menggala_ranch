<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat semua tabel sesuai struktur yang benar
     */
    public function up()
    {
        // Skip jika tabel sudah ada (untuk menghindari error jika sudah dibuat)
        // Drop existing tables if they exist (dalam urutan yang benar untuk menghindari foreign key constraint)
        if (Schema::hasTable('E_Tiket')) {
            Schema::drop('E_Tiket');
        }
        if (Schema::hasTable('Pembayaran')) {
            Schema::drop('Pembayaran');
        }
        if (Schema::hasTable('Ulasan')) {
            Schema::drop('Ulasan');
        }
        if (Schema::hasTable('Transaksi')) {
            Schema::drop('Transaksi');
        }
        if (Schema::hasTable('InformasiWisata')) {
            Schema::drop('InformasiWisata');
        }
        if (Schema::hasTable('Reservasi')) {
            Schema::drop('Reservasi');
        }
        if (Schema::hasTable('PaketWisata')) {
            Schema::drop('PaketWisata');
        }
        if (Schema::hasTable('Admin')) {
            Schema::drop('Admin');
        }
        if (Schema::hasTable('Customer')) {
            Schema::drop('Customer');
        }
        
        // Juga drop tabel lowercase jika ada
        Schema::dropIfExists('e_tiket');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('ulasan');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('informasiwisata');
        Schema::dropIfExists('reservasis');
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('paketwisata');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('customer');

        // TABEL CUSTOMER
        Schema::create('Customer', function (Blueprint $table) {
            $table->integer('ID_Customer')->autoIncrement();
            $table->string('Nama_Customer', 255);
            $table->string('Email', 255)->unique();
            $table->string('No_HP', 15)->nullable();
            $table->date('Tanggal_Daftar')->nullable();
            $table->string('Password', 255);
            $table->string('Foto_Customer', 255)->nullable();
            $table->string('Status', 50)->nullable();
        });

        // TABEL ADMIN
        Schema::create('Admin', function (Blueprint $table) {
            $table->integer('ID_Admin')->primary(); // Tidak auto_increment
            $table->string('Nama_Admin', 255);
            $table->string('Username', 50)->unique();
            $table->string('Password', 255);
            $table->string('Foto_Admin', 255)->nullable();
        });

        // TABEL PAKET WISATA
        Schema::create('PaketWisata', function (Blueprint $table) {
            $table->integer('ID_Paket')->autoIncrement();
            $table->integer('ID_Admin')->nullable();
            $table->string('Nama_Paket', 255);
            $table->string('Slug', 255)->nullable();
            $table->string('Lokasi', 255)->nullable();
            $table->text('Deskripsi_Paket')->nullable();
            $table->text('Deskripsi_Singkat')->nullable();
            $table->integer('Harga_Tiket');
            $table->string('Gambar_Card', 255)->nullable();
            $table->string('Gambar_Detail', 255)->nullable();
            $table->text('Fasilitas')->nullable();
            $table->text('Aktivitas')->nullable();
            $table->text('Galeri')->nullable();
            $table->text('FAQ')->nullable();
            $table->string('Status', 50)->nullable();
            
            $table->foreign('ID_Admin')->references('ID_Admin')->on('Admin');
        });

        // TABEL RESERVASI
        Schema::create('Reservasi', function (Blueprint $table) {
            $table->integer('ID_Reservasi')->autoIncrement();
            $table->string('Kode_Reservasi', 50)->nullable();
            $table->integer('ID_Customer')->nullable();
            $table->integer('ID_Paket')->nullable();
            $table->integer('ID_Admin')->nullable();
            $table->date('Tanggal_Reservasi')->nullable();
            $table->integer('Jumlah_Tiket')->nullable();
            $table->integer('Total_Harga')->nullable();
            $table->string('Status', 50)->nullable();
            $table->string('Midtrans_Order_ID', 100)->nullable();
            $table->string('Midtrans_Transaction_Status', 50)->nullable();
            $table->text('Midtrans_Response')->nullable();
            $table->timestamp('admin_viewed_at')->nullable();
            
            $table->foreign('ID_Customer')->references('ID_Customer')->on('Customer');
            $table->foreign('ID_Paket')->references('ID_Paket')->on('PaketWisata');
            $table->foreign('ID_Admin')->references('ID_Admin')->on('Admin');
        });

        // TABEL E_TIKET
        Schema::create('E_Tiket', function (Blueprint $table) {
            $table->integer('ID_Etiket')->primary(); // Tidak auto_increment
            $table->integer('ID_Reservasi')->nullable();
            $table->string('Kode_Tiket', 50)->unique();
            $table->date('Tanggal_Kirim')->nullable();
            
            $table->foreign('ID_Reservasi')->references('ID_Reservasi')->on('Reservasi');
        });

        // TABEL PEMBAYARAN
        Schema::create('Pembayaran', function (Blueprint $table) {
            $table->integer('ID_Pembayaran')->autoIncrement();
            $table->integer('ID_Reservasi')->nullable();
            $table->dateTime('Tanggal_Pembayaran')->nullable();
            $table->string('Metode_Pembayaran', 50)->nullable();
            $table->integer('Jumlah_Pembayaran')->nullable();
            $table->string('Status_Pembayaran', 50)->nullable();
            
            $table->foreign('ID_Reservasi')->references('ID_Reservasi')->on('Reservasi');
        });

        // TABEL INFORMASI WISATA
        Schema::create('InformasiWisata', function (Blueprint $table) {
            $table->integer('ID_Info')->primary(); // Tidak auto_increment
            $table->integer('ID_Admin')->nullable();
            $table->integer('ID_Paket')->nullable();
            $table->string('Judul_Info', 255)->nullable();
            $table->text('Deskripsi_Info')->nullable();
            $table->date('Tanggal_Update')->nullable();
            
            $table->foreign('ID_Admin')->references('ID_Admin')->on('Admin');
            $table->foreign('ID_Paket')->references('ID_Paket')->on('PaketWisata');
        });

        // TABEL ULASAN
        Schema::create('Ulasan', function (Blueprint $table) {
            $table->integer('ID_Ulasan')->autoIncrement();
            $table->integer('ID_Customer')->nullable();
            $table->integer('ID_Paket')->nullable();
            $table->integer('Rating')->nullable(); // CHECK constraint akan di-handle di aplikasi
            $table->string('Aspek_Dinilai', 255)->nullable();
            $table->text('Komentar')->nullable();
            $table->string('Status', 50)->default('Pending');
            $table->date('Tanggal_Ulasan')->nullable();
            $table->timestamp('admin_viewed_at')->nullable();
            
            $table->foreign('ID_Customer')->references('ID_Customer')->on('Customer');
            $table->foreign('ID_Paket')->references('ID_Paket')->on('PaketWisata');
        });

        // TABEL TRANSAKSI
        Schema::create('Transaksi', function (Blueprint $table) {
            $table->integer('ID_Transaksi')->primary(); // Tidak auto_increment
            $table->integer('ID_Reservasi')->nullable();
            $table->integer('ID_Admin')->nullable();
            $table->date('Tanggal_Transaksi')->nullable();
            $table->integer('Total_Transaksi')->nullable();
            
            $table->foreign('ID_Reservasi')->references('ID_Reservasi')->on('Reservasi');
            $table->foreign('ID_Admin')->references('ID_Admin')->on('Admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('Transaksi');
        Schema::dropIfExists('Ulasan');
        Schema::dropIfExists('InformasiWisata');
        Schema::dropIfExists('Pembayaran');
        Schema::dropIfExists('E_Tiket');
        Schema::dropIfExists('Reservasi');
        Schema::dropIfExists('PaketWisata');
        Schema::dropIfExists('Admin');
        Schema::dropIfExists('Customer');
    }
};

