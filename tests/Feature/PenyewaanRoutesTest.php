<?php

namespace Tests\Feature;

use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenyewaanRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_rental_pages_are_reachable_through_their_named_routes(): void
    {
        $this->get(route('alat.index'))
            ->assertOk()
            ->assertSee('Rental Alat Olahraga')
            ->assertSee('Raket Badminton');

        $this->get(route('sewa.create'))
            ->assertOk()
            ->assertSee('Form Sewa Perlengkapan Olahraga');

        $this->get(route('booking.index'))
            ->assertOk()
            ->assertSee('Data Penyewaan Perlengkapan');
    }

    public function test_guest_can_submit_a_rental_and_view_its_confirmation(): void
    {
        $response = $this->post(route('sewa.store'), [
            'penyewa' => 'Pelanggan Test',
            'hp' => '081234567890',
            'tanggal_sewa' => '2026-12-13',
            'durasi' => 2,
            'raket' => 1,
            'cock_satuan' => 3,
        ]);

        $response->assertRedirect(route('booking.index'))
            ->assertSessionHas('booking_id');

        $penyewaan = Penyewaan::firstOrFail();
        $this->assertSame(45000, $penyewaan->total_biaya);

        $this->get(route('booking.index'))
            ->assertOk()
            ->assertSee('Booking Berhasil Disimpan')
            ->assertSee('Pelanggan Test')
            ->assertSee('Rp45.000');
    }

    public function test_only_admins_can_update_and_delete_bookings(): void
    {
        $penyewaan = Penyewaan::create([
            'penyewa' => 'Pelanggan Test',
            'hp' => '081234567890',
            'tanggal_sewa' => '2026-12-13',
            'durasi' => 1,
            'raket' => 1,
            'total_biaya' => 15000,
        ]);
        $updated = [
            'penyewa' => 'Pelanggan Updated',
            'hp' => '081234567890',
            'tanggal_sewa' => '2026-12-14',
            'durasi' => 2,
            'raket' => 1,
        ];

        $this->put(route('booking.update', $penyewaan), $updated)
            ->assertRedirect(route('admin.login'));
        $this->assertDatabaseHas('penyewaan', ['id' => $penyewaan->id, 'penyewa' => 'Pelanggan Test']);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->put(route('booking.update', $penyewaan), $updated)
            ->assertRedirect(route('booking.index'));

        $this->assertDatabaseHas('penyewaan', [
            'id' => $penyewaan->id,
            'penyewa' => 'Pelanggan Updated',
            'total_biaya' => 30000,
        ]);

        $this->delete(route('booking.destroy', $penyewaan))
            ->assertRedirect(route('booking.index'));

        $this->assertDatabaseMissing('penyewaan', ['id' => $penyewaan->id]);
    }
}
