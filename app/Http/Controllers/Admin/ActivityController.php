<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActivityRequest;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $activities = Activity::query()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.activities.index', [
            'activities' => $activities,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.activities.form', [
            'activity' => new Activity(['sort_order' => 0]),
        ]);
    }

    public function store(ActivityRequest $request): RedirectResponse
    {
        $activity = Activity::query()->create($request->validated());

        return redirect()
            ->route('admin.activities.edit', $activity)
            ->with('success', 'Dokumentasi kegiatan "'.$activity->title.'" berhasil ditambahkan.');
    }

    public function edit(Activity $activity): View
    {
        return view('admin.activities.form', [
            'activity' => $activity,
        ]);
    }

    public function update(ActivityRequest $request, Activity $activity): RedirectResponse
    {
        $activity->update($request->validated());

        return redirect()
            ->route('admin.activities.edit', $activity)
            ->with('success', 'Dokumentasi kegiatan "'.$activity->title.'" berhasil diperbarui.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Dokumentasi kegiatan berhasil dihapus.');
    }
}
