<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Period;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DocumentController extends Controller
{
    /**
     * Arsip publikasi resmi; setiap jenis tampil di halaman terpisah.
     *
     * @var array<string, array{label: string, description: string}>
     */
    private const PUBLICATION_TYPES = [
        'keputusan' => [
            'label' => 'Surat Keputusan',
            'description' => 'Surat keputusan DPM UII beserta badan kelengkapan dewan, DPM fakultas, dan lembaga, dikelompokkan per periode kepengurusan.',
        ],
        'ketetapan' => [
            'label' => 'Surat Ketetapan',
            'description' => 'Surat ketetapan dan penetapan DPM UII yang ditetapkan dalam sidang paripurna, dikelompokkan per periode kepengurusan.',
        ],
        'keterangan-akademik' => [
            'label' => 'Keterangan Akademik',
            'description' => 'Surat keterangan akademik yang diterbitkan DPM UII, dikelompokkan per periode kepengurusan.',
        ],
    ];

    /**
     * Arsip Surat Keputusan DPM UII.
     */
    public function keputusan(Request $request): View
    {
        return $this->publication($request, 'keputusan');
    }

    /**
     * Arsip Surat Ketetapan DPM UII.
     */
    public function ketetapan(Request $request): View
    {
        return $this->publication($request, 'ketetapan');
    }

    /**
     * Arsip Keterangan Akademik DPM UII.
     */
    public function keteranganAkademik(Request $request): View
    {
        return $this->publication($request, 'keterangan-akademik');
    }

    /**
     * Satu jenis publikasi resmi pada halaman terpisah, dikelompokkan per periode.
     */
    private function publication(Request $request, string $type): View
    {
        $configuration = self::PUBLICATION_TYPES[$type];

        $categories = DocumentCategory::query()->orderBy('sort_order')->get();

        $categoryIdsByType = collect(self::PUBLICATION_TYPES)->map(
            fn (array $configuration, string $key): array => $categories
                ->filter(fn (DocumentCategory $category): bool => $this->publicationType($category) === $key)
                ->pluck('id')
                ->all(),
        );

        $categoryCounts = Document::query()
            ->published()
            ->selectRaw('document_category_id, count(*) as aggregate')
            ->groupBy('document_category_id')
            ->pluck('aggregate', 'document_category_id');

        $typeCounts = collect(self::PUBLICATION_TYPES)->map(
            fn (array $configuration, string $key): int => (int) $categoryCounts
                ->only($categoryIdsByType[$key])
                ->sum(),
        );

        $periods = Period::query()->orderByDesc('starts_on')->orderByDesc('name')->get();

        $periodDocCounts = Document::query()
            ->published()
            ->whereIn('document_category_id', $categoryIdsByType[$type])
            ->selectRaw('period_id, count(*) as aggregate')
            ->groupBy('period_id')
            ->pluck('aggregate', 'period_id');

        $selectedPeriod = $this->selectedPeriod($request, $periods, $periodDocCounts);

        $search = $this->queryString($request, 'q');

        $documents = Document::query()
            ->published()
            ->with(['category.parent'])
            ->whereIn('document_category_id', $categoryIdsByType[$type])
            ->when($selectedPeriod, fn ($query) => $query->where('period_id', $selectedPeriod->id))
            ->when($search, fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->orderByDesc('published_at')
            ->orderByDesc('year')
            ->orderBy('title')
            ->get();

        return view('site.documents.publication', [
            'type' => $type,
            'routeName' => 'publications.'.$type,
            'label' => $configuration['label'],
            'description' => $configuration['description'],
            'types' => self::PUBLICATION_TYPES,
            'typeCounts' => $typeCounts,
            'periods' => $periods,
            'periodDocCounts' => $periodDocCounts,
            'selectedPeriod' => $selectedPeriod,
            'documents' => $documents,
            'search' => $search,
        ]);
    }

    /**
     * Halaman Dana: tiga pintu masuk (LPJ, LHA, Distribusi Dana).
     */
    public function dana(): View
    {
        return view('site.documents.dana');
    }

    /**
     * Satu kategori di dalam grup Dana: distribusi, LPJ, atau LHA.
     */
    public function danaCategory(Request $request, DocumentCategory $category): View
    {
        abort_unless($category->group === 'Dana', 404);

        return $this->listing($request, $category->slug, $category);
    }

    /**
     * Halaman LPJ (Laporan Pertanggungjawaban).
     */
    public function lpj(): View
    {
        return view('site.documents.lpj', [
            'groups' => $this->reportGroups('lpj'),
            'type' => 'lpj',
        ]);
    }

    /**
     * Halaman LHA (Laporan Hasil Audit).
     */
    public function lha(): View
    {
        return view('site.documents.lha', [
            'groups' => $this->reportGroups('lha'),
            'type' => 'lha',
        ]);
    }

    /**
     * Kelompokkan dokumen LPJ/LHA per periode (fallback ke tahun bila tanpa periode).
     *
     * @return Collection<int, array{label: string, note: string|null, documents: Collection<int, Document>}>
     */
    private function reportGroups(string $categorySlug): Collection
    {
        $documents = Document::query()
            ->published()
            ->whereHas('category', fn ($query) => $query->where('group', 'Dana')->where('slug', $categorySlug))
            ->orderByDesc('quarter')
            ->latest('published_at')
            ->get();

        $groups = Period::query()
            ->orderByDesc('starts_on')
            ->orderByDesc('name')
            ->get()
            ->map(fn (Period $period): array => [
                'label' => $period->name,
                'note' => $period->is_active ? 'Periode berjalan' : 'Selesai',
                'documents' => $documents->where('period_id', $period->id)->values(),
            ]);

        $documents->whereNull('period_id')
            ->groupBy('year')
            ->sortKeysDesc()
            ->each(function (Collection $items, int|string $year) use ($groups): void {
                $groups->push([
                    'label' => $year !== '' ? (string) $year : 'Tanpa tahun',
                    'note' => null,
                    'documents' => $items->values(),
                ]);
            });

        return $groups;
    }

    public function download(Document $document): RedirectResponse
    {
        abort_unless($document->isPublished(), 404);

        $document->registerDownload();

        return redirect()->away($document->download_url);
    }

    /**
     * Jenis publikasi resmi untuk sebuah kategori, bila termasuk arsip publikasi.
     */
    private function publicationType(?DocumentCategory $category): ?string
    {
        if ($category === null) {
            return null;
        }

        return match (true) {
            $category->slug === 'surat-ketetapan', $category->group === 'Ketetapan' => 'ketetapan',
            $category->slug === 'keterangan-akademik', $category->group === 'Akademik' => 'keterangan-akademik',
            $category->slug === 'surat-keputusan',
            $category->group === 'Keputusan',
            $category->parent?->slug === 'surat-keputusan' => 'keputusan',
            default => null,
        };
    }

    /**
     * @param  Collection<int, Period>  $periods
     * @param  Collection<int|string, int>  $periodDocCounts
     */
    private function selectedPeriod(Request $request, Collection $periods, Collection $periodDocCounts): ?Period
    {
        $period = $this->queryString($request, 'periode');

        if ($period === 'all') {
            return null;
        }

        if ($period !== null && is_numeric($period)) {
            return $periods->firstWhere('id', (int) $period);
        }

        $activePeriod = Period::active();
        if ($activePeriod !== null && (int) ($periodDocCounts[$activePeriod->id] ?? 0) > 0) {
            return $activePeriod;
        }

        return $periods->first(
            fn (Period $candidate): bool => (int) ($periodDocCounts[$candidate->id] ?? 0) > 0,
        );
    }

    private function listing(Request $request, ?string $categorySlug, ?DocumentCategory $category = null): View
    {
        $category ??= $categorySlug
            ? DocumentCategory::query()->where('slug', $categorySlug)->first()
            : null;

        $documents = $this->documents($request, $categorySlug)
            ->paginate(15)
            ->withQueryString();

        // Handle AJAX request for live search
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('site.documents._list', [
                'documents' => $documents,
            ])->render();
        }

        return view('site.documents.index', [
            'documents' => $documents,
            'categories' => $this->categoryList(),
            'years' => $this->years(),
            'periods' => $this->periods(),
            'filters' => $this->filters($request, $categorySlug ?? $category?->slug),
            'heading' => $category?->name ?? 'Dokumen & laporan',
            'description' => $category?->description
                ?? 'Produk hukum, surat keputusan, laporan kinerja, dan pengelolaan dana DPM UII.',
        ]);
    }

    private function documents(Request $request, ?string $categorySlug)
    {
        $year = $this->queryString($request, 'tahun');
        $quarter = $this->queryString($request, 'triwulan');
        $period = $this->queryString($request, 'periode');
        $search = $this->queryString($request, 'q');

        return Document::query()
            ->published()
            ->with('category')
            ->when($categorySlug, fn ($query) => $query->whereHas(
                'category',
                fn ($builder) => $builder->where('slug', $categorySlug),
            ))
            ->when($year, fn ($query) => $query->where('year', (int) $year))
            ->when($quarter, fn ($query) => $query->where('quarter', (int) $quarter))
            ->when($period, fn ($query) => $query->where('period_id', (int) $period))
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->orderByDesc('year')
            ->orderByDesc('quarter')
            ->latest('published_at');
    }

    /**
     * @return array{kategori: string|null, tahun: string|null, triwulan: string|null, periode: string|null, q: string|null}
     */
    private function filters(Request $request, ?string $categorySlug): array
    {
        return [
            'kategori' => $categorySlug ?? $this->queryString($request, 'kategori'),
            'tahun' => $this->queryString($request, 'tahun'),
            'triwulan' => $this->queryString($request, 'triwulan'),
            'periode' => $this->queryString($request, 'periode'),
            'q' => $this->queryString($request, 'q'),
        ];
    }

    private function categoryList()
    {
        return DocumentCategory::query()->orderBy('sort_order')->get();
    }

    private function periods()
    {
        return Period::query()->orderByDesc('name')->get();
    }

    private function years()
    {
        return Document::query()
            ->published()
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');
    }
}
