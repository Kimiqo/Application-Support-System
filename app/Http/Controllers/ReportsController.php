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
        // Extract start and end date parameters from the query string
        $start = $request->query('start');
        $end   = $request->query('end');
        $results = null;

        // If both start and end dates are provided, execute the report query
        if ($start && $end) {
            // Query the ActivityUpdate log, eager-loading related activity and user to prevent N+1 queries
            $results = ActivityUpdate::with(['activity', 'user'])
                // Scope the results strictly to the start of the start date and end of the end date
                ->whereBetween('created_at', [
                    Carbon::parse($start)->startOfDay(),
                    Carbon::parse($end)->endOfDay(),
                ])
                // Order by most recent updates first for reporting chronological order
                ->orderByDesc('created_at')
                // Paginate the results to 50 items per page to handle large datasets efficiently
                ->paginate(50)
                // Append the current query parameters (start/end) to pagination links so navigation retains the filter
                ->withQueryString();
        }

        // Return the reports view, passing the paginated results and the filter parameters for form binding
        return view('reports.index', [
            'results' => $results,
            'start'   => $start,
            'end'     => $end,
        ]);
    }
}
