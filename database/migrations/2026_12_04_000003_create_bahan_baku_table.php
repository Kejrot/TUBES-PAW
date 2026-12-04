<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan', 100);
            $table->enum('jenis_bahan', ['ayam_hidup', 'pendukung'])->default('pendukung');
            $table->string('satuan', 20)->default('kg');
            // Gunakan stok_ekor untuk ayam hidup dan stok_kg untuk pencatatan berat.
            $table->unsignedInteger('stok_ekor')->default(0);
            $table->decimal('stok_kg', 12, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_baku');
    }
};
