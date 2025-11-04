<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;


class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $mobils = DB::table('m_mobil')->select('id', 'tarif_harian')->get();
        if ($mobils->isEmpty()) {
            return; // pastikan jalankan MobilSeeder terlebih dahulu
        }


        // Ambil pelanggan yang ada bila tabelnya tersedia, kalau tidak ada fallback id=1
        $pelangganIds = [1];
        if (Schema::hasTable('m_pelanggan')) {
            $ids = DB::table('m_pelanggan')->pluck('id')->all();
            if (!empty($ids)) {
                $pelangganIds = $ids;
            }
        }


        $records = [];
        for ($i = 0; $i < 25; $i++) {
            $mobil = $mobils->random();
            $mulai = Carbon::now()->subDays(rand(0, 90));
            $durasi = rand(1, 7); // inklusif minimal 1 hari
            $selesai = (clone $mulai)->addDays($durasi - 1);


            $status = collect(['Aktif', 'Selesai', 'Dibatalkan'])->random();


            $records[] = [
                'pelanggan_id' => $pelangganIds[array_rand($pelangganIds)],
                'mobil_id' => $mobil->id,
                'tanggal_mulai' => $mulai->toDateString(),
                'tanggal_selesai' => $selesai->toDateString(),
                'tarif_harian_saat_sewa' => $mobil->tarif_harian,
                'status' => $status,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }


        DB::table('m_transaksi')->insert($records);
    }
}
