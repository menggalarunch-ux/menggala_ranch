<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('Artikel', function (Blueprint $table) {
            $table->integer('ID_Artikel')->autoIncrement();
            $table->integer('ID_Admin');
            $table->string('Judul_Artikel', 255);
            $table->string('Slug', 255)->unique();
            $table->text('Deskripsi_Singkat')->nullable();
            $table->longText('Isi_Artikel');
            $table->string('Gambar_Utama', 255)->nullable();
            $table->text('Galeri_Gambar')->nullable(); // JSON array maksimal 5 gambar
            $table->string('Nama_Event', 255)->nullable();
            $table->date('Tanggal_Event')->nullable();
            $table->time('Waktu_Event')->nullable();
            $table->string('Lokasi_Event', 255)->nullable();
            $table->string('Status_Event', 50)->default('Akan Datang'); // 'Akan Datang', 'Sedang Berlangsung', 'Selesai', 'Dibatalkan'
            $table->boolean('Apakah_Sudah_Dilakukan')->default(false);
            $table->string('Kategori', 100)->nullable();
            $table->string('Status', 50)->default('Draft'); // 'Draft', 'Published', 'Archived'
            $table->dateTime('Tanggal_Dibuat')->useCurrent();
            $table->dateTime('Tanggal_Diupdate')->useCurrent()->useCurrentOnUpdate();
            $table->dateTime('Tanggal_Publish')->nullable();
            $table->integer('Jumlah_Dilihat')->default(0);
            
            $table->foreign('ID_Admin')->references('ID_Admin')->on('Admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Artikel');
    }
};
