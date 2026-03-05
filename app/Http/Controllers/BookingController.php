<?php

namespace App\Http\Controllers;
use App\Models\Katalog;
use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function create(Katalog $katalog)
    {
        return view('booking.create', compact('katalog'));
    }

    public function store(Request $request, Katalog $katalog)
    {
        
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'bukti_pembayaran' => 'required|file|mimes:png,jpg,jpeg,pdf|max:5120'
        ]);

        $tanggalMulai = Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai);

        $blockedStart = $tanggalMulai->copy()->subDay();
        $blockedEnd   = $tanggalSelesai->copy()->addDay();

        $conflict = Booking::where('katalog_id', $katalog->id)
            ->whereIn('status', ['menunggu','disetujui'])
            ->where(function ($query) use ($blockedStart, $blockedEnd) {
                $query->whereDate('tanggal_mulai', '<=', $blockedEnd)
                      ->whereDate('tanggal_selesai', '>=', $blockedStart);
            })
            ->exists();

        if ($conflict) {
            return back()->with('error', 'Tanggal tidak tersedia karena sudah dibooking.');
        }

        $bukti = $request->file('bukti_pembayaran')
            ->store('bukti', 'public');

        Booking::create([
            'user_id' => auth()->id(),
            'katalog_id' => $katalog->id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'bukti_pembayaran' => $bukti,
            'status' => 'menunggu'
        ]);

        return redirect()->route('dashboard')
    ->with('success', 'Booking berhasil! Silakan cek status penyewaan Anda.');
    }


    public function blockedDates(Katalog $katalog)
{
    $bookings = Booking::where('katalog_id', $katalog->id)
        ->whereIn('status', ['menunggu','disetujui'])
        ->get();

    $blocked = [];

    foreach ($bookings as $booking) {

        $start = Carbon::parse($booking->tanggal_mulai)
                    ->subDay();

        $end = Carbon::parse($booking->tanggal_selesai)
                    ->addDay();

        $period = \Carbon\CarbonPeriod::create($start, $end);

        foreach ($period as $date) {
            $blocked[] = $date->format('Y-m-d');
        }
    }

    return response()->json(array_unique($blocked));
}
}
