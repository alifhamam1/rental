<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $items = [
            ['nama' => 'SUV', 'deskripsi' => 'Sport Utility Vehicle'],
            ['nama' => 'MPV', 'deskripsi' => 'Multi Purpose Vehicle'],
            ['nama' => 'Sedan', 'deskripsi' => 'Kendaraan sedan'],
            ['nama' => 'Hatchback', 'deskripsi' => 'Kendaraan hatchback'],
            ['nama' => 'Pickup', 'deskripsi' => 'Bak terbuka'],
            ['nama' => 'Van', 'deskripsi' => 'Kendaraan van'],
            ['nama' => 'Listrik', 'deskripsi' => 'Kendaraan listrik murni'],
        ];


        $records = array_map(function ($i) use ($now) {
            return $i + ['created_at' => $now, 'updated_at' => $now];
        }, $items);


        // Asumsi tabel kategori bernama m_kategori dengan kolom: id, nama, deskripsi, timestamps
        DB::table('m_category_mobil')->insert($records);
    }
}
