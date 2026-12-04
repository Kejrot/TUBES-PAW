<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengolahan_ulang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kondisi_produk_id')
                ->constrained('kondisi_produk')->restrictOnDelete();
            $table->foreignId('produk_tujuan_id')
                ->constrained('produk')->restrictOnDelete();
            $table->decimal('berat_awal_kg', 12, 2);
            $table->decimal('berat_hasil_ulang_kg', 12, 2);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengolahan_ulang');
    }
};
