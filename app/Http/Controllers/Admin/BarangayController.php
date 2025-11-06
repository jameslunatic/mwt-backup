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
use Illuminate\Support\Str;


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

        $basePath = 'barangays/';
        $data = $validated;
        $data['slug'] = 'brgy-' . Str::slug($data['name']); //for slug generation
        $disk = 'public';

        $imagePath = $basePath . 'images';
        $brgyCaptainPath = $basePath . 'profiles/brgy_captain';
        $skChairmanPath = $basePath . 'profiles/sk_chairman';
        $brgyCouncilorPath = $basePath . 'profiles/brgy_councilors';
        $skCouncilorPath = $basePath . 'profiles/sk_councilors';

        // Barangay Captain
        if ($request->hasFile('brgy_captain_file') && is_array($data['brgy_captain'])) {
            $path = $request->file('brgy_captain_file')->store($brgyCaptainPath, $disk);
            $data['brgy_captain']['profile_picture'] = $path;
            $request->files->remove('brgy_captain_file');
        }

        // SK Chairman
        if ($request->hasFile('sk_chairman_file') && is_array($data['sk_chairman'])) {
            $path = $request->file('sk_chairman_file')->store($skChairmanPath, $disk);
            $data['sk_chairman']['profile_picture'] = $path;
            $request->files->remove('sk_chairman_file');
        }

        // Handle Main Image (path remains the same)
        if ($request->hasFile('main_image')) {
            $data['image_path'] = $request->file('main_image')->store($imagePath, $disk);
            $request->files->remove('main_image');
        } else {
            $data['image_path'] = null;
        }

        $processCouncilors = function(array $councilors, string $path) use ($request, $disk) {
            $processed = [];
            foreach ($councilors as $index => $councilor) {
                $councilorData = [
                    'name' => $councilor['name'] ?? null,
                    'profile_picture' => null,
                ];

                if (isset($councilor['file']) && $councilor['file'] instanceof \Illuminate\Http\UploadedFile) {
                    $subfolder = str_contains($path, 'brgy_councilors') ? 'brgy_councilors' : 'sk_councilors';
                    // The councilors are already nested correctly, use the provided $path variable
                    $councilorData['profile_picture'] = $councilor['file']->store($path, $disk);

                    // Remove file from request files array to prevent errors later
                    $request->files->remove(sprintf('%s.%d.file', $subfolder, $index));
                }
                $processed[] = $councilorData;
            }
            return $processed;
        };

        // Process Brgy Councilors (pass the correct path)
        if (!empty($data['brgy_councilors'])) {
            $data['brgy_councilors'] = $processCouncilors($data['brgy_councilors'], $brgyCouncilorPath);
        }

        // Process SK Councilors (pass the correct path)
        if (!empty($data['sk_councilors'])) {
            $data['sk_councilors'] = $processCouncilors($data['sk_councilors'], $skCouncilorPath);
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
        $user = \Auth::user();
        if ($user->id !== $barangay->user_id && !$user->isAdmin()) {
            abort(403, 'You can only edit your own barangays.');
        }

        return Inertia::render('Admin/Barangays/Edit', [
            'barangay' => $barangay,
            'storageUrl' => url('storage') . '/',
        ]);
    }

    public function update(Request $request, Barangay $barangay)
    {
        $user = \Auth::user();
        if ($user->id !== $barangay->user_id && !$user->isAdmin()) {
            abort(403, 'You can only update your own barangays.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'population' => 'nullable|integer',
            'land_area' => 'nullable|string|max:50',
            'map_embed' => 'nullable|string',
            'is_active' => 'boolean',

            'main_image' => 'nullable|image|max:2048',
            'brgy_captain_file' => 'nullable|image|max:2048',
            'sk_chairman_file' => 'nullable|image|max:2048',

            'brgy_captain' => 'nullable|array',
            'sk_chairman' => 'nullable|array',
            'brgy_councilors' => 'nullable|array',
            'sk_councilors' => 'nullable|array',
        ]);

        $dataToUpdate = $validated;
        // Update the slug only if the name has changed
        if ($barangay->name !== $dataToUpdate['name']) {
            $dataToUpdate['slug'] = 'brgy-' . Str::slug($dataToUpdate['name']);
        }
        $disk = 'public';

        $basePath = 'barangays/';
        $imagePath = $basePath . 'images';
        $brgyCaptainPath = $basePath . 'profiles/brgy_captain';
        $skChairmanPath = $basePath . 'profiles/sk_chairman';
        $brgyCouncilorPath = $basePath . 'profiles/brgy_councilors';
        $skCouncilorPath = $basePath . 'profiles/sk_councilors';

        if ($request->hasFile('main_image')) {
            if ($barangay->image_path) {
                Storage::disk($disk)->delete($barangay->image_path);
            }
            $dataToUpdate['image_path'] = $request->file('main_image')->store($imagePath, $disk);
        } else {
             unset($dataToUpdate['main_image']);
        }

        $brgy_captain = $barangay->brgy_captain ?? ['name' => null, 'profile_picture' => null];
        if ($request->hasFile('brgy_captain_file')) {
            if ($brgy_captain['profile_picture']) {
                Storage::disk($disk)->delete($brgy_captain['profile_picture']);
            }

            $brgy_captain_path = $request->file('brgy_captain_file')->store($brgyCaptainPath, $disk);
            $brgy_captain['profile_picture'] = $brgy_captain_path;
        }
        $brgy_captain['name'] = $request->input('brgy_captain.name');
        $dataToUpdate['brgy_captain'] = $brgy_captain;
        unset($dataToUpdate['brgy_captain_file']);

        $sk_chairman = $barangay->sk_chairman ?? ['name' => null, 'profile_picture' => null];
        if ($request->hasFile('sk_chairman_file')) {
            if ($sk_chairman['profile_picture']) {
                Storage::disk($disk)->delete($sk_chairman['profile_picture']);
            }

            $sk_chairman_path = $request->file('sk_chairman_file')->store($skChairmanPath, $disk);
            $sk_chairman['profile_picture'] = $sk_chairman_path;
        }
        $sk_chairman['name'] = $request->input('sk_chairman.name');
        $dataToUpdate['sk_chairman'] = $sk_chairman;
        unset($dataToUpdate['sk_chairman_file']);

        $brgy_councilors = [];
        foreach ($request->input('brgy_councilors', []) as $index => $councilorData) {
            $currentCouncilor = $barangay->brgy_councilors[$index] ?? ['name' => null, 'profile_picture' => null];

            $fileKey = "brgy_councilors.{$index}.file";
            $councilorPath = $currentCouncilor['profile_picture'];

            if ($request->hasFile($fileKey)) {
                if ($currentCouncilor['profile_picture']) {
                    Storage::disk($disk)->delete($currentCouncilor['profile_picture']);
                }

                $councilorPath = $request->file($fileKey)->store($brgyCouncilorPath, $disk);
            }

            $brgy_councilors[] = [
                'name' => $councilorData['name'],
                'profile_picture' => $councilorPath,
            ];
        }
        $dataToUpdate['brgy_councilors'] = $brgy_councilors;

        $sk_councilors = [];
        foreach ($request->input('sk_councilors', []) as $index => $councilorData) {
            $currentCouncilor = $barangay->sk_councilors[$index] ?? ['name' => null, 'profile_picture' => null];

            $fileKey = "sk_councilors.{$index}.file";
            $councilorPath = $currentCouncilor['profile_picture'];

            if ($request->hasFile($fileKey)) {
                if ($currentCouncilor['profile_picture']) {
                    Storage::disk($disk)->delete($currentCouncilor['profile_picture']);
                }

                $councilorPath = $request->file($fileKey)->store($skCouncilorPath, $disk);
            }

            $sk_councilors[] = [
                'name' => $councilorData['name'],
                'profile_picture' => $councilorPath,
            ];
        }
        $dataToUpdate['sk_councilors'] = $sk_councilors;

        $barangay->update($dataToUpdate);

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

