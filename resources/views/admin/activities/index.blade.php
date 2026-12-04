@extends('layouts.admin')

@section('title', 'Dokumentasi Kegiatan')
@section('heading', 'Dokumentasi kegiatan')
@section('subheading', 'Kelola album foto kegiatan dan tautan Google Drive')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.activities.index') }}" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama kegiatan…"
                   class="w-60 rounded-lg border border-slate-300 px-3 py-2 text-sm">

            <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Cari
            </button>
        </form>

        <a href="{{ route('admin.activities.create') }}"
           class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">
            Dokumentasi baru
        </a>
    </div>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        @if ($activities->isEmpty())
            <p class="p-10 text-center text-sm text-slate-500">Belum ada dokumentasi kegiatan.</p>
        @else
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Kegiatan</th>
                        <th class="px-5 py-3 font-medium">Tautan Drive</th>
                        <th class="px-5 py-3 font-medium">Urutan</th>
                        <th class="px-5 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($activities as $activity)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-14 w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                                        @if ($activity->thumbnail_url)
                                            <img src="{{ $activity->thumbnail_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <span class="text-[10px] text-slate-400">Tanpa foto</span>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <a href="{{ route('admin.activities.edit', $activity) }}" class="block truncate font-medium text-slate-900 hover:text-brand-700">
                                            {{ $activity->title }}
                                        </a>
                                        <p class="text-xs text-slate-500">/dokumentasi-kegiatan/{{ $activity->slug }}</p>
                                        @if ($activity->description)
                                            <p class="mt-0.5 max-w-md truncate text-xs text-slate-500">{{ strip_tags($activity->description) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ $activity->drive_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-700 hover:underline">
                                    Buka Drive
                                    <span aria-hidden="true">↗</span>
                                </a>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $activity->sort_order }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('documentation.show', $activity) }}" target="_blank" rel="noopener"
                                       class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-50">
                                        Lihat
                                    </a>

                                    <a href="{{ route('admin.activities.edit', $activity) }}"
                                       class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-50">
                                        Ubah
                                    </a>

                                    <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}"
                                          data-confirm="Hapus dokumentasi &quot;{{ $activity->title }}&quot;?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-xs text-red-600 hover:bg-red-50">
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

    <div class="mt-6">{{ $activities->links() }}</div>
@endsection
