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
            // Drop columns that are no longer used
            if (Schema::hasColumn('paketwisata', 'Rating')) {
                $table->dropColumn('Rating');
            }
            if (Schema::hasColumn('paketwisata', 'Testimoni')) {
                $table->dropColumn('Testimoni');
            }
            if (Schema::hasColumn('paketwisata', 'Jam_Operasional')) {
                $table->dropColumn('Jam_Operasional');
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
            // Re-add columns if rollback is needed
            $table->decimal('Rating', 3, 1)->nullable()->after('Gambar_Detail');
            $table->text('Testimoni')->nullable()->after('Galeri');
            $table->string('Jam_Operasional', 100)->nullable()->after('Aktivitas');
        });
    }
};

