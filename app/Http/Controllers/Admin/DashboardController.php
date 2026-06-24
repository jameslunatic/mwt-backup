<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Event;
use App\Models\Models\News;
use App\Models\Models\Official;
use App\Models\Models\Department;
use App\Models\Models\Gallery;
use App\Models\Models\Download;
use App\Models\Models\Bid;use App\Models\ErrorEvent;use App\Models\Models\TransparencyDoc;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get current counts
        $stats = [
            'events' => Event::count(),
            'news' => News::count(),
            'officials' => Official::count(),
            'departments' => Department::count(),
            'gallery_items' => Gallery::count(),
            'downloads' => Download::count(),
            'bids' => Bid::count(),
            'transparency_docs' => TransparencyDoc::count(),
        ];

        // Calculate percentage changes (comparing current month vs previous month)
        $changes = [];
        $currentMonth = Carbon::now()->startOfMonth();
        $previousMonth = Carbon::now()->subMonth()->startOfMonth();

        foreach ($stats as $key => $currentCount) {
            $previousCount = $this->getPreviousMonthCount($key, $previousMonth);

            if ($previousCount > 0) {
                $percentageChange = (($currentCount - $previousCount) / $previousCount) * 100;
                $changes[$key] = $percentageChange >= 0 ? "+{$percentageChange}%" : "{$percentageChange}%";
            } else {
                $changes[$key] = $currentCount > 0 ? "+100%" : "0%";
            }
        }

        $errorStats = [
            'total_errors' => ErrorEvent::count(),
            'errors_last_24h' => ErrorEvent::where('created_at', '>=', Carbon::now()->subDay())->count(),
            'unique_error_types' => ErrorEvent::distinct('exception')->count('exception'),
            'slowest_response_ms' => ErrorEvent::max('response_time_ms') ?? 0,
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'changes' => $changes,
            'errorStats' => $errorStats,
        ]);
    }

    private function getPreviousMonthCount($modelType, $previousMonth)
    {
        $endOfPreviousMonth = $previousMonth->copy()->endOfMonth();

        switch ($modelType) {
            case 'events':
                return Event::whereBetween('created_at', [$previousMonth, $endOfPreviousMonth])->count();
            case 'news':
                return News::whereBetween('created_at', [$previousMonth, $endOfPreviousMonth])->count();
            case 'officials':
                return Official::whereBetween('created_at', [$previousMonth, $endOfPreviousMonth])->count();
            case 'departments':
                return Department::whereBetween('created_at', [$previousMonth, $endOfPreviousMonth])->count();
            case 'gallery_items':
                return Gallery::whereBetween('created_at', [$previousMonth, $endOfPreviousMonth])->count();
            case 'downloads':
                return Download::whereBetween('created_at', [$previousMonth, $endOfPreviousMonth])->count();
            case 'bids':
                return Bid::whereBetween('created_at', [$previousMonth, $endOfPreviousMonth])->count();
            case 'transparency_docs':
                return TransparencyDoc::whereBetween('created_at', [$previousMonth, $endOfPreviousMonth])->count();
            default:
                return 0;
        }
    }
}
