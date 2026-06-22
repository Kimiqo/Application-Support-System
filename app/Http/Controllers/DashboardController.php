<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the application dashboard.
     */
    public function index(Request $request): View
    {
        // Define the current date to filter today's metrics
        $today = now()->toDateString();

        // Calculate aggregate statistics for the dashboard overview
        // - totalActivities: overall count of tracked operations
        // - activitiesUpdatedToday: count of all updates logged today regardless of status
        // - completedToday: count of updates logged today marked as 'done'
        // - pendingToday: count of updates logged today marked as 'pending'
        $totalActivities = Activity::count();
        $activitiesUpdatedToday = ActivityUpdate::whereDate('created_at', $today)->count();
        $completedToday = ActivityUpdate::whereDate('created_at', $today)->where('status', 'done')->count();
        $pendingToday = ActivityUpdate::whereDate('created_at', $today)->where('status', 'pending')->count();

        // Inject calculated metrics into the dashboard view
        return view('dashboard', [
            'totalActivities' => $totalActivities,
            'activitiesUpdatedToday' => $activitiesUpdatedToday,
            'completedToday' => $completedToday,
            'pendingToday' => $pendingToday,
        ]);
    }
}
