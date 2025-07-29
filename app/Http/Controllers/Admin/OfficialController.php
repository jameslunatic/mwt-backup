<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Official;
use App\Models\Models\Department;
use App\Http\Requests\Admin\StoreOfficialRequest;
use App\Http\Requests\Admin\UpdateOfficialRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class OfficialController extends Controller
{
    public function index()
    {
        $officials = Official::with('department')->orderBy('order')->orderBy('name')->paginate(20);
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

    public function store(StoreOfficialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Official::create($data);
        return redirect()->route('admin.officials.index')->with('success', 'Official created successfully.');
    }

    public function show(Official $official)
    {
        $official->load('department');
        return Inertia::render('Admin/Officials/Show', [
            'official' => $official,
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
