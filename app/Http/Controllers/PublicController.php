<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Award;
use App\Models\Order;
use App\Models\Models\News;
use App\Models\Models\Event;
use App\Models\Models\Barangay;
use App\Models\Models\Download;
use App\Models\Models\Page;
use App\Models\Models\TransparencyDoc;
use App\Models\Models\AboutMunicipality;
use App\Models\Models\AboutOrigin;
use App\Models\Models\AboutHistory;
use App\Helpers\SiteSettingsHelper;
use Illuminate\Support\Facades\DB;
//use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;


class PublicController extends Controller
{
    public function getHomeData() {
        //$user = Auth::user();

        $eventsQuery = Event::where('status', 'published')
            ->orderBy('start_date', 'desc');

        // User Filter commented out, for potential use
        // if ($user && !$user->isAdmin()) {
        //     $eventsQuery->where('user_id', $user->id);
        // }

        $events = $eventsQuery
            ->get(['id', 'title', 'slug', 'description', 'excerpt', 'image', 'start_date', 'end_date', 'location']);

        // Fetch News (Copy from your existing show method logic)
        $newsQuery = News::where('published_at', '<=', now())
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->limit(4);

        // User Filter, commented out for potential use
        // if ($user && !$user->isAdmin()) {
        //     $newsQuery->where('user_id', $user->id);
        // }

        $news = $newsQuery
            ->get(['title', 'excerpt', 'image', 'published_at', 'slug']);

        //$barangays = $this->getFilteredBarangays();
        $barangays = Barangay::where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug']);

        $downloads = Download::where('status', 'published')
            ->orderBy('title')
            ->limit(6)
            ->get(['title', 'slug', 'excerpt', 'file', 'icon_path']);

        $orders = Order::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->get(['id', 'order_number', 'category', 'description', 'slug', 'file', 'published_at']);

        $ordersByCategory = $orders->groupBy('category')->all();
        $administrativeOrders = $ordersByCategory['administrative'] ?? collect([]);
        $executiveOrders = $ordersByCategory['executive'] ?? collect([]);

        $siteSettings = SiteSettingsHelper::getAll();

        return [
            'events' => $events,
            'news' => $news,
            'barangays' => $barangays,
            'downloads' => $downloads,
            'orders' => [
                'administrative' => $administrativeOrders->take(3)->toArray(),
                'executive' => $executiveOrders->take(3)->toArray(),
            ],
            'siteSettings' => $siteSettings,
            'metaTitle' => $siteSettings['site_title'] ?? 'Municipality Website',
            'metaDescription' => $siteSettings['site_description'] ?? 'Official website of the Municipality.',
        ];
    }

    public function getArchives() {
        // -------------------------- Events Archives ------------------//
        $eventsArchives = Event::where('status', 'archived')
            ->orderByDesc('start_date')
            ->get(['id', 'title', 'slug', 'description', 'excerpt', 'image', 'start_date', 'end_date', 'location']);

        //------------------------- News Archives ------------------//
        $newsArchives = News::where('status', 'archived')
            ->orderByDesc('published_at')
            ->get(['title', 'excerpt', 'image', 'published_at', 'slug']);

        //------------------------- Downloads Archives ------------------//
        $downloadsArchives = Download::where('status', 'archived')
            ->orderBy('title')
            ->get(['title', 'slug', 'excerpt', 'file', 'icon_path', 'published_at']);

        //------------------------- Orders Archives ------------------//
        $orders = Order::query()
            ->where('status', 'archived')
            ->orderByDesc('published_at')
            ->get(['id', 'order_number', 'category', 'description', 'slug', 'file', 'published_at']);

        $ordersByCategory = $orders->groupBy('category')->all();
        $adminOrders = $ordersByCategory['administrative'] ?? collect([]);
        $execOrders = $ordersByCategory['executive'] ?? collect([]);

        //------------------------- Transparency Docs Archives ------------------//
        $transparencydocArchives = TransparencyDoc::where('status', 'archived')
            ->orderByDesc('published_at')
            ->get(['id', 'title', 'slug', 'description', 'file', 'category', 'subcategory', 'published_at']);

        return Inertia::render('Public/Archives', [
            'events' => $eventsArchives,
            'news' => $newsArchives,
            'downloads' => $downloadsArchives,
            'orders' => [
                'administrative' => $adminOrders->toArray(),
                'executive' => $execOrders->toArray(),
            ],
            'transparencydocs' => $transparencydocArchives,
        ]);
    }

    public function show(Request $request, $any = null)
    {
        // Map $any to a Vue page, e.g. /about -> Public/About.vue
        $page = $any ? 'Public/' . collect(explode('/', $any))->map(fn($part) => ucfirst($part))->implode('/') : 'Public/Home';
        if (!view()->exists("js/pages/{$page}.vue")) {
            abort(404);
        }

        $data = [];

        if ($page === 'Public/Home') {
            // Use the new helper method for the home page
            $data = $this->getHomeData();
        } else {
            // Get site settings for non-home pages if not already done
            $data['siteSettings'] = SiteSettingsHelper::getAll();
        }

        return Inertia::render($page, $data);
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

    public function getDownloads()
    {
        $downloads = Download::where('status', 'published')
            ->orderBy('title')
            ->get(['title', 'slug', 'description', 'file', 'icon_path']);

        return response()->json($downloads)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function getOrders()
    {
        $orders = Order::where('status', 'published')
            ->orderByDesc('published_at')
            ->get(['id', 'order_number', 'category', 'description', 'slug', 'file', 'published_at']);

        return response()->json($orders)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function getTransparencyDocs()
    {
        $docs = TransparencyDoc::where('status', 'published')
            ->orderByDesc('published_at')
            ->get(['id', 'title', 'slug', 'description', 'file', 'category', 'subcategory', 'published_at']);

        return response()->json($docs)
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

    public function listNews(Request $request)
    {
        //$user = Auth::user();

        $query = News::where('published_at', '<=', now())
            ->where('status', 'published')
            ->orderByDesc('published_at');

        // if ($user && !$user->isAdmin()) {
        //     $query->where('user_id', $user->id);
        // }

        $news = $query->paginate(12)->withQueryString();

        return Inertia::render('Public/NewsIndex', [
            'news' => $news,
            'metaTitle' => 'Latest News & Updates',
            'metaDescription' => 'Stay updated with the latest news and announcements from the Municipality of Camarines Sur.',
        ]);
    }

    public function listEvents(Request $request)
    {
        //$user = Auth::user();

        $currentYear = date('Y');
        $selectedYear = $request->input('year', $currentYear);

        $eventsQuery = Event::query()
            ->where('status', 'published')
            ->whereYear('start_date', $selectedYear);

        // if ($user && !$user->isAdmin()) {
        //     $eventsQuery->where('user_id', $user->id);
        // }

        $events = $eventsQuery
            ->orderBy('start_date', 'desc')
            ->get();

        $availableYearsQuery = Event::query()
            ->where('status', 'published');

        // if ($user && !$user->isAdmin()) {
        //     $availableYearsQuery->where('user_id', $user->id);
        // }

        $availableYears = $availableYearsQuery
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

    public function showBarangay(string $slug)
    {
        // Find the barangay by slug, and ensure it is active. Fails if not found.
        $barangay = Barangay::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        //$activeBarangays = $this->getFilteredBarangays()
        //    ->filter(fn($b) => $b->slug !== $slug)
        //    ->values();
        $activeBarangays = Barangay::where('is_active', true)
            ->where('slug', '!=', $slug)
            ->orderBy('name')
            ->get(['name', 'slug']);


        // Pass the storage URL for the frontend to correctly load images
        $storageUrl = Storage::url('');

        return Inertia::render('Public/BarangayShow', [
            'barangay' => $barangay,
            'activeBarangays' => $activeBarangays,
            'storageUrl' => $storageUrl,
        ]);
    }

    // private function getFilteredBarangays()
    // {
    //     $user = Auth::user();

    //     $query = Barangay::where('is_active', true)
    //         ->orderBy('name');

    //     if ($user && !$user->isAdmin()) {
    //         $query->where('user_id', $user->id);
    //     }

    //     return $query->get(['name', 'slug']);
    // }

    public function listBarangays()
    {
        // $barangays = $this->getFilteredBarangays();
        $barangays = Barangay::where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug']);

        return Inertia::render('Public/BarangayIndex', [
            'barangays' => $barangays,
            'metaTitle' => 'Barangays of the Municipality',
            'metaDescription' => 'Explore the various barangays of our municipality.',
        ]);
    }

    public function listAwards(Request $request)
    {

        $awardsQuery = Award::query()
            ->orderBy('date_awarded', 'desc')
            ->get()
            ->groupBy(function ($award) {
                return \Carbon\Carbon::parse($award->date_awarded)->year;
            });

        return Inertia::render('Public/Awards&Recognition', [
            'awardsByYear' => $awardsQuery,
        ]);
    }

    public function showDownload (Download $download)
    {
        if ($download->status !== 'published') {
            abort(404);
        }

        return Inertia::render('Public/DownloadShow', [
            'download' => $download,
            'metaTitle' => $download->title,
            'metaDescription' => $download->excerpt ?? str()->limit(strip_tags($download->description), 150),
        ]);
    }

    public function serveDownloadFile(Download $download)
    {
        if ($download->status !== 'published') {
            abort(404);
        }

        if (!isset($download->file['path'])) {
            abort(404);
        }

        $disk = Storage::disk('local');
        if (!$disk->exists($download->file['path'])) {
            $disk = Storage::disk('public');
            if (!$disk->exists($download->file['path'])) {
                abort(404);
            }
        }

        $path = $disk->path($download->file['path']);
        $headers = [
            'Content-Type' => $download->file['mime_type'] ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ];

        return response()->file($path, $headers);
    }

    public function downloadDownloadFile(Download $download)
    {
        if ($download->status !== 'published') {
            abort(404);
        }

        if (!isset($download->file['path'])) {
            abort(404);
        }

        $disk = Storage::disk('local');
        if (!$disk->exists($download->file['path'])) {
            $disk = Storage::disk('public');
            if (!$disk->exists($download->file['path'])) {
                abort(404);
            }
        }

        $path = $disk->path($download->file['path']);
        $headers = [
            'Content-Type' => $download->file['mime_type'] ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'attachment; filename="' . addcslashes($download->file['original_name'] ?? basename($path), '"') . '"',
        ];

        return response()->file($path, $headers);
    }

    public function listDownloads (Request $request)
    {
        $downloads = Download::where('status', 'published')
            ->orderByDesc('created_at')
            ->paginate(20)->withQueryString();

        return Inertia::render('Public/DownloadableForms', [
            'downloads' => $downloads,
            'metaTitle' => 'Downloadable Forms',
            'metaDescription' => 'List of downloadable forms and documents for public use.',
        ]);
    }

    public function showOrder (Order $order)
    {
        if ($order->status !== 'published') {
            abort(404);
        }

        $storageUrl = Storage::url('');

        return Inertia::render('Public/OrderShow', [
            'order' => $order,
            'storageUrl' => $storageUrl,
            'metaTitle' => $order->title,
            'metaDescription' => $order->excerpt ?? str()->limit(strip_tags($order->description), 150),
        ]);
    }

    public function listOrders (Request $request)
    {
        $categoryFilter = $request->input('category', 'administrative');

        $latestYear = Order::where('status', 'published')
            ->max(DB::raw('YEAR(published_at)'));
        $defaultYear = $latestYear ?? Carbon::now()->year;
        $yearFilter = $request->input('year', $defaultYear);

        $ordersQuery = Order::where('status', 'published')
            ->orderByDesc('published_at');

        if (in_array($categoryFilter, ['administrative', 'executive'])) {
            $ordersQuery->where('category', $categoryFilter);
        }

        if ($yearFilter && is_numeric($yearFilter)) {
            $ordersQuery->whereYear('published_at', $yearFilter);
        }

        $orders = $ordersQuery->paginate(20)->withQueryString();

        $publishedYears = Order::selectRaw('YEAR(published_at) as year')
            ->where('status', 'published')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        return Inertia::render('Public/OrdersIndex', [
            'orders' => $orders,
            'publishedYears' => $publishedYears,
            'activeYear' => $yearFilter,
            'activeCategoryFilter' => $categoryFilter,
            'metaTitle' => 'Administrative and Executive Orders',
            'metaDescription' => 'List of administrative and executive orders from the government',
        ]);
    }

    public function showTransparencyDoc(Request $request, TransparencyDoc $transparencydoc)
    {
        if ($transparencydoc->status !== 'published') {
            abort(404);
        }

        $from = $request->input('from');
        $pageMap = [
            'transparency' => route('TransparencySeal'),
            'registration' => route('CertificateOfRegistration'),
            'safety' => route('SafetySeal'),
            'citizencharter' => route('CitizensCharter'),
        ];
        $backUrl = $pageMap[$from] ?? route('TransparencyLanding');

        $storageUrl = Storage::url('');

        return Inertia::render('Public/TransparencyDocShow', [
            'transparencydoc' => $transparencydoc,
            'storageUrl' => $storageUrl,
            'from' => $from,
            'backUrl' => $backUrl,
            'metaTitle' => $transparencydoc->title,
            'metaDescription' => $transparencydoc->excerpt ?? str()->limit(strip_tags($transparencydoc->description), 150),
        ]);
    }

    public function listTransparencyDocs(Request $request)
    {
        $categoryFilter = $request->input('category');
        $subcategoryFilter = $request->input('subcategory');
        $yearFilter = $request->input('year');

        $query = TransparencyDoc::where('status', 'published')
            ->orderByDesc('published_at');

        if ($categoryFilter) {
            $query->where('category', $categoryFilter);
        }

        if ($subcategoryFilter) {
            $query->where('subcategory', $subcategoryFilter);
        }

        if ($yearFilter && is_numeric($yearFilter)) {
            $query->whereYear('published_at', $yearFilter);
        }

        $docs = $query->paginate(20)->withQueryString();

        $publishedYears = TransparencyDoc::selectRaw('YEAR(published_at) as year')
            ->where('status', 'published')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        $categoryOptions = [
            ['label' => 'Transparency Seal', 'value' => 'transparency'],
            ["label" => "Citizen's Charter", 'value' => 'citizencharter'],
            ['label' => 'Certificate of Registration', 'value' => 'registration'],
            ['label' => 'Safety Seal', 'value' => 'safety'],
        ];

        // Determine a category-specific label and meta title when a category is active
        $categoryLabel = null;
        foreach ($categoryOptions as $opt) {
            if (isset($categoryFilter) && $opt['value'] === $categoryFilter) {
                $categoryLabel = $opt['label'];
                break;
            }
        }

        $metaTitle = $categoryLabel ? ($categoryLabel . ' Documents') : 'Transparency Documents';
        $metaDescription = $categoryLabel
            ? "Browse published {$categoryLabel} documents by category, subcategory, and year."
            : 'Browse published transparency documents by category, subcategory, and year.';

        // Subcategory options (label/value) for the currently selected category, if any
        $subcategoryOptions = [];
        if ($categoryFilter) {
            $subcats = TransparencyDoc::where('status', 'published')
                ->where('category', $categoryFilter)
                ->pluck('subcategory')
                ->unique()
                ->filter()
                ->toArray();

            foreach ($subcats as $s) {
                $subcategoryOptions[] = [
                    'label' => ucwords(str_replace(['_'], ' ', $s)),
                    'value' => $s,
                ];
            }
        }

        // Choose the page to render based on category
        $pageMap = [
            'transparency' => 'Public/TransparencySeal',
            'registration' => 'Public/CertificateOfRegistration',
            'safety' => 'Public/SafetySeal',
            'citizencharter' => 'Public/CitizensCharter',
        ];

        $pageToRender = $pageMap[$categoryFilter] ?? 'Public/TransparencySeal';

        return Inertia::render($pageToRender, [
            'transparencydocs' => $docs,
            'publishedYears' => $publishedYears,
            'activeCategoryFilter' => $categoryFilter,
            'activeSubcategoryFilter' => $subcategoryFilter,
            'activeYear' => $yearFilter,
            'categoryOptions' => $categoryOptions,
            'subcategoryOptions' => $subcategoryOptions,
            'storageUrl' => Storage::url(''),
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription,
        ]);
    }

    public function showPage (string $page) //reference showBarangay
    {
        // Find NGA page by slug, fails if not published
        $page = Page::where('slug', $page)
            ->where('status', 'published')
            ->firstOrFail();

        $storageUrl = Storage::url('');

        return Inertia::render('Public/NGA-Show', [
            'page' => $page,
            'storageUrl' => $storageUrl,
            'metaTitle' => $page->title,
            'metaDescription' => $page->tagline ?? str()->limit(strip_tags($page->description), 150),
        ]);
    }

    public function listPage (Request $request)
    {
        $pages = Page::where('status', 'published')
            ->orderByDesc('published_at')
            ->paginate(20)->withQueryString();

        $storageUrl = Storage::url('');

        return Inertia::render('Public/NGA-Index', [
            'pages' => $pages,
            'storageUrl' => $storageUrl,
            'metaTitle' => 'Pages',
            'metaDescription' => 'List of informational pages about the municipality.',
        ]);
    }

    public function showTheMunicipality()
    {
        $municipalityData = AboutMunicipality::first();

        $data = [
            'municipality' => $municipalityData,
            'siteSettings' => SiteSettingsHelper::getAll(),
            'metaTitle' => 'About Our Municipality',
            'metaDescription' => 'Learn about our municipality, its culture, and community.',
        ];

        return Inertia::render('Public/TheMunicipality', $data);
    }

    public function showOriginFiesta()
    {
        $originData = AboutOrigin::first();

        $data = [
            'about' => $originData,
            'siteSettings' => SiteSettingsHelper::getAll(),
            'metaTitle' => 'The Sacred Origins of Our Annual Fiesta',
            'metaDescription' => 'Discover the rich history and traditions of our annual fiesta celebration.',
        ];

        return Inertia::render('Public/OriginFiesta', $data);
    }

    public function showHistoryMunicipality()
    {
        $historyData = AboutHistory::first();

        $data = [
            'history' => $historyData,
            'siteSettings' => SiteSettingsHelper::getAll(),
            'metaTitle' => 'History of Our Municipality',
            'metaDescription' => 'Explore the rich and fascinating history of our municipality from its origins to modern times.',
        ];

        return Inertia::render('Public/HistoryMunicipality', $data);
    }
}
