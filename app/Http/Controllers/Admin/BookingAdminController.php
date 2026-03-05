<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class BookingAdminController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user','katalog'])
            ->latest()
            ->get();

        return view('admin.penyewaan.index', compact('bookings'));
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