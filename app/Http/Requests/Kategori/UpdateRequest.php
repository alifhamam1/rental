<?php

namespace App\Http\Requests\Kategori;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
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
        $routeParam = $this->route('kategori');
        $id = is_object($routeParam) ? $routeParam->getKey() : $routeParam;

        return [
            'nama' => ['bail', 'sometimes', 'string', 'max:100', Rule::unique('m_kategori', 'nama')->ignore($id)],
            'deskripsi' => ['bail', 'sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Sanitasi input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $clean = function ($v) {
            if ($v === null) return null;
            $v = strip_tags((string) $v);
            $v = preg_replace('/\s+/u', ' ', trim($v));
            return $v;
        };

        $data = [];
        if ($this->has('nama')) $data['nama'] = $clean($this->nama);
        if ($this->has('deskripsi')) $data['deskripsi'] = $clean($this->deskripsi);

        if ($data) $this->merge($data);
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama kategori',
            'deskripsi' => 'deskripsi',
        ];
    }
}
