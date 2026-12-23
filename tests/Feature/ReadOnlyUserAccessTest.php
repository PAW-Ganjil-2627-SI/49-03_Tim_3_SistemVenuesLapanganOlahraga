<?php

namespace Tests\Feature;

use App\Models\Instruktur;
use App\Models\Lapangan;
use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReadOnlyUserAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewer_can_log_in_and_view_all_three_record_pages(): void
    {
        $viewer = User::factory()->create([
            'username' => 'UserLogin',
            'password' => Hash::make('UserLogin123'),
            'is_admin' => false,
            'role' => 'viewer',
        ]);

        Instruktur::create([
            'nama' => 'Instruktur Terlihat',
            'nomor_lisensi' => 'VIEW-001',
            'cabang_olahraga' => 'Tenis',
        ]);
        Lapangan::create([
            'id_lapangan' => 'VW01',
            'nama_lapangan' => 'Lapangan Terlihat',
            'jenis_lantai' => 'Vinyl',
            'ukuran' => '20m x 10m',
            'status_fisik' => 'Baik',
            'tarif' => 50000,
        ]);
        Penyewaan::create([
            'penyewa' => 'Penyewa Terlihat',
            'hp' => '081234567890',
            'tanggal_sewa' => '2026-12-24',
            'durasi' => 1,
            'total_biaya' => 15000,
        ]);

        $this->post(route('admin.login.store'), [
            'login' => 'UserLogin',
            'password' => 'UserLogin123',
        ])->assertRedirect(route('instruktur.index'));

        $this->assertAuthenticatedAs($viewer);

        $this->get(route('instruktur.index'))
            ->assertOk()
            ->assertSee('Instruktur Terlihat')
            ->assertSee('Penyewaan')
            ->assertSee('Lapangan')
            ->assertDontSee('Tambah instruktur');

        $this->get(route('lapangan.index'))
            ->assertOk()
            ->assertSee('Lapangan Terlihat')
            ->assertSee('Penyewaan')
            ->assertSee('Instruktur')
            ->assertDontSee('Form Tambah Lapangan');

        $this->get(route('booking.index'))
            ->assertOk()
            ->assertSee('Penyewa Terlihat')
            ->assertSee('Lapangan')
            ->assertSee('Instruktur')
            ->assertDontSee('Sewa Baru')
            ->assertDontSee('Edit')
            ->assertDontSee('Hapus');

        $this->get(route('alat.index'))
            ->assertOk()
            ->assertDontSee('Lanjut ke Form Sewa');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_viewer_cannot_create_update_or_delete_records(): void
    {
        $this->actingAs(User::factory()->create([
            'is_admin' => false,
            'role' => 'viewer',
        ]));

        $instructor = Instruktur::create([
            'nama' => 'Instruktur Tetap',
            'nomor_lisensi' => 'VIEW-002',
            'cabang_olahraga' => 'Tenis',
        ]);
        $lapangan = Lapangan::create([
            'id_lapangan' => 'VW02',
            'nama_lapangan' => 'Lapangan Tetap',
            'jenis_lantai' => 'Vinyl',
            'ukuran' => '20m x 10m',
            'status_fisik' => 'Baik',
            'tarif' => 50000,
        ]);
        $penyewaan = Penyewaan::create([
            'penyewa' => 'Penyewa Tetap',
            'hp' => '081234567890',
            'tanggal_sewa' => '2026-12-24',
            'durasi' => 1,
            'total_biaya' => 15000,
        ]);

        $this->post(route('instruktur.store'), [
            'nama' => 'Instruktur Baru',
            'nomor_lisensi' => 'VIEW-003',
            'cabang_olahraga' => 'Renang',
        ])->assertForbidden();
        $this->put(route('instruktur.update', $instructor), [
            'nama' => 'Instruktur Diubah',
            'nomor_lisensi' => 'VIEW-002',
            'cabang_olahraga' => 'Renang',
        ])->assertForbidden();
        $this->delete(route('instruktur.destroy', $instructor))->assertForbidden();

        $this->post(route('lapangan.store'), [
            'id_lapangan' => 'VW03',
            'nama_lapangan' => 'Lapangan Baru',
            'jenis_lantai' => 'Vinyl',
            'ukuran' => '20m x 10m',
            'status_fisik' => 'Baik',
            'tarif' => 50000,
        ])->assertForbidden();
        $this->put(route('lapangan.update', $lapangan->id_lapangan), [
            'nama_lapangan' => 'Lapangan Diubah',
            'jenis_lantai' => 'Vinyl',
            'ukuran' => '20m x 10m',
            'status_fisik' => 'Baik',
            'tarif' => 50000,
        ])->assertForbidden();
        $this->delete(route('lapangan.destroy', $lapangan->id_lapangan))->assertForbidden();

        $this->get(route('sewa.create'))->assertForbidden();
        $this->post(route('sewa.store'), [
            'penyewa' => 'Penyewa Baru',
            'hp' => '081234567890',
            'tanggal_sewa' => '2026-12-24',
            'durasi' => 1,
        ])->assertForbidden();
        $this->put(route('booking.update', $penyewaan), [
            'penyewa' => 'Penyewa Diubah',
            'hp' => '081234567890',
            'tanggal_sewa' => '2026-12-24',
            'durasi' => 1,
        ])->assertForbidden();
        $this->delete(route('booking.destroy', $penyewaan))->assertForbidden();
    }
}
