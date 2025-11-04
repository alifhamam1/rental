<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Jalankan migrasi. */
    public function up(): void
    {
        Schema::create('m_pelanggan', function (Blueprint $table) {
            $table->id();

            // Identitas dasar
            $table->string('nama_lengkap', 100)->index();
            $table->string('email', 255)->unique();
            $table->string('no_telepon', 20)->unique();
            $table->text('alamat')->nullable();

            // Dokumen identitas (opsional)
            $table->enum('jenis_identitas', ['KTP', 'SIM', 'PASPOR'])->nullable();
            $table->string('nomor_identitas', 32)->nullable()->unique();

            // Tambahan opsional
            $table->date('tanggal_lahir')->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif')->index();

            $table->timestamps();

            // Indeks bantu
            $table->index(['email', 'no_telepon'], 'idx_pelanggan_kontak');
        });
    }

    /** Rollback migrasi. */
    public function down(): void
    {
        Schema::dropIfExists('m_pelanggan');
    }
};
