@php
    /**
     * Pemilih foto memakai media picker di resources/js/app.js: unggahan nyata
     * lewat /admin/media, lalu path-nya disimpan ke input tersembunyi.
     *
     * @var string $name    nama input tersembunyi (foto_path / foto_detail_path)
     * @var string $label   judul kolom
     * @var string $hint    keterangan singkat
     * @var string|\Illuminate\Http\UploadedFile|null $value  path foto yang tersimpan
     */
    $path = is_string($value ?? null) ? $value : null;
@endphp

<div>
    <p class="text-xs font-medium text-slate-600">{{ $label }}</p>
    <div class="mt-2" data-media-picker>
        <input type="hidden" name="{{ $name }}" data-media-input value="{{ $path }}">

        <div class="flex items-start gap-3">
            <div class="flex h-28 w-24 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                <img data-media-preview src="{{ $path ? asset($path) : '' }}" alt=""
                     @class(['h-full w-full object-cover', 'hidden' => ! $path])>
                <span data-media-placeholder @class(['px-2 text-center text-xs text-slate-400', 'hidden' => (bool) $path])>
                    Belum ada
                </span>
            </div>

            <div class="space-y-2">
                <button type="button" data-media-button
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Unggah gambar
                </button>
                <button type="button" data-media-clear
                        @class(['rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50', 'hidden' => ! $path])>
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <p class="mt-2 text-xs text-slate-400">{{ $hint }}</p>
    @error($name) <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>
