<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\TransparencyDoc;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class TransparencyDocController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();

        $query = TransparencyDoc::query();

        // Non-admins only see their own docs
        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $transparencyDocs = $query
            ->with('user:id,name') // eager load owner
            ->orderByDesc('published_at')
            ->paginate(20);

        return Inertia::render('Admin/TransparencyDocs/Index', [
            'transparencyDocs' => $transparencyDocs,
            'can' => [
                'viewAll' => $user->isAdmin(),
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/TransparencyDocs/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (!$user || (!$user->isEditor() && !$user->isAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'slug'         => ['required', 'string', 'max:255', 'unique:transparency_docs,slug'],
            'description'  => ['nullable', 'string'],
            'file'         => ['required', 'string', 'max:255'],
            //'category'     => ['nullable', 'string', 'max:255'],
            'status'       => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
        ]);

        $validated['user_id'] = $user->id;

        TransparencyDoc::create($validated);

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document created successfully.');
    }

    public function show(TransparencyDoc $transparencydoc)
    {
        $user = Auth::user();

        // Only admin or owner can view
        if (!$user->isAdmin() && $user->id !== $transparencydoc->user_id) {
            abort(403, 'You can only view your own documents.');
        }

        return Inertia::render('Admin/TransparencyDocs/Show', [
            'transparencyDoc'  => $transparencydoc->load('user:id,name'),
            'metaTitle'        => $transparencydoc->title,
            'metaDescription'  => str()->limit(strip_tags($transparencydoc->description), 150),
            'metaImage'        => null,
        ]);
    }

    public function edit(TransparencyDoc $transparencydoc)
    {
        $user = Auth::user();

        // Only admin or owner can edit
        if (!$user->isAdmin() && $user->id !== $transparencydoc->user_id) {
            abort(403, 'You can only edit your own documents.');
        }

        return Inertia::render('Admin/TransparencyDocs/Edit', [
            'transparencyDoc' => $transparencydoc,
        ]);
    }

    public function update(Request $request, TransparencyDoc $transparencydoc): RedirectResponse
    {
        $user = Auth::user();

        if (!$user || (!$user->isEditor() && !$user->isAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        // Only admin or owner can update
        if (!$user->isAdmin() && $user->id !== $transparencydoc->user_id) {
            abort(403, 'You can only update documents you created.');
        }

        $validated = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'slug'         => ['required', 'string', 'max:255', 'unique:transparency_docs,slug,' . $transparencydoc->id],
            'description'  => ['nullable', 'string'],
            'file'         => ['required', 'string', 'max:255'],
            //'category'     => ['nullable', 'string', 'max:255'],
            'status'       => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
        ]);

        $transparencydoc->update($validated);

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document updated successfully.');
    }

    public function destroy(TransparencyDoc $transparencydoc): RedirectResponse
    {
        $user = Auth::user();

        if (!$user || (!$user->isEditor() && !$user->isAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        // Only admin or owner can delete
        if (!$user->isAdmin() && $user->id !== $transparencydoc->user_id) {
            abort(403, 'You can only delete documents you created.');
        }

        $transparencydoc->delete();

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document deleted successfully.');
    }
}
