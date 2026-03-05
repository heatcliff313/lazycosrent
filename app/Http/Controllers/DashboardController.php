<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
     public function index()
{
    $userId = Auth::id();

    // ===== COUNT UNTUK CARD =====
    $penyewaanAktifCount = Booking::where('user_id', $userId)
                            ->where('status', 'disetujui')
                            ->count();

    $menungguKonfirmasi = Booking::where('user_id', $userId)
                            ->where('status', 'menunggu')
                            ->count();

    $ditolak = Booking::where('user_id', $userId)
                        ->where('status', 'ditolak')
                        ->count();


    // ===== LIST UNTUK TAMPILAN =====
    $penyewaanAktif = Booking::with('katalog')
                        ->where('user_id', $userId)
                        ->where('status', 'menunggu')
                        ->latest()
                        ->get();

    $riwayat = Booking::with('katalog')
                    ->where('user_id', $userId)
                    ->where('status', 'disetujui')
                    ->latest()
                    ->get();


    return view('dashboard.index', compact(
        'penyewaanAktifCount',
        'menungguKonfirmasi',
        'ditolak',
        'penyewaanAktif',
        'riwayat'
    ));
}
}
