<?php
// ==================================
// File: database/seeders/PelangganSeeder.php
// ==================================

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        $now = Carbon::now();

        $jenisList = [null, 'KTP', 'SIM', 'PASPOR'];

        $records = [];
        for ($i = 0; $i < 20; $i++) {
            $nama = $faker->name();
            $email = $faker->unique()->safeEmail();
            $telp = '08' . $faker->numerify('##########'); // 12 digit overall

            $jenis = $faker->randomElement($jenisList);
            $nomorIdentitas = null;
            if ($jenis === 'KTP') {
                $nomorIdentitas = $faker->unique()->numerify('################'); // 16 digit
            } elseif ($jenis === 'SIM') {
                $nomorIdentitas = 'SIM-' . strtoupper($faker->bothify('??######'));
            } elseif ($jenis === 'PASPOR') {
                $nomorIdentitas = 'P' . strtoupper($faker->bothify('########'));
            }

            // Perbaikan: Gunakan null safe operator untuk menghindari error jika null
            $tanggal_lahir = $faker->optional()->dateTimeBetween('-60 years', '-18 years');
            $tanggal_lahir_formatted = $tanggal_lahir ? $tanggal_lahir->format('Y-m-d') : null;

            $records[] = [
                'nama_lengkap' => $nama,
                'email' => strtolower($email),
                'no_telepon' => $telp,
                'alamat' => $faker->address(),
                'jenis_identitas' => $jenis,
                'nomor_identitas' => $nomorIdentitas,
                'tanggal_lahir' => $tanggal_lahir_formatted, // Gunakan variabel yang sudah diformat
                'status' => $faker->randomElement(['Aktif', 'Aktif', 'Aktif', 'Nonaktif']),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('m_pelanggan')->insert($records);
    }
}
