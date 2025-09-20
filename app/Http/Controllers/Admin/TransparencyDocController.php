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
        return Inertia::render('Admin/TransparencyDocs/Create');
    }

    public function store(StoreTransparencyDocRequest $request): RedirectResponse
    {
        $data = $request->validated();
        TransparencyDoc::create($data);

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document created successfully.');
    }

    public function show(TransparencyDoc $transparencydoc)
    {
        return Inertia::render('Admin/TransparencyDocs/Show', [
            'transparencyDoc' => $transparencydoc,
            'metaTitle' => $transparencydoc->title,
            'metaDescription' => str()->limit(strip_tags($transparencydoc->description), 150),
            'metaImage' => null,
        ]);
    }

    public function edit(TransparencyDoc $transparencydoc)
    {
        return Inertia::render('Admin/TransparencyDocs/Edit', [
            'transparencyDoc' => $transparencydoc,
        ]);
    }
    public function update(UpdateTransparencyDocRequest $request, TransparencyDoc $transparencydoc): RedirectResponse
    {
        $data = $request->validated();
        $transparencydoc->update($data);

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document updated successfully.');
    }

    public function destroy(TransparencyDoc $transparencydoc): RedirectResponse
    {
        $transparencydoc->delete();

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document deleted successfully.');
    }
}
