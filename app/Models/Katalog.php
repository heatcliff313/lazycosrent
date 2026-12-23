<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Katalog extends Model
{
    use SoftDeletes;

    protected $table = 'katalog';

    protected $casts = [
        'ukuran' => 'array',
        'harga' => 'integer',
        'stok' => 'integer',
    ];

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'kategori',
        'ukuran',
        'stok',
        'gambar',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
