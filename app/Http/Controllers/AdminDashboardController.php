<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Temporarily disable cache to fix timeout issue
        $projectCount = Project::count();
        $publishedProjects = Project::where('is_published', true)->count();

        $totalVisits = Visit::count();
        $todayVisits = Visit::whereDate('created_at', now()->toDateString())->count();
        $uniqueVisitors = Visit::distinct('ip')->count('ip');

        $todayVisitorDetails = Visit::whereDate('created_at', now()->toDateString())
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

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

        return view('admin.dashboard', [
            'projectCount' => $projectCount,
            'publishedProjects' => $publishedProjects,
            'totalVisits' => $totalVisits,
            'todayVisits' => $todayVisits,
            'uniqueVisitors' => $uniqueVisitors,
            'todayVisitorDetails' => $todayVisitorDetails,
            'dailyVisits' => $dailyVisits,
            'maxDaily' => $maxDaily,
        ]);
    }
}
