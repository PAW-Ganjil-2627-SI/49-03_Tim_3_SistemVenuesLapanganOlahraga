<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LapanganRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_lapangan_page_is_admin_only(): void
    {
        $this->get(route('lapangan.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('lapangan.index'))
            ->assertOk()
            ->assertSee('Lapangan & Area')
            ->assertSee('Rental Alat Olahraga');
    }

    public function test_admin_can_manage_lapangan_through_named_routes(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $lapangan = [
            'id_lapangan' => 'LF09',
            'nama_lapangan' => 'Lapangan Futsal',
            'jenis_lantai' => 'Rumput',
            'ukuran' => '20m x 15m',
            'status_fisik' => 'Baik',
            'tarif' => 65000,
        ];

        $this->post(route('lapangan.store'), $lapangan)
            ->assertRedirect(route('lapangan.index'));

        $this->assertDatabaseHas('lapangan', ['id_lapangan' => 'LF09']);

        $this->get(route('lapangan.edit', 'LF09'))
            ->assertOk()
            ->assertSee('Edit Lapangan');

        $this->put(route('lapangan.update', 'LF09'), [
            'nama_lapangan' => 'Lapangan Futsal Indoor',
            'jenis_lantai' => 'Vinyl',
            'ukuran' => '20m x 15m',
            'status_fisik' => 'Baik',
            'tarif' => 75000,
        ])->assertRedirect(route('lapangan.index'));

        $this->assertDatabaseHas('lapangan', [
            'id_lapangan' => 'LF09',
            'nama_lapangan' => 'Lapangan Futsal Indoor',
        ]);

        $this->delete(route('lapangan.destroy', 'LF09'))
            ->assertRedirect(route('lapangan.index'));

        $this->assertDatabaseMissing('lapangan', ['id_lapangan' => 'LF09']);
    }
}
