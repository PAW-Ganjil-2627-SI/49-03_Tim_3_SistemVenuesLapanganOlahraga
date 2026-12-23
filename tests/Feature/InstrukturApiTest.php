<?php

namespace Tests\Feature;

use App\Models\Instruktur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstrukturApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewer_can_list_and_show_instructors(): void
    {
        $viewer = User::factory()->create([
            'is_admin' => false,
            'role' => 'viewer',
        ]);
        $instruktur = Instruktur::create([
            'nama' => 'Coach API',
            'nomor_lisensi' => 'API-001',
            'cabang_olahraga' => 'Bulu Tangkis',
        ]);

        $this->actingAs($viewer)
            ->getJson(route('api.instruktur.index'))
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.0.nomor_lisensi', 'API-001');

        $this->getJson(route('api.instruktur.show', $instruktur->id))
            ->assertOk()
            ->assertJsonPath('data.nama', 'Coach API');
    }

    public function test_admin_can_create_update_and_delete_instructors_through_api(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->postJson(route('api.instruktur.store'), [
            'nama' => 'Coach Baru',
            'nomor_lisensi' => 'API-002',
            'cabang_olahraga' => 'Renang',
        ])->assertCreated()
            ->assertJsonPath('data.nomor_lisensi', 'API-002');

        $instruktur = Instruktur::where('nomor_lisensi', 'API-002')->firstOrFail();

        $this->putJson(route('api.instruktur.update', $instruktur->id), [
            'nama' => 'Coach Diperbarui',
            'nomor_lisensi' => 'API-002',
            'cabang_olahraga' => 'Renang',
        ])->assertOk()
            ->assertJsonPath('data.nama', 'Coach Diperbarui');

        $this->deleteJson(route('api.instruktur.destroy', $instruktur->id))
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('instruktur', ['id' => $instruktur->id]);
    }

    public function test_guests_and_viewers_cannot_mutate_instructors_through_api(): void
    {
        $payload = [
            'nama' => 'Tidak Diizinkan',
            'nomor_lisensi' => 'API-003',
            'cabang_olahraga' => 'Tenis',
        ];

        $this->postJson(route('api.instruktur.store'), $payload)
            ->assertUnauthorized();

        $viewer = User::factory()->create([
            'is_admin' => false,
            'role' => 'viewer',
        ]);
        $instruktur = Instruktur::create([
            'nama' => 'Coach Readonly',
            'nomor_lisensi' => 'API-004',
            'cabang_olahraga' => 'Tenis',
        ]);

        $this->actingAs($viewer)
            ->postJson(route('api.instruktur.store'), $payload)
            ->assertForbidden();

        $this->putJson(route('api.instruktur.update', $instruktur->id), $payload)
            ->assertForbidden();
        $this->deleteJson(route('api.instruktur.destroy', $instruktur->id))
            ->assertForbidden();

        $this->assertDatabaseMissing('instruktur', ['nomor_lisensi' => 'API-003']);
        $this->assertDatabaseHas('instruktur', [
            'id' => $instruktur->id,
            'nama' => 'Coach Readonly',
        ]);
    }

    public function test_api_returns_not_found_for_missing_instructor(): void
    {
        $this->actingAs(User::factory()->create([
            'is_admin' => false,
            'role' => 'viewer',
        ]))
            ->getJson(route('api.instruktur.show', 999))
            ->assertNotFound()
            ->assertJsonPath('status', 'error');
    }
}
