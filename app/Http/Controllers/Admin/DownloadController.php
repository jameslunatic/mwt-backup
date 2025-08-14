<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Download;
use App\Models\Models\Category;
use App\Models\Models\Tag;
use App\Http\Requests\Admin\StoreDownloadRequest;
use App\Http\Requests\Admin\UpdateDownloadRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::orderByDesc('published_at')->paginate(20);
        return Inertia::render('Admin/Downloads/Index', [
            'downloads' => $downloads,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Downloads/Create', [
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreDownloadRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);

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

        $download = Download::create($data);
        $finalCategoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
        $finalTagIds = array_values(array_unique(array_map('intval', $tagIds)));
        if (!empty($finalCategoryIds)) {
            $download->categories()->sync($finalCategoryIds);
        }
        if (!empty($finalTagIds)) {
            $download->tags()->sync($finalTagIds);
        }
        return redirect()->route('admin.downloads.index')->with('success', 'Download created successfully.');
    }

    public function show(Download $download)
    {
        return Inertia::render('Admin/Downloads/Show', [
            'download' => $download,
            'metaTitle' => $download->title,
            'metaDescription' => str()->limit(strip_tags($download->description), 150),
            'metaImage' => null,
        ]);
    }

    public function edit(Download $download)
    {
        $download->load([
            'categories:id,name',
            'tags:id,name',
        ]);
        return Inertia::render('Admin/Downloads/Edit', [
            'download' => $download,
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateDownloadRequest $request, Download $download): RedirectResponse
    {
        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? null; // nullable means no change if omitted
        $tagIds = $data['tag_ids'] ?? null;
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names']);

        $download->update($data);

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
            $download->categories()->sync($categoryIds);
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
            $download->tags()->sync($tagIds);
        }
        return redirect()->route('admin.downloads.index')->with('success', 'Download updated successfully.');
    }

    public function destroy(Download $download): RedirectResponse
    {
        $download->delete();
        return redirect()->route('admin.downloads.index')->with('success', 'Download deleted successfully.');
    }
}
