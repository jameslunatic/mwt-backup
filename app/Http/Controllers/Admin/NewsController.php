<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\News;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderByDesc('published_at')->paginate(15);
        return Inertia::render('Admin/News/Index', [
            'news' => $news,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/News/Create');
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = Auth::id();

        // Handle image as file upload or existing string path
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = Storage::url($path);
        } elseif (array_key_exists('image', $data) && ($data['image'] === '' || $data['image'] === null)) {
            $data['image'] = null;
        }

        News::create($data);
        return redirect()->route('admin.news.index')->with('success', 'News created successfully.');
    }

    public function show(News $news)
    {
        return Inertia::render('Admin/News/Show', [
            'news' => $news,
            'metaTitle' => $news->title,
            'metaDescription' => $news->excerpt ?? str()->limit(strip_tags($news->body), 150),
            'metaImage' => $news->image,
        ]);
    }

    public function edit(News $news)
    {
        return Inertia::render('Admin/News/Edit', [
            'news' => $news,
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news)
    {
        $data = $request->validated();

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

        // For inline PATCH updates (e.g., status toggle), avoid redirect to enable partial reloads
        if ($request->isMethod('patch')) {
            return response()->noContent(); // 204
        }

        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }
}
