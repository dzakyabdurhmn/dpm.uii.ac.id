<?php

namespace App\Http\Requests\Admin;

use App\Models\Period;
use App\Models\ProfilDewan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfilDewanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $profil = $this->route('profil_dewan');

        return [
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'nim' => [
                'required',
                'string',
                'max:20',
                // NIM dipakai sebagai alamat halaman detail publik.
                Rule::unique('profil_dewans', 'nim')->ignore($profil?->id),
            ],
            'jabatan' => ['required', 'string', 'max:150'],
            'periode' => ['required', 'string', 'max:20', Rule::in($this->pilihanPeriode())],
            'fakultas' => ['nullable', 'string', 'max:150'],
            'program_studi' => ['nullable', 'string', 'max:150'],
            'angkatan' => ['nullable', 'string', 'max:20'],
            'email_kampus' => ['nullable', 'email', 'max:150'],
            'unit_kerja' => ['nullable', 'string', 'max:150'],
            'masa_jabatan' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(ProfilDewan::STATUS)],
            'bio' => ['nullable', 'string', 'max:2000'],
            'tugas_wewenang' => ['nullable', 'string', 'max:5000'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:150'],
            'foto' => ['nullable', 'image', 'max:4096'],
            'foto_detail' => ['nullable', 'image', 'max:4096'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => filled($this->input('status')) ? $this->input('status') : ProfilDewan::STATUS[0],
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function pilihanPeriode(): array
    {
        return Period::query()
            ->orderByDesc('name')
            ->pluck('name')
            ->push('2023/2024')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nim.required' => 'NIM wajib diisi karena dipakai sebagai alamat halaman detail.',
            'nim.unique' => 'NIM ini sudah dipakai profil dewan lain.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'periode.required' => 'Periode wajib dipilih.',
            'periode.in' => 'Periode tidak dikenal. Buat periodenya dulu di menu Periode Kepengurusan.',
            'status.required' => 'Status wajib dipilih.',
            'foto.image' => 'Foto utama harus berupa gambar.',
            'foto.max' => 'Ukuran foto utama maksimal 4 MB.',
            'foto_detail.image' => 'Foto detail harus berupa gambar.',
            'foto_detail.max' => 'Ukuran foto detail maksimal 4 MB.',
        ];
    }
}
