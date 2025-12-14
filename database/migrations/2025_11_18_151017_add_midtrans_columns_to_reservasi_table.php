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
        // Check if table exists (could be reservasi or reservasis)
        $tableName = Schema::hasTable('reservasi') ? 'reservasi' : 'reservasis';
        
        if (Schema::hasTable($tableName)) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                // Tambahkan kolom untuk Midtrans jika belum ada
                if (!Schema::hasColumn($tableName, 'Kode_Reservasi')) {
                    $table->string('Kode_Reservasi', 50)->nullable()->after('id');
                }
                if (!Schema::hasColumn($tableName, 'Midtrans_Order_ID')) {
                    $table->string('Midtrans_Order_ID', 100)->nullable()->after('status');
                }
                if (!Schema::hasColumn($tableName, 'Midtrans_Transaction_Status')) {
                    $table->string('Midtrans_Transaction_Status', 50)->nullable()->after('Midtrans_Order_ID');
                }
                if (!Schema::hasColumn($tableName, 'Midtrans_Response')) {
                    $table->text('Midtrans_Response')->nullable()->after('Midtrans_Transaction_Status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $tableName = Schema::hasTable('reservasi') ? 'reservasi' : 'reservasis';
        
        if (Schema::hasTable($tableName)) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn([
                    'Kode_Reservasi',
                    'Midtrans_Order_ID',
                    'Midtrans_Transaction_Status',
                    'Midtrans_Response',
                ]);
            });
        }
    }
};
