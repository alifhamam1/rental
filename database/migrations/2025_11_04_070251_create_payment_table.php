<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('m_payment', function (Blueprint $table) {
            $table->id();

            // Relasi ke transaksi sewa (Rental)
            $table->foreignId('transaksi_id')
                ->constrained('m_transaksi')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Nominal pembayaran (Rupiah tanpa desimal)
            $table->unsignedBigInteger('jumlah')
                ->comment('Nominal pembayaran dalam Rupiah (tanpa desimal)')
                ->index();

            // Metode pembayaran
            $table->enum('metode_pembayaran', ['Kartu Kredit', 'Transfer Bank', 'Tunai'])
                ->index();

            // Waktu pembayaran
            $table->dateTime('waktu_pembayaran')->index();

            // Status pembayaran
            $table->enum('status', ['Tertunda', 'Berhasil', 'Gagal'])
                ->default('Tertunda')
                ->index();

            // ID transaksi dari penyedia eksternal (opsional)
            $table->string('id_transaksi_eksternal', 100)
                ->nullable()
                ->unique();

            $table->timestamps();

            // Indeks komposit untuk query umum
            $table->index(['transaksi_id', 'status'], 'idx_payment_transaksi_status');
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_payment');
    }
};
