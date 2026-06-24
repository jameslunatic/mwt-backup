<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ErrorEvent;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $recentErrors = ErrorEvent::latest()
            ->take(10)
            ->get(['id', 'exception', 'message', 'url', 'method', 'status', 'created_at', 'response_time_ms', 'user']);

        $stats = [
            'total_errors' => ErrorEvent::count(),
            'errors_last_24h' => ErrorEvent::where('created_at', '>=', Carbon::now()->subDay())->count(),
            'unique_error_types' => ErrorEvent::distinct('exception')->count('exception'),
            'slowest_response_ms' => ErrorEvent::max('response_time_ms'),
        ];

        $dailyTrend = ErrorEvent::selectRaw('DATE(created_at) as day, count(*) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->map(fn ($item) => ['day' => $item->day, 'count' => $item->total]);

        return Inertia::render('Admin/Analytics', [
            'stats' => $stats,
            'recentErrors' => $recentErrors,
            'dailyTrend' => $dailyTrend,
        ]);
    }
}
