<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paketwisata', function (Blueprint $table) {
            // Add columns if they don't exist
            if (!Schema::hasColumn('paketwisata', 'Deskripsi_Singkat')) {
                $table->text('Deskripsi_Singkat')->nullable()->after('Deskripsi_Paket');
            }
            if (!Schema::hasColumn('paketwisata', 'Gambar_Card')) {
                $table->string('Gambar_Card', 255)->nullable()->after('Harga_Tiket');
            }
            if (!Schema::hasColumn('paketwisata', 'Gambar_Detail')) {
                $table->string('Gambar_Detail', 255)->nullable()->after('Gambar_Card');
            }
            if (!Schema::hasColumn('paketwisata', 'Rating')) {
                $table->decimal('Rating', 3, 1)->nullable()->after('Gambar_Detail');
            }
            if (!Schema::hasColumn('paketwisata', 'Fasilitas')) {
                $table->text('Fasilitas')->nullable()->after('Rating');
            }
            if (!Schema::hasColumn('paketwisata', 'Aktivitas')) {
                $table->text('Aktivitas')->nullable()->after('Fasilitas');
            }
            if (!Schema::hasColumn('paketwisata', 'Jam_Operasional')) {
                $table->string('Jam_Operasional', 100)->nullable()->after('Aktivitas');
            }
            if (!Schema::hasColumn('paketwisata', 'Galeri')) {
                $table->text('Galeri')->nullable()->after('Jam_Operasional');
            }
            if (!Schema::hasColumn('paketwisata', 'Testimoni')) {
                $table->text('Testimoni')->nullable()->after('Galeri');
            }
            if (!Schema::hasColumn('paketwisata', 'FAQ')) {
                $table->text('FAQ')->nullable()->after('Testimoni');
            }
            if (!Schema::hasColumn('paketwisata', 'Slug')) {
                $table->string('Slug', 255)->nullable()->after('Nama_Paket');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('paketwisata', function (Blueprint $table) {
            $table->dropColumn([
                'Deskripsi_Singkat',
                'Gambar_Card',
                'Gambar_Detail',
                'Rating',
                'Fasilitas',
                'Aktivitas',
                'Jam_Operasional',
                'Galeri',
                'Testimoni',
                'FAQ',
                'Slug',
            ]);
        });
    }
};

