<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    /**
     * Display a listing of the activities.
     */
    public function index(): View
    {
        // Retrieve activities ordered alphabetically by title
        // We use pagination (10 per page) to ensure fast load times and manageable UI lists
        $activities = Activity::orderBy('title')->paginate(10);

        // Inject the paginated activities collection into the view
        return view('activities.index', [
            'activities' => $activities,
        ]);
    }

    /**
     * Show the form for creating a new activity.
     */
    public function create(): View
    {
        return view('activities.create');
    }

    /**
     * Store a newly created activity in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate incoming request data to ensure data integrity
        // 'title' is required and has a max length to prevent database string overflow
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        // Persist the new validated activity to the database
        Activity::create($attributes);

        // Redirect back to the activity index with a success flash message for UX feedback
        return redirect()->route('activities.index')
            ->with('success', 'Activity created successfully.');
    }

    /**
     * Show the form for editing the specified activity.
     */
    public function edit(Activity $activity): View
    {
        return view('activities.edit', [
            'activity' => $activity,
        ]);
    }

    /**
     * Update the specified activity in storage.
     */
    public function update(Request $request, Activity $activity): RedirectResponse
    {
        // Validate the request data before updating the model
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        // Apply the updated attributes to the existing Activity model and save to DB
        $activity->update($attributes);

        // Redirect back to the index view with a success notification
        return redirect()->route('activities.index')
            ->with('success', 'Activity updated successfully.');
    }

    /**
     * Remove the specified activity from storage.
     */
    public function destroy(Activity $activity): RedirectResponse
    {
        // Delete the specified activity from the database
        $activity->delete();

        // Return to the index view with confirmation
        return redirect()->route('activities.index')
            ->with('success', 'Activity deleted successfully.');
    }
}
