<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Download;
use App\Http\Requests\Admin\StoreDownloadRequest;
use App\Http\Requests\Admin\UpdateDownloadRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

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
        return Inertia::render('Admin/Downloads/Create');
    }

    public function store(StoreDownloadRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Download::create($data);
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
        return Inertia::render('Admin/Downloads/Edit', [
            'download' => $download,
        ]);
    }

    public function update(UpdateDownloadRequest $request, Download $download): RedirectResponse
    {
        $data = $request->validated();
        $download->update($data);
        return redirect()->route('admin.downloads.index')->with('success', 'Download updated successfully.');
    }

    public function destroy(Download $download): RedirectResponse
    {
        $download->delete();
        return redirect()->route('admin.downloads.index')->with('success', 'Download deleted successfully.');
    }
}
