<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Department;
use App\Models\Models\Official;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DepartmentController extends Controller
{
    use AuthorizesRequests;
    
    public function index()
    {
        $user = Auth::user();
        
        // Start building the query
        $query = Department::query();
        
        // If not admin, only show departments created by the current user
        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }
        
        $departments = $query->with('user:id,name')->orderBy('name')->paginate(20);
        
        // Add logo URLs to each department
        $departments->getCollection()->transform(function ($department) {
            if ($department->logo) {
                $department->logo_url = asset('storage/' . $department->logo);
            } else {
                $department->logo_url = null;
            }
            return $department;
        });
        
        return Inertia::render('Admin/Departments/Index', [
            'departments' => $departments,
            'can' => [
                'viewAll' => $user->isAdmin(),
            ]
        ]);
    }

    public function create()
    {
        // Allow all authenticated users to access create form
        // View will handle any UI restrictions
        
        $officials = Official::orderBy('name')->get(['id', 'name']);
        return Inertia::render('Admin/Departments/Create', [
            'officials' => $officials,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        
        // Only authenticated users can create departments
        if (!$user) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'acronym' => 'required|string|max:50',
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = Str::slug($validated['name']) . '-logo.' . $extension;
            $path = $file->storeAs('departments-logo', $filename, 'public');
            $validated['logo'] = $path;
        }

        // Set the authenticated user's ID
        $validated['user_id'] = Auth::id();

        Department::create($validated);
        
        return redirect()->route('admin.departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department->load('officials');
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

    public function update(Request $request, Department $department): RedirectResponse
    {
        $user = Auth::user();
        
        // Allow update only if user is the owner of the department
        if ($user->id !== $department->user_id) {
            abort(403, 'You can only update departments you created.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'acronym' => 'required|string|max:50',
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'logo' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'remove_logo' => 'sometimes|boolean',
        ]);

        // Handle logo removal
        if ($request->input('remove_logo')) {
            if ($department->logo) {
                Storage::disk('public')->delete($department->logo);
                $validated['logo'] = null;
            }
        }
        // Handle new logo upload
        elseif ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($department->logo) {
                Storage::disk('public')->delete($department->logo);
            }
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = Str::slug($validated['name']) . '-logo.' . $extension;
            $path = $file->storeAs('departments-logo', $filename, 'public');
            $validated['logo'] = $path;
        } else {
            // Keep the existing logo if no new one is uploaded
            unset($validated['logo']);
        }

        $department->update($validated);
        
        return redirect()->route('admin.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $user = Auth::user();
        
        // Allow delete only if user is the owner of the department
        if ($user->id !== $department->user_id) {
            abort(403, 'You can only delete departments you created.');
        }
        if ($department->logo) {
            Storage::disk('public')->delete($department->logo);
        }
        
        $department->delete();
        
        return redirect()->route('admin.departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}