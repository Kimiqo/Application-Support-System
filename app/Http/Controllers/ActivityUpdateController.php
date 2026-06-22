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
        // Retrieve all activities to populate the dropdown selection in the UI
        $activities = Activity::orderBy('title')->get();
        
        // Check if an activity_id was passed via query string (e.g. pre-selecting from a list)
        $selectedActivityId = $request->query('activity_id');
        $selectedActivity = $selectedActivityId ? Activity::find($selectedActivityId) : null;

        // Return the view and pass the activities and any pre-selected activity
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
        // Validate incoming request ensuring valid activity reference, valid status, and bounded remark
        $attributes = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'status'      => ['required', 'in:pending,done'],
            'remark'      => ['nullable', 'string', 'max:1000'],
        ]);

        // Automatically assign the authenticated user to this activity update to maintain audit trail
        $attributes['user_id'] = $request->user()->id;

        // Persist the activity update log to the database
        ActivityUpdate::create($attributes);

        // Retrieve the redirect date from the request to ensure the user is returned to the day they were viewing
        $date = $request->input('redirect_date', now()->toDateString());

        // Redirect back to the Daily Tracker timeline view for the specific date
        return redirect()
            ->route('daily-tracker.index', ['date' => $date])
            ->with('success', 'Activity logged successfully.');
    }
}
