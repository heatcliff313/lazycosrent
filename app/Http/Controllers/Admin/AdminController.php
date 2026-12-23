<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Katalog;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Booking::class);

        $totalkostum = Katalog::count();

        $statusCounts = Booking::query()
            ->selectRaw("SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) as disetujui")
            ->selectRaw("SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) as menunggu")
            ->selectRaw("SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak")
            ->first();

        $totalpenyewaan = (int) ($statusCounts->disetujui ?? 0);
        $penyewaanmenunggu = (int) ($statusCounts->menunggu ?? 0);
        $penyewaanditolak = (int) ($statusCounts->ditolak ?? 0);

        $bookings = Booking::with(['user', 'katalog'])
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact(
            'bookings',
            'totalkostum',
            'totalpenyewaan',
            'penyewaanmenunggu',
            'penyewaanditolak'
        ));
    }
}
