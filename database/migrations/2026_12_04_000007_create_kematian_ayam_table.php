<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kematian_ayam', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detail_penerimaan_id')
                ->constrained('detail_penerimaan')->cascadeOnDelete();
            $table->unsignedInteger('jumlah_mati');
            $table->date('tanggal_catat');
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kematian_ayam');
    }
};
