@extends('layouts.admin')

@php
    $isEdit = $profil->exists;
@endphp

@section('title', $isEdit ? 'Ubah profil '.$profil->nama_lengkap : 'Tambah profil dewan')
@section('heading', $isEdit ? 'Ubah profil '.$profil->nama_lengkap : 'Tambah profil dewan')
@section('subheading', $isEdit
    ? 'Tampil di /profil-dewan/'.$profil->nim
    : 'Profil ini tampil di halaman publik Profil Dewan dan halaman detailnya')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.profil-dewan.index') }}" class="text-sm font-medium text-slate-600 hover:text-[#0B3C8D]">
            ← Semua profil dewan
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @if ($isEdit)
                <a href="{{ $profil->url() }}" target="_blank" rel="noopener"
                   class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                    Lihat halaman publik
                </a>

                <form method="POST" action="{{ route('admin.profil-dewan.destroy', $profil) }}"
                      data-confirm="Hapus profil {{ $profil->nama_lengkap }}? Tindakan ini tidak bisa dibatalkan.">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                        Hapus profil
                    </button>
                </form>
            @endif
        </div>
    </div>

    <form method="POST"
          action="{{ $isEdit ? route('admin.profil-dewan.update', $profil) : route('admin.profil-dewan.store') }}"
          enctype="multipart/form-data"
          class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-5">
            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Identitas</h2>
                    <p class="mt-1 text-xs text-slate-500">Tampil di bagian Identitas halaman detail.</p>
                </div>

                <div>
                    <label for="nama_lengkap" class="block text-xs font-medium text-slate-600">
                        Nama lengkap <span class="text-red-500">*</span>
                    </label>
                    <input id="nama_lengkap" name="nama_lengkap" type="text" required maxlength="150"
                           value="{{ old('nama_lengkap', $profil->nama_lengkap) }}"
                           placeholder="Nama sesuai data akademik"
                           class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('nama_lengkap') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="nim" class="block text-xs font-medium text-slate-600">
                            NIM <span class="text-red-500">*</span>
                        </label>
                        <input id="nim" name="nim" type="text" required maxlength="20"
                               value="{{ old('nim', $profil->nim) }}" placeholder="23215075"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-400">Dipakai sebagai alamat halaman detail: /profil-dewan/{nim}.</p>
                        @error('nim') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="angkatan" class="block text-xs font-medium text-slate-600">Angkatan</label>
                        <input id="angkatan" name="angkatan" type="text" maxlength="20"
                               value="{{ old('angkatan', $profil->angkatan) }}" placeholder="2023"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="fakultas" class="block text-xs font-medium text-slate-600">Fakultas</label>
                        <input id="fakultas" name="fakultas" type="text" maxlength="150"
                               value="{{ old('fakultas', $profil->fakultas) }}" placeholder="Fakultas Hukum"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label for="program_studi" class="block text-xs font-medium text-slate-600">Program studi</label>
                        <input id="program_studi" name="program_studi" type="text" maxlength="150"
                               value="{{ old('program_studi', $profil->program_studi) }}" placeholder="Ilmu Hukum"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="email_kampus" class="block text-xs font-medium text-slate-600">Email kampus</label>
                        <input id="email_kampus" name="email_kampus" type="email" maxlength="150"
                               value="{{ old('email_kampus', $profil->email_kampus) }}" placeholder="nama@students.uii.ac.id"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-medium text-slate-600">Email kontak</label>
                        <input id="email" name="email" type="email" maxlength="150"
                               value="{{ old('email', $profil->email) }}" placeholder="nama@uii.ac.id"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="instagram" class="block text-xs font-medium text-slate-600">Instagram</label>
                        <input id="instagram" name="instagram" type="text" maxlength="255"
                               value="{{ old('instagram', $profil->instagram) }}" placeholder="https://instagram.com/…"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label for="linkedin" class="block text-xs font-medium text-slate-600">LinkedIn</label>
                        <input id="linkedin" name="linkedin" type="text" maxlength="255"
                               value="{{ old('linkedin', $profil->linkedin) }}" placeholder="https://linkedin.com/in/…"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Keanggotaan</h2>
                    <p class="mt-1 text-xs text-slate-500">Tampil di bagian Keanggotaan halaman detail.</p>
                </div>

                <div>
                    <label for="jabatan" class="block text-xs font-medium text-slate-600">
                        Jabatan <span class="text-red-500">*</span>
                    </label>
                    <input id="jabatan" name="jabatan" type="text" required maxlength="150"
                           value="{{ old('jabatan', $profil->jabatan) }}" placeholder="Ketua Umum / Anggota Komisi II"
                           class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <p class="mt-1 text-xs text-slate-400">
                        Jabatan yang memuat kata "Komisi" dikelompokkan ke komisi tersebut; lainnya masuk Pimpinan Dewan.
                    </p>
                    @error('jabatan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <div>
                        <label for="periode" class="block text-xs font-medium text-slate-600">
                            Periode <span class="text-red-500">*</span>
                        </label>
                        <input id="periode" name="periode" type="text" required list="periode-options" maxlength="20"
                               value="{{ old('periode', $profil->periode) }}" placeholder="2025/2026"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <datalist id="periode-options">
                            @foreach ($periodePilihan as $pilihan)
                                <option value="{{ $pilihan }}"></option>
                            @endforeach
                        </datalist>
                        @error('periode') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-medium text-slate-600">Status</label>
                        <select id="status" name="status"
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach (\App\Models\ProfilDewan::STATUS as $status)
                                <option value="{{ $status }}" @selected(old('status', $profil->status ?? 'Aktif') === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="masa_jabatan" class="block text-xs font-medium text-slate-600">Masa jabatan</label>
                        <input id="masa_jabatan" name="masa_jabatan" type="text" maxlength="150"
                               value="{{ old('masa_jabatan', $profil->masa_jabatan) }}" placeholder="1 Juni 2025 - 31 Mei 2027"
                               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label for="unit_kerja" class="block text-xs font-medium text-slate-600">Unit kerja</label>
                    <input id="unit_kerja" name="unit_kerja" type="text" maxlength="150"
                           value="{{ old('unit_kerja', $profil->unit_kerja) }}"
                           placeholder="Dewan Permusyawaratan Mahasiswa"
                           class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Tugas dan Wewenang</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Satu poin per baris. Tampil sebagai daftar bernomor di halaman detail.
                    </p>
                </div>

                <div>
                    <label for="tugas_wewenang" class="block text-xs font-medium text-slate-600">Daftar tugas</label>
                    <textarea id="tugas_wewenang" name="tugas_wewenang" rows="8" maxlength="5000"
                              placeholder="Memimpin dan mengoordinasikan kerja komisi sesuai pembagian tugas.&#10;Melaporkan hasil kerja komisi pada Sidang Pleno DPM UII."
                              class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('tugas_wewenang', $profil->tugas_wewenang) }}</textarea>
                    @error('tugas_wewenang') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="bio" class="block text-xs font-medium text-slate-600">Bio singkat</label>
                    <textarea id="bio" name="bio" rows="3" maxlength="2000"
                              class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('bio', $profil->bio) }}</textarea>
                    <p class="mt-1 text-xs text-slate-400">Tampil di bagian atas halaman detail sebelum daftar tugas.</p>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Foto</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Foto utama dan foto detail disimpan terpisah, jadi keduanya bisa berbeda.
                    </p>
                </div>

                @include('admin.profil-dewan.partials.foto-field', [
                    'name' => 'foto_path',
                    'label' => 'Foto utama (kartu di halaman Profil Dewan)',
                    'hint' => 'Disarankan potret rasio 4:5. Bila kosong, inisial nama yang ditampilkan.',
                    'value' => $profil->foto_path,
                ])

                @include('admin.profil-dewan.partials.foto-field', [
                    'name' => 'foto_detail_path',
                    'label' => 'Foto detail (halaman detail profil)',
                    'hint' => 'Disarankan potret rasio 4:5 dengan komposisi lepas. Bila kosong, foto utama yang dipakai.',
                    'value' => $profil->foto_detail_path,
                ])

                <div class="flex items-start gap-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <input id="is_restored" name="is_restored" type="checkbox" value="1"
                           @checked(old('is_restored', $profil->is_restored))
                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#0B3C8D] focus:ring-[#0B3C8D]">
                    <div>
                        <label for="is_restored" class="block text-xs font-medium text-slate-700">
                            Foto hasil restorasi
                        </label>
                        <p class="mt-0.5 text-xs text-slate-400">
                            Centang bila foto merupakan hasil restorasi dari dokumentasi asli. Catatan restorasi akan tampil di bawah halaman detail profil.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('admin.profil-dewan.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Batal</a>
                <button type="submit"
                        class="rounded-lg bg-[#0B3C8D] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#08285C]">
                    {{ $isEdit ? 'Simpan perubahan' : 'Simpan profil' }}
                </button>
            </div>
        </div>
    </form>
@endsection
