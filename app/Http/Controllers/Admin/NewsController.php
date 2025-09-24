<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Models\Tag;
use App\Models\Models\News;
use Illuminate\Http\Request;
use App\Models\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = News::query()
            ->with([
                'categories:id,name',
                'tags:id,name',
                'user:id,name',
            ])
            ->orderByDesc('published_at');

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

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
            'can' => [
                'viewAll' => $user->isAdmin(),
            ]
        ]);
    }


    public function create()
    {
        return Inertia::render('Admin/News/Create', [
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Authorization
        $user = Auth::user();
        if (!$user || !($user->isEditor() || $user->isAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        // Validation (from StoreNewsRequest)
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['sometimes', 'nullable', 'string', 'max:255', 'unique:news,slug'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published,archived'],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'category_names' => ['sometimes', 'array'],
            'category_names.*' => ['string', 'min:1', 'max:50'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'tag_names' => ['sometimes', 'array'],
            'tag_names.*' => ['string', 'min:1', 'max:50'],
        ]);

        // Normalize category/tag input
        $data['category_ids'] = $this->prepareArrayInput($request, 'category_ids');
        $data['category_names'] = $this->prepareArrayInput($request, 'category_names');
        $data['tag_ids'] = $this->prepareArrayInput($request, 'tag_ids');
        $data['tag_names'] = $this->prepareArrayInput($request, 'tag_names');

        Log::info('Validated data:', $data);

        $categoryIds = $data['category_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];

        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);
        $data['user_id'] = $user->id;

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
            'user:id,name',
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

    public function update(Request $request, News $news): RedirectResponse
    {
        // Authorization
        $user = Auth::user();

        if ($user->id !== $news->user_id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // PATCH: status only
        if ($request->isMethod('patch')) {
            $data = $request->validate([
                'status' => ['required', 'in:draft,published,archived'],
            ]);
            $news->update($data);
            return redirect()->route('admin.news.index')->with('success', 'News status updated successfully.');
        }

        // Validation (from UpdateNewsRequest)
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['sometimes', 'nullable', 'string', 'max:255', 'unique:news,slug,' . $news->id],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published,archived'],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'category_names' => ['sometimes', 'array'],
            'category_names.*' => ['string', 'min:1', 'max:50'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'tag_names' => ['sometimes', 'array'],
            'tag_names.*' => ['string', 'min:1', 'max:50'],
        ]);

        // Normalize input
        $data['category_ids'] = $this->prepareArrayInput($request, 'category_ids');
        $data['category_names'] = $this->prepareArrayInput($request, 'category_names');
        $data['tag_ids'] = $this->prepareArrayInput($request, 'tag_ids');
        $data['tag_names'] = $this->prepareArrayInput($request, 'tag_names');

        $categoryIds = $data['category_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];

        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);

        // Handle image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = Storage::url($path);
        } elseif (array_key_exists('image', $data) && ($data['image'] === '' || $data['image'] === null)) {
            $data['image'] = null;
        }

        $news->update($data);

        // Process categories
        $finalCategoryIds = [];
        if (!empty($categoryIds)) {
            $existingCategories = Category::whereIn('id', $categoryIds)->pluck('id')->toArray();
            $finalCategoryIds = array_merge($finalCategoryIds, $existingCategories);
            Log::info('Existing category IDs (update):', $existingCategories);
        }
        foreach ($categoryNames as $rawName) {
            $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
            if (!empty($name)) {
                $category = Category::firstOrCreate(['name' => $name]);
                $finalCategoryIds[] = $category->id;
                Log::info('Created/attached category (update):', ['id' => $category->id, 'name' => $name]);
            }
        }
        $finalCategoryIds = array_values(array_unique($finalCategoryIds));
        $news->categories()->sync($finalCategoryIds);

        // Process tags
        $finalTagIds = [];
        if (!empty($tagIds)) {
            $existingTags = Tag::whereIn('id', $tagIds)->pluck('id')->toArray();
            $finalTagIds = array_merge($finalTagIds, $existingTags);
            Log::info('Existing tag IDs (update):', $existingTags);
        }
        foreach ($tagNames as $rawName) {
            $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
            if (!empty($name)) {
                $tag = Tag::firstOrCreate(['name' => $name]);
                $finalTagIds[] = $tag->id;
                Log::info('Created/attached tag (update):', ['id' => $tag->id, 'name' => $name]);
            }
        }
        $finalTagIds = array_values(array_unique($finalTagIds));
        $news->tags()->sync($finalTagIds);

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
        $user = Auth::user();

        if ($user->id !== $news->user_id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }

    private function prepareArrayInput(Request $request, string $key): array
    {
        if (!$request->has($key)) return [];

        $value = $request->input($key);

        if (is_string($value)) {
            return array_filter(explode(',', $value));
        }

        if (is_array($value)) {
            return array_values(array_filter($value, fn($item) => $item !== null && $item !== ''));
        }

        return [];
    }
}
