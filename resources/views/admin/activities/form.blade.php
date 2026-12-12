@extends('layouts.admin')

@php
    $isEdit = $activity->exists;
    $selectedImage = old('thumbnail', $activity->thumbnail);
@endphp

@section('title', $isEdit ? 'Ubah dokumentasi kegiatan' : 'Dokumentasi kegiatan baru')
@section('heading', $isEdit ? 'Ubah dokumentasi kegiatan' : 'Dokumentasi kegiatan baru')
@section('subheading', 'Nama kegiatan, deskripsi, foto thumbnail, dan tautan album Google Drive')

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route('admin.activities.update', $activity) : route('admin.activities.store') }}"
          class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5">
            <div>
                <label for="title" class="block text-xs font-medium text-slate-600">Nama kegiatan <span class="text-red-500">*</span></label>
                <input id="title" name="title" type="text" required value="{{ old('title', $activity->title) }}"
                       placeholder="Contoh: Aksi Demo"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="block text-xs font-medium text-slate-600">Slug</label>
                <div class="mt-1 flex items-center rounded-lg border border-slate-300 px-3">
                    <span class="text-xs text-slate-400">/dokumentasi-kegiatan/</span>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $activity->slug) }}"
                           placeholder="otomatis-dari-nama-kegiatan"
                           class="w-full border-0 px-1 py-2 text-sm focus:outline-none focus:ring-0">
                </div>
                <p class="mt-1 text-xs text-slate-400">Kosongkan untuk dibuat otomatis dari nama kegiatan.</p>
                @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-medium text-slate-600">Deskripsi</label>
                <textarea id="description" name="description" rows="5" maxlength="3000"
                          placeholder="Ceritakan kegiatan ini secara singkat…"
                          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $activity->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <label for="drive_url" class="block text-xs font-medium text-slate-600">Link folder Google Drive <span class="text-red-500">*</span></label>
                <input id="drive_url" name="drive_url" type="url" required value="{{ old('drive_url', $activity->drive_url) }}"
                       placeholder="https://drive.google.com/drive/folders/…"
                       class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <p class="mt-2 text-xs text-slate-500">
                    Tempel tautan folder Google Drive yang sudah dibagikan publik
                    (<strong>“Siapa saja yang memiliki link”</strong>). Seluruh isi folder akan tampil pada halaman
                    kegiatan, termasuk isi subfolder dan berkas-berkas di dalamnya.
                </p>
                @error('drive_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-5">
            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
                <div>
                    <p class="text-xs font-medium text-slate-600">Foto thumbnail</p>
                    <div class="mt-2" data-media-picker>
                        <input type="hidden" name="thumbnail" data-media-input value="{{ $selectedImage }}">

                        <div class="flex items-start gap-3">
                            <div class="flex h-32 w-full max-w-[220px] items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                                <img data-media-preview src="{{ $selectedImage ? asset($selectedImage) : '' }}"
                                     alt="" @class(['h-full w-full object-cover', 'hidden' => ! $selectedImage])>
                                <span data-media-placeholder @class(['px-3 text-center text-xs text-slate-400', 'hidden' => (bool) $selectedImage])>
                                    Belum ada thumbnail
                                </span>
                            </div>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <button type="button" data-media-button
                                    class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Unggah gambar
                            </button>
                            <button type="button" data-media-clear
                                    @class(['rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50', 'hidden' => ! $selectedImage])>
                                Hapus
                            </button>
                        </div>

                        <p class="mt-2 text-xs text-slate-400">Gunakan foto yang mewakili kegiatan. Format JPG, PNG, atau WEBP.</p>
                    </div>
                    @error('thumbnail') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-medium text-slate-600">Urutan tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0"
                           value="{{ old('sort_order', $activity->sort_order ?? 0) }}"
                           class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <p class="mt-1 text-xs text-slate-400">Angka lebih kecil tampil lebih dahulu.</p>
                    @error('sort_order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('admin.activities.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Batal</a>
                <button type="submit" class="rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-800">
                    {{ $isEdit ? 'Simpan perubahan' : 'Simpan dokumentasi' }}
                </button>
            </div>
        </div>
    </form>
@endsection
