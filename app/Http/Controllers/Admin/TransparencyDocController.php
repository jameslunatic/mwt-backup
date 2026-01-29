<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\TransparencyDoc;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class TransparencyDocController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'category', 'subcategory', 'year']);

        $query = TransparencyDoc::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, function ($query, $status) {
                if ($status !== 'all') {
                    $query->where('status', $status);
                }
            })
            ->when($filters['category'] ?? null, function ($query, $category) {
                if ($category !== 'all') {
                    $query->where('category', $category);
                }
            })
            ->when($filters['subcategory'] ?? null, function ($query, $subcategory) {
                if ($subcategory !== 'all') {
                    $query->where('subcategory', $subcategory);
                }
            })
            ->when($filters['year'] ?? null, function ($query, $year) {
                if ($year !== 'all') {
                    $query->whereYear('published_at', $year);
                }
            })
            ->orderByDesc('published_at');

        $transparencyDocs = $query->paginate(20)->withQueryString();

        $publishedYears = TransparencyDoc::selectRaw('YEAR(published_at) as year')
            ->whereNotNull('published_at')
            ->distinct()
            ->pluck('year')
            ->sortDesc()
            ->values()
            ->toArray();

        return Inertia::render('Admin/TransparencyDocs/Index', [
            'transparencyDocs' => $transparencyDocs,
            'publishedYears' => $publishedYears,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/TransparencyDocs/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        // $user = Auth::user();

        // if (!$user || (!$user->isEditor() && !$user->isAdmin())) {
        //     abort(403, 'Unauthorized action.');
        // }

        $validated = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'slug'         => ['required', 'string', 'max:255', 'unique:transparency_docs,slug'],
            'description'  => ['nullable', 'string'],
            'file'         => ['required', 'file', 'max:102400'], // Max 100MB
            'category'     => ['required', 'string', Rule::in(['transparency', 'citizencharter', 'safety', 'registration'])],
            'subcategory'  => ['required', 'string'],
            'status'       => ['required', 'in:draft,published,archived'],
            'published_at' => ['required', 'date'],
        ]);

        $data = $validated;
        $attachedFile = $request->file('file');
        // Unset file logic from main data array as we build it manually
        unset($data['file']);
        // $data['user_id'] = $user->id;

        // File Upload Logic
        try {
            $filename = time() . '_' . uniqid() . '_' . $attachedFile->getClientOriginalName();
            $path = $attachedFile->storeAs('transparency-docs', $filename, 'public');

            if ($path) {
                $fileMetadata = [
                    'original_name' => $attachedFile->getClientOriginalName(),
                    'filename' => $filename,
                    'path' => $path,
                    'size' => $attachedFile->getSize(),
                    'mime_type' => $attachedFile->getMimeType(),
                    'uploaded_at' => now()->toISOString(),
                ];

                $data['file'] = $fileMetadata; // Store as JSON (casted in model)
            } else {
                return redirect()->back()->withErrors(['file' => 'Failed to store the uploaded file.']);
            }
        } catch (\Exception $e) {
            Log::error('TransparencyDocController@store: File upload error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['file' => 'An error occurred during file upload.']);
        }

        TransparencyDoc::create($data);

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document created successfully.');
    }

    public function show(TransparencyDoc $transparencydoc)
    {
        // $user = Auth::user();

        // // Only admin or owner can view
        // if (!$user->isAdmin() && $user->id !== $transparencydoc->user_id) {
        //     abort(403, 'You can only view your own documents.');
        // }

        return Inertia::render('Admin/TransparencyDocs/Show', [
            'transparencyDoc'  => $transparencydoc->load('user:id,name'),
            'metaTitle'        => $transparencydoc->title,
            'metaDescription'  => str()->limit(strip_tags($transparencydoc->description), 150),
            'metaImage'        => null,
        ]);
    }

    public function edit(TransparencyDoc $transparencydoc)
    {
        // $user = Auth::user();

        // // Only admin or owner can edit
        // if (!$user->isAdmin() && $user->id !== $transparencydoc->user_id) {
        //     abort(403, 'You can only edit your own documents.');
        // }

        return Inertia::render('Admin/TransparencyDocs/Edit', [
            'transparencyDoc' => $transparencydoc,
        ]);
    }

    public function update(Request $request, TransparencyDoc $transparencydoc): RedirectResponse
    {
        // $user = Auth::user();

        // if (!$user || (!$user->isEditor() && !$user->isAdmin())) {
        //     abort(403, 'Unauthorized action.');
        // }

        // // Only admin or owner can update
        // if (!$user->isAdmin() && $user->id !== $transparencydoc->user_id) {
        //     abort(403, 'You can only update documents you created.');
        // }

        $validated = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'slug'         => ['required', 'string', 'max:255', 'unique:transparency_docs,slug,' . $transparencydoc->id],
            'description'  => ['nullable', 'string'],
            'file'         => ['nullable', 'file', 'max:102400'], // Optional on update
            'category'     => ['required', 'string', Rule::in(['transparency', 'citizencharter', 'safety', 'registration'])],
            'subcategory'  => ['required', 'string'],
            'status'       => ['required', 'in:draft,published,archived'],
            'published_at' => ['required', 'date'],
        ]);

        $data = $validated;
        $attachedFile = $request->file('file');

        unset($data['file']);

        // File Replacement Logic
        if ($attachedFile) {
            try {
                // Delete old file if exists
                if ($transparencydoc->file && isset($transparencydoc->file['path'])) {
                    Storage::disk('public')->delete($transparencydoc->file['path']);
                }

                $filename = time() . '_' . uniqid() . '_' . $attachedFile->getClientOriginalName();
                $path = $attachedFile->storeAs('transparency-docs', $filename, 'public');

                if ($path) {
                    $fileMetadata = [
                        'original_name' => $attachedFile->getClientOriginalName(),
                        'filename' => $filename,
                        'path' => $path,
                        'size' => $attachedFile->getSize(),
                        'mime_type' => $attachedFile->getMimeType(),
                        'uploaded_at' => now()->toISOString(),
                    ];

                    $data['file'] = $fileMetadata;
                } else {
                    return redirect()->back()->withErrors(['file' => 'Failed to store the uploaded file.']);
                }
            } catch (\Exception $e) {
                Log::error('TransparencyDocController@update: File upload error: ' . $e->getMessage());
                return redirect()->back()->withErrors(['file' => 'An error occurred during file upload.']);
            }
        }

        $transparencydoc->update($data);

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document updated successfully.');
    }

    public function destroy(TransparencyDoc $transparencydoc): RedirectResponse
    {
        // $user = Auth::user();

        // if (!$user || (!$user->isEditor() && !$user->isAdmin())) {
        //     abort(403, 'Unauthorized action.');
        // }

        // // Only admin or owner can delete
        // if (!$user->isAdmin() && $user->id !== $transparencydoc->user_id) {
        //     abort(403, 'You can only delete documents you created.');
        // }

        // Delete file from storage
        if ($transparencydoc->file && isset($transparencydoc->file['path'])) {
             Storage::disk('public')->delete($transparencydoc->file['path']);
        }

        $transparencydoc->delete();

        return redirect()
            ->route('admin.transparencydocs.index')
            ->with('success', 'Transparency document deleted successfully.');
    }
}
