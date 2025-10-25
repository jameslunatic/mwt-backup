<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Models\News;
use App\Models\Models\Event;
use App\Helpers\SiteSettingsHelper;
use Illuminate\Support\Facades\DB;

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
        $events = Event::where('status', 'published')
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->limit(5)
            ->get(['id', 'title', 'slug', 'description', 'excerpt', 'image', 'start_date', 'end_date', 'location']);

        // Add cache-busting headers
        return response()->json($events)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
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

    public function listEvents(Request $request)
    {
        $currentYear = date('Y');
        $selectedYear = $request->input('year', $currentYear);

        $events = Event::query()
            ->where('status', 'published')
            ->whereYear('start_date', $selectedYear)
            ->orderBy('start_date', 'desc')
            ->get(); // Remove ->paginate(12) to get all events for the year

        $availableYears = Event::query()
        ->where('status', 'published')
        // Use DB::raw to select distinct years from start_date
        ->select(DB::raw('DISTINCT YEAR(start_date) as year'))
        ->orderBy('year', 'desc')
        ->pluck('year')
        ->toArray();

        // Ensure the current year is in the list if no events are recorded for it yet
        if (!in_array((int)$currentYear, $availableYears)) {
            array_unshift($availableYears, (int)$currentYear);
        }

        return Inertia::render('Public/EventsIndex', [
            'events' => $events,
            'availableYears' => $availableYears, // Pass the list of years
            'selectedYear' => (int)$selectedYear, // Pass the currently selected year
            'metaTitle' => 'New & Upcoming Events', // Update meta title
            'metaDescription' => 'Discover events and activities organized by the Municipality.', // Update meta description
        ]);
    }
}
