<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function index(): View
    {
        return view('site.documentation.index', [
            'activities' => Activity::query()->ordered()->get(),
        ]);
    }

    public function show(Activity $activity): View
    {
        return view('site.documentation.show', [
            'activity' => $activity,
            'photos' => $activity->drive_photos,
            'otherActivities' => Activity::query()
                ->whereKeyNot($activity->getKey())
                ->ordered()
                ->limit(3)
                ->get(),
        ]);
    }
}
