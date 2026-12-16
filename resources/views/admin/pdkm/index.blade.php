@extends('layouts.admin')

@section('title', 'PDKM — Manajemen Konstitusi')
@section('heading', 'Manajemen PDKM')
@section('subheading', 'Versi naskah konstitusi Keluarga Mahasiswa UII (arsip dan perubahan)')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('admin.pdkm.index') }}" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $search }}"
                   placeholder="Cari judul naskah PDKM…"
                   class="w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Cari
            </button>
        </form>

        <a href="{{ route('admin.pdkm.create') }}"
           class="rounded-lg bg-[#0B2A5B] px-4 py-2 text-sm font-semibold text-white hover:bg-[#173480]">
            Versi PDKM baru
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        @if ($products->isEmpty())
            <p class="p-10 text-center text-sm text-slate-500">Belum ada versi naskah PDKM.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm pdkm-table">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Versi</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Judul / Pokok Peraturan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status Keberlakuan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mekanisme</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Berkas</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($products as $product)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-5 py-3">
                                    <div class="font-medium text-slate-900">
                                        {{ $product->edition ?: ('Ke-'.($product->number ?: '-')) }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ $product->period ? $product->period->name : '-' }}
                                        @if ($product->year)
                                            · {{ $product->year }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.pdkm.edit', $product) }}"
                                       class="font-medium text-slate-900 hover:text-[#0B3C8D]">
                                        {{ $product->title }}
                                    </a>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $product->extension }}
                                        @if ($product->amends)
                                            · perubahan atas {{ $product->amends->heading }}
                                        @endif
                                    </p>
                                </td>
                                <td class="px-5 py-3">
                                    <span @class([
                                        'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase',
                                        'bg-emerald-50 text-emerald-700 border border-emerald-100' => $product->status === 'aktif',
                                        'bg-slate-100 text-slate-600 border border-slate-200' => $product->status !== 'aktif',
                                    ])>
                                        @if ($product->status === 'aktif')
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Berlaku
                                        @else
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Tidak Berlaku
                                        @endif
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-slate-600">
                                    {{ $product->amends ? 'Amandemen (Pasal 56)' : 'Kodifikasi Awal' }}
                                </td>
                                <td class="px-5 py-3">
                                    @if ($product->hasFile())
                                        <a href="{{ route('legal-products.download', $product) }}"
                                           target="_blank" rel="noopener"
                                           class="text-xs font-medium text-[#0B3C8D] hover:underline">
                                            Unduh {{ $product->extension }}
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum diunggah</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.pdkm.edit', $product) }}"
                                           class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs text-slate-600 hover:bg-slate-50">
                                            Sunting
                                        </a>

                                        <form method="POST" action="{{ route('admin.pdkm.destroy', $product) }}"
                                              data-confirm="Hapus versi PDKM &quot;{{ $product->heading }}&quot;?">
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
            </div>

            <div class="mt-6 flex justify-end">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection