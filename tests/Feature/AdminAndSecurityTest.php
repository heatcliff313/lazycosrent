<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Katalog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }

    private function katalog(array $overrides = []): Katalog
    {
        return Katalog::create(array_merge([
            'nama' => 'Kostum Test',
            'deskripsi' => 'Deskripsi',
            'harga' => 100000,
            'kategori' => 'anime',
            'ukuran' => ['M'],
            'stok' => 1,
        ], $overrides));
    }

    private function booking(User $user, Katalog $katalog, array $overrides = []): Booking
    {
        $booking = $user->rentals()->create(array_merge([
            'katalog_id' => $katalog->id,
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'bukti_pembayaran' => 'bukti/test.jpg',
            'harga_per_hari' => $katalog->harga,
            'total_biaya' => $katalog->harga * 2,
            'deposit' => 0,
            'denda' => 0,
        ], $overrides));

        if (isset($overrides['status'])) {
            $booking->status = $overrides['status'];
            $booking->save();
        }

        return $booking->refresh();
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create();
        $katalog = $this->katalog();
        $booking = $this->booking($user, $katalog);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.penyewaan.index'))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.penyewaan.approve', $booking))->assertForbidden();
        $this->actingAs($user)->get(route('admin.penyewaan.bukti', $booking))->assertForbidden();
    }

    public function test_admin_can_approve_only_pending_bookings_and_validates_conflicts(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $katalog = $this->katalog();
        $pending = $this->booking($user, $katalog);

        $this->actingAs($admin)
            ->patch(route('admin.penyewaan.approve', $pending))
            ->assertSessionHas('success');
        $this->assertSame('disetujui', $pending->refresh()->status);

        // Rejecting an already approved booking must be blocked.
        $this->actingAs($admin)
            ->patch(route('admin.penyewaan.reject', $pending))
            ->assertSessionHas('error');
        $this->assertSame('disetujui', $pending->refresh()->status);

        // A pending booking that conflicts with an approved one cannot be approved.
        $conflict = $this->booking($user, $katalog, [
            'tanggal_mulai' => now()->addDays(2)->toDateString(),
            'tanggal_selesai' => now()->addDays(3)->toDateString(),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.penyewaan.approve', $conflict))
            ->assertSessionHas('error');
        $this->assertSame('menunggu', $conflict->refresh()->status);
    }

    public function test_admin_can_view_private_proof_and_pdf_is_not_blocked(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $user = User::factory()->create();
        $katalog = $this->katalog();
        Storage::disk('local')->put('bukti/bukti.pdf', 'dummy-pdf');
        $booking = $this->booking($user, $katalog, ['bukti_pembayaran' => 'bukti/bukti.pdf']);

        $this->actingAs($admin)
            ->get(route('admin.penyewaan.bukti', $booking))
            ->assertOk();
    }

    public function test_katalog_admin_validation_and_stock(): void
    {
        $admin = $this->admin();
        Storage::fake('public');

        $this->actingAs($admin)->post(route('admin.katalog.store'), [
            'nama' => 'Kostum Baru',
            'deskripsi' => 'Deskripsi',
            'harga' => 150000,
            'kategori' => 'anime',
            'ukuran' => ['M'],
            'stok' => 2,
        ])->assertRedirect(route('admin.katalog.index'));

        $this->assertDatabaseHas('katalog', ['nama' => 'Kostum Baru', 'stok' => 2]);

        $this->actingAs($admin)->post(route('admin.katalog.store'), [
            'nama' => 'Kostum Salah',
            'harga' => 150000,
            'kategori' => 'anime',
            'ukuran' => ['XXXL'],
            'stok' => 1,
        ])->assertSessionHasErrors('ukuran.0');

        $this->actingAs($admin)->post(route('admin.katalog.store'), [
            'nama' => 'Kostum Salah',
            'harga' => -1,
            'kategori' => 'anime',
            'ukuran' => ['M'],
            'stok' => 0,
        ])->assertSessionHasErrors(['harga', 'stok']);
    }

    public function test_profile_update_ignores_email_and_validates_input(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'phone' => '0811111111',
        ]);

        $this->actingAs($user)->post(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'phone' => '0822222222',
        ])->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('0822222222', $user->phone);
        $this->assertSame('lama@example.com', $user->email);

        $this->actingAs($user)->post(route('profile.update'), [
            'name' => '',
            'phone' => str_repeat('1', 30),
        ])->assertSessionHasErrors(['name', 'phone']);
    }

    public function test_search_excludes_soft_deleted_katalog(): void
    {
        $active = $this->katalog(['nama' => 'Kostum Aktif Unik']);
        $deleted = $this->katalog(['nama' => 'Kostum Terhapus Unik']);
        $deleted->delete();

        $this->get(route('katalog.public', ['search' => 'Unik']))
            ->assertOk()
            ->assertSee('Kostum Aktif Unik')
            ->assertDontSee('Kostum Terhapus Unik');
    }

    public function test_registration_enforces_password_policy_and_does_not_allow_role_mass_assignment(): void
    {
        $this->post(route('register.process'), [
            'name' => 'User Baru',
            'email' => 'baru@example.com',
            'phone' => '08123456789',
            'password' => '123456',
            'password_confirmation' => '123456',
            'role' => 'admin',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'baru@example.com']);

        $this->post(route('register.process'), [
            'name' => 'User Baru',
            'email' => 'baru@example.com',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
    }

    public function test_dashboard_and_admin_pages_render_after_pagination_changes(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $katalog = $this->katalog();
        $this->booking($user, $katalog, ['status' => 'menunggu']);

        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee('Kostum Test');
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.penyewaan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.katalog.index'))->assertOk();
    }
}
