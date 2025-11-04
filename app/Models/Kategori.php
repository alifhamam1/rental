<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    /** @var string */
    protected $table = 'm_category_mobil'; // asumsi sesuai seeder

    /** @var array<int, string> */
    protected $fillable = ['nama', 'deskripsi'];
}
