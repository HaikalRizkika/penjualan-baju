<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk_models', function (Blueprint $table) {

            // Tambah kolom sesuai kebutuhan
            $table->string('nama')->after('id');
            $table->decimal('harga', 10, 2)->after('nama');
            $table->integer('stok')->default(0)->after('harga');
            $table->unsignedBigInteger('jenis_id')->nullable()->after('stok');

        });
    }

    public function down(): void
    {
        Schema::table('produk_models', function (Blueprint $table) {

            // Untuk rollback migrasi
            $table->dropColumn(['nama', 'harga', 'stok', 'jenis_id']);

        });
    }
};
