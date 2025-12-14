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
        Schema::table('ulasan', function (Blueprint $table) {
            // Tambahkan kolom Aspek_Dinilai jika belum ada
            if (!Schema::hasColumn('ulasan', 'Aspek_Dinilai')) {
                $table->string('Aspek_Dinilai', 255)->nullable()->after('Rating');
            }
            
            // Tambahkan kolom Status jika belum ada
            if (!Schema::hasColumn('ulasan', 'Status')) {
                $table->string('Status', 50)->nullable()->default('Pending')->after('Komentar');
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
        Schema::table('ulasan', function (Blueprint $table) {
            if (Schema::hasColumn('ulasan', 'Aspek_Dinilai')) {
                $table->dropColumn('Aspek_Dinilai');
            }
            if (Schema::hasColumn('ulasan', 'Status')) {
                $table->dropColumn('Status');
            }
        });
    }
};
