<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Event;
use App\Models\Models\Category;
use App\Models\Models\Tag;
use App\Models\User;
use App\Http\Requests\Admin\StoreEventRequest;
use App\Http\Requests\Admin\UpdateEventRequest;
use Inertia\Inertia;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Event::query()
            ->with([
                'user:id,name',
            ])
            ->orderByDesc('published_at');

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($search = $request->query('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($status = $request->query('status')) {
            if (in_array($status, ['published', 'draft', 'archived'], true)) {
                $query->where('status', $status);
            }
        }

        $events = $query->orderByDesc('created_at')->paginate(16)->withQueryString();

        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
            'filters' => [
                'search' => $request->query('search'),
                'status' => $request->query('status'),
            ],
            'can' => [
                'viewAll' => $user->isAdmin(),
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Events/Create', [
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $user = Auth::user();
        if (!$user || !($user->isEditor() || $user->isAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);
        $data['user_id'] = Auth::id();

        //Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        // Admin-only creation of new taxonomy by name
        $user = $request->user();
        $canCreateTaxonomy = method_exists($user, 'isAdmin') ? $user->isAdmin() : false;

        if ($canCreateTaxonomy && is_array($categoryNames) && !empty($categoryNames)) {
            foreach ($categoryNames as $rawName) {
                $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                if ($name === '') { continue; }
                $category = Category::firstOrCreate(['name' => $name]);
                $categoryIds[] = $category->id;
            }
        }
        if ($canCreateTaxonomy && is_array($tagNames) && !empty($tagNames)) {
            foreach ($tagNames as $rawName) {
                $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                if ($name === '') { continue; }
                $tag = Tag::firstOrCreate(['name' => $name]);
                $tagIds[] = $tag->id;
            }
        }

        $event = Event::create($data);

        $finalCategoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
        $finalTagIds = array_values(array_unique(array_map('intval', $tagIds)));

        if (!empty($finalCategoryIds)) {
            $event->categories()->sync($finalCategoryIds);
        }
        if (!empty($finalTagIds)) {
            $event->tags()->sync($finalTagIds);
        }

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load([
            'user:id,name',
        ]);
        return Inertia::render('Admin/Events/Show', [
            'event' => $event,
            'metaTitle' => $event->title,
            'metaDescription' => str()->limit(strip_tags($event->excerpt ?: $event->description), 150),
            //'metaImage' => $event->image ? asset('storage/' . $event->image) : null,
            'metaImage' => $event->image,
        ]);
    }

    public function edit(Event $event)
{
    $event->load([
        'categories:id,name',
        'tags:id,name',
    ]);

    return Inertia::render('Admin/Events/Edit', [
        'event' => $event->only([
            'id',
            'title',
            'slug',
            'excerpt',
            'body',
            'description',
            'location',
            'start_date',
            'end_date',
            'image',
            'image_url', //accessor
            'status',
            'published_at',
        ]) + [
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
        ],
    ]);
}


    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $user = Auth::user();

        if ($user->id !== $event->user_id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validated();

        $categoryIds = $data['category_ids'] ?? null;
        $tagIds = $data['tag_ids'] ?? null;
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];

        //Handle image upload/replacement/deletion
        if ($request->hasFile('image')) {
            //If new file is uploaded, delete old and save new path
            if ($event->iamge && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = $request->file('image')->store('events', 'public');
        } elseif ($request->filled('image') && $request->input('image') === '') {
            //explicit signal to delete existing image ('')
            if ($event->image && Storage::disk('public')->exists($event->iamge)) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = null; //Set image ffield to null
            console.log('Image deleted successfully');
        } else {
            unset($data['image']);
        }

        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);

        //Update event fields
        $event->update($data);

        $user = $request->user();
        $canCreateTaxonomy = method_exists($user, 'isAdmin') ? $user->isAdmin() : false;

        // Sync categories
        if (is_array($categoryIds)) {
            if ($canCreateTaxonomy && !empty($categoryNames)) {
                foreach ($categoryNames as $rawName) {
                    $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                    if ($name === '') continue;
                    $category = Category::firstOrCreate(['name' => $name]);
                    $categoryIds[] = $category->id;
                }
            }
            $categoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
            $event->categories()->sync($categoryIds);
        }

        // Sync tags
        if (is_array($tagIds)) {
            if ($canCreateTaxonomy && !empty($tagNames)) {
                foreach ($tagNames as $rawName) {
                    $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                    if ($name === '') continue;
                    $tag = Tag::firstOrCreate(['name' => $name]);
                    $tagIds[] = $tag->id;
                }
            }
            $tagIds = array_values(array_unique(array_map('intval', $tagIds)));
            $event->tags()->sync($tagIds);
        }

        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully.');
    }


    public function destroy(Event $event): RedirectResponse
    {
        $user = Auth::user();

        if ($user->id !== $event->user_id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        //delete associated image file
        if ($event->image && Storage::disk('public')->exists($event->image)) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully.');
    }
}
