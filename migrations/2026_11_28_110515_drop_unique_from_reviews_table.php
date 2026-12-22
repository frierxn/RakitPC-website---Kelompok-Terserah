<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // 1. Hapus Foreign Key-nya dulu
            $table->dropForeign(['user_id']);
            $table->dropForeign(['product_id']);

            // 2. Baru hapus Unique Index-nya
            $table->dropUnique('reviews_user_id_product_id_unique');

            // 3. Pasang kembali Foreign Key-nya (tanpa unique)
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->unique(['user_id', 'product_id']);
        });
    }
};