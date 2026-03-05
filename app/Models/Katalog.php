<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Katalog extends Model
{
   protected $table = 'katalog';
   protected $casts = [
    'ukuran' => 'array',
];

    protected $fillable = [
    'nama',
    'deskripsi',
    'harga',
    'kategori',
    'ukuran',
    'gambar'
    ];

    public function bookings()
{
    return $this->hasMany(Booking::class);
}
}
