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
        Schema::create('penghunis', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke tabel Kamar
            // Artinya: Data penghuni ini menempati kamar ID sekian
            $table->foreignId('kamar_id')->constrained('kamars')->onDelete('cascade');
            
            $table->string('nama_lengkap');
            $table->string('nik', 16)->nullable(); // No KTP
            $table->string('no_hp', 15);
            $table->string('asal_kota')->nullable();
            $table->date('tanggal_masuk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penghunis');
    }
};
