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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'population' => 'nullable|integer',
            'land_area' => 'nullable|string|max:50',
            'map_embed' => 'nullable|string',

            // Validation for single FILE uploads
            'main_image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'brgy_captain_file' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'sk_chairman_file' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            // Validation for the JSON containers
            'brgy_captain' => 'nullable|array',
            'sk_chairman' => 'nullable|array',

            // Validation for dynamic array items (Councilors)
            'brgy_councilors' => 'nullable|array',
            'brgy_councilors.*.name' => 'nullable|string|max:255',
            'brgy_councilors.*.file' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            'sk_councilors' => 'nullable|array',
            'sk_councilors.*.name' => 'nullable|string|max:255',
            'sk_councilors.*.file' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            'is_active' => 'boolean',
        ]);

        $storagePath = 'barangays/';
        $data = $validated;

        // Barangay Captain
        if ($request->hasFile('brgy_captain_file') && is_array($data['brgy_captain'])) {
            $path = $request->file('brgy_captain_file')->store($storagePath . 'profiles', 'public');
            $data['brgy_captain']['profile_picture'] = $path;
            $request->files->remove('brgy_captain_file');
        }

        // SK Chairman
        if ($request->hasFile('sk_chairman_file') && is_array($data['sk_chairman'])) {
            $path = $request->file('sk_chairman_file')->store($storagePath . 'profiles', 'public');
            $data['sk_chairman']['profile_picture'] = $path;
            $request->files->remove('sk_chairman_file');
        }

        // Handle Main Image (for 'image_path' column)
        if ($request->hasFile('main_image')) {
            $data['image_path'] = $request->file('main_image')->store($storagePath . 'images', 'public');
            $request->files->remove('main_image');
        } else {
            $data['image_path'] = null;
        }

        // Helper function to process councilor arrays and files
        $processCouncilors = function(array $councilors, string $subfolder) use ($storagePath, $request) {
            $processed = [];
            foreach ($councilors as $index => $councilor) {
                $councilorData = [
                    'name' => $councilor['name'] ?? null,
                    'profile_picture' => null,
                ];

                if (isset($councilor['file']) && $councilor['file'] instanceof \Illuminate\Http\UploadedFile) {
                    $path = $councilor['file']->store($storagePath . 'profiles/' . $subfolder, 'public');
                    $councilorData['profile_picture'] = $path;

                    $request->files->remove(sprintf('%s.%d.file', $subfolder, $index));
                }
                $processed[] = $councilorData;
            }
            return $processed;
        };

        // Process Brgy Councilors
        if (!empty($data['brgy_councilors'])) {
            $data['brgy_councilors'] = $processCouncilors($data['brgy_councilors'], 'brgy_councilors');
        }

        // Process SK Councilors
        if (!empty($data['sk_councilors'])) {
            $data['sk_councilors'] = $processCouncilors($data['sk_councilors'], 'sk_councilors');
        }

        unset($data['main_image'], $data['brgy_captain_file'], $data['sk_chairman_file']);

        $data['user_id'] = \Auth::id();
        Barangay::create($data);

        return redirect()->route('admin.barangays.index')
            ->with('success', 'Barangay created successfully.');
    }

    public function show(Barangay $barangay)
    {
        $user = \Auth::user();
        if ($user->id !== $barangay->user_id && !$user->isAdmin()) {
            abort(403, 'You can only view your own barangays.');
        }

        // Pass the Barangay object to the new Inertia component
        return Inertia::render('Admin/Barangays/Show', [
            'barangay' => $barangay,
            // Optional: Pass the storage URL base for images
            'storageUrl' => url('storage') . '/',
        ]);
    }

    public function edit(Barangay $barangay)
    {
        return Inertia::render('Admin/Barangays/Edit', [
            'barangay' => $barangay
        ]);
    }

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

