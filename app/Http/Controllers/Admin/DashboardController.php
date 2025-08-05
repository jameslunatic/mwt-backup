<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Event;
use App\Models\Models\News;
use App\Models\Models\Official;
use App\Models\Models\Department;
use App\Models\Models\Gallery;
use App\Models\Models\Download;
use App\Models\Models\Bid;
use App\Models\Models\TransparencyDoc;
use App\Models\Models\Page;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get counts for statistics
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

        // Calculate changes (comparing with last month)
        $lastMonth = Carbon::now()->subMonth();
        $currentMonth = Carbon::now();
        
        $changes = [
            'events' => $this->calculateChange(Event::class, $lastMonth, $currentMonth),
            'news' => $this->calculateChange(News::class, $lastMonth, $currentMonth),
            'officials' => $this->calculateChange(Official::class, $lastMonth, $currentMonth),
            'departments' => $this->calculateChange(Department::class, $lastMonth, $currentMonth),
            'gallery_items' => $this->calculateChange(Gallery::class, $lastMonth, $currentMonth),
            'downloads' => $this->calculateChange(Download::class, $lastMonth, $currentMonth),
            'bids' => $this->calculateChange(Bid::class, $lastMonth, $currentMonth),
            'transparency_docs' => $this->calculateChange(TransparencyDoc::class, $lastMonth, $currentMonth),
        ];

        // Get recent activities
        $recentActivities = $this->getRecentActivities();

        // Get system alerts
        $systemAlerts = $this->getSystemAlerts();

        // Get quick stats
        $quickStats = $this->getQuickStats();

        // Get analytics data
        $analytics = $this->getAnalyticsData();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'changes' => $changes,
            'recentActivities' => $recentActivities,
            'systemAlerts' => $systemAlerts,
            'quickStats' => $quickStats,
            'analytics' => $analytics,
        ]);
    }

    private function calculateChange($modelClass, $lastMonth, $currentMonth)
    {
        $lastMonthCount = $modelClass::whereBetween('created_at', [$lastMonth->startOfMonth(), $lastMonth->endOfMonth()])->count();
        $currentMonthCount = $modelClass::whereBetween('created_at', [$currentMonth->startOfMonth(), $currentMonth->endOfMonth()])->count();
        
        if ($lastMonthCount == 0) {
            return $currentMonthCount > 0 ? '+100%' : '0%';
        }
        
        $change = (($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100;
        $sign = $change >= 0 ? '+' : '';
        
        return $sign . round($change, 1) . '%';
    }

    private function getRecentActivities()
    {
        $activities = collect();

        // Get recent events
        $recentEvents = Event::with('author')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($event) {
                return [
                    'title' => 'Event Created',
                    'description' => $event->title,
                    'time' => $event->created_at->diffForHumans(),
                    'type' => 'event',
                    'status' => $event->status === 'published' ? 'success' : 'info',
                    'icon' => 'Calendar',
                    'color' => 'bg-gradient-to-br from-blue-500 to-blue-600',
                ];
            });

        // Get recent news
        $recentNews = News::with('author')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($news) {
                return [
                    'title' => 'News Article Published',
                    'description' => $news->title,
                    'time' => $news->created_at->diffForHumans(),
                    'type' => 'news',
                    'status' => $news->status === 'published' ? 'success' : 'info',
                    'icon' => 'FileText',
                    'color' => 'bg-gradient-to-br from-green-500 to-green-600',
                ];
            });

        // Get recent officials
        $recentOfficials = Official::with('department')
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get()
            ->map(function ($official) {
                return [
                    'title' => 'Official Profile Updated',
                    'description' => $official->name . ' - ' . $official->position,
                    'time' => $official->created_at->diffForHumans(),
                    'type' => 'official',
                    'status' => 'success',
                    'icon' => 'Users',
                    'color' => 'bg-gradient-to-br from-purple-500 to-purple-600',
                ];
            });

        // Get recent departments
        $recentDepartments = Department::orderBy('created_at', 'desc')
            ->limit(2)
            ->get()
            ->map(function ($department) {
                return [
                    'title' => 'Department Added',
                    'description' => $department->name,
                    'time' => $department->created_at->diffForHumans(),
                    'type' => 'department',
                    'status' => 'success',
                    'icon' => 'Building',
                    'color' => 'bg-gradient-to-br from-orange-500 to-orange-600',
                ];
            });

        // Get recent bids
        $recentBids = Bid::orderBy('created_at', 'desc')
            ->limit(2)
            ->get()
            ->map(function ($bid) {
                return [
                    'title' => 'Bid Submission',
                    'description' => $bid->title,
                    'time' => $bid->created_at->diffForHumans(),
                    'type' => 'bid',
                    'status' => 'warning',
                    'icon' => 'Gavel',
                    'color' => 'bg-gradient-to-br from-red-500 to-red-600',
                ];
            });

        // Merge and sort all activities by creation date
        $allActivities = $recentEvents->concat($recentNews)
            ->concat($recentOfficials)
            ->concat($recentDepartments)
            ->concat($recentBids)
            ->sortByDesc('time')
            ->take(5);

        return $allActivities->values();
    }

    private function getSystemAlerts()
    {
        $alerts = collect();

        // Check for system updates (mock for now)
        $alerts->push([
            'type' => 'info',
            'title' => 'System Update Available',
            'description' => 'Version 2.1.0 is ready for installation',
            'time' => '1 hour ago'
        ]);

        // Check storage usage (mock for now)
        $alerts->push([
            'type' => 'warning',
            'title' => 'Storage Space',
            'description' => 'Media storage is at 85% capacity',
            'time' => '3 hours ago'
        ]);

        // Check for recent backups
        $alerts->push([
            'type' => 'success',
            'title' => 'Backup Completed',
            'description' => 'Daily backup completed successfully',
            'time' => '6 hours ago'
        ]);

        return $alerts;
    }

    private function getQuickStats()
    {
        // Mock analytics data - in a real application, you'd fetch this from analytics service
        return [
            'page_views' => '2,847',
            'active_users' => '156',
            'storage_used' => '85%',
            'uptime' => '99.9%'
        ];
    }

    private function getAnalyticsData()
    {
        // Mock analytics data - in a real application, you'd fetch this from analytics service
        return [
            'page_views' => [
                'value' => '2,847',
                'change' => '+12%',
                'change_type' => 'positive'
            ],
            'active_users' => [
                'value' => '156',
                'change' => '+8%',
                'change_type' => 'positive'
            ],
            'downloads' => [
                'value' => '432',
                'change' => '+15%',
                'change_type' => 'positive'
            ]
        ];
    }
} 