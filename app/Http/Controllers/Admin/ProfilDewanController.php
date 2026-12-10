<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfilDewanRequest;
use App\Models\Period;
use App\Models\ProfilDewan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

        $data['foto_path'] = $this->simpanFoto($request, 'foto', (string) Str::slug($request->input('nama_lengkap')), 'foto');
        $data['foto_detail_path'] = $this->simpanFoto($request, 'foto_detail', (string) Str::slug($request->input('nama_lengkap')), 'foto-detail');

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
        $data = $request->validated();
        $slug = (string) Str::slug($request->input('nama_lengkap'));

        if ($request->hasFile('foto')) {
            $this->hapusFoto($profilDewan->foto_path);
            $data['foto_path'] = $this->simpanFoto($request, 'foto', $slug, 'foto');
        }

        if ($request->hasFile('foto_detail')) {
            $this->hapusFoto($profilDewan->foto_detail_path);
            $data['foto_detail_path'] = $this->simpanFoto($request, 'foto_detail', $slug, 'foto-detail');
        }

        $profilDewan->update($data);

        return redirect()
            ->route('admin.profil-dewan.edit', $profilDewan)
            ->with('success', 'Profil '.$profilDewan->nama_lengkap.' berhasil diperbarui.');
    }

    public function destroy(ProfilDewan $profilDewan): RedirectResponse
    {
        $nama = $profilDewan->nama_lengkap;

        $this->hapusFoto($profilDewan->foto_path);
        $this->hapusFoto($profilDewan->foto_detail_path);
        $profilDewan->delete();

        return redirect()
            ->route('admin.profil-dewan.index')
            ->with('success', 'Profil '.$nama.' berhasil dihapus.');
    }

    private function simpanFoto(Request $request, string $field, string $slug, string $jenis): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $path = $file->storeAs(
            'profil-dewan/'.$jenis,
            ($slug !== '' ? $slug.'-' : '').Str::uuid()->toString().'.'.strtolower($file->getClientOriginalExtension() ?: 'jpg'),
            'uploads',
        );

        return 'uploads/'.$path;
    }

    private function hapusFoto(?string $path): void
    {
        if (filled($path) && Str::startsWith($path, 'uploads/')) {
            Storage::disk('uploads')->delete(Str::after($path, 'uploads/'));
        }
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
