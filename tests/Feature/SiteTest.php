<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Period;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_landing_page_renders_site_identity(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('DPM UII')
            ->assertSee('Produk Hukum');
    }

    public function test_fixed_content_sections_are_public(): void
    {
        $this->get(route('about.show', 'visi-misi'))
            ->assertOk()
            ->assertSee('Visi');

        $this->get(route('about.show', 'kedudukan-tugas-wewenang'))
            ->assertOk()
            ->assertSee('Wewenang');

        $this->get(route('about.show', 'struktur'))
            ->assertOk()
            ->assertSee('Struktur Lembaga KM UII')
            ->assertSee('Kelompok Lembaga');

        // Tidak ada halaman bebas: seksi tak dikenal = 404.
        $this->get('/tentang/halaman-bebas')->assertNotFound();
    }

    public function test_landing_page_separates_announcements_from_activity_news(): void
    {
        $make = fn (string $title, string $category) => Post::query()->create([
            'title' => $title,
            'slug' => Str::slug($title),
            'body' => '<p>Isi</p>',
            'category' => $category,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);

        $make('Kegiatan Uji Eksklusif', 'berita-kegiatan');
        $make('Pengumuman Uji Eksklusif', 'pengumuman');
        $make('Sosialisasi Uji Eksklusif', 'sosialisasi');

        // Halaman Pengumuman hanya memuat pengumuman, bukan kegiatan.
        $this->get(route('news.announcements'))
            ->assertOk()
            ->assertSee('Pengumuman Uji Eksklusif')
            ->assertDontSee('Kegiatan Uji Eksklusif')
            ->assertDontSee('Sosialisasi Uji Eksklusif');

        // Halaman Berita Kegiatan hanya memuat kegiatan.
        $this->get(route('news.activities'))
            ->assertOk()
            ->assertSee('Kegiatan Uji Eksklusif')
            ->assertDontSee('Pengumuman Uji Eksklusif');

        // Halaman Sosialisasi terpisah dari berita.
        $this->get(route('news.socialization'))
            ->assertOk()
            ->assertSee('Sosialisasi Uji Eksklusif')
            ->assertDontSee('Kegiatan Uji Eksklusif');
    }

    public function test_berita_lists_only_published_posts(): void
    {
        $published = Post::query()->create([
            'title' => 'Sosialisasi Produk Hukum',
            'slug' => 'sosialisasi-produk-hukum',
            'body' => '<p>Isi</p>',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('news.index'))->assertOk()->assertSee($published->title);

        $published->update(['status' => Post::STATUS_DRAFT]);

        $this->get(route('news.index'))->assertOk()->assertDontSee($published->title);
        $this->get(route('news.show', $published))->assertNotFound();
    }

    public function test_document_download_counts_and_redirects(): void
    {
        $category = DocumentCategory::query()->where('slug', 'surat-keputusan')->firstOrFail();

        $document = Document::query()->create([
            'document_category_id' => $category->id,
            'period_id' => Period::active()?->id,
            'title' => 'Laporan Keuangan Triwulan I',
            'external_url' => 'https://drive.google.com/file/d/example/view',
            'year' => 2026,
            'quarter' => 1,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('publications.keputusan'))->assertOk()->assertSee('Laporan Keuangan Triwulan I');

        $this->get(route('documents.download', $document))
            ->assertRedirect('https://drive.google.com/file/d/example/view');

        $this->assertSame(1, $document->fresh()->downloads);
    }

    public function test_bio_link_page_renders_quick_links(): void
    {
        $this->get(route('bio-link'))
            ->assertOk()
            ->assertSee('@dpmuii')
            ->assertSee('Produk Hukum')
            ->assertSee('Surat Ketetapan')
            ->assertSee('SOP Penerimaan Kunjungan Lembaga')
            ->assertSee('https://drive.google.com/file/d/1xJGAk8FctatV3Gc5QWZxQMAKVcssZpFj/view?usp=sharing')
            ->assertSee('Formulir Permohonan Dana Taktis')
            ->assertSee('https://forms.gle/UqzHq6sr1FsNWUpe7')
            ->assertSee(route('legal-products.type', 'pkm'))
            ->assertSee(route('humas.download'))
            ->assertSee('https://wa.me/6281511092004');
    }

    public function test_humas_download_page_lists_and_serves_internal_files(): void
    {
        $this->get(route('humas.download'))
            ->assertOk()
            ->assertSee('UII Font')
            ->assertSee('Template Surat');

        $this->get(route('publikasi.download.file', ['file' => 'UII Font.ttf']))
            ->assertOk();

        // Hanya file yang ada di daftar putih yang boleh diunduh.
        $this->get(route('publikasi.download.file', ['file' => 'rahasia.pdf']))
            ->assertNotFound();
    }

    public function test_humas_sosialisasi_page_explains_regulations(): void
    {
        $this->get(route('humas.sosialisasi'))
            ->assertOk()
            ->assertSee('PDKM')
            ->assertSee('GBHKM')
            ->assertSee('PKM')
            ->assertSee('PDPM');
    }

    public function test_publication_pages_are_separated_by_type(): void
    {
        $keputusan = DocumentCategory::query()->where('slug', 'surat-keputusan')->firstOrFail();
        $ketetapan = DocumentCategory::query()->where('slug', 'surat-ketetapan')->firstOrFail();
        $akademik = DocumentCategory::query()->where('slug', 'keterangan-akademik')->firstOrFail();

        foreach ([
            [$keputusan, 'Keputusan Uji Publikasi'],
            [$ketetapan, 'Ketetapan Uji Publikasi'],
            [$akademik, 'Keterangan Uji Publikasi'],
        ] as [$category, $title]) {
            Document::query()->create([
                'document_category_id' => $category->id,
                'title' => $title,
                'external_url' => 'https://example.com/'.$category->slug.'.pdf',
                'year' => 2026,
                'published_at' => now()->subDay(),
            ]);
        }

        $this->get(route('publications.keputusan', ['periode' => 'all']))
            ->assertOk()
            ->assertSee('Keputusan Uji Publikasi')
            ->assertDontSee('Ketetapan Uji Publikasi')
            ->assertDontSee('Keterangan Uji Publikasi');

        $this->get(route('publications.ketetapan', ['periode' => 'all']))
            ->assertOk()
            ->assertSee('Ketetapan Uji Publikasi')
            ->assertDontSee('Keputusan Uji Publikasi')
            ->assertDontSee('Keterangan Uji Publikasi');

        $this->get(route('publications.keterangan-akademik', ['periode' => 'all']))
            ->assertOk()
            ->assertSee('Keterangan Uji Publikasi')
            ->assertDontSee('Keputusan Uji Publikasi')
            ->assertDontSee('Ketetapan Uji Publikasi');

        $this->get(route('publications.keputusan', ['periode' => 'all', 'q' => 'Keputusan Uji']))
            ->assertOk()
            ->assertSee('Keputusan Uji Publikasi')
            ->assertDontSee('Ketetapan Uji Publikasi');
    }

    public function test_lpj_and_lha_pages_group_documents_from_the_database(): void
    {
        $lpj = DocumentCategory::query()->where('slug', 'lpj')->firstOrFail();
        $lha = DocumentCategory::query()->where('slug', 'lha')->firstOrFail();
        $period = Period::query()->where('name', '2025/2026')->firstOrFail();

        // Tahun sengaja berbeda dari label periode: pengelompokan harus ikut periode.
        Document::query()->create([
            'document_category_id' => $lpj->id,
            'period_id' => $period->id,
            'title' => 'LPJ Terbit 2026',
            'external_url' => 'https://example.com/lpj.pdf',
            'year' => 2019,
            'quarter' => 4,
            'published_at' => now()->subDay(),
        ]);

        Document::query()->create([
            'document_category_id' => $lha->id,
            'title' => 'LHA Tanpa Periode 2024',
            'external_url' => 'https://example.com/lha.pdf',
            'year' => 2024,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('documents.lpj'))
            ->assertOk()
            ->assertSee('LPJ Terbit 2026')
            ->assertSee('2025/2026')
            ->assertDontSee('LHA Tanpa Periode 2024');

        // Dokumen tanpa periode dikelompokkan per tahun.
        $this->get(route('documents.lha'))
            ->assertOk()
            ->assertSee('LHA Tanpa Periode 2024')
            ->assertSee('<h2>2024</h2>', false)
            ->assertDontSee('LPJ Terbit 2026');
    }

    public function test_removed_publication_pages_no_longer_exist(): void
    {
        $this->get('/dokumen')->assertNotFound();
        $this->get('/keputusan')->assertNotFound();
        $this->get('/dokumen/kategori/surat-keputusan')->assertNotFound();
    }
}
