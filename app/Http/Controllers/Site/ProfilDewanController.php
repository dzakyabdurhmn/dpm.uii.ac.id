<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Period;
use App\Models\ProfilDewan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilDewanController extends Controller
{
    /**
     * List semua pimpinan dan komisi Dewan (halaman utama profil-dewan).
     */
    public function index(Request $request): View
    {
        $periode = Period::query()->where('name', $request->query('periode'))->first() ?? Period::active();

        $profils = ProfilDewan::query()
            ->when($periode, fn ($query) => $query->where('periode', $periode->name))
            // Periode aktif hanya memuat anggota yang masih aktif; arsip periode lama memuat seluruh anggotanya.
            ->when(! $periode || $periode->is_active, fn ($query) => $query->where('status', 'Aktif'))
            ->get();

        // Pimpinan: Ketua Umum, Wakil Ketua Umum (1, 2, 3, ...), Sekretaris Jenderal,
        // lalu Ketua Komisi sesuai nomor komisinya (1, 2, 3, ... tanpa batas).
        // Sisanya anggota, diurutkan per nomor komisi lalu nama.
        $pimpinan = $profils
            ->filter(fn (ProfilDewan $profil) => $this->adalahPimpinan($profil->jabatan))
            ->sortBy(fn (ProfilDewan $profil) => [
                $this->urutanPimpinan($profil->jabatan),
                $this->nomorUrutPimpinan($profil),
                $profil->nama_lengkap,
            ])
            ->values();

        $anggota = $profils
            ->reject(fn (ProfilDewan $profil) => $this->adalahPimpinan($profil->jabatan))
            ->sortBy(fn (ProfilDewan $profil) => [
                $this->nomorKomisi($profil->jabatan) ?? PHP_INT_MAX,
                $profil->nama_lengkap,
            ])
            ->values();

        return view('site.profil-dewan-list', [
            'periode' => $periode,
            'periodePilihan' => Period::query()
                ->whereIn('name', ProfilDewan::query()->distinct()->pluck('periode'))
                ->orderByDesc('name')
                ->get(),
            'pimpinan' => $pimpinan,
            'anggota' => $anggota,
        ]);
    }

    /**
     * Detail profil Dewan per individu.
     */
    public function show(string $identifier): View
    {
        // Arsip periode lama belum punya NIM; kartu mereka memakai id sebagai alamat detail.
        $profil = ProfilDewan::where('nim', $identifier)->first()
            ?? (ctype_digit($identifier) ? ProfilDewan::find($identifier) : null)
            ?? abort(404, 'Profil Dewan tidak ditemukan.');

        return view('site.profil-dewan-detail', compact('profil'));
    }

    /**
     * Nomor komisi dari jabatan ("Komisi II", "Komisi 5", ...), null bila
     * jabatan bukan komisi atau nomornya tidak ditulis. Jumlah komisi
     * tidak dibatasi; nomor Arab maupun Romawi sama-sama dibaca.
     */
    private function nomorKomisi(?string $jabatan): ?int
    {
        return $this->nomorSetelahKata((string) $jabatan, 'komisi');
    }

    /**
     * Nomor urut di dalam golongan pimpinan yang sama: nomor Wakil Ketua
     * Umum (1, 2, 3, ...; tanpa nomor berarti wakil biasa, paling depan)
     * atau nomor komisi untuk Ketua Komisi (tanpa nomor paling akhir).
     */
    private function nomorUrutPimpinan(ProfilDewan $profil): int
    {
        return match ($this->urutanPimpinan($profil->jabatan)) {
            1 => $this->nomorSetelahKata((string) $profil->jabatan, 'wakil ketua umum') ?? 0,
            3 => $this->nomorKomisi($profil->jabatan) ?? PHP_INT_MAX,
            default => 0,
        };
    }

    /**
     * Angka yang ditulis tepat setelah kata tertentu pada jabatan, dalam
     * bentuk Arab ("Komisi 10") maupun Romawi ("Komisi X").
     */
    private function nomorSetelahKata(string $jabatan, string $kata): ?int
    {
        $pola = '/\b'.preg_quote($kata, '/').'\s*[-#]?\s*(\d+|[ivxlcdm]+)\b/i';

        if (! preg_match($pola, $jabatan, $cocok)) {
            return null;
        }

        return ctype_digit($cocok[1])
            ? (int) $cocok[1]
            : $this->romawiKeAngka($cocok[1]);
    }

    private function romawiKeAngka(string $romawi): int
    {
        $nilai = ['i' => 1, 'v' => 5, 'x' => 10, 'l' => 50, 'c' => 100, 'd' => 500, 'm' => 1000];

        $angka = 0;
        $maks = 0;

        foreach (array_reverse(str_split(strtolower($romawi))) as $huruf) {
            $nilaiHuruf = $nilai[$huruf] ?? 0;
            $angka += $nilaiHuruf < $maks ? -$nilaiHuruf : $nilaiHuruf;
            $maks = max($maks, $nilaiHuruf);
        }

        return $angka;
    }

    private function adalahPimpinan(?string $jabatan): bool
    {
        $jabatan = strtolower((string) $jabatan);

        // "wakil ketua umum" ikut tertangkap oleh "ketua umum".
        return str_contains($jabatan, 'ketua umum')
            || str_contains($jabatan, 'sekretaris jend')
            || str_contains($jabatan, 'ketua komisi');
    }

    /**
     * Urutan tampilan jabatan pimpinan: Ketua Umum, Wakil Ketua Umum,
     * Sekretaris Jenderal, lalu Ketua Komisi.
     */
    private function urutanPimpinan(?string $jabatan): int
    {
        $jabatan = strtolower((string) $jabatan);

        // Wakil Ketua Umum harus dicek lebih dulu: namanya memuat "ketua umum".
        if (str_contains($jabatan, 'wakil ketua umum')) {
            return 1;
        }

        if (str_contains($jabatan, 'ketua umum')) {
            return 0;
        }

        if (str_contains($jabatan, 'sekretaris jend')) {
            return 2;
        }

        if (str_contains($jabatan, 'ketua komisi')) {
            return 3;
        }

        return 4;
    }
}
