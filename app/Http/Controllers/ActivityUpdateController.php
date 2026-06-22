<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityUpdateController extends Controller
{
    /**
     * Show the form for creating a new activity update.
     */
    public function create(Request $request): View
    {
        $activities = Activity::orderBy('title')->get();
        $selectedActivityId = $request->query('activity_id');
        $selectedActivity = $selectedActivityId ? Activity::find($selectedActivityId) : null;

        return view('activity_updates.create', [
            'activities'       => $activities,
            'selectedActivity' => $selectedActivity,
        ]);
    }

    /**
     * Store a newly created activity update in storage.
     * Redirects back to the daily tracker with the current date preserved.
     */
    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'status'      => ['required', 'in:pending,done'],
            'remark'      => ['nullable', 'string', 'max:1000'],
        ]);

        $attributes['user_id'] = $request->user()->id;

        ActivityUpdate::create($attributes);

        // Redirect back to daily tracker, preserving the date if it was set
        $date = $request->input('redirect_date', now()->toDateString());

        return redirect()
            ->route('daily-tracker.index', ['date' => $date])
            ->with('success', 'Activity logged successfully.');
    }
}
