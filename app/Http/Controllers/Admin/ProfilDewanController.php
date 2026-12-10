<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfilDewanRequest;
use App\Models\Period;
use App\Models\ProfilDewan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ProfilDewanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $periode = $request->query('periode');

        $profils = ProfilDewan::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('nama_lengkap', 'like', "%{$search}%")
                ->orWhere('nim', 'like', "%{$search}%")
                ->orWhere('jabatan', 'like', "%{$search}%")))
            ->when(filled($periode), fn ($query) => $query->where('periode', $periode))
            ->orderByDesc('periode')
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.profil-dewan.index', [
            'profils' => $profils,
            'search' => $search,
            'periode' => $periode,
            'periodePilihan' => $this->periodePilihan(),
        ]);
    }

    public function create(): View
    {
        return view('admin.profil-dewan.form', [
            'profil' => new ProfilDewan([
                'periode' => $this->periodeKerja(),
                'status' => ProfilDewan::STATUS[0],
                'unit_kerja' => 'Dewan Permusyawaratan Mahasiswa',
            ]),
            'periodePilihan' => $this->periodePilihan(),
        ]);
    }

    public function store(ProfilDewanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $profil = ProfilDewan::query()->create($data);

        return redirect()
            ->route('admin.profil-dewan.edit', $profil)
            ->with('success', 'Profil '.$profil->nama_lengkap.' berhasil ditambahkan.');
    }

    public function edit(ProfilDewan $profilDewan): View
    {
        return view('admin.profil-dewan.form', [
            'profil' => $profilDewan,
            'periodePilihan' => $this->periodePilihan(),
        ]);
    }

    public function update(ProfilDewanRequest $request, ProfilDewan $profilDewan): RedirectResponse
    {
        $profilDewan->update($request->validated());

        return redirect()
            ->route('admin.profil-dewan.edit', $profilDewan)
            ->with('success', 'Profil '.$profilDewan->nama_lengkap.' berhasil diperbarui.');
    }

    public function destroy(ProfilDewan $profilDewan): RedirectResponse
    {
        $nama = $profilDewan->nama_lengkap;

        // Berkas foto dikelola di menu Media, jadi tidak ikut dihapus di sini.
        $profilDewan->delete();

        return redirect()
            ->route('admin.profil-dewan.index')
            ->with('success', 'Profil '.$nama.' berhasil dihapus.');
    }

    /**
     * @return Collection<int, string>
     */
    private function periodePilihan()
    {
        return Period::query()
            ->orderByDesc('name')
            ->pluck('name')
            ->merge(ProfilDewan::query()->distinct()->pluck('periode'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();
    }

    /**
     * Periode kerja admin di header dipakai sebagai nilai awal form.
     */
    private function periodeKerja(): string
    {
        return Period::query()->where('id', (int) session('admin_period_id'))->value('name')
            ?? Period::active()?->name
            ?? (Period::query()->orderByDesc('name')->value('name') ?? '');
    }
}
