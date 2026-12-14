<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilDewan extends Model
{
    /**
     * Status keanggotaan. Periode aktif hanya menampilkan anggota berstatus Aktif.
     *
     * @var array<int, string>
     */
    public const STATUS = ['Aktif', 'Cuti', 'Selesai', 'Nonaktif'];

    /**
     * Kontak default DPM UII, dipakai bila profil tidak mengisi kontak sendiri.
     */
    public const DEFAULT_INSTAGRAM = 'https://www.instagram.com/dpmuii';

    public const DEFAULT_LINKEDIN = 'https://www.linkedin.com/company/dpm-uii';

    public const DEFAULT_EMAIL = 'dpm@uii.ac.id';

    protected $fillable = [
        'nama_lengkap',
        'foto_path',
        'foto_detail_path',
        'is_restored',
        'nim',
        'fakultas',
        'program_studi',
        'angkatan',
        'email_kampus',
        'jabatan',
        'unit_kerja',
        'periode',
        'masa_jabatan',
        'status',
        'bio',
        'tugas_wewenang',
        'tugas_tanggung_jawab',
        'instagram',
        'linkedin',
        'email',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_restored' => 'boolean',
    ];

    /**
     * Kontak yang kosong memakai kontak default DPM UII.
     */
    public function getInstagramAttribute(?string $value): string
    {
        return filled($value) ? $value : self::DEFAULT_INSTAGRAM;
    }

    public function getLinkedinAttribute(?string $value): string
    {
        return filled($value) ? $value : self::DEFAULT_LINKEDIN;
    }

    public function getEmailAttribute(?string $value): string
    {
        return filled($value) ? $value : self::DEFAULT_EMAIL;
    }

    /**
     * Foto kartu di halaman Profil Dewan. Kosong berarti inisial nama dipakai.
     */
    public function fotoIndexUrl(): ?string
    {
        return $this->foto_path ? asset($this->foto_path) : null;
    }

    /**
     * Foto besar di halaman detail profil; kosongkan untuk memakai foto kartu.
     */
    public function fotoDetailUrl(): ?string
    {
        return $this->foto_detail_path ? asset($this->foto_detail_path) : $this->fotoIndexUrl();
    }

    /**
     * Daftar tugas, wewenang, dan tanggung jawab, satu poin per baris.
     *
     * @return array<int, string>
     */
    public function daftarTugas(): array
    {
        $poin = preg_split('/\R/u', (string) $this->tugas_wewenang) ?: [];

        // Penulisan cepat dengan tanda hubung/bullet/nomor di awal baris tetap dibaca sebagai satu poin.
        $poin = array_map(fn (string $baris): string => trim(preg_replace('/^\s*(?:[-*•]|\d+[.)])\s*/u', '', $baris) ?? ''), $poin);

        return array_values(array_filter($poin, fn (string $baris): bool => $baris !== ''));
    }

    public function url(): string
    {
        // NIM kosong (arsip lama) memakai id agar kartu tetap bisa diklik ke detail.
        return route('profil-dewan.detail', $this->nim ?: $this->id);
    }
}
