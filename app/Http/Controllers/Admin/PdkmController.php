<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LegalProductRequest;
use App\Models\LegalProduct;
use App\Models\Period;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PdkmController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q', '');

        $products = LegalProduct::query()
            ->with(['amends', 'period'])
            ->where('type', 'pdkm')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pdkm.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.pdkm.form', [
            'product' => new LegalProduct([
                'type' => 'pdkm',
                'is_published' => true,
                'status' => 'aktif',
            ]),
            'periods' => Period::query()->orderByDesc('name')->get(),
            'amendableOptions' => LegalProduct::query()
                ->where('type', 'pdkm')
                ->ordered()
                ->get(),
        ]);
    }

    public function store(LegalProductRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['type'] = 'pdkm';

        $product = LegalProduct::query()->create($data);

        return redirect()
            ->route('admin.pdkm.edit', $product)
            ->with('success', $product->heading.' berhasil ditambahkan.');
    }

    public function edit(LegalProduct $pdkm): View
    {
        abort_unless($pdkm->type === 'pdkm', 404);

        return view('admin.pdkm.form', [
            'product' => $pdkm,
            'periods' => Period::query()->orderByDesc('name')->get(),
            'amendableOptions' => LegalProduct::query()
                ->where('type', 'pdkm')
                ->whereKeyNot($pdkm->getKey())
                ->ordered()
                ->get(),
        ]);
    }

    public function update(LegalProductRequest $request, LegalProduct $pdkm): RedirectResponse
    {
        abort_unless($pdkm->type === 'pdkm', 404);

        $pdkm->update($this->payload($request));

        return redirect()
            ->route('admin.pdkm.edit', $pdkm)
            ->with('success', $pdkm->heading.' berhasil diperbarui.');
    }

    public function destroy(LegalProduct $pdkm): RedirectResponse
    {
        abort_unless($pdkm->type === 'pdkm', 404);

        if (filled($pdkm->file_path)) {
            Storage::disk('uploads')->delete(Str::after($pdkm->file_path, 'uploads/'));
        }

        $pdkm->delete();

        return redirect()
            ->route('admin.pdkm.index')
            ->with('success', 'Produk hukum PDKM berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(LegalProductRequest $request): array
    {
        $data = collect($request->validated())->except(['file'])->all();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->storeAs(
                'produk-hukum/pdkm/'.now()->format('Y'),
                Str::uuid()->toString().'.'.strtolower($file->getClientOriginalExtension() ?: 'pdf'),
                'uploads',
            );

            $data['file_path'] = 'uploads/'.$path;
            $data['mime_type'] = $file->getMimeType() ?: $file->getClientMimeType();
            $data['size'] = (int) $file->getSize();
        }

        return $data;
    }
}
