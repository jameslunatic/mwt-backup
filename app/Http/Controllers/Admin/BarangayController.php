<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Barangay;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;


class BarangayController extends Controller
{
    use AuthorizesRequests;

    //Display a listing of the resource
    public function index()
    {
        $user = \Auth::user();

        $query = Barangay::query();

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $barangays = $query->orderBy('name')->paginate(20);

        return Inertia::render('Admin/Barangays/Index', [
            'barangays' => $barangays,
            'can' => [
                'viewAll' => $user->isAdmin(),
            ],
        ]);
    }


    //Show the form for creating a new resource.
    public function create()
    {
        return Inertia::render('Admin/Barangays/Create');
    }

    // Store a newly created resource in storage.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            //'captain' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'population' => 'nullable|integer',
            'land_area' => 'nullable|string|max:50',
            //'coordinates' => 'nullable|string|max:255',

            'map_embed' => 'nullable|string',
            'image_path' => 'nullable|string|max:255',

            // Validate JSON columns as arrays since they store structured data
            'brgy_captain' => 'nullable|array',
            'sk_chairman' => 'nullable|array',
            'brgy_councilors' => 'nullable|array',
            'sk_councilors' => 'nullable|array',

            'is_active' => 'boolean',
        ]);

        $validated['user_id'] = \Auth::id();
        Barangay::create($validated);

        return redirect()->route('admin.barangays.index')
            ->with('success', 'Barangay created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barangay $barangay)
    {
        return Inertia::render('Admin/Barangays/Show', [
            'barangay' => $barangay
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barangay $barangay)
    {
        return Inertia::render('Admin/Barangays/Edit', [
            'barangay' => $barangay
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barangay $barangay)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            //'captain' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'population' => 'nullable|integer',
            'land_area' => 'nullable|string|max:50',
            //'coordinates' => 'nullable|string|max:255',

            'map_embed' => 'nullable|string',
            'image_path' => 'nullable|string|max:255',

            'brgy_captain' => 'nullable|array',
            'sk_chairman' => 'nullable|array',
            'brgy_councilors' => 'nullable|array',
            'sk_councilors' => 'nullable|array',

            'is_active' => 'boolean',
        ]);

        $user = \Auth::user();
        if ($user->id !== $barangay->user_id && !$user->isAdmin()) {
            abort(403, 'You can only update your own barangays.');
        }
        $barangay->update($validated);

        return redirect()->route('admin.barangays.index')
            ->with('success', 'Barangay updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barangay $barangay)
    {
        $user = \Auth::user();
        if ($user->id !== $barangay->user_id && !$user->isAdmin()) {
            abort(403, 'You can only delete your own barangays.');
        }
        $barangay->delete();

        return redirect()->route('admin.barangays.index')
            ->with('success', 'Barangay deleted successfully.');
    }
}

