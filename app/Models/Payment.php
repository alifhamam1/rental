<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /** @var string */
    protected $table = 'm_payment';

    /** @var array<int, string> */
    protected $fillable = [
        'transaksi_id',
        'jumlah',
        'metode_pembayaran',
        'waktu_pembayaran',
        'status',
        'id_transaksi_eksternal',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'jumlah' => 'integer',
        'waktu_pembayaran' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Enumerasi sederhana
    public const STATUS_TERTUNDA = 'Tertunda';
    public const STATUS_BERHASIL = 'Berhasil';
    public const STATUS_GAGAL = 'Gagal';

    public const METODE_KARTU_KREDIT = 'Kartu Kredit';
    public const METODE_TRANSFER_BANK = 'Transfer Bank';
    public const METODE_TUNAI = 'Tunai';

    /** Relasi: payment milik satu transaksi */
    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    /** Scope: hanya pembayaran berhasil */
    public function scopeBerhasil($query)
    {
        return $query->where('status', self::STATUS_BERHASIL);
    }
}
