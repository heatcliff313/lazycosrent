<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Katalog;
use App\Services\BookingAvailability;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class BookingAdminController extends Controller
{
    public function __construct(private BookingAvailability $availability)
    {
    }

    public function index()
    {
        Gate::authorize('viewAny', Booking::class);

        $bookings = Booking::with(['user', 'katalog'])
            ->latest()
            ->paginate(15);

        return view('admin.penyewaan.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);

        return response()->json(
            $booking->load(['user', 'katalog'])
        );
    }

    public function bukti(Booking $booking)
    {
        Gate::authorize('view', $booking);

        $path = $booking->bukti_pembayaran;
        abort_unless($path, 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404);
    }

    public function approve(Booking $booking)
    {
        Gate::authorize('updateStatus', $booking);

        $result = DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::whereKey($booking->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== 'menunggu') {
                return 'invalid_status';
            }

            $katalog = Katalog::withTrashed()
                ->whereKey($lockedBooking->katalog_id)
                ->lockForUpdate()
                ->firstOrFail();

            $start = Carbon::parse($lockedBooking->tanggal_mulai)->startOfDay();
            $end = Carbon::parse($lockedBooking->tanggal_selesai)->startOfDay();

            if (!$this->availability->isAvailable($katalog, $start, $end, ['disetujui'], $lockedBooking->id)) {
                return 'conflict';
            }

            $lockedBooking->status = 'disetujui';
            $lockedBooking->save();

            return 'approved';
        });

        if ($result === 'invalid_status') {
            return back()->with('error', 'Hanya booking berstatus menunggu yang dapat disetujui.');
        }

        if ($result === 'conflict') {
            return back()->with('error', 'Booking tidak dapat disetujui karena bentrok dengan booking lain yang sudah disetujui.');
        }

        return back()->with('success', 'Booking disetujui');
    }

    public function reject(Booking $booking)
    {
        Gate::authorize('updateStatus', $booking);

        $updated = DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::whereKey($booking->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== 'menunggu') {
                return false;
            }

            $lockedBooking->status = 'ditolak';
            $lockedBooking->save();

            return true;
        });

        if (!$updated) {
            return back()->with('error', 'Hanya booking berstatus menunggu yang dapat ditolak.');
        }

        return back()->with('success', 'Booking ditolak');
    }
}
