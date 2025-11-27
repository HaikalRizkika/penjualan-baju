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
        Schema::table('detail_penjualan_models', function (Blueprint $table) {
            $table->unsignedBigInteger('penjualan_id');
            $table->unsignedBigInteger('produk_id');
            $table->integer('jumlah');
            $table->decimal('harga', 15, 2);
            $table->decimal('subtotal', 15, 2);

            $table->foreign('penjualan_id')->references('id')->on('penjualan_models');
            $table->foreign('produk_id')->references('id')->on('produk_models');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_penjualan_models', function (Blueprint $table) {
            $table->dropForeign(['penjualan_id']);
            $table->dropForeign(['produk_id']);
            $table->dropColumn(['penjualan_id', 'produk_id', 'jumlah', 'harga', 'subtotal']);
        });
    }
};
