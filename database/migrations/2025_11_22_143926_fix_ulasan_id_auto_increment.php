<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Mengubah kolom ID_Ulasan menjadi AUTO_INCREMENT
        DB::statement('ALTER TABLE ulasan MODIFY COLUMN ID_Ulasan INT(11) NOT NULL AUTO_INCREMENT');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert: hapus AUTO_INCREMENT (tidak bisa di-revert dengan mudah, jadi kita biarkan kosong)
        // DB::statement('ALTER TABLE ulasan MODIFY COLUMN ID_Ulasan INT(11) NOT NULL');
    }
};
