<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ubah tabel order_items
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            // Jika produk dihapus, set product_id jadi NULL (riwayat pesanan tetap aman)
            $table->foreignId('product_id')->nullable()->change();
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
        });

        // 2. Ubah tabel reviews
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            // Jika produk dihapus, ulasannya ikut terhapus
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // (Biarkan kosong saja untuk saat ini)
    }
};