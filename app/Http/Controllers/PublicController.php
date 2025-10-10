<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Models\News;
use App\Models\Models\Event;
use App\Helpers\SiteSettingsHelper;
use Carbon\Carbon;

class PublicController extends Controller
{
    public function show(Request $request, $any = null)
    {
        // Map $any to a Vue page, e.g. /about -> Public/About.vue
        $page = $any ? 'Public/' . collect(explode('/', $any))->map(fn($part) => ucfirst($part))->implode('/') : 'Public/Home';
        if (!view()->exists("js/pages/{$page}.vue")) {
            abort(404);
        }

        // Get site settings for the page
        $siteSettings = SiteSettingsHelper::getAll();

        // Get events for the home page
        $events = null;
        if ($page === 'Public/Home') {
            $events = Event::where('status', 'published')
                ->where('start_date', '>=', now())
                ->orderBy('start_date')
                ->limit(5)
                ->get(['id', 'title', 'slug', 'description', 'excerpt', 'image', 'start_date', 'end_date', 'location']);
        }

        return Inertia::render($page, [
            'siteSettings' => $siteSettings,
            'events' => $events
        ]);
    }

    public function getNews()
    {
        $news = News::where('status', 'published')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get(['id', 'title', 'slug', 'excerpt', 'image', 'published_at']);


        // Add cache-busting headers
        return response()->json($news)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function getEvents()
    {
        // 1. Fetch events
        $events = Event::where('status', 'published')
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->get(['id', 'title', 'slug', 'description', 'excerpt', 'image', 'start_date', 'end_date', 'location']);

        // 2. Group and transform the data
        $groupedEvents = $events->groupBy(function ($event) {
            // Group by full month name and year (e.g., "August 2024")
            return Carbon::parse($event->start_date)->format('F Y');
        })->map(function ($events, $monthYear) {
            // Transform each group into the GroupedEvents interface structure
            return [
                'monthYear' => $monthYear,
                'events' => $events->values()->toArray(),
            ];
        })->values(); // Convert the collection of groups to a simple array for the frontend

        // 3. Return as JSON
        return response()->json($groupedEvents)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache');
    }

    public function showNews(News $news)
    {
        if ($news->status !== 'published') {
            abort(404);
        }

        return Inertia::render('Public/NewsShow', [
            'news' => $news,
            'metaTitle' => $news->title,
            'metaDescription' => $news->excerpt ?? str()->limit(strip_tags($news->body), 150),
            'metaImage' => $news->image,
        ]);
    }

    public function showEvent(Event $event)
    {
        if ($event->status !== 'published') {
            abort(404);
        }

        return Inertia::render('Public/EventShow', [
            'event' => $event,
            'metaTitle' => $event->title,
            'metaDescription' => $event->excerpt ?? str()->limit(strip_tags($event->description), 150),
            'metaImage' => $event->image,
        ]);
    }

    public function listNews()
    {
        $news = News::where('status', 'published')
            ->orderByDesc('published_at')
            ->paginate(12);

        return Inertia::render('Public/NewsIndex', [
            'news' => $news,
            'metaTitle' => 'Latest News & Updates',
            'metaDescription' => 'Stay updated with the latest news and announcements from the Municipality of Camarines Sur.',
        ]);
    }

    public function listEvents()
    {
        $events = Event::where('status', 'published')
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->paginate(12);

        return Inertia::render('Public/EventsIndex', [
            'events' => $events,
            'metaTitle' => 'Upcoming Events',
            'metaDescription' => 'Discover upcoming events and activities in the Municipality of Camarines Sur.',
        ]);
    }
}
