<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // ===== COUNT UNTUK CARD =====
        $counts = Booking::query()
            ->where('user_id', $userId)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) as menunggu")
            ->selectRaw("SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak")
            ->first();

        $penyewaanAktifCount = (int) ($counts->total ?? 0);
        $menungguKonfirmasi = (int) ($counts->menunggu ?? 0);
        $ditolak = (int) ($counts->ditolak ?? 0);

        // ===== LIST UNTUK TAMPILAN =====
        $penyewaanAktif = Booking::with('katalog')
            ->where('user_id', $userId)
            ->where('status', 'menunggu')
            ->latest()
            ->paginate(10, ['*'], 'menunggu_page');

        $riwayat = Booking::with('katalog')
            ->where('user_id', $userId)
            ->where('status', 'disetujui')
            ->latest()
            ->paginate(10, ['*'], 'riwayat_page');

        $penyewaanditolak = Booking::with('katalog')
            ->where('user_id', $userId)
            ->where('status', 'ditolak')
            ->latest()
            ->paginate(10, ['*'], 'ditolak_page');

        return view('dashboard.index', compact(
            'penyewaanAktifCount',
            'menungguKonfirmasi',
            'ditolak',
            'penyewaanditolak',
            'penyewaanAktif',
            'riwayat'
        ));
    }
}
