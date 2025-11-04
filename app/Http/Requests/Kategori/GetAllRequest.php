<?php

namespace App\Http\Requests\Kategori;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetAllRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Akses dikendalikan via middleware (admin)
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
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'sort' => ['sometimes', 'string', Rule::in(['nama', 'created_at'])],
            'order' => ['sometimes', 'string', Rule::in(['asc', 'desc'])],
            'q' => ['sometimes', 'string', 'max:100'],

            'filter' => ['sometimes', 'array'],
            'filter.nama' => ['sometimes', 'array'],
            'filter.nama.*' => ['string', 'max:100'],
        ];
    }

    /**
     * Normalisasi & sanitasi parameter query.
     */
    protected function prepareForValidation(): void
    {
        $order = $this->input('order');
        $perPage = $this->input('per_page');

        // Dukungan filter.nama sebagai string comma-separated
        $nama = data_get($this->all(), 'filter.nama');
        if (is_string($nama)) {
            $nama = explode(',', $nama);
        }
        if (is_array($nama)) {
            $nama = array_values(array_filter(array_map(function ($s) {
                $s = strip_tags((string) $s);
                return preg_replace('/\s+/u', ' ', trim($s));
            }, $nama), fn($x) => $x !== ''));
        }

        $this->merge([
            'q' => $this->q !== null ? preg_replace('/\s+/u', ' ', trim((string) $this->q)) : null,
            'order' => is_string($order) ? strtolower($order) : $order,
            'per_page' => is_numeric($perPage) ? max(1, min(100, (int) $perPage)) : $perPage,
            'filter' => array_filter([
                'nama' => $nama ?? null,
            ], fn($v) => $v !== null),
        ]);
    }

    public function attributes(): array
    {
        return [
            'page' => 'halaman',
            'per_page' => 'jumlah per halaman',
            'sort' => 'kolom urut',
            'order' => 'arah urut',
            'q' => 'kata kunci',
            'filter.nama' => 'nama kategori',
            'filter.nama.*' => 'nama kategori',
        ];
    }
}
