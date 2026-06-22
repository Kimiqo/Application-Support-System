<?php

namespace App\Http\Controllers;

use App\Models\ActivityUpdate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportsController extends Controller
{
    /**
     * Display the reports page and optionally run a date range query.
     * Results are paginated (50 per page) and eager-load activity + user.
     */
    public function index(Request $request): View
    {
        $start = $request->query('start');
        $end   = $request->query('end');
        $results = null;

        if ($start && $end) {
            $results = ActivityUpdate::with(['activity', 'user'])
                ->whereBetween('created_at', [
                    Carbon::parse($start)->startOfDay(),
                    Carbon::parse($end)->endOfDay(),
                ])
                ->orderByDesc('created_at')
                ->paginate(50)
                ->withQueryString();
        }

        return view('reports.index', [
            'results' => $results,
            'start'   => $start,
            'end'     => $end,
        ]);
    }
}
