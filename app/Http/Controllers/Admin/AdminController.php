<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Controller;
use App\Models\Katalog;
use Illuminate\Http\Request;
use App\Models\Booking;

class AdminController extends Controller
{
    public function index()
    {
        
    $totalkostum = Katalog::count();

    $totalpenyewaan = Booking::where('status', 'disetujui')
                        ->count();

    $penyewaanmenunggu = Booking::where('status', 'menunggu')
                        ->count();

    $penyewaanditolak = Booking::where('status', 'ditolak')
                        ->count();

    $bookings = Booking::with(['user','katalog'])
                ->latest()
                ->get();

    return view('admin.dashboard', compact(
        'bookings',
        'totalkostum',
        'totalpenyewaan',
        'penyewaanmenunggu',
        'penyewaanditolak'
    ));
    }

    public function show(Booking $booking)
    {
        return response()->json(
            $booking->load(['user','katalog'])
        );
    }

    public function approve(Booking $booking)
    {
        $booking->update([
            'status' => 'disetujui'
        ]);

        return back()->with('success','Booking disetujui');
    }

    public function reject(Booking $booking)
    {
        $booking->update([
            'status' => 'ditolak'
        ]);

        return back()->with('success','Booking ditolak');
    }
}
