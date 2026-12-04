<?php

namespace App\Http\Requests\Admin;

use App\Models\Activity;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class ActivityRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash'],
            'description' => ['nullable', 'string', 'max:3000'],
            'thumbnail' => ['nullable', 'string', 'max:2048'],
            'drive_url' => [
                'required',
                'url',
                'max:2048',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $host = parse_url((string) $value, PHP_URL_HOST);

                    if (! in_array($host, ['drive.google.com', 'www.drive.google.com'], true)) {
                        $fail('Tautan harus berasal dari Google Drive (drive.google.com).');
                    }

                    if (Activity::extractDriveId((string) $value) === null) {
                        $fail('ID folder atau berkas Google Drive tidak ditemukan pada tautan tersebut.');
                    }
                },
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => filled($this->input('slug')) ? $this->input('slug') : null,
            'thumbnail' => filled($this->input('thumbnail')) ? $this->input('thumbnail') : null,
            'sort_order' => (int) $this->input('sort_order', 0),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, dan tanda hubung.',
            'drive_url.required' => 'Tautan Google Drive wajib diisi.',
            'drive_url.url' => 'Tautan Google Drive tidak valid.',
        ];
    }
}
