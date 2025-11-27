<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToPenjualanModelsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('penjualan_models', function (Blueprint $table) {
            $table->unsignedBigInteger('pelanggan_id');
            $table->date('tanggal_penjualan');
            $table->decimal('total', 15, 2);

            $table->foreign('pelanggan_id')->references('id')->on('pelanggans');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penjualan_models', function (Blueprint $table) {
            $table->dropForeign(['pelanggan_id']);
            $table->dropColumn(['pelanggan_id', 'tanggal_penjualan', 'total']);
        });
    }
}
