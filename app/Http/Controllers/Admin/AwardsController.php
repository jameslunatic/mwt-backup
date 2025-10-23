<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Award;
use App\Models\User;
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
        $user = Auth::user();

        $search = $request->input('search');
        $category = $request->input('category');
        $sort = $request->input('sort', 'latest');

        $awards = Award::query()
            ->when(!$user->isAdmin(), function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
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
            ->with('user:id,name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Awards/Index', [
            'awards' => $awards,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'sort' => $sort,
            ],
            'categories' => self::CATEGORIES,
            'can' => [
                'viewAll' => $user->isAdmin(),
            ],
        ]);
    }

    public function publicAwards (Request $request) {
        $user = Auth::user();

        $awardsQuery = Award::query()
            ->when($user && !$user->isAdmin(), function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })

            ->orderBy('date_awarded', 'desc')
            ->get()
            ->groupBy(function ($award) {
                return \Carbon\Carbon::parse($award->date_awarded)->year;
            });

        return Inertia::render('Public/Awards&Recognition', [ // For clarification later
            'awardsByYear' => $awardsQuery,
        ]);
    }

    /*Show the form for creating a new award.*/
    public function create()
    {
        return Inertia::render('Admin/Awards/Create');
    }

    /*Store a newly created award in storage.*/
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'recipient'    => 'required|string|max:255',
            'date_awarded' => 'required|date',
            'category'     => 'required|in:individual,organization,department',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('awards', 'public');
        }

        Award::create([
            'user_id'      => Auth::id(),
            'title'        => $validated['title'],
            'description'  => $validated['description'],
            'recipient'    => $validated['recipient'],
            'date_awarded' => $validated['date_awarded'],
            'category'     => $validated['category'],
            'image_path'   => $imagePath,
        ]);

        return redirect()->route('admin.awards.index')
            ->with('success', 'Award created successfully.');
    }

    /*Display the specified award.*/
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
    public function update(Request $request, Award $award)
    {
        $user = Auth::user();

        if ($user->id !== $award->user_id && !$user->isAdmin()) {
            abort(403, 'You can only update awards you created.');
        }

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'recipient'    => 'required|string|max:255',
            'date_awarded' => 'required|date',
            'category'     => 'required|in:individual,organization,department',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $award->image_path;

        if ($request->hasFile('image')) {
            if ($award->image_path) {
                Storage::disk('public')->delete($award->image_path);
            }
            $imagePath = $request->file('image')->store('awards', 'public');
        }

        $award->update([
            'title'        => $validated['title'],
            'description'  => $validated['description'],
            'recipient'    => $validated['recipient'],
            'date_awarded' => $validated['date_awarded'],
            'category'     => $validated['category'],
            'image_path'   => $imagePath,
        ]);

        return redirect()->route('admin.awards.index')
            ->with('success', 'Award updated successfully.');
    }

    /*Remove the specified award from storage.*/
    public function destroy(Award $award)
    {
        $user = Auth::user();

        if ($user->id !== $award->user_id && !$user->isAdmin()) {
            abort(403, 'You can only delete awards you created.');
        }

        // Delete image if exists
        if ($award->image_path) {
            Storage::disk('public')->delete($award->image_path);
        }

        $award->delete();

        return redirect()->route('admin.awards.index')
            ->with('success', 'Award deleted successfully.');
    }
}
