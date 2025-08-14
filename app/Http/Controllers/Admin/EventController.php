<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Event;
use App\Models\Models\Category;
use App\Models\Models\Tag;
use App\Http\Requests\Admin\StoreEventRequest;
use App\Http\Requests\Admin\UpdateEventRequest;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderByDesc('created_at')->paginate(15);
        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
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
        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);
        $data['author_id'] = Auth::id();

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
        return Inertia::render('Admin/Events/Show', [
            'event' => $event,
            'metaTitle' => $event->title,
            'metaDescription' => str()->limit(strip_tags($event->excerpt ?: $event->description), 150),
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
            'event' => $event,
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? null; // nullable means no change if omitted
        $tagIds = $data['tag_ids'] ?? null;
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);

        $event->update($data);

        $user = $request->user();
        $canCreateTaxonomy = method_exists($user, 'isAdmin') ? $user->isAdmin() : false;

        if (is_array($categoryIds)) {
            if ($canCreateTaxonomy && is_array($categoryNames) && !empty($categoryNames)) {
                foreach ($categoryNames as $rawName) {
                    $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                    if ($name === '') { continue; }
                    $category = Category::firstOrCreate(['name' => $name]);
                    $categoryIds[] = $category->id;
                }
            }
            $categoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
            $event->categories()->sync($categoryIds);
        }
        if (is_array($tagIds)) {
            if ($canCreateTaxonomy && is_array($tagNames) && !empty($tagNames)) {
                foreach ($tagNames as $rawName) {
                    $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                    if ($name === '') { continue; }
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
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully.');
    }
}
