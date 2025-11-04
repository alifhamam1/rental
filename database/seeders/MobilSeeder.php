<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;


class MobilSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');


        $wilayah = ['B', 'D', 'H', 'N', 'L', 'F', 'K', 'AB', 'AD', 'E', 'S', 'W'];
        $plateSuffix = function () use ($faker) {
            return strtoupper($faker->randomLetter() . $faker->randomLetter());
        };


        $genVIN = function (int $len = 17) use ($faker) {
            $chars = str_split('ABCDEFGHJKLMNPRSTUVWXYZ0123456789'); // tanpa I,O,Q
            return collect(range(1, $len))->map(fn() => $chars[array_rand($chars)])->implode('');
        };


        $merkModel = [
            ['Toyota', 'Avanza'],
            ['Toyota', 'Yaris'],
            ['Honda', 'Brio'],
            ['Honda', 'HR-V'],
            ['Suzuki', 'Ertiga'],
            ['Daihatsu', 'Xenia'],
            ['Mitsubishi', 'Xpander'],
            ['Nissan', 'Livina'],
            ['Wuling', 'Almaz'],
            ['Hyundai', 'Ioniq 5'],
            ['Hyundai', 'Stargazer'],
            ['Kia', 'Sonet'],
            ['Mazda', 'CX-5'],
            ['BMW', 'X1'],
            ['Mercedes', 'A200']
        ];


        $records = [];
        $now = Carbon::now();
        $usedPlates = [];


        for ($i = 0; $i < 20; $i++) {
            [$merk, $model] = $merkModel[array_rand($merkModel)];
            $tahun = (int) $faker->numberBetween(2016, 2025);
            $warna = $faker->safeColorName();


            // Nomor polisi unik format sederhana: W 1234 XY
            do {
                $plat = $wilayah[array_rand($wilayah)] . ' ' . $faker->numberBetween(1000, 9999) . ' ' . $plateSuffix();
            } while (in_array($plat, $usedPlates, true));
            $usedPlates[] = $plat;


            $vin = $genVIN();


            $transmisi = $faker->randomElement(['Manual', 'Otomatis']);
            $bbm = $faker->randomElement(['Bensin', 'Pertalite', 'Solar', 'Listrik']);
            $tarif = (int) $faker->numberBetween(200_000, 900_000);
            $status = $faker->randomElement(['Tersedia', 'Tidak Tersedia', 'Perbaikan']);


            $seed = Str::slug($merk . '-' . $model . '-' . $tahun . '-' . $plat);


            $records[] = [
                'merk' => $merk,
                'model' => $model,
                'tahun' => $tahun,
                'warna' => $warna,
                'image_url' => "https://picsum.photos/seed/{$seed}/800/600",
                'nomor_polisi' => $plat,
                'nomor_rangka' => $vin,
                'transmisi' => $transmisi,
                'jenis_bahan_bakar' => $bbm,
                'tarif_harian' => $tarif,
                'status' => $status,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }


        DB::table('m_mobil')->insert($records);
    }
}
