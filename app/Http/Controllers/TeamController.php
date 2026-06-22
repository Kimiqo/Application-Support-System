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
        $today = now()->toDateString();

        // Load all users with their update counts
        $users = User::withCount([
            'activityUpdates as total_updates',
            'activityUpdates as updates_today' => function ($q) use ($today) {
                $q->whereDate('created_at', $today);
            },
            'activityUpdates as done_today' => function ($q) use ($today) {
                $q->whereDate('created_at', $today)->where('status', 'done');
            },
        ])
        ->with(['activityUpdates' => function ($q) {
            $q->with('activity')->orderByDesc('created_at')->limit(1);
        }])
        ->orderByDesc('updates_today')
        ->orderBy('name')
        ->get();

        $totalUsers   = $users->count();
        $activeToday  = $users->filter(fn($u) => $u->updates_today > 0)->count();
        $totalToday   = ActivityUpdate::whereDate('created_at', $today)->count();

        return view('team.index', [
            'users'       => $users,
            'totalUsers'  => $totalUsers,
            'activeToday' => $activeToday,
            'totalToday'  => $totalToday,
            'today'       => $today,
        ]);
    }
}
