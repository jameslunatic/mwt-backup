<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAwardRequest;
use App\Http\Requests\Admin\UpdateAwardRequest;
use App\Models\Award;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AwardsController extends Controller
{
    /**
     * Display a listing of the awards.
     */
    private const CATEGORIES = ['individual', 'organization', 'department'];

    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $sort = $request->input('sort', 'latest');

        $awards = Award::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%$search%")
                      ->orWhere('recipient', 'like', "%$search%");
                });
            })
            ->when($category && in_array(strtolower($category), self::CATEGORIES), function ($query) use ($category) {
                $query->whereRaw('LOWER(category) = ?', [strtolower($category)]);
            })
            ->when($sort, function ($query, $sort) {
                switch ($sort) {
                    case 'latest': $query->orderBy('created_at', 'desc'); break;
                    case 'oldest': $query->orderBy('created_at', 'asc'); break;
                    case 'title':  $query->orderBy('title', 'asc'); break;
                    case 'date':   $query->orderBy('date_awarded', 'desc'); break;
                }
            })
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Awards/Index', [
            'awards' => $awards,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'sort' => $sort,
            ],
            'categories' => self::CATEGORIES, // send categories to frontend
        ]);
    }


    /**
     * Show the form for creating a new award.
     */
    public function create()
    {
        return Inertia::render('Admin/Awards/Create');
    }

    /**
     * Store a newly created award in storage.
     */
    public function store(StoreAwardRequest $request)
    {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('awards', 'public');
        }

        Award::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'recipient' => $validated['recipient'],
            'date_awarded' => $validated['date_awarded'],
            'category' => $validated['category'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.awards.index')
            ->with('success', 'Award created successfully.');
    }

    /**
     * Display the specified award.
     */
    public function show(Award $award)
    {
        return Inertia::render('Admin/Awards/Show', [
            'award' => $award,
        ]);
    }

    /**
     * Show the form for editing the specified award.
     */
    public function edit(Award $award)
    {
        return Inertia::render('Admin/Awards/Edit', [
            'award' => $award,
        ]);
    }

    /**
     * Update the specified award in storage.
     */
    public function update(UpdateAwardRequest $request, Award $award)
    {
        $validated = $request->validated();

        // Keep current image unless a new one is uploaded
        $imagePath = $award->image_path;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($award->image_path) {
                Storage::disk('public')->delete($award->image_path);
            }

            // Store new image
            $imagePath = $request->file('image')->store('awards', 'public');
        }

        // Update award
        $award->update([
            'title'        => $validated['title'],
            'description'  => $validated['description'],
            'recipient'    => $validated['recipient'],
            'date_awarded' => $validated['date_awarded'], // YYYY-MM-DD
            'category'     => $validated['category'],
            'image_path'   => $imagePath,
        ]);

        // Return Inertia response if frontend expects it
        return redirect()
            ->route('admin.awards.index')
            ->with('success', 'Award updated successfully.');
    }




    /**
     * Remove the specified award from storage.
     */
    public function destroy(Award $award)
    {
        // Delete image if exists
        if ($award->image_path) {
            Storage::disk('public')->delete($award->image_path);
        }

        $award->delete();

        return redirect()->route('admin.awards.index')
            ->with('success', 'Award deleted successfully.');
    }
}
