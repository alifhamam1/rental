<?php

namespace App\Http\Requests\Mobil;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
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
        $currentYear = (int) now()->year + 1;
        $routeParam = $this->route('mobil');
        $id = is_object($routeParam) ? $routeParam->getKey() : $routeParam;

        return [
            'merk' => ['bail', 'sometimes', 'string', 'max:100'],
            'model' => ['bail', 'sometimes', 'string', 'max:100'],
            'tahun' => ['bail', 'sometimes', 'integer', 'min:1900', 'max:' . $currentYear],
            'warna' => ['bail', 'sometimes', 'nullable', 'string', 'max:50'],
            'image_url' => ['bail', 'sometimes', 'nullable', 'string', 'max:2048', 'url'],

            'nomor_polisi' => [
                'bail',
                'sometimes',
                'string',
                'max:12',
                Rule::unique('m_mobil', 'nomor_polisi')->ignore($id),
                'regex:/^[A-Z0-9\-\s]+$/',
            ],

            'nomor_rangka' => [
                'bail',
                'sometimes',
                'string',
                'size:17',
                Rule::unique('m_mobil', 'nomor_rangka')->ignore($id),
                'regex:/^[A-HJ-NPR-Z0-9]{17}$/',
            ],

            'transmisi' => ['bail', 'sometimes', 'string', Rule::in(['Manual', 'Otomatis'])],
            'jenis_bahan_bakar' => ['bail', 'sometimes', 'string', Rule::in(['Bensin', 'Pertalite', 'Solar', 'Listrik'])],
            'tarif_harian' => ['bail', 'sometimes', 'integer', 'min:0', 'max:2000000000'],
            'status' => ['bail', 'sometimes', 'string', Rule::in(['Tersedia', 'Tidak Tersedia', 'Perbaikan'])],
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
            return $v;
        };

        $tarif = $this->input('tarif_harian');
        if (is_string($tarif)) {
            $tarif = (int) preg_replace('/[^0-9]/', '', $tarif);
        }

        $this->merge([
            'merk' => $this->has('merk') ? trim((string) $this->merk) : $this->merk,
            'model' => $this->has('model') ? trim((string) $this->model) : $this->model,
            'tahun' => $this->has('tahun') ? (int) $this->tahun : $this->tahun,
            'warna' => $this->has('warna') ? trim((string) $this->warna) : $this->warna,
            'image_url' => $this->has('image_url') ? trim((string) $this->image_url) : $this->image_url,
            'nomor_polisi' => $this->has('nomor_polisi') ? strtoupper(preg_replace('/\s+/', ' ', trim((string) $this->nomor_polisi))) : $this->nomor_polisi,
            'nomor_rangka' => $this->has('nomor_rangka') ? strtoupper(preg_replace('/\s+/', '', trim((string) $this->nomor_rangka))) : $this->nomor_rangka,
            'transmisi' => $this->has('transmisi') ? $mapCase($this->transmisi, ['Manual', 'Otomatis']) : $this->transmisi,
            'jenis_bahan_bakar' => $this->has('jenis_bahan_bakar') ? $mapCase($this->jenis_bahan_bakar, ['Bensin', 'Pertalite', 'Solar', 'Listrik']) : $this->jenis_bahan_bakar,
            'tarif_harian' => $this->has('tarif_harian') ? $tarif : $this->tarif_harian,
            'status' => $this->has('status') ? $mapCase($this->status, ['Tersedia', 'Tidak Tersedia', 'Perbaikan']) : $this->status,
        ]);
    }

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
