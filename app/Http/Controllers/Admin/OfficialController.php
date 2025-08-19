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
            ->orderBy('last_name')
            ->paginate(20);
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
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department_id' => 'required|integer|exists:departments,id',
            'start_of_term' => 'required|date',
            'end_of_term' => 'required|date|after_or_equal:start_of_term',
            'status' => 'required|string|in:active,inactive,former',
            'photo' => 'nullable|image|max:2048',
            'bio' => 'nullable|string'
        ]);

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

        // Simple validation approach
        $request->validate([
            'first_name' => 'required',
            'middle_name' => 'required',
            'last_name' => 'required',
            'position' => 'required',
            'department_id' => 'required',
            'start_of_term' => 'required',
            'end_of_term' => 'required',
            'status' => 'required',
        ]);

        // Handle photo upload if present
        if ($request->hasFile('photo')) {
            // Generate custom filename
            $extension = $request->file('photo')->getClientOriginalExtension();
            $filename = 'official_photo_' . time() . '.' . $extension;

            // Store in 'public/officials'
            $official->photo = $request->file('photo')->storeAs('officials', $filename, 'public');
        }

        // Update fields directly
        $official->first_name = $request->first_name;
        $official->middle_name = $request->middle_name;
        $official->last_name = $request->last_name;
        $official->position = $request->position;
        $official->department_id = $request->department_id;
        $official->start_of_term = $request->start_of_term;
        $official->end_of_term = $request->end_of_term;
        $official->status = $request->status;

        if ($request->has('bio')) {
            $official->bio = $request->bio;
        }

        $official->save();

        return to_route('admin.officials.index')->with('success', 'Official updated successfully.');
    }

    public function destroy(Official $official)
    {
        $official->delete();
        return redirect()->route('admin.officials.index')->with('success', 'Official deleted successfully.');
    }
}
