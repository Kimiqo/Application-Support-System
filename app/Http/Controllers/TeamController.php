<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityUpdate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(Request $request): View
    {
        // Define today's date for daily metric aggregation
        $today = now()->toDateString();

        // Query all users and eagerly compute their aggregate statistics
        // We use withCount() to run efficient SQL subqueries instead of iterating over PHP collections
        $users = User::withCount([
            'activityUpdates as total_updates',
            // Count only the updates logged specifically today
            'activityUpdates as updates_today' => function ($q) use ($today) {
                $q->whereDate('created_at', $today);
            },
            // Count updates logged today that were marked as 'done'
            'activityUpdates as done_today' => function ($q) use ($today) {
                $q->whereDate('created_at', $today)->where('status', 'done');
            },
        ])
        // Eager load only the single most recent activity update per user for the "Last activity footer"
        ->with(['activityUpdates' => function ($q) {
            $q->with('activity')->orderByDesc('created_at')->limit(1);
        }])
        // Order the list to prioritize users who are active today, falling back to alphabetical by name
        ->orderByDesc('updates_today')
        ->orderBy('name')
        ->get();

        // Calculate top-level summary metrics for the Team hero section
        $totalUsers   = $users->count();
        $activeToday  = $users->filter(fn($u) => $u->updates_today > 0)->count();
        $totalToday   = ActivityUpdate::whereDate('created_at', $today)->count();

        // Return the team view injected with the full user roster and top-level stats
        return view('team.index', [
            'users'       => $users,
            'totalUsers'  => $totalUsers,
            'activeToday' => $activeToday,
            'totalToday'  => $totalToday,
            'today'       => $today,
        ]);
    }
}
