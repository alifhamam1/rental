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
        Schema::create('m_transaksi', function (Blueprint $table) {
            $table->id();

            // Relasi
            $table->foreignId('pelanggan_id')
                ->constrained('m_pelanggan') // ganti jika nama tabel pelanggan berbeda
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('mobil_id')
                ->constrained('m_mobil')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Periode sewa
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_selesai')->index();

            // Lama sewa (hari) — dihitung otomatis (inklusif, min 1 hari)
            $table->unsignedSmallInteger('jumlah_hari')
                ->storedAs('(DATEDIFF(`tanggal_selesai`, `tanggal_mulai`) + 1)');

            // Snapshot tarif saat sewa agar total_biaya bisa dihitung otomatis dan historis tetap konsisten
            $table->unsignedInteger('tarif_harian_saat_sewa')
                ->comment('Tarif per hari (Rupiah) disalin dari m_mobil.tarif_harian saat transaksi dibuat');

            // Total biaya — dihitung otomatis di database
            $table->unsignedBigInteger('total_biaya')
                ->storedAs('`jumlah_hari` * `tarif_harian_saat_sewa`')
                ->comment('Total = jumlah_hari x tarif_harian_saat_sewa');

            // Status transaksi
            $table->enum('status', ['Aktif', 'Selesai', 'Dibatalkan'])
                ->default('Aktif')
                ->index();

            $table->timestamps();

            // Indeks bantu untuk pencarian/validasi jadwal
            $table->index(['mobil_id', 'tanggal_mulai', 'tanggal_selesai'], 'idx_transaksi_mobil_tanggal');
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_transaksi');
    }
};
