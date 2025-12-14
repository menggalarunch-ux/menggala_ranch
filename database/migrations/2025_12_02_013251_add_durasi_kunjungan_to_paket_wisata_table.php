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
        Schema::table('PaketWisata', function (Blueprint $table) {
            $table->string('Durasi_Kunjungan', 50)->nullable()->after('Harga_Tiket');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('PaketWisata', function (Blueprint $table) {
            $table->dropColumn('Durasi_Kunjungan');
        });
    }
};
