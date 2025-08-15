<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Models\Official;
use App\Models\Models\Department;
use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Admin\StoreOfficialRequest;
use App\Http\Requests\Admin\UpdateOfficialRequest;

class OfficialController extends Controller
{
    public function index()
    {
        $officials = Official::with('department')
            ->orderBy('department_id')
            ->orderBy('name')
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
            'name' => 'required|string|max:255',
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
        $departments = Department::orderBy('name')->get(['id', 'name']);
        return Inertia::render('Admin/Officials/Edit', [
            'official' => $official,
            'departments' => $departments,
        ]);
    }

    public function update(UpdateOfficialRequest $request, Official $official): RedirectResponse
    {
        $data = $request->validated();
        $official->update($data);
        return redirect()->route('admin.officials.index')->with('success', 'Official updated successfully.');
    }

    public function destroy(Official $official): RedirectResponse
    {
        $official->delete();
        return redirect()->route('admin.officials.index')->with('success', 'Official deleted successfully.');
    }
}
