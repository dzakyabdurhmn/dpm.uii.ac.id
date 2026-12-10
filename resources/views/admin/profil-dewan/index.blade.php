@extends('layouts.admin')

@section('title', 'Profil Dewan')
@section('heading', 'Profil Dewan')
@section('subheading', 'Profil yang tampil di halaman publik /profil-dewan beserta foto dan tugasnya')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.profil-dewan.index') }}" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, atau jabatan…"
                   class="w-60 rounded-lg border border-slate-300 px-3 py-2 text-sm">

            <select name="periode" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua periode</option>
                @foreach ($periodePilihan as $pilihan)
                    <option value="{{ $pilihan }}" @selected($periode === $pilihan)>{{ $pilihan }}</option>
                @endforeach
            </select>

            <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.profil-dewan.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-[#0B3C8D] px-4 py-2 text-sm font-semibold text-white hover:bg-[#08285C]">
            <span aria-hidden="true">+</span> Tambah profil dewan
        </a>
    </div>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        @if ($profils->isEmpty())
            <p class="p-10 text-center text-sm text-slate-500">
                Belum ada profil dewan yang cocok dengan filter ini.
            </p>
        @else
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Anggota</th>
                        <th class="px-5 py-3 font-medium">Jabatan</th>
                        <th class="px-5 py-3 font-medium">Periode</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Foto</th>
                        <th class="px-5 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($profils as $profil)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($profil->foto_path)
                                        <img src="{{ asset($profil->foto_path) }}" alt=""
                                             class="h-10 w-8 shrink-0 rounded-md object-cover">
                                    @else
                                        <span class="flex h-10 w-8 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[11px] font-semibold text-slate-500">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($profil->nama_lengkap, 0, 2)) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.profil-dewan.edit', $profil) }}"
                                           class="font-medium text-slate-900 hover:text-[#0B3C8D]">
                                            {{ $profil->nama_lengkap }}
                                        </a>
                                        <p class="text-xs text-slate-500">
                                            @if ($profil->nim) NIM {{ $profil->nim }} @else Tanpa NIM @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $profil->jabatan }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $profil->periode }}</td>
                            <td class="px-5 py-3">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-emerald-50 text-emerald-700' => $profil->status === 'Aktif',
                                    'bg-slate-100 text-slate-600' => $profil->status !== 'Aktif',
                                ])>{{ $profil->status }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex flex-wrap gap-1 text-[11px] font-medium">
                                    <span @class([
                                        'rounded-full px-2 py-0.5',
                                        'bg-emerald-50 text-emerald-700' => filled($profil->foto_path),
                                        'bg-amber-50 text-amber-700' => blank($profil->foto_path),
                                    ])>{{ filled($profil->foto_path) ? 'Utama' : 'Utama belum ada' }}</span>
                                    <span @class([
                                        'rounded-full px-2 py-0.5',
                                        'bg-emerald-50 text-emerald-700' => filled($profil->foto_detail_path),
                                        'bg-amber-50 text-amber-700' => blank($profil->foto_detail_path),
                                    ])>{{ filled($profil->foto_detail_path) ? 'Detail' : 'Detail belum ada' }}</span>
                                </div>
                                @if (blank($profil->foto_detail_path) && filled($profil->foto_path))
                                    <p class="mt-1 text-[11px] text-slate-400">Detail memakai foto utama.</p>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($profil->nim)
                                        <a href="{{ $profil->url() }}" target="_blank" rel="noopener"
                                           class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-50">
                                            Lihat
                                        </a>
                                    @endif

                                    <a href="{{ route('admin.profil-dewan.edit', $profil) }}"
                                       class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-50">
                                        Ubah
                                    </a>

                                    <form method="POST" action="{{ route('admin.profil-dewan.destroy', $profil) }}"
                                          data-confirm="Hapus profil {{ $profil->nama_lengkap }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-red-200 px-2.5 py-1 text-xs text-red-600 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <p class="mt-4 text-xs text-slate-500">
        Menampilkan {{ $profils->count() }} profil. Periode aktif di halaman publik hanya memuat anggota berstatus Aktif.
    </p>
@endsection
