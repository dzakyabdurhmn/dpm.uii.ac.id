<?php

namespace Tests\Feature;

use App\Models\Period;
use App\Models\ProfilDewan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfilDewanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
        $this->seed();
        $this->admin = User::query()->firstOrFail();
    }

    public function test_admin_can_create_a_profil_with_separate_index_and_detail_photos(): void
    {
        $periode = Period::query()->where('is_active', true)->firstOrFail();

        // Form memakai pemilih media: berkas diunggah lewat /admin/media lebih dulu,
        // lalu path-nya dikirim sebagai hidden input foto_path / foto_detail_path.
        $this->actingAs($this->admin)
            ->post(route('admin.profil-dewan.store'), [
                'nama_lengkap' => 'Anggota Profil Uji',
                'nim' => '99887766',
                'jabatan' => 'Ketua Komisi IV',
                'periode' => $periode->name,
                'status' => 'Aktif',
                'tugas_wewenang' => "Poin tugas pertama.\nPoin tugas kedua.",
                'foto_path' => 'uploads/2026/12/kartu.jpg',
                'foto_detail_path' => 'uploads/2026/12/detail.jpg',
            ])
            ->assertRedirect();

        $profil = ProfilDewan::query()->where('nim', '99887766')->firstOrFail();

        $this->assertSame('uploads/2026/12/kartu.jpg', $profil->foto_path);
        $this->assertSame('uploads/2026/12/detail.jpg', $profil->foto_detail_path);

        // Halaman publik memakai foto utama di kartu dan foto detail di halaman detail.
        $this->get(route('profil-dewan.index'))->assertOk()->assertSee(asset($profil->foto_path), false);
        $this->get(route('profil-dewan.detail', '99887766'))
            ->assertOk()
            ->assertSee(asset($profil->foto_detail_path), false)
            ->assertSee('Poin tugas pertama.')
            ->assertSee('Poin tugas kedua.');

        // Tombol "Hapus" mengirim string kosong; kolom harus kembali NULL.
        $this->actingAs($this->admin)
            ->put(route('admin.profil-dewan.update', $profil), [
                'nama_lengkap' => $profil->nama_lengkap,
                'nim' => $profil->nim,
                'jabatan' => $profil->jabatan,
                'periode' => $profil->periode,
                'status' => $profil->status,
                'foto_path' => '',
                'foto_detail_path' => '',
            ])
            ->assertRedirect();

        $this->assertNull($profil->fresh()->foto_path);
        $this->assertNull($profil->fresh()->foto_detail_path);
    }

    public function test_photo_paths_survive_an_update_that_does_not_touch_them(): void
    {
        $profil = ProfilDewan::query()->create([
            'nama_lengkap' => 'Profil Berfoto',
            'nim' => '99887799',
            'jabatan' => 'Anggota Komisi I',
            'periode' => Period::active()?->name ?? '2025/2026',
            'status' => 'Aktif',
            'foto_path' => 'uploads/2026/12/lama.jpg',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.profil-dewan.update', $profil), [
                'nama_lengkap' => 'Profil Berfoto',
                'nim' => '99887799',
                'jabatan' => 'Anggota Komisi II',
                'periode' => $profil->periode,
                'status' => 'Aktif',
                'foto_path' => 'uploads/2026/12/lama.jpg',
            ])
            ->assertRedirect();

        $this->assertSame('uploads/2026/12/lama.jpg', $profil->fresh()->foto_path);
    }

    public function test_detail_page_prompts_when_tasks_are_empty(): void
    {
        ProfilDewan::query()->create([
            'nama_lengkap' => 'Anggota Tanpa Tugas',
            'nim' => '99887755',
            'jabatan' => 'Anggota Komisi III',
            'periode' => Period::active()?->name ?? '2025/2026',
            'status' => 'Aktif',
        ]);

        $this->get(route('profil-dewan.detail', '99887755'))
            ->assertOk()
            ->assertSee('Tugas, wewenang, dan tanggung jawab belum diisi.')
            ->assertDontSee('Memimpin dan mengoordinasikan kerja komisi sesuai pembagian tugas.');
    }

    public function test_admin_can_update_and_delete_a_profil(): void
    {
        $profil = ProfilDewan::query()->create([
            'nama_lengkap' => 'Profil Lama',
            'nim' => '99887744',
            'jabatan' => 'Anggota Komisi I',
            'periode' => Period::active()?->name ?? '2025/2026',
            'status' => 'Aktif',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.profil-dewan.update', $profil), [
                'nama_lengkap' => 'Profil Baru',
                'nim' => '99887744',
                'jabatan' => 'Sekretaris Jenderal',
                'periode' => $profil->periode,
                'status' => 'Aktif',
            ])
            ->assertRedirect(route('admin.profil-dewan.edit', $profil));

        $this->assertSame('Profil Baru', $profil->fresh()->nama_lengkap);

        $this->actingAs($this->admin)
            ->delete(route('admin.profil-dewan.destroy', $profil))
            ->assertRedirect(route('admin.profil-dewan.index'));

        $this->assertDatabaseMissing('profil_dewans', ['id' => $profil->id]);
    }

    public function test_nim_must_be_unique(): void
    {
        ProfilDewan::query()->create([
            'nama_lengkap' => 'Profil Pertama',
            'nim' => '99887733',
            'jabatan' => 'Anggota Komisi II',
            'periode' => Period::active()?->name ?? '2025/2026',
            'status' => 'Aktif',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.profil-dewan.store'), [
                'nama_lengkap' => 'Profil Kedua',
                'nim' => '99887733',
                'jabatan' => 'Anggota Komisi II',
                'periode' => Period::active()?->name ?? '2025/2026',
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('nim');
    }
}
