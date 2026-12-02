<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HumasController extends Controller
{
    /**
     * Aset internal yang boleh diunduh lewat halaman humas.
     *
     * @var array<string, array{name: string, type: string, icon: string, description: string}>
     */
    private const INTERNAL_FILES = [
        'UII Font.ttf' => [
            'name' => 'UII Font',
            'type' => 'Font Resmi',
            'icon' => 'font',
            'description' => 'Font resmi identitas visual UII untuk dokumen dan publikasi DPM UII.',
        ],
        'template-surat.docx' => [
            'name' => 'Template Surat',
            'type' => 'Template Dokumen',
            'icon' => 'document',
            'description' => 'Format surat resmi DPM UII yang siap diisi untuk keperluan administrasi internal.',
        ],
    ];

    public function download(): View
    {
        $files = collect(self::INTERNAL_FILES)
            ->map(function (array $file, string $filename): array {
                return $file + [
                    'filename' => $filename,
                    'size' => $this->fileSize(public_path('uploads/internal/'.$filename)),
                ];
            })
            ->values()
            ->all();

        return view('site.humas.download', [
            'files' => $files,
        ]);
    }

    public function downloadFile(string $file): BinaryFileResponse
    {
        abort_unless(array_key_exists($file, self::INTERNAL_FILES), 404);

        $path = public_path('uploads/internal/'.$file);

        abort_unless(is_file($path), 404);

        return response()->download($path, $file);
    }

    public function sosialisasi(): View
    {
        return view('site.humas.sosialisasi', [
            'regulations' => $this->regulations(),
        ]);
    }

    /**
     * @return array<int, array{type: string, title: string, full: string, slug: string, url: string, color: string, description: string, simpleExplanation: string, keyPoints: array<int, string>}>
     */
    private function regulations(): array
    {
        return [
            [
                'type' => 'Peraturan Dasar',
                'title' => 'PDKM',
                'full' => 'Peraturan Dasar Keluarga Mahasiswa UII',
                'slug' => 'pdkm',
                'url' => route('legal-products.type', 'pdkm'),
                'color' => '#4ade80',
                'description' => 'Konstitusi tertinggi KM UII yang mengatur asas, tujuan, dan struktur fundamental organisasi.',
                'simpleExplanation' => 'PDKM itu ibarat "UUD"-nya KM UII. Semua aturan lain harus mengikuti PDKM dan tidak boleh bertentangan dengannya.',
                'keyPoints' => [
                    'Dasar hukum tertinggi di KM UII',
                    'Mengatur asas, tujuan, dan struktur organisasi',
                    'Perubahannya butuh persetujuan 2/3 anggota DPM',
                ],
            ],
            [
                'type' => 'Garis Besar Haluan',
                'title' => 'GBHKM',
                'full' => 'Garis-Garis Besar Haluan Keluarga Mahasiswa UII',
                'slug' => 'gbhkm',
                'url' => route('legal-products.type', 'gbhkm'),
                'color' => '#fbbf24',
                'description' => 'Arah kebijakan dan strategi KM UII untuk satu periode kepengurusan.',
                'simpleExplanation' => 'GBHKM adalah roadmap periode: visi, misi, dan strategi yang ingin dicapai selama kepengurusan berjalan.',
                'keyPoints' => [
                    'Menjadi arah kebijakan tiap periode',
                    'Memuat visi, misi, dan program strategis',
                    'Ditetapkan di awal periode kepengurusan',
                ],
            ],
            [
                'type' => 'Peraturan Keluarga Mahasiswa',
                'title' => 'PKM',
                'full' => 'Peraturan Keluarga Mahasiswa UII',
                'slug' => 'pkm',
                'url' => route('legal-products.type', 'pkm'),
                'color' => '#60a5fa',
                'description' => 'Peraturan teknis bernomor yang mengatur dana, kegiatan, pemilu, dan organisasi kemahasiswaan.',
                'simpleExplanation' => 'PKM mengatur hal-hal teknis yang dekat dengan mahasiswa: alokasi dana, kepanitiaan, pemilu, dan UKM.',
                'keyPoints' => [
                    'Bernomor dan ditetapkan per tahun',
                    'Mengatur dana, kegiatan, dan pemilu',
                    'Bisa diperbarui sesuai kebutuhan',
                ],
            ],
            [
                'type' => 'Peraturan DPM UII',
                'title' => 'PDPM UII',
                'full' => 'Peraturan Dewan Permusyawaratan Mahasiswa Universitas Islam Indonesia',
                'slug' => 'pdpm',
                'url' => route('legal-products.type', 'pdpm'),
                'color' => '#f472b6',
                'description' => 'Aturan internal DPM UII: tata tertib sidang, mekanisme legislasi, dan pengawasan.',
                'simpleExplanation' => 'PDPM UII adalah aturan "rumah tangga" DPM UII: cara bersidang, membuat peraturan, dan mengawasi jalannya pemerintahan mahasiswa.',
                'keyPoints' => [
                    'Mengatur tata tertib persidangan',
                    'Mengatur mekanisme legislasi dan pengawasan',
                    'Berlaku khusus untuk internal DPM UII',
                ],
            ],
            [
                'type' => 'Arah Program Kerja',
                'title' => 'GBPK',
                'full' => 'Garis Besar Program Kerja',
                'slug' => 'gbpk',
                'url' => route('legal-products.index'),
                'color' => '#2dd4bf',
                'description' => 'Garis besar arah dan prioritas program kerja yang menjadi acuan pelaksanaan kegiatan.',
                'simpleExplanation' => 'GBPK adalah peta program kerja: apa yang akan dikerjakan, untuk siapa, dan dengan prioritas seperti apa. GBPK berbeda dari GBHKM yang mengatur arah kebijakan KM UII.',
                'keyPoints' => [
                    'Memuat arah dan prioritas program kerja',
                    'Menjadi acuan pelaksanaan kegiatan',
                    'Berbeda dari GBHKM',
                ],
            ],
            [
                'type' => 'Peraturan DPM Fakultas',
                'title' => 'PDPM F',
                'full' => 'Peraturan Dewan Permusyawaratan Mahasiswa Fakultas',
                'slug' => 'pdpm-f',
                'url' => route('legal-products.index'),
                'color' => '#fb923c',
                'description' => 'Aturan internal DPM Fakultas untuk menjalankan fungsi legislasi, pengawasan, dan anggaran di tingkat fakultas.',
                'simpleExplanation' => 'PDPM F adalah "rumah tangga" DPM Fakultas. Jangan tertukar: PDPM UII berlaku untuk DPM tingkat universitas, sedangkan PDPM F berlaku untuk DPM tingkat fakultas.',
                'keyPoints' => [
                    'Berlaku khusus untuk internal DPM Fakultas',
                    'Mengatur kerja legislasi dan pengawasan fakultas',
                    'Berbeda dari PDPM UII',
                ],
            ],
        ];
    }

    private function fileSize(string $path): string
    {
        $bytes = is_file($path) ? (int) filesize($path) : 0;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }

        return number_format($bytes / 1024).' KB';
    }
}
