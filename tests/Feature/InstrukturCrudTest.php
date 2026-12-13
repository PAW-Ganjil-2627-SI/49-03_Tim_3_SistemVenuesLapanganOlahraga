<?php

namespace Tests\Feature;

use App\Models\Instruktur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstrukturCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_home_page_lists_instructors(): void
    {
        Instruktur::create([
            'nama' => 'Fuad Dua',
            'nomor_lisensi' => '1',
            'cabang_olahraga' => 'Sepak Bola',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Fuad Dua')
            ->assertSee('Sepak Bola');
    }

    public function test_instructor_can_be_created_updated_and_deleted(): void
    {
        $this->post('/instruktur', [
            'nama' => 'Rahman Put',
            'nomor_lisensi' => '3',
            'cabang_olahraga' => 'Bulu Tangkis',
        ])->assertRedirect('/');

        $instruktur = Instruktur::where('nomor_lisensi', '3')->firstOrFail();

        $this->put("/instruktur/{$instruktur->id}", [
            'nama' => 'Rahman Putra',
            'nomor_lisensi' => '3',
            'cabang_olahraga' => 'Tenis',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('instruktur', [
            'id' => $instruktur->id,
            'nama' => 'Rahman Putra',
            'cabang_olahraga' => 'Tenis',
        ]);

        $this->delete("/instruktur/{$instruktur->id}")->assertRedirect('/');

        $this->assertDatabaseMissing('instruktur', ['id' => $instruktur->id]);
    }

    public function test_duplicate_license_is_rejected(): void
    {
        Instruktur::create([
            'nama' => 'Fuad Dua',
            'nomor_lisensi' => '1',
            'cabang_olahraga' => 'Sepak Bola',
        ]);

        $this->from('/')
            ->post('/instruktur', [
                'nama' => 'Instruktur Baru',
                'nomor_lisensi' => '1',
                'cabang_olahraga' => 'Renang',
            ])
            ->assertRedirect('/')
            ->assertSessionHasErrors('nomor_lisensi');
    }
}
