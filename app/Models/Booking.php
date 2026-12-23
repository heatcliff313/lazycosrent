<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'katalog_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'ukuran',
        'harga_per_hari',
        'total_biaya',
        'deposit',
        'denda',
        'tanggal_kembali_aktual',
        'bukti_pembayaran',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tanggal_kembali_aktual' => 'date',
        'harga_per_hari' => 'integer',
        'total_biaya' => 'integer',
        'deposit' => 'integer',
        'denda' => 'integer',
    ];

    public function katalog()
    {
        return $this->belongsTo(Katalog::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //fungsi hitung durasi
    public function getDurasiAttribute(): int
    {
        return (int) Carbon::parse($this->tanggal_mulai)
            ->diffInDays(Carbon::parse($this->tanggal_selesai)) + 1;
    }

    public function getTotalBiayaAttribute(): int
    {
        if (isset($this->attributes['total_biaya']) && $this->attributes['total_biaya'] !== null) {
            return (int) $this->attributes['total_biaya'];
        }

        $harga = $this->attributes['harga_per_hari']
            ?? $this->katalog?->harga
            ?? 0;

        return $this->durasi * (int) $harga;
    }
}
