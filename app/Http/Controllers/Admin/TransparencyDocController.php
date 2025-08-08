<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\TransparencyDoc;
use App\Http\Requests\Admin\StoreTransparencyDocRequest;
use App\Http\Requests\Admin\UpdateTransparencyDocRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class TransparencyDocController extends Controller
{
    public function index()
    {
        $transparencyDocs = TransparencyDoc::orderByDesc('published_at')->paginate(20);
        return Inertia::render('Admin/TransparencyDocs/Index', [
            'transparencyDocs' => $transparencyDocs,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Transparency/Create');
    }

    public function store(StoreTransparencyDocRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $tags = $request->input('tags', []);
        
        $document = TransparencyDoc::create($data);
        $document->syncTags($tags);
        
        return redirect()->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document created successfully.');
    }

    public function show(TransparencyDoc $transparencyDoc)
    {
        return Inertia::render('Admin/Transparency/Show', [
            'transparencyDoc' => $transparencyDoc,
            'metaTitle' => $transparencyDoc->title,
            'metaDescription' => str()->limit(strip_tags($transparencyDoc->description), 150),
            'metaImage' => null,
        ]);
    }

    public function edit(TransparencyDoc $transparencyDoc)
    {
        return Inertia::render('Admin/Transparency/Edit', [
            'transparencyDoc' => $transparencyDoc,
        ]);
    }

    public function update(UpdateTransparencyDocRequest $request, TransparencyDoc $transparencyDoc): RedirectResponse
    {
        $data = $request->validated();
        $tags = $request->input('tags', []);
        
        $transparencyDoc->update($data);
        $transparencyDoc->syncTags($tags);
        
        return redirect()->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document updated successfully.');
    }

    public function destroy(TransparencyDoc $transparencyDoc): RedirectResponse
    {
        $transparencyDoc->delete();
        return redirect()->route('admin.transparencydocs.index')->with('success', 'Transparency document deleted successfully.');
    }
}
