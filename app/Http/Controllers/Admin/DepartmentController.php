<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Department;
use App\Models\Models\Official;
use App\Http\Requests\Admin\StoreDepartmentRequest;
use App\Http\Requests\Admin\UpdateDepartmentRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('head')->orderBy('name')->paginate(20);
        return Inertia::render('Admin/Departments/Index', [
            'departments' => $departments,
        ]);
    }

    public function create()
    {
        $officials = Official::orderBy('name')->get(['id', 'name']);
        return Inertia::render('Admin/Departments/Create', [
            'officials' => $officials,
        ]);
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Department::create($data);
        return redirect()->route('admin.departments.index')->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department->load('head');
        return Inertia::render('Admin/Departments/Show', [
            'department' => $department,
        ]);
    }

    public function edit(Department $department)
    {
        $officials = Official::orderBy('name')->get(['id', 'name']);
        return Inertia::render('Admin/Departments/Edit', [
            'department' => $department,
            'officials' => $officials,
        ]);
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $data = $request->validated();
        $department->update($data);
        return redirect()->route('admin.departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();
        return redirect()->route('admin.departments.index')->with('success', 'Department deleted successfully.');
    }
}
