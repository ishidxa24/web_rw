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
        Schema::create('wargas', function (Blueprint $table) {
            $table->id(); // ID otomatis
            $table->string('nik', 16)->unique(); // NIK (unik, max 16 digit)
            $table->string('nama_lengkap');
            $table->text('alamat'); // Text untuk alamat panjang

            // Batas angka 15 dihapus di sini agar nomor HP dari Faker muat dimasukkan
            $table->string('no_hp')->nullable();

            $table->enum('status', ['tetap', 'kontrak']); // Pilihan status
            $table->timestamps(); // Mencatat waktu dibuat/diupdate
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wargas');
    }
};
