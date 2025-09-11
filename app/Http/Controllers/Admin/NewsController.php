<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Models\Tag;
use App\Models\Models\News;
use Illuminate\Http\Request;
use App\Models\Models\Category;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::query()
            ->with([
                'categories:id,name',
                'tags:id,name',
                'author:id,name',
            ])
            ->orderByDesc('published_at');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('excerpt', 'like', "%{$search}%")
                ->orWhere('body', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status') && in_array($request->status, ['published', 'draft', 'archived'])) {
            $query->where('status', $request->status);
        }

        // Category Filter
        if ($request->filled('categories')) {
            $query->whereHas('categories', fn ($q) =>
                $q->whereIn('categories.id', (array) $request->categories)
            );
        }

        // Tag Filter
        if ($request->filled('tags')) {
            $query->whereHas('tags', fn ($q) =>
                $q->whereIn('tags.id', (array) $request->tags)
            );
        }


        $news = $query->paginate(15)->withQueryString();

        return Inertia::render('Admin/News/Index', [
            'news' => $news,
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
            'filters' => $request->only(['search', 'status', 'category', 'tag']),
        ]);
    }


    public function create()
    {
        return Inertia::render('Admin/News/Create', [
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        // Log the raw request data for debugging
        Log::info('Raw request data:', $request->all());

        // Get validated data
        $data = $request->validated();
        Log::info('Validated data:', $data);

        // Extract category and tag data
        $categoryIds = is_array($data['category_ids'] ?? null) ? $data['category_ids'] : [];
        $tagIds = is_array($data['tag_ids'] ?? null) ? $data['tag_ids'] : [];
        $categoryNames = is_array($data['category_names'] ?? null) ? $data['category_names'] : [];
        $tagNames = is_array($data['tag_names'] ?? null) ? $data['tag_names'] : [];

        // Log extracted data
        Log::info('Extracted data:', [
            'category_ids' => $categoryIds,
            'tag_ids' => $tagIds,
            'category_names' => $categoryNames,
            'tag_names' => $tagNames
        ]);

        // Clean up data array
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);
        $data['author_id'] = Auth::id();

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = Storage::url($path);
        } elseif (array_key_exists('image', $data) && ($data['image'] === '' || $data['image'] === null)) {
            $data['image'] = null;
        }

        // Create the news article
        $news = News::create($data);

        // Process categories
        $finalCategoryIds = [];

        // Handle existing category IDs
        if (!empty($categoryIds)) {
            $existingCategories = Category::whereIn('id', $categoryIds)->pluck('id')->toArray();
            $finalCategoryIds = array_merge($finalCategoryIds, $existingCategories);
            Log::info('Existing category IDs:', $existingCategories);
        }

        // Handle new category names
        foreach ($categoryNames as $rawName) {
            $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
            if (!empty($name)) {
                $category = Category::firstOrCreate(['name' => $name]);
                $finalCategoryIds[] = $category->id;
                Log::info('Created new category:', ['id' => $category->id, 'name' => $name]);
            }
        }

        // Sync categories
        $finalCategoryIds = array_values(array_unique($finalCategoryIds));
        $news->categories()->sync($finalCategoryIds);

        // Process tags
        $finalTagIds = [];

        // Handle existing tag IDs
        if (!empty($tagIds)) {
            $existingTags = Tag::whereIn('id', $tagIds)->pluck('id')->toArray();
            $finalTagIds = array_merge($finalTagIds, $existingTags);
            Log::info('Existing tag IDs:', $existingTags);
        }

        // Handle new tag names
        foreach ($tagNames as $rawName) {
            $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
            if (!empty($name)) {
                $tag = Tag::firstOrCreate(['name' => $name]);
                $finalTagIds[] = $tag->id;
                Log::info('Created new tag:', ['id' => $tag->id, 'name' => $name]);
            }
        }

        // Sync tags
        $finalTagIds = array_values(array_unique($finalTagIds));
        $news->tags()->sync($finalTagIds);

        // Log the final state
        $news->load(['categories', 'tags']);
        Log::info('Successfully created news article with relationships', [
            'news_id' => $news->id,
            'categories' => $news->categories->pluck('id', 'name'),
            'tags' => $news->tags->pluck('id', 'name')
        ]);

        return redirect()->route('admin.news.index')->with('success', 'News created successfully.');
    }

    public function show(News $news)
    {
        $news->load([
            'categories:id,name',
            'tags:id,name',
            'author:id,name',
        ]);
        return Inertia::render('Admin/News/Show', [
            'news' => $news,
            'metaTitle' => $news->title,
            'metaDescription' => $news->excerpt ?? str()->limit(strip_tags($news->body), 150),
            'metaImage' => $news->image,
        ]);
    }

    public function edit(News $news)
    {
        $news->load([
            'categories:id,name',
            'tags:id,name',
        ]);
        return Inertia::render('Admin/News/Edit', [
            'news' => $news,
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news)
    {
        $data = $request->validated();

        // Extract and normalize input
        $categoryIds = is_array($data['category_ids'] ?? null) ? $data['category_ids'] : [];
        $tagIds = is_array($data['tag_ids'] ?? null) ? $data['tag_ids'] : [];
        $categoryNames = is_array($data['category_names'] ?? null) ? $data['category_names'] : [];
        $tagNames = is_array($data['tag_names'] ?? null) ? $data['tag_names'] : [];

        // Log for debugging
        Log::info('Updating news with categories/tags', [
            'news_id' => $news->id,
            'category_ids' => $categoryIds,
            'category_names' => $categoryNames,
            'tag_ids' => $tagIds,
            'tag_names' => $tagNames
        ]);

        // Clean up data array
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = Storage::url($path);
        } elseif (array_key_exists('image', $data) && ($data['image'] === '' || $data['image'] === null)) {
            $data['image'] = null;
        }

        // Update the news article
        $news->update($data);

        // Handle categories
        $finalCategoryIds = [];
        foreach ($categoryNames as $rawName) {
            $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
            if (!empty($name)) {
                $category = Category::firstOrCreate(['name' => $name]);
                $finalCategoryIds[] = $category->id;
            }
        }
        // Add existing category IDs
        $finalCategoryIds = array_merge($finalCategoryIds, $categoryIds);
        // Sync all categories (empty array will remove all relations)
        $news->categories()->sync(array_unique($finalCategoryIds));

        // Handle tags
        $finalTagIds = [];
        foreach ($tagNames as $rawName) {
            $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
            if (!empty($name)) {
                $tag = Tag::firstOrCreate(['name' => $name]);
                $finalTagIds[] = $tag->id;
            }
        }
        // Add existing tag IDs
        $finalTagIds = array_merge($finalTagIds, $tagIds);
        // Sync all tags (empty array will remove all relations)
        $news->tags()->sync(array_unique($finalTagIds));
        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    public function updateStatus(Request $request, News $news) {
        $request->validate([ 'status' => 'required|in:draft,published,archived', ]);
        $news->status = $request->status; $news->save();

        return response()->json([
            'success' => true,
            'status' => $news->status,
        ]);
    }


    public function destroy(News $news): RedirectResponse
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }
}
