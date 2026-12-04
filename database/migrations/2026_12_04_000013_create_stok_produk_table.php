<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->enum('kualitas', ['normal', 'menurun'])->default('normal');
            $table->decimal('jumlah_kg', 12, 2)->default(0);
            $table->timestamps();
            $table->unique(['produk_id', 'kualitas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_produk');
    }
};
