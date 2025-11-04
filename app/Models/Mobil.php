<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Mobil extends Model
{
    use HasFactory;


    /** @var string */
    protected $table = 'm_mobil';


    /** @var array<int, string> */
    protected $fillable = [
        'merk',
        'model',
        'tahun',
        'warna',
        'image_url',
        'nomor_polisi',
        'nomor_rangka',
        'transmisi',
        'jenis_bahan_bakar',
        'tarif_harian',
        'status',
    ];


    /** @var array<string, string> */
    protected $casts = [
        'tahun' => 'integer',
        'tarif_harian' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    /** @var array<int, string> */
    protected $hidden = [
        // Sembunyikan VIN jika API publik
        //'nomor_rangka',
    ];

    public const TRANSMISI_MANUAL = 'Manual';
    public const TRANSMISI_OTOMATIS = 'Otomatis';
    public const STATUS_TERSEDIA = 'Tersedia';
    public const STATUS_TIDAK_TERSEDIA = 'Tidak Tersedia';
    public const STATUS_PERBAIKAN = 'Perbaikan';


    /** Relasi: satu mobil banyak transaksi */
    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'mobil_id');
    }


    /** Scope: hanya mobil yang tersedia */
    public function scopeTersedia($query)
    {
        return $query->where('status', self::STATUS_TERSEDIA);
    }
}
