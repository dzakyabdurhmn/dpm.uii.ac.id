@extends('layouts.admin')

@php
    $isEdit = $product->exists;
@endphp

@section('title', $isEdit ? 'Sunting PDKM' : 'Versi PDKM Baru')
@section('heading', $isEdit ? 'Sunting Versi PDKM' : 'Versi PDKM Baru')
@section('subheading', 'Kelola naskah konstitusi PDKM — edisi, status, dan berkas PDF')

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route('admin.pdkm.update', $product) : route('admin.pdkm.store') }}"
          enctype="multipart/form-data"
          class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5">
            <div>
                <label for="edition" class="block text-xs font-medium text-slate-600">Edisi <span class="text-red-500">*</span></label>
                <input id="edition" name="edition" type="text" required
                       value="{{ old('edition', $product->edition) }}"
                       placeholder="Contoh: Perubahan Ke-1"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-400">Label edisi naskah, mis. "Naskah Asli" atau "Perubahan Ke-1".</p>
            </div>

            <div>
                <label for="title" class="block text-xs font-medium text-slate-600">Judul / Pokok Peraturan <span class="text-red-500">*</span></label>
                <input id="title" name="title" type="text" required
                       value="{{ old('title', $product->title) }}"
                       placeholder="Peraturan Dasar Keluarga Mahasiswa UII"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="slug" class="block text-xs font-medium text-slate-600">Slug</label>
                <input id="slug" name="slug" type="text"
                       value="{{ old('slug', $product->slug) }}"
                       placeholder="otomatis"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-400">Digunakan untuk URL. Kosongkan untuk dihasilkan otomatis dari judul.</p>
            </div>

            <div>
                <label for="description" class="block text-xs font-medium text-slate-600">Ringkasan</label>
                <textarea id="description" name="description" rows="3"
                          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $product->description) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">Deskripsi singkat tentang isi naskah ini.</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Berkas</p>

                @if ($isEdit && $product->file_path)
                    <p class="mt-2 text-xs text-slate-600">
                        Berkas saat ini:
                        <a href="{{ asset($product->file_path) }}" target="_blank" rel="noopener"
                           class="font-medium text-[#0B3C8D] hover:underline">{{ basename($product->file_path) }}</a>
                    </p>
                @endif

                <label for="file" class="mt-3 block text-xs font-medium text-slate-600">
                    Berkas PDKM (wajib, PDF/DOC/DOCX, maks 20 MB)
                </label>
                <input id="file" name="file" type="file" accept=".pdf,.doc,.docx"
                       class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-500">
                    Dokumen disimpan di server (public/uploads). Tautan eksternal tidak diperbolehkan.
                </p>
            </div>
        </div>

        <div class="space-y-5">
            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
                <div>
                    <label for="period_id" class="block text-xs font-medium text-slate-600">Periode Kepengurusan</label>
                    <select id="period_id" name="period_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Tidak terkait periode</option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}"
                                    @selected((string) old('period_id', $product->period_id) === (string) $period->id)>
                                {{ $period->name }}{{ $period->is_active ? ' — berjalan' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-400">Opsional untuk PDKM.</p>
                </div>

                <div>
                    <label for="amends_id" class="block text-xs font-medium text-slate-600">Perubahan Atas (Opsional)</label>
                    <select id="amends_id" name="amends_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Bukan perubahan</option>
                        @foreach ($amendableOptions as $option)
                            <option value="{{ $option->id }}"
                                    @selected((string) old('amends_id', $product->amends_id) === (string) $option->id)>
                                {{ $option->edition ?: $option->title }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-400">Pilih naskah PDKM yang diubah oleh versi ini.</p>
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-medium text-slate-600">Urutan Tampilan</label>
                    <input id="sort_order" name="sort_order" type="number" min="0"
                           value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                           class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="status" class="block text-xs font-medium text-slate-600">Status Keberlakuan</label>
                    <select id="status" name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="aktif" @selected(old('status', $product->status ?? 'aktif') === 'aktif')>Aktif / Berlaku</option>
                        <option value="tidak_aktif" @selected(old('status', $product->status ?? 'aktif') === 'tidak_aktif')>Tidak Aktif / Dicabut</option>
                    </select>
                </div>

                <label class="flex items-start gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="is_published" value="1"
                           @checked(old('is_published', $product->is_published ?? true))
                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#0B3C8D]">
                    <span>Tampilkan di halaman produk hukum</span>
                </label>
            </div>

            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('admin.pdkm.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Batal</a>
                <button type="submit"
                        class="rounded-lg bg-[#0B2A5B] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173480]">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Versi PDKM' }}
                </button>
            </div>
        </div>
    </form>
@endsection