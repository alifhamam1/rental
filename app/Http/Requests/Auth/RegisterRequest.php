<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Otorisasi request.
     */
    public function authorize(): bool
    {
        return true; // izinkan publik mendaftar
    }


    /**
     * Aturan validasi pendaftaran.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // butuh field password_confirmation
            'device_name' => ['nullable', 'string', 'max:100'],
        ];
    }


    /**
     * Normalisasi input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->email ? strtolower(trim($this->email)) : null,
            'device_name' => $this->device_name ?: 'web',
        ]);
    }


    /**
     * Nama atribut & pesan khusus.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'email' => 'alamat email',
            'password' => 'kata sandi',
            'password_confirmation' => 'konfirmasi kata sandi',
            'device_name' => 'nama perangkat',
        ];
    }


    public function messages(): array
    {
        return [
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }


    /**
     * Nama token Sanctum yang akan dibuat setelah registrasi.
     */
    public function tokenName(): string
    {
        return (string) ($this->input('device_name') ?: 'web');
    }
}
