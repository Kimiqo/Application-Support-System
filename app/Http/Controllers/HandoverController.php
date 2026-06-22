<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HandoverController extends Controller
{
    /**
     * Display the daily tracker view with eagerly-loaded relationships.
     * Activities are grouped with all their updates for the selected date,
     * each update including the user who made it.
     */
    public function index(Request $request): View
    {
        // Retrieve the selected date from query string, defaulting to today
        $date = $request->query('date', now()->toDateString());
        // Retrieve optional search term from query string for filtering
        $search = $request->query('search');

        // Build the base query for Activities.
        // We use eager loading ('with') to avoid the N+1 query problem.
        // Specifically, we only load updates for the selected date, and nested-load the user for each update.
        $activityQuery = Activity::with(['updates' => function ($query) use ($date) {
            $query->whereDate('created_at', $date)
                ->with('user')
                ->orderByDesc('created_at');
        }])->orderBy('title');

        // Apply search filter if a search term was provided by the user
        if ($search) {
            $activityQuery->where(function ($query) use ($search) {
                // Search both title and description fields using wildcards
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Execute the query to load all matching activities (with their day's updates eagerly loaded)
        // No pagination — timeline view works better as a full grouped list
        $activities = $activityQuery->get();

        // Calculate timeline statistics for the specific selected date
        // totalActivities: Total baseline count of operational activities
        $totalActivities = Activity::count();
        // activitiesUpdatedToday: Count unique activities that received at least one update on the selected date
        $activitiesUpdatedToday = ActivityUpdate::whereDate('created_at', $date)->distinct('activity_id')->count('activity_id');
        // completedToday: Count of 'done' logs on the selected date
        $completedToday = ActivityUpdate::whereDate('created_at', $date)->where('status', 'done')->count();
        // pendingToday: Count of 'pending' logs on the selected date
        $pendingToday = ActivityUpdate::whereDate('created_at', $date)->where('status', 'pending')->count();
        // notUpdatedToday: Number of activities that didn't receive any log on the selected date
        $notUpdatedToday = max(0, $totalActivities - $activitiesUpdatedToday);

        // Retrieve all activities strictly for the 'New Activity' modal dropdown selector
        $allActivities = Activity::orderBy('title')->get();

        // Inject data and calculated metrics into the timeline/daily tracker view
        return view('daily_tracker.index', [
            'activities'             => $activities,
            'allActivities'          => $allActivities,
            'date'                   => $date,
            'search'                 => $search ?? '',
            'totalActivities'        => $totalActivities,
            'activitiesUpdatedToday' => $activitiesUpdatedToday,
            'completedToday'         => $completedToday,
            'pendingToday'           => $pendingToday,
            'notUpdatedToday'        => $notUpdatedToday,
        ]);
    }
}
