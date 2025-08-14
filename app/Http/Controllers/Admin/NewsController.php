<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\News;
use App\Models\Models\Category;
use App\Models\Models\Tag;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->integer('category');
        $tagId = $request->integer('tag');

        $query = News::query()
            ->with([
                'categories:id,name',
                'tags:id,name',
                'author:id,name',
            ])
            ->orderByDesc('published_at');

        if ($categoryId) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId));
        }
        if ($tagId) {
            $query->whereHas('tags', fn ($q) => $q->where('tags.id', $tagId));
        }

        $news = $query->paginate(15)->appends($request->query());

        return Inertia::render('Admin/News/Index', [
            'news' => $news,
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
            'filters' => [
                'category' => $categoryId,
                'tag' => $tagId,
            ],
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
        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);
        $data['author_id'] = Auth::id();

        // Handle image as file upload or existing string path
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = Storage::url($path);
        } elseif (array_key_exists('image', $data) && ($data['image'] === '' || $data['image'] === null)) {
            $data['image'] = null;
        }

        // Resolve or create categories from names
        if (is_array($categoryNames) && !empty($categoryNames)) {
            foreach ($categoryNames as $rawName) {
                $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                if ($name === '') { continue; }
                $category = Category::firstOrCreate(['name' => $name]);
                $categoryIds[] = $category->id;
            }
        }
        // Resolve or create tags from names
        if (is_array($tagNames) && !empty($tagNames)) {
            foreach ($tagNames as $rawName) {
                $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                if ($name === '') { continue; }
                $tag = Tag::firstOrCreate(['name' => $name]);
                $tagIds[] = $tag->id;
            }
        }

        $news = News::create($data);
        // Sync final IDs (unique)
        $finalCategoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
        $finalTagIds = array_values(array_unique(array_map('intval', $tagIds)));
        if (!empty($finalCategoryIds)) {
            $news->categories()->sync($finalCategoryIds);
        }
        if (!empty($finalTagIds)) {
            $news->tags()->sync($finalTagIds);
        }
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
        $categoryIds = $data['category_ids'] ?? null;
        $tagIds = $data['tag_ids'] ?? null;
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);

        // Handle image replacement or removal
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = Storage::url($path);
        } elseif (array_key_exists('image', $data)) {
            // If explicitly empty string or null, clear the image
            if ($data['image'] === '' || $data['image'] === null) {
                $data['image'] = null;
            }
        }

        $news->update($data);

        // If IDs arrays are provided, also merge any provided names
        if (is_array($categoryIds)) {
            if (is_array($categoryNames) && !empty($categoryNames)) {
                foreach ($categoryNames as $rawName) {
                    $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                    if ($name === '') { continue; }
                    $category = Category::firstOrCreate(['name' => $name]);
                    $categoryIds[] = $category->id;
                }
            }
            $categoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
            $news->categories()->sync($categoryIds);
        }
        if (is_array($tagIds)) {
            if (is_array($tagNames) && !empty($tagNames)) {
                foreach ($tagNames as $rawName) {
                    $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                    if ($name === '') { continue; }
                    $tag = Tag::firstOrCreate(['name' => $name]);
                    $tagIds[] = $tag->id;
                }
            }
            $tagIds = array_values(array_unique(array_map('intval', $tagIds)));
            $news->tags()->sync($tagIds);
        }
        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }
}
