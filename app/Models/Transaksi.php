<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    use HasFactory;

    /** @var string */
    protected $table = 'm_transaksi';

    /** @var array<int, string> */
    protected $fillable = [
        'pelanggan_id',
        'mobil_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'tarif_harian_saat_sewa',
        'status',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'jumlah_hari' => 'integer',
        'tarif_harian_saat_sewa' => 'integer',
        'total_biaya' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Status
    public const STATUS_AKTIF = 'Aktif';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    /** Relasi: transaksi milik satu mobil */
    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }

    /** Relasi: transaksi milik satu pelanggan (opsional, siapkan model Pelanggan jika ada) */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    /** Relasi: transaksi memiliki banyak pembayaran */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'transaksi_id');
    }

    /** Scope: hanya transaksi aktif */
    public function scopeAktif($query)
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /** Scope: hanya transaksi selesai */
    public function scopeSelesai($query)
    {
        return $query->where('status', self::STATUS_SELESAI);
    }
}
