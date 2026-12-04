<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kondisi_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_produksi_id')
                ->constrained('hasil_produksi')->cascadeOnDelete();
            $table->decimal('berat_produk_kg', 12, 2);
            $table->enum('kondisi', ['rusak', 'menurun']);
            $table->text('alasan')->nullable();
            $table->enum('status_penanganan', [
                'menunggu', 'diolah_ulang', 'selesai', 'tidak_dapat_diolah'
            ])->default('menunggu');
            $table->date('tanggal_catat');
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kondisi_produk');
    }
};
