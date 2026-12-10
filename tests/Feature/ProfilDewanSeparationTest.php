<?php

namespace Tests\Feature;

use App\Models\OrganizationalUnit;
use App\Models\Period;
use App\Models\ProfilDewan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilDewanSeparationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unit_dewan_tidak_lagi_tampil_di_alat_kelengkapan(): void
    {
        $this->seed();

        $komisi = OrganizationalUnit::query()->create([
            'name' => 'Komisi Uji Dewan',
            'slug' => 'komisi-uji-dewan',
            'type' => 'komisi',
            'is_active' => true,
        ]);

        $this->get(route('units.index'))
            ->assertOk()
            ->assertDontSee('Komisi Uji Dewan');

        $this->get(route('units.show', $komisi))->assertNotFound();
        $this->getJson(route('api.units.show', $komisi))->assertNotFound();
    }

    public function test_kartu_profil_dewan_memakai_foto_utama_profil(): void
    {
        $this->seed();

        $periode = Period::active();

        $profil = ProfilDewan::query()->create([
            'nama_lengkap' => 'Anggota Foto Utama',
            'nim' => '11223344',
            'jabatan' => 'Ketua Umum',
            'periode' => $periode->name,
            'status' => 'Aktif',
            'foto_path' => 'uploads/profil-dewan/index/troy.jpg',
            'foto_detail_path' => 'uploads/profil-dewan/detail/troy.jpg',
        ]);

        $this->get(route('profil-dewan.index'))
            ->assertOk()
            ->assertSee(asset('uploads/profil-dewan/index/troy.jpg'), false)
            ->assertDontSee(asset('uploads/profil-dewan/detail/troy.jpg'), false);
    }
}
