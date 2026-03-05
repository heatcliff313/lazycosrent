<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class Booking extends Model
{
    
      protected $fillable = [
        'user_id',
        'katalog_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'bukti_pembayaran',
        'status'
    ];

    public function katalog()
    {
        return $this->belongsTo(Katalog::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    //fungsi hitung durasi
    public function getDurasiAttribute()
    {
        return Carbon::parse($this->tanggal_mulai)
            ->diffInDays($this->tanggal_selesai) + 1;
    }

    public function getTotalBiayaAttribute()
    {
        return $this->durasi * $this->katalog->harga;
    }
}
