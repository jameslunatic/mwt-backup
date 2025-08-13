<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\TransparencyDoc;
use App\Http\Requests\Admin\StoreTransparencyDocRequest;
use App\Http\Requests\Admin\UpdateTransparencyDocRequest;
use Illuminate\Support\Facades\Storage;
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
        return Inertia::render('Admin/TransparencyDocs/Create');
    }

    public function store(StoreTransparencyDocRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $tags = $request->input('tags', []);
        
        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('public/documents');
            $data['file'] = str_replace('public/', 'storage/', $path);
        }
        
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
        
        // Handle file upload if a new file is provided
        if ($request->hasFile('file')) {
            // Delete the old file if it exists
            if ($transparencyDoc->file && Storage::exists(str_replace('storage/', 'public/', $transparencyDoc->file))) {
                Storage::delete(str_replace('storage/', 'public/', $transparencyDoc->file));
            }
            
            $file = $request->file('file');
            $path = $file->store('public/documents');
            $data['file'] = str_replace('public/', 'storage/', $path);
        } elseif (isset($data['remove_file'])) {
            // Handle file removal if requested
            if ($transparencyDoc->file && Storage::exists(str_replace('storage/', 'public/', $transparencyDoc->file))) {
                Storage::delete(str_replace('storage/', 'public/', $transparencyDoc->file));
                $data['file'] = null;
            }
        }
        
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
