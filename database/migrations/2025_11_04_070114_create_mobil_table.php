<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('m_mobil', function (Blueprint $table) {
            $table->id();

            // Identitas dasar
            $table->string('merk', 100)->index();
            $table->string('model', 100)->index();
            $table->unsignedSmallInteger('tahun')->index(); // contoh: 2019
            $table->string('warna', 50)->nullable();

            // Identitas kendaraan
            $table->string('nomor_polisi', 12)->unique();   // plat nomor, unik
            $table->char('nomor_rangka', 17)->unique();     // VIN (17 karakter), unik

            // Spesifikasi & tarif
            $table->enum('transmisi', ['Manual', 'Otomatis'])->default('Manual')->index();
            $table->enum('jenis_bahan_bakar', ['Bensin', 'Pertalite', 'Solar', 'Listrik'])->default('Bensin')->index();
            $table->unsignedInteger('tarif_harian')->comment('Tarif sewa per hari dalam rupiah (tanpa desimal)')->index();

            // Ketersediaan
            $table->enum('status', ['Tersedia', 'Tidak Tersedia', 'Perbaikan'])->default('Tersedia')->index();

            $table->timestamps();

            // Indeks bantu untuk pencarian umum
            $table->index(['merk', 'model', 'tahun'], 'idx_mobil_merk_model_tahun');
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_mobil');
    }
};
