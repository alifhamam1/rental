<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;


class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $faker = \Faker\Factory::create('id_ID');
        $transaksis = DB::table('m_transaksi')->select('id', 'tanggal_mulai', 'tanggal_selesai', 'tarif_harian_saat_sewa', 'status')->get();
        if ($transaksis->isEmpty()) {
            return; // jalankan TransaksiSeeder dahulu
        }


        $records = [];
        foreach ($transaksis as $t) {
            $mulai = Carbon::parse($t->tanggal_mulai);
            $selesai = Carbon::parse($t->tanggal_selesai);
            $hari = $mulai->diffInDays($selesai) + 1; // sesuai migrasi (inklusif)
            $total = $hari * (int) $t->tarif_harian_saat_sewa;


            $metode = $faker->randomElement(['Kartu Kredit', 'Transfer Bank', 'Tunai']);


            if ($t->status === 'Selesai') {
                $status = 'Berhasil';
                $jumlah = $total;
            } elseif ($t->status === 'Aktif') {
                $status = 'Tertunda';
                $jumlah = (int) round($total * 0.3); // misal DP 30%
            } else { // Dibatalkan
                $status = $faker->randomElement(['Gagal', 'Tertunda']);
                $jumlah = (int) round($total * 0.1);
            }


            $records[] = [
                'transaksi_id' => $t->id,
                'jumlah' => $jumlah,
                'metode_pembayaran' => $metode,
                'waktu_pembayaran' => $mulai->addDays(rand(0, 2))->setTime(rand(8, 20), rand(0, 59), 0),
                'status' => $status,
                'id_transaksi_eksternal' => 'PAY-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(8)),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }


        DB::table('m_payment')->insert($records);
    }
}
