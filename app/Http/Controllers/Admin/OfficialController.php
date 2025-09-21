<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Models\Official;
use App\Models\Models\Department;
use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Request;
use Illuminate\Http\RedirectResponse;


class OfficialController extends Controller
{
    public function index()
    {
        $officials = Official::with('department')
            ->orderBy('department_id')
            ->orderBy('name')
            ->paginate(20);
            
        // Add photo URLs to each official
        $officials->getCollection()->transform(function ($official) {
            if ($official->photo) {
                $official->photo_url = asset('storage/' . $official->photo);
            } else {
                $official->photo_url = null;
            }
            return $official;
        });
        
        return Inertia::render('Admin/Officials/Index', [
            'officials' => $officials,
        ]);
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);
        return Inertia::render('Admin/Officials/Create', [
            'departments' => $departments,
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
        if ($request->hasFile('photo')) {
            // Generate custom filename
            $extension = $request->file('photo')->getClientOriginalExtension();
            $filename = 'official_photo_' . time() . '.' . $extension;

            // Store in 'public/officials'
            $validated['photo'] = $request->file('photo')->storeAs('officials', $filename, 'public');
        }

        // Update fields using validated data
        $official->update($validated);

        return to_route('admin.officials.index')->with('success', 'Official updated successfully.');
    }

    public function destroy(Official $official)
    {
        $official->delete();
        return redirect()->route('admin.officials.index')->with('success', 'Official deleted successfully.');
    }
}
