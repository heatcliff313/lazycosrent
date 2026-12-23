<?php

namespace Tests\Feature;

use App\Mail\BookingSuccessMail;
use App\Models\Booking;
use App\Models\Katalog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeKatalog(array $overrides = []): Katalog
    {
        return Katalog::create(array_merge([
            'nama' => 'Kostum Test',
            'deskripsi' => 'Deskripsi',
            'harga' => 100000,
            'kategori' => 'anime',
            'ukuran' => ['M', 'L'],
            'stok' => 1,
            'gambar' => null,
        ], $overrides));
    }

    private function makeBooking(User $user, Katalog $katalog, string $start, string $end, array $overrides = []): Booking
    {
        $booking = $user->rentals()->create(array_merge([
            'katalog_id' => $katalog->id,
            'tanggal_mulai' => $start,
            'tanggal_selesai' => $end,
            'bukti_pembayaran' => 'bukti/test.jpg',
            'harga_per_hari' => $katalog->harga,
            'total_biaya' => $katalog->harga,
            'deposit' => 0,
            'denda' => 0,
        ], $overrides));

        if (isset($overrides['status'])) {
            $booking->status = $overrides['status'];
            $booking->save();
        }

        return $booking->refresh();
    }

    public function test_user_can_book_with_snapshot_price_size_and_private_proof(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Mail::fake();

        $user = User::factory()->create();
        $katalog = $this->makeKatalog();

        $response = $this->actingAs($user)->post(route('booking.store', $katalog), [
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'ukuran' => 'M',
            'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $booking = Booking::firstOrFail();
        $this->assertSame($user->id, $booking->user_id);
        $this->assertSame($katalog->id, $booking->katalog_id);
        $this->assertSame('M', $booking->ukuran);
        $this->assertSame(100000, $booking->harga_per_hari);
        $this->assertSame(200000, $booking->total_biaya);
        $this->assertSame('menunggu', $booking->status);
        $this->assertStringStartsWith('bukti/', $booking->bukti_pembayaran);
        Storage::disk('local')->assertExists($booking->bukti_pembayaran);
        Mail::assertQueued(BookingSuccessMail::class);
    }

    public function test_past_dates_and_overlapping_bookings_are_rejected(): void
    {
        Storage::fake('local');
        Mail::fake();

        $user = User::factory()->create();
        $other = User::factory()->create();
        $katalog = $this->makeKatalog();

        $this->actingAs($user)->post(route('booking.store', $katalog), [
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
            'ukuran' => 'M',
            'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('tanggal_mulai');

        $this->actingAs($user)->post(route('booking.store', $katalog), [
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'ukuran' => 'M',
            'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('dashboard'));

        // New booking starts on the buffer day after the existing booking ends.
        $this->actingAs($other)->post(route('booking.store', $katalog), [
            'tanggal_mulai' => now()->addDays(3)->toDateString(),
            'tanggal_selesai' => now()->addDays(4)->toDateString(),
            'ukuran' => 'L',
            'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('tanggal_mulai');

        $this->assertSame(1, Booking::count());
    }

    public function test_stock_quantity_allows_multiple_bookings_until_limit(): void
    {
        Storage::fake('local');
        Mail::fake();

        $katalog = $this->makeKatalog(['stok' => 2]);
        $users = User::factory()->count(3)->create();

        foreach ($users as $index => $user) {
            $response = $this->actingAs($user)->post(route('booking.store', $katalog), [
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDays(2)->toDateString(),
                'ukuran' => 'M',
                'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ]);

            if ($index < 2) {
                $response->assertRedirect(route('dashboard'));
            } else {
                $response->assertSessionHasErrors('tanggal_mulai');
            }
        }

        $this->assertSame(2, Booking::count());
    }

    public function test_size_must_be_available_and_selected_when_required(): void
    {
        Storage::fake('local');
        Mail::fake();

        $user = User::factory()->create();
        $katalog = $this->makeKatalog();

        $this->actingAs($user)->post(route('booking.store', $katalog), [
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('ukuran');

        $this->actingAs($user)->post(route('booking.store', $katalog), [
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'ukuran' => 'XXL',
            'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('ukuran');

        $this->assertSame(0, Booking::count());
    }

    public function test_blocked_dates_endpoint_returns_buffered_dates(): void
    {
        $user = User::factory()->create();
        $katalog = $this->makeKatalog();

        $this->makeBooking(
            $user,
            $katalog,
            now()->addDays(2)->toDateString(),
            now()->addDays(3)->toDateString(),
        );

        $response = $this->actingAs($user)->get(route('booking.blocked-dates', $katalog));

        $response->assertOk();
        $response->assertJsonFragment([now()->addDay()->toDateString()]);
        $response->assertJsonFragment([now()->addDays(2)->toDateString()]);
        $response->assertJsonFragment([now()->addDays(4)->toDateString()]);
    }
}
