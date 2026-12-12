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
     * Urutan tampilan jabatan pimpinan, dari yang paling tinggi.
     *
     * @var array<int, string>
     */
    private const URUTAN_PIMPINAN = ['wakil ketua umum', 'ketua umum', 'sekretaris jenderal', 'ketua komisi'];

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

        // Pimpinan: Ketua Umum, Sekretaris Jenderal, dan Ketua Komisi. Sisanya anggota.
        $pimpinan = $profils
            ->filter(fn (ProfilDewan $profil) => $this->adalahPimpinan($profil->jabatan))
            ->sortBy(fn (ProfilDewan $profil) => $this->urutanPimpinan($profil->jabatan)
                .'|'.($this->nomorKomisi($profil->jabatan) ?? 0)
                .'|'.$profil->nama_lengkap)
            ->values();

        $anggota = $profils
            ->reject(fn (ProfilDewan $profil) => $this->adalahPimpinan($profil->jabatan))
            ->sortBy('nama_lengkap')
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
     * Nomor komisi dari jabatan, null bila jabatan bukan komisi.
     */
    private function nomorKomisi(?string $jabatan): ?int
    {
        if (! preg_match('/komisi\s*(iv|iii|ii|i|4|3|2|1)\b/i', (string) $jabatan, $cocok)) {
            return null;
        }

        return match (strtolower($cocok[1])) {
            'i', '1' => 1,
            'ii', '2' => 2,
            'iii', '3' => 3,
            'iv', '4' => 4,
        };
    }

    private function adalahPimpinan(?string $jabatan): bool
    {
        $jabatan = strtolower((string) $jabatan);

        return str_contains($jabatan, 'ketua umum')
            || str_contains($jabatan, 'sekretaris jenderal')
            || str_contains($jabatan, 'ketua komisi');
    }

    /**
     * Urutan tampilan jabatan pimpinan.
     */
    private function urutanPimpinan(?string $jabatan): int
    {
        $jabatan = strtolower((string) $jabatan);

        foreach (self::URUTAN_PIMPINAN as $urut => $kata) {
            if (str_contains($jabatan, $kata)) {
                return $urut;
            }
        }

        return count(self::URUTAN_PIMPINAN);
    }
}
