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
        $date = $request->query('date', now()->toDateString());
        $search = $request->query('search');

        $activityQuery = Activity::with(['updates' => function ($query) use ($date) {
            $query->whereDate('created_at', $date)
                ->with('user')
                ->orderByDesc('created_at');
        }])->orderBy('title');

        if ($search) {
            $activityQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Load all activities (with their day's updates eagerly loaded)
        // No pagination — timeline view works better as a full grouped list
        $activities = $activityQuery->get();

        // Stats for the selected date
        $totalActivities = Activity::count();
        $activitiesUpdatedToday = ActivityUpdate::whereDate('created_at', $date)->distinct('activity_id')->count('activity_id');
        $completedToday = ActivityUpdate::whereDate('created_at', $date)->where('status', 'done')->count();
        $pendingToday = ActivityUpdate::whereDate('created_at', $date)->where('status', 'pending')->count();
        $notUpdatedToday = max(0, $totalActivities - $activitiesUpdatedToday);

        // All activities for the modal's dropdown selector
        $allActivities = Activity::orderBy('title')->get();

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
