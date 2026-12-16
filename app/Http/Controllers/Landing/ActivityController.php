<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        return view('landing.activities', [
            'activities' => Activity::latest()->paginate(9),
        ]);
    }

    public function show(Activity $activity): View
    {
        $activity->load('qnas');

        return view('landing.detail-activities', [
            'activity' => $activity,
            'otherActivities' => Activity::query()
                ->where('id', '!=', $activity->getKey())
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
