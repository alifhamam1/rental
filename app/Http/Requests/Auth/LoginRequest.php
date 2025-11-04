<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class LoginRequest extends FormRequest
{
    /**
     * Izinkan publik mengakses endpoint login.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:udb,gmail', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'device_name' => ['nullable', 'string', 'max:100'],
            'remember' => ['sometimes', 'boolean'],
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
     * Nama atribut berbahasa Indonesia.
     */
    public function attributes(): array
    {
        return [
            'email' => 'alamat email',
            'password' => 'kata sandi',
            'device_name' => 'nama perangkat',
            'remember' => 'ingat saya',
        ];
    }


    /**
     * Kunci throttling berbasis email+IP untuk RateLimiter.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(strtolower((string) $this->input('email', 'guest'))) . '|' . $this->ip();
    }


    /**
     * Pastikan belum melewati batas percobaan login.
     * Lempar ValidationException bila diblokir sementara.
     */
    public function ensureIsNotRateLimited(int $maxAttempts = 5): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), $maxAttempts)) {
            return;
        }


        $seconds = RateLimiter::availableIn($this->throttleKey());


        throw ValidationException::withMessages([
            'email' => __('Terlalu banyak percobaan login. Silakan coba lagi dalam :seconds detik.', [
                'seconds' => $seconds,
            ]),
        ]);
    }


    /**
     * Nama token Sanctum yang akan digunakan saat login.
     */
    public function tokenName(): string
    {
        return (string) ($this->input('device_name') ?: 'web');
    }
}
