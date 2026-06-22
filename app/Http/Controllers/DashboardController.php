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
        $today = now()->toDateString();

        $totalActivities = Activity::count();
        $activitiesUpdatedToday = ActivityUpdate::whereDate('created_at', $today)->count();
        $completedToday = ActivityUpdate::whereDate('created_at', $today)->where('status', 'done')->count();
        $pendingToday = ActivityUpdate::whereDate('created_at', $today)->where('status', 'pending')->count();

        return view('dashboard', [
            'totalActivities' => $totalActivities,
            'activitiesUpdatedToday' => $activitiesUpdatedToday,
            'completedToday' => $completedToday,
            'pendingToday' => $pendingToday,
        ]);
    }
}
