<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Pelanggan extends Model
{
    use HasFactory;

    /** @var string */
    protected $table = 'm_pelanggan';


    /** @var array<int, string> */
    protected $fillable = [
        'nama_lengkap',
        'email',
        'no_telepon',
        'alamat',
        'jenis_identitas',
        'nomor_identitas',
        'tanggal_lahir',
        'status',
    ];


    /** @var array<string, string> */
    protected $casts = [
        'tanggal_lahir' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    // Status
    public const STATUS_AKTIF = 'Aktif';
    public const STATUS_NONAKTIF = 'Nonaktif';


    /** Relasi: pelanggan memiliki banyak transaksi */
    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'pelanggan_id');
    }


    /** Scope: hanya pelanggan aktif */
    public function scopeAktif($query)
    {
        return $query->where('status', self::STATUS_AKTIF);
    }


    /** Mutator sederhana: normalisasi email ke lowercase */
    public function setEmailAttribute($value): void
    {
        $this->attributes['email'] = strtolower(trim((string) $value));
    }
}
