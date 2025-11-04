<?php

namespace App\Http\Requests\Mobil;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Otorisasi akses dilakukan melalui middleware route (admin)
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $currentYear = (int) now()->year + 1; // izinkan tahun model tahun depan

        return [
            'merk' => ['bail', 'required', 'string', 'max:100'],
            'model' => ['bail', 'required', 'string', 'max:100'],
            'tahun' => ['bail', 'required', 'integer', 'min:1900', 'max:' . $currentYear],
            'warna' => ['bail', 'nullable', 'string', 'max:50'],
            'image_url' => ['bail', 'nullable', 'string', 'max:2048', 'url'],

            'nomor_polisi' => [
                'bail',
                'required',
                'string',
                'max:12',
                Rule::unique('m_mobil', 'nomor_polisi'),
                // huruf/angka/spasi/tanda hubung saja
                'regex:/^[A-Z0-9\-\s]+$/',
            ],

            'nomor_rangka' => [
                'bail',
                'required',
                'string',
                'size:17',
                Rule::unique('m_mobil', 'nomor_rangka'),
                // VIN: tanpa I, O, Q
                'regex:/^[A-HJ-NPR-Z0-9]{17}$/',
            ],

            'transmisi' => ['bail', 'required', 'string', Rule::in(['Manual', 'Otomatis'])],
            'jenis_bahan_bakar' => ['bail', 'required', 'string', Rule::in(['Bensin', 'Pertalite', 'Solar', 'Listrik'])],
            'tarif_harian' => ['bail', 'required', 'integer', 'min:0', 'max:2000000000'],
            'status' => ['bail', 'required', 'string', Rule::in(['Tersedia', 'Tidak Tersedia', 'Perbaikan'])],
        ];
    }

    /**
     * Normalisasi & sanitasi input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $mapCase = function (?string $value, array $allowed) {
            if ($value === null) return null;
            $v = trim($value);
            foreach ($allowed as $opt) {
                if (strcasecmp($v, $opt) === 0) return $opt;
            }
            return $v; // biarkan validasi menolak jika tidak cocok
        };

        $tarif = $this->input('tarif_harian');
        if (is_string($tarif)) {
            // buang non-digit
            $tarif = (int) preg_replace('/[^0-9]/', '', $tarif);
        }

        $this->merge([
            'merk' => $this->merk !== null ? trim((string) $this->merk) : null,
            'model' => $this->model !== null ? trim((string) $this->model) : null,
            'tahun' => $this->tahun !== null ? (int) $this->tahun : null,
            'warna' => $this->warna !== null ? trim((string) $this->warna) : null,
            'image_url' => $this->image_url !== null ? trim((string) $this->image_url) : null,
            'nomor_polisi' => $this->nomor_polisi !== null ? strtoupper(preg_replace('/\s+/', ' ', trim((string) $this->nomor_polisi))) : null,
            'nomor_rangka' => $this->nomor_rangka !== null ? strtoupper(preg_replace('/\s+/', '', trim((string) $this->nomor_rangka))) : null,
            'transmisi' => $mapCase($this->transmisi, ['Manual', 'Otomatis']),
            'jenis_bahan_bakar' => $mapCase($this->jenis_bahan_bakar, ['Bensin', 'Pertalite', 'Solar', 'Listrik']),
            'tarif_harian' => $tarif,
            'status' => $mapCase($this->status, ['Tersedia', 'Tidak Tersedia', 'Perbaikan']),
        ]);
    }

    /**
     * Nama atribut berbahasa Indonesia.
     */
    public function attributes(): array
    {
        return [
            'merk' => 'merk',
            'model' => 'model',
            'tahun' => 'tahun',
            'warna' => 'warna',
            'image_url' => 'tautan gambar',
            'nomor_polisi' => 'nomor polisi',
            'nomor_rangka' => 'nomor rangka (VIN)',
            'transmisi' => 'transmisi',
            'jenis_bahan_bakar' => 'jenis bahan bakar',
            'tarif_harian' => 'tarif harian',
            'status' => 'status',
        ];
    }
}
