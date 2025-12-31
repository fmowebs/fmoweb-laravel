<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;

class AdminVisitController extends Controller
{
    public function index(Request $request)
    {
        $query = Visit::query();

        if ($request->filled('path')) {
            $query->where('path', 'like', '%'.$request->input('path').'%');
        }

        $visits = $query->orderByDesc('id')->paginate(50);

        $totalVisits = Visit::count();
        $todayVisits = Visit::whereDate('created_at', now()->toDateString())->count();
        $uniqueVisitors = Visit::distinct('ip')->count('ip');
        $uniquePaths = Visit::distinct('path')->count('path');

        $rawDaily = Visit::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $start = now()->subDays(6)->startOfDay();
        $dailyVisits = collect();

        for ($i = 0; $i < 7; $i++) {
            $date = $start->copy()->addDays($i);
            $match = $rawDaily->firstWhere('date', $date->toDateString());

            $dailyVisits->push([
                'label' => $date->format('d M'),
                'count' => $match->count ?? 0,
            ]);
        }

        $maxDaily = max(1, $dailyVisits->max('count'));

        return view('admin.visits.index', [
            'visits' => $visits,
            'totalVisits' => $totalVisits,
            'todayVisits' => $todayVisits,
            'uniqueVisitors' => $uniqueVisitors,
            'uniquePaths' => $uniquePaths,
            'dailyVisits' => $dailyVisits,
            'maxDaily' => $maxDaily,
        ]);
    }
}
