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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke tabel Penghuni
            $table->foreignId('penghuni_id')->constrained('penghunis')->onDelete('cascade');
            
            $table->date('tanggal_bayar');
            $table->string('bulan_tagihan'); // Contoh: Januari 2026
            $table->integer('jumlah_bayar');
            $table->string('keterangan')->nullable(); // Misal: Lunas / Cicil
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
