<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Models\Official;
use App\Models\Models\Department;
use App\Models\User;
use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class OfficialController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();

        $query = Official::with('department');

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $officials = $query->orderBy('department_id')
            ->orderBy('name')
            ->paginate(20);

        $officials->getCollection()->transform(function ($official) {
            $official->photo_url = $official->photo ? asset('storage/' . $official->photo) : null;
            return $official;
        });

        return Inertia::render('Admin/Officials/Index', [
            'officials' => $officials,
            'can' => [
                'viewAll' => $user->isAdmin(),
            ],
        ]);
    }

    public function create()
    {
        $user = Auth::user();
        $departments = Department::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Admin/Officials/Create', [
            'departments' => $departments,
            'can' => [
                'viewAll' => $user->isAdmin(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $officialType = $request->input('official_type', 'appointive');

        // Define validation rules based on official type
        $rules = [
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'official_type' => 'required|in:appointive,elective',
            'start_of_term' => 'required|date',
            'end_of_term' => 'required|date|after_or_equal:start_of_term',
            'status' => 'required|string|in:active,inactive,former',
            'photo' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
        ];

        // Department is required only for appointive officials
        if ($officialType === 'appointive') {
            $rules['department_id'] = 'required|integer|exists:departments,id';
        } else {
            $rules['department_id'] = 'nullable|integer|exists:departments,id';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('photo')) {
            // Generate custom filename
            $extension = $request->file('photo')->getClientOriginalExtension();
            $filename = 'official_photo_' . time() . '.' . $extension;

            // Store in 'public/officials'
            $validated['photo'] = $request->file('photo')->storeAs('officials', $filename, 'public');
        }

        $validated['user_id'] = Auth::id();
        Official::create($validated);

        return redirect()->route('admin.officials.index')->with('success', 'Official created successfully.');
    }

    public function show(Official $official)
    {
        $official->load('department:id,name');

        // Add full photo URL if photo exists
        if ($official->photo) {
            $official->photo_url = asset('storage/' . $official->photo);
        } else {
            $official->photo_url = null;
        }

        return Inertia::render('Admin/Officials/Show', [
            'official' => $official
        ]);
    }

    public function edit(Official $official)
    {
        $official->load('department:id,name');

        // Add full photo URL if photo exists
        if ($official->photo) {
            $official->photo_url = asset('storage/' . $official->photo);
        } else {
            $official->photo_url = null;
        }

        // dd($official);

        return Inertia::render('Admin/Officials/Edit', [
            'official' => $official,
            'departments' => Department::select('id', 'name')->get()
        ]);
    }

    public function update(Request $request, Official $official)
    {
        if (Auth::id() !== $official->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'You can only update your own officials.');
        }

        // Log the incoming request data for debugging
        \Illuminate\Support\Facades\Log::info('Official update request data:', $request->all());

        $officialType = $request->input('official_type', $official->official_type ?? 'appointive');

        // Define validation rules based on official type
        $rules = [
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'official_type' => 'required|in:appointive,elective',
            'start_of_term' => 'required|date',
            'end_of_term' => 'required|date|after_or_equal:start_of_term',
            'status' => 'required|string|in:active,inactive,former',
            'photo' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
        ];

        // Department is required only for appointive officials
        if ($officialType === 'appointive') {
            $rules['department_id'] = 'required|integer|exists:departments,id';
        } else {
            $rules['department_id'] = 'nullable|integer|exists:departments,id';
        }

        $validated = $request->validate($rules);

        // Handle photo upload if present
        if ($request->input('remove_photo')) {
            if ($official->photo) {
                Storage::disk('public')->delete($official->photo);
                $validated['photo'] = null;
            }
        } elseif ($request->hasFile('photo')) {
            if ($official->photo) {
                Storage::disk('public')->delete($official->photo);
            }
            $extension = $request->file('photo')->getClientOriginalExtension();
            $filename = 'official_photo_' . time() . '.' . $extension;
            $validated['photo'] = $request->file('photo')->storeAs('officials', $filename, 'public');
        } else {
            unset($validated['photo']); // keep old one
        }

        // Update fields using validated data
        $official->update($validated);

        return to_route('admin.officials.index')->with('success', 'Official updated successfully.');
    }

    public function destroy(Official $official)
    {
        if (Auth::id() !== $official->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'You can only delete your own officials.');
        }

        if ($official->photo) {
            Storage::disk('public')->delete($official->photo);
        }

        $official->delete();

        return redirect()->route('admin.officials.index')->with('success', 'Official deleted successfully.');
    }
}
