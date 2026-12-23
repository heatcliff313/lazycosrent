<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Katalog;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;

class BookingAvailability
{
    public const ACTIVE_STATUSES = ['menunggu', 'disetujui'];
    public const BUFFER_DAYS = 1;

    public function blockedStart(Carbon $start): Carbon
    {
        return $start->copy()->subDays(self::BUFFER_DAYS);
    }

    public function blockedEnd(Carbon $end): Carbon
    {
        return $end->copy()->addDays(self::BUFFER_DAYS);
    }

    /**
     * Count active bookings that overlap the buffered rental period.
     */
    public function overlappingCount(
        Katalog $katalog,
        Carbon $start,
        Carbon $end,
        array $statuses = self::ACTIVE_STATUSES,
        ?int $ignoreBookingId = null
    ): int {
        $blockedStart = $this->blockedStart($start)->toDateString();
        $blockedEnd = $this->blockedEnd($end)->toDateString();

        return Booking::query()
            ->where('katalog_id', $katalog->getKey())
            ->whereIn('status', $statuses)
            ->when($ignoreBookingId, fn (Builder $query) => $query->where('id', '!=', $ignoreBookingId))
            ->where('tanggal_mulai', '<=', $blockedEnd)
            ->where('tanggal_selesai', '>=', $blockedStart)
            ->count();
    }

    public function isAvailable(
        Katalog $katalog,
        Carbon $start,
        Carbon $end,
        array $statuses = self::ACTIVE_STATUSES,
        ?int $ignoreBookingId = null
    ): bool {
        $stock = max(1, (int) ($katalog->stok ?? 1));

        return $this->overlappingCount($katalog, $start, $end, $statuses, $ignoreBookingId) < $stock;
    }

    /**
     * Return dates blocked because the number of overlapping bookings reaches stock.
     */
    public function blockedDates(Katalog $katalog): array
    {
        $bookings = Booking::query()
            ->where('katalog_id', $katalog->getKey())
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->get(['tanggal_mulai', 'tanggal_selesai']);

        $stock = max(1, (int) ($katalog->stok ?? 1));
        $counts = [];

        foreach ($bookings as $booking) {
            $start = $this->blockedStart(Carbon::parse($booking->tanggal_mulai)->startOfDay());
            $end = $this->blockedEnd(Carbon::parse($booking->tanggal_selesai)->startOfDay());

            foreach (CarbonPeriod::create($start, $end) as $date) {
                $key = $date->format('Y-m-d');
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }

        $blocked = [];
        foreach ($counts as $date => $count) {
            if ($count >= $stock) {
                $blocked[] = $date;
            }
        }

        sort($blocked);

        return array_values(array_unique($blocked));
    }
}
