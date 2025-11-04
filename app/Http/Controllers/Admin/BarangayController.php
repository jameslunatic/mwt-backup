<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Barangay;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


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

            // Files are validated as 'file' objects
            'main_image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'brgy_captain_file' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'sk_chairman_file' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            // JSON fields are validated as arrays (will be reconstructed below)
            'brgy_captain' => 'nullable|array',
            'sk_chairman' => 'nullable|array',

            'sk_councilors' => 'nullable|array',
            'sk_councilors.*.name' => 'nullable|string|max:255',
            'sk_councilors.*.file' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            'brgy_councilors' => 'nullable|array',
            'brgy_councilors.*.name' => 'nullable|string|max:255',
            'brgy_councilors.*.file' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            'is_active' => 'boolean',
        ]);

        $storagePath = 'barangays/';
        $data = $validated;

        // Handle Main Image (for 'image_path')
        if ($request->hasFile('main_image')) {
            $data['image_path'] = $request->file('main_image')->store($storagePath . 'images', 'public');
        } else {
            $data['image_path'] = null;
        }

        // Handle Barangay Captain Profile Picture
        if ($request->hasFile('brgy_captain_file') && $data['brgy_captain']) {
            $path = $request->file('brgy_captain_file')->store($storagePath . 'profiles', 'public');
            // Update the JSON structure with the final file path
            $data['brgy_captain']['profile_picture'] = $path;
        }

        // Handle SK Chairman Profile Picture
        if ($request->hasFile('sk_chairman_file') && $data['sk_chairman']) {
            $path = $request->file('sk_chairman_file')->store($storagePath . 'profiles', 'public');
            // Update the JSON structure with the final file path
            $data['sk_chairman']['profile_picture'] = $path;
        }

        // Handle SK Councilors
        if (!empty($data['sk_councilors'])) {
            $processedCouncilors = [];
            foreach ($data['sk_councilors'] as $councilor) {
                $councilorData = [
                    'name' => $councilor['name'] ?? null,
                    'profile_picture' => null,
                ];

                if (isset($councilor['file']) && $councilor['file'] instanceof \Illuminate\Http\UploadedFile) {
                    $path = $councilor['file']->store($storagePath . 'profiles/sk_councilors', 'public');
                    $councilorData['profile_picture'] = $path;
                }

                $processedCouncilors[] = $councilorData;
            }
            $data['sk_councilors'] = $processedCouncilors;
        }

        // Handle Brgy Councilors
        if (!empty($data['brgy_councilors'])) {
            $processedCouncilors = [];
            foreach ($data['brgy_councilors'] as $councilor) {
                $councilorData = [
                    'name' => $councilor['name'] ?? null,
                    'profile_picture' => null,
                ];

                if (isset($councilor['file']) && $councilor['file'] instanceof \Illuminate\Http\UploadedFile) {
                    $path = $councilor['file']->store($storagePath . 'profiles/brgy_councilors', 'public');
                    $councilorData['profile_picture'] = $path;
                }

                $processedCouncilors[] = $councilorData;
            }
            $data['sk_councilors'] = $processedCouncilors;
        }

        // Remove the temporary file fields that are not columns in the DB
        unset($data['main_image'], $data['brgy_captain_file'], $data['sk_chairman_file']);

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

