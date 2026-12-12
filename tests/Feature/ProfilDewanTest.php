<?php

namespace Tests\Feature;

use App\Models\Period;
use App\Models\ProfilDewan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilDewanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_profil_dewan_page_only_shows_the_active_period(): void
    {
        $active = Period::query()->where('is_active', true)->firstOrFail();

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Ketua Uji',
            'nim' => '99999999',
            'jabatan' => 'Ketua Umum',
            'periode' => $active->name,
            'status' => 'Aktif',
        ]);

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Ketua Lama',
            'nim' => '99999998',
            'jabatan' => 'Ketua Umum',
            'periode' => '2023/2024',
            'status' => 'Aktif',
        ]);

        $this->get(route('profil-dewan.index'))
            ->assertOk()
            ->assertSee('Ketua Uji')
            ->assertSee($active->name)
            ->assertDontSee('Ketua Lama');
    }

    public function test_profil_dewan_page_hides_empty_komisi_sections(): void
    {
        ProfilDewan::query()->update(['status' => 'Selesai']);

        $active = Period::query()->where('is_active', true)->firstOrFail();

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Ketua Tunggal',
            'nim' => '99999997',
            'jabatan' => 'Ketua Umum',
            'periode' => $active->name,
            'status' => 'Aktif',
        ]);

        $this->get(route('profil-dewan.index'))
            ->assertOk()
            ->assertSee('Ketua Tunggal')
            ->assertDontSee('Komisi I')
            ->assertDontSee('Komisi IV');
    }

    public function test_profil_dewan_page_shows_archived_period_on_request(): void
    {
        $active = Period::query()->where('is_active', true)->firstOrFail();
        $arsip = Period::query()->where('is_active', false)->firstOrFail();

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Ketua Aktif',
            'nim' => '99999992',
            'jabatan' => 'Ketua Umum',
            'periode' => $active->name,
            'status' => 'Aktif',
        ]);

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Ketua Arsip',
            'nim' => '99999995',
            'jabatan' => 'Ketua Umum',
            'periode' => $arsip->name,
            'status' => 'Selesai',
        ]);

        $this->get(route('profil-dewan.index', ['periode' => $arsip->name]))
            ->assertOk()
            ->assertSee('Ketua Arsip')
            ->assertDontSee('Ketua Aktif');

        $this->get(route('profil-dewan.index'))
            ->assertOk()
            ->assertSee('Ketua Aktif')
            ->assertDontSee('Ketua Arsip');
    }

    public function test_page_puts_ketua_komisi_in_pimpinan_and_the_rest_in_anggota(): void
    {
        $active = Period::query()->where('is_active', true)->firstOrFail();

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Ketua Commission Tiga',
            'nim' => '99999994',
            'jabatan' => 'Ketua Komisi III',
            'periode' => $active->name,
            'status' => 'Aktif',
        ]);

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Anggota Commission Dua',
            'nim' => '99999993',
            'jabatan' => 'Anggota Komisi II',
            'periode' => $active->name,
            'status' => 'Aktif',
        ]);

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Sekjen Uji',
            'nim' => '99999998',
            'jabatan' => 'Sekretaris Jenderal',
            'periode' => $active->name,
            'status' => 'Aktif',
        ]);

        // Pimpinan (Ketum, Sekjen, Ketua Komisi) tampil sebelum Anggota.
        $this->get(route('profil-dewan.index'))
            ->assertOk()
            ->assertSee('id="pimpinan"', false)
            ->assertSee('id="anggota"', false)
            ->assertSeeInOrder(['Sekjen Uji', 'Ketua Commission Tiga', 'Anggota Commission Dua'])
            ->assertDontSee('id="komisi-2"', false);
    }

    public function test_pimpinan_dan_anggota_diurutkan_sesuai_jabatan_dan_nomor_komisi(): void
    {
        $active = Period::query()->where('is_active', true)->firstOrFail();

        // Sengaja dibuat acak: urutan tampil harus mengikuti jabatan dan
        // nomor komisi/wakil, bukan urutan data masuk atau nama saja.
        // Nomor Arab dan Romawi sama-sama berlaku, dan komisi boleh lebih dari 4.
        $data = [
            ['Intan Ketua Komisi Empat', 'Ketua Komisi IV'],
            ['Dedi Wakil Dua Uji', 'Wakil Ketua Umum 2'],
            ['Made Anggota Tiga', 'Anggota Komisi III'],
            ['Bima Ketua Umum Uji', 'Ketua Umum'],
            ['Fajar Ketua Komisi Satu', 'Ketua Komisi I'],
            ['Citra Wakil Satu Uji', 'Wakil Ketua Umum 1'],
            ['Kiki Anggota Satu', 'Anggota Komisi I'],
            ['Joko Ketua Komisi Lima', 'Ketua Komisi 5'],
            ['Eka Wakil Tiga Uji', 'Wakil Ketua Umum III'],
            ['Lala Anggota Dua', 'Anggota Komisi 2'],
            ['Gita Ketua Komisi Dua', 'Ketua Komisi II'],
            ['Aldi Anggota Satu', 'Anggota Komisi I'],
            ['Hadi Ketua Komisi Tiga', 'Ketua Komisi III'],
            ['Omar Anggota Sepuluh', 'Anggota Komisi 10'],
            ['Ayu Wakil Umum Uji', 'Wakil Ketua Umum'],
            ['Nina Anggota Lima', 'Anggota Komisi V'],
        ];

        foreach ($data as $i => [$nama, $jabatan]) {
            ProfilDewan::query()->create([
                'nama_lengkap' => $nama,
                'nim' => '77777'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'jabatan' => $jabatan,
                'periode' => $active->name,
                'status' => 'Aktif',
            ]);
        }

        // Pimpinan: Ketua Umum, Wakil Ketua Umum (biasa, 1, 2, 3), Ketua Komisi 1-5.
        // Anggota: per nomor komisi (1, 2, 3, 5, 10), di dalam komisi yang sama urut nama.
        $this->get(route('profil-dewan.index'))
            ->assertOk()
            ->assertSeeInOrder([
                'Bima Ketua Umum Uji',
                'Ayu Wakil Umum Uji',
                'Citra Wakil Satu Uji',
                'Dedi Wakil Dua Uji',
                'Eka Wakil Tiga Uji',
                'Fajar Ketua Komisi Satu',
                'Gita Ketua Komisi Dua',
                'Hadi Ketua Komisi Tiga',
                'Intan Ketua Komisi Empat',
                'Joko Ketua Komisi Lima',
                'Aldi Anggota Satu',
                'Kiki Anggota Satu',
                'Lala Anggota Dua',
                'Made Anggota Tiga',
                'Nina Anggota Lima',
                'Omar Anggota Sepuluh',
            ]);
    }

    public function test_profil_dewan_detail_lists_every_task_from_the_database(): void
    {
        $active = Period::query()->where('is_active', true)->firstOrFail();

        ProfilDewan::query()->create([
            'nama_lengkap' => 'Sekretaris Uji',
            'nim' => '99999996',
            'jabatan' => 'Sekretaris Jenderal',
            'periode' => $active->name,
            'status' => 'Aktif',
            'tugas_wewenang' => "Tugas pertama untuk uji.\nTugas kedua untuk uji.",
        ]);

        $this->get(route('profil-dewan.detail', '99999996'))
            ->assertOk()
            ->assertSee('Tugas pertama untuk uji.')
            ->assertSee('Tugas kedua untuk uji.');
    }

    public function test_archived_profil_without_nim_is_clickable_and_opens_by_id(): void
    {
        $arsip = Period::query()->where('is_active', false)->firstOrFail();

        $profil = ProfilDewan::query()->create([
            'nama_lengkap' => 'Anggota Arsip Tanpa NIM',
            'nim' => null,
            'jabatan' => 'Anggota Komisi I',
            'periode' => $arsip->name,
            'status' => 'Selesai',
        ]);

        // Kartu periode lama harus berupa link detail (fallback id), bukan div statis.
        $this->get(route('profil-dewan.index', ['periode' => $arsip->name]))
            ->assertOk()
            ->assertSee(route('profil-dewan.detail', $profil->id), false);

        $this->get(route('profil-dewan.detail', $profil->id))
            ->assertOk()
            ->assertSee('Anggota Arsip Tanpa NIM');
    }
}
