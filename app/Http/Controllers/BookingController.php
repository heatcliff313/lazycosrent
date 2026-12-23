<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Mail\BookingSuccessMail;
use App\Models\Booking;
use App\Models\Katalog;
use App\Services\BookingAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class BookingController extends Controller
{
    public function __construct(private BookingAvailability $availability)
    {
    }

    public function create(Katalog $katalog)
    {
        return view('booking.create', compact('katalog'));
    }

    public function store(StoreBookingRequest $request, Katalog $katalog)
    {
        $data = $request->validated();
        $tanggalMulai = Carbon::parse($data['tanggal_mulai'])->startOfDay();
        $tanggalSelesai = Carbon::parse($data['tanggal_selesai'])->startOfDay();
        $buktiPath = null;

        try {
            $booking = DB::transaction(function () use ($request, $katalog, $data, $tanggalMulai, $tanggalSelesai, &$buktiPath) {
                $lockedKatalog = Katalog::whereKey($katalog->getKey())->lockForUpdate()->firstOrFail();

                if (!$this->availability->isAvailable($lockedKatalog, $tanggalMulai, $tanggalSelesai)) {
                    throw ValidationException::withMessages([
                        'tanggal_mulai' => 'Tanggal tidak tersedia karena sudah dibooking.',
                    ]);
                }

                $buktiPath = $request->file('bukti_pembayaran')->store('bukti', 'local');
                $durasi = $tanggalMulai->diffInDays($tanggalSelesai) + 1;
                $harga = (int) $lockedKatalog->harga;

                return $request->user()->rentals()->create([
                    'katalog_id' => $lockedKatalog->id,
                    'tanggal_mulai' => $tanggalMulai->toDateString(),
                    'tanggal_selesai' => $tanggalSelesai->toDateString(),
                    'ukuran' => $data['ukuran'] ?? null,
                    'harga_per_hari' => $harga,
                    'total_biaya' => $durasi * $harga,
                    'deposit' => 0,
                    'denda' => 0,
                    'bukti_pembayaran' => $buktiPath,
                ]);
            });
        } catch (Throwable $e) {
            if ($buktiPath) {
                Storage::disk('local')->delete($buktiPath);
            }

            throw $e;
        }

        Mail::to($request->user()->email)->queue(new BookingSuccessMail($booking));

        return redirect()->route('dashboard')
            ->with('success', 'Booking berhasil! Silakan cek status penyewaan Anda.');
    }

    public function blockedDates(Katalog $katalog)
    {
        return response()->json($this->availability->blockedDates($katalog));
    }
}
