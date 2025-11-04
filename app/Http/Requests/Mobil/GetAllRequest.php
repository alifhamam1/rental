<?php

namespace App\Http\Requests\Mobil;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetAllRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Endpoint ini public (list mobil), middleware mengatur akses lainnya
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Pagination & sorting
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'sort' => ['sometimes', 'string', Rule::in(['merk', 'model', 'tahun', 'tarif_harian', 'status', 'created_at'])],
            'order' => ['sometimes', 'string', Rule::in(['asc', 'desc'])],
            'q' => ['sometimes', 'string', 'max:100', 'nullable'],

            // Filter block
            'filter' => ['sometimes', 'array'],

            // Sesuai kebutuhan: filter["kategori"], filter["status"]
            // kategori: array nama kategori (misal: ["SUV","MPV"]) — normalisasi di prepareForValidation
            'filter.kategori' => ['sometimes', 'array'],
            'filter.kategori.*' => ['string', 'max:100'],

            'filter.status' => ['sometimes', 'string', Rule::in(['Tersedia', 'Tidak Tersedia', 'Perbaikan'])],
        ];
    }

    /**
     * Normalisasi input untuk keamanan & konsistensi.
     */
    protected function prepareForValidation(): void
    {
        $normalizeStatus = function ($v) {
            if ($v === null) return null;
            $map = [
                'tersedia' => 'Tersedia',
                'tidak tersedia' => 'Tidak Tersedia',
                'tidak_tersedia' => 'Tidak Tersedia',
                'perbaikan' => 'Perbaikan',
            ];
            $key = strtolower(str_replace(['_', '-'], ' ', trim((string) $v)));
            return $map[$key] ?? $v;
        };

        $order = $this->input('order');
        $perPage = $this->input('per_page');

        // Pastikan filter.kategori adalah array; jika string, split koma
        $kategori = data_get($this->all(), 'filter.kategori');
        if (is_string($kategori)) {
            $kategori = array_values(array_filter(array_map(function ($s) {
                return trim((string) $s);
            }, explode(',', $kategori)), fn($x) => $x !== ''));
        } elseif (is_array($kategori)) {
            $kategori = array_values(array_filter(array_map(function ($s) {
                return trim((string) $s);
            }, $kategori), fn($x) => $x !== ''));
        }

        $this->merge([
            'q' => $this->q !== null ? trim((string) $this->q) : null,
            'order' => is_string($order) ? strtolower($order) : $order,
            'per_page' => is_numeric($perPage) ? max(1, min(100, (int) $perPage)) : $perPage,
            'filter' => array_filter([
                'kategori' => $kategori ?? null,
                'status' => $normalizeStatus(data_get($this->all(), 'filter.status')),
            ], fn($v) => $v !== null),
        ]);
    }

    /**
     * Nama atribut berbahasa Indonesia.
     */
    public function attributes(): array
    {
        return [
            'page' => 'halaman',
            'per_page' => 'jumlah per halaman',
            'sort' => 'kolom urut',
            'order' => 'arah urut',
            'q' => 'kata kunci',
            'filter.kategori' => 'kategori',
            'filter.kategori.*' => 'kategori',
            'filter.status' => 'status',
        ];
    }
}
