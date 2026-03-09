<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\AboutHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Str;

class AboutHistoryController extends Controller
{
    private function storeImage($imageFile)
    {
        if (!$imageFile) {
            return null;
        }

        try {
            $filename = time() . '_' . uniqid() . '_' . $imageFile->getClientOriginalName();
            $path = $imageFile->storeAs('about-history', $filename, 'public');
            return $path ? '/storage/' . $path : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    // public function index()
    // {
    //     $history = AboutHistory::first();

    //     return Inertia::render('Admin/About/History/Index', [
    //         'history' => $history,
    //     ]);
    // }

    public function edit()
    {
        $history = AboutHistory::first();

        return Inertia::render('Admin/About/History/Edit', [
            'history' => $history,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $history = AboutHistory::first();

        $validated = $request->validate([
            'primary_image' => 'nullable|array',
            'primary_image.title' => 'nullable|string|max:255',
            'primary_image.excerpt' => 'nullable|string',
            'primary_image.image' => 'nullable',

            'early_beginnings' => 'nullable|array',
            'early_beginnings.time_period' => 'nullable|string|max:100',
            'early_beginnings.description' => 'nullable|string',
            'early_beginnings.image' => 'nullable',
            'early_beginnings.image_excerpt' => 'nullable|string',

            'historical_milestone' => 'nullable|array',
            'historical_milestone.*.year' => 'nullable|string|max:50',
            'historical_milestone.*.description' => 'nullable|string',

            'spanish_period' => 'nullable|array',
            'spanish_period.time_period' => 'nullable|string|max:100',
            'spanish_period.description' => 'nullable|string',
            'spanish_period.image' => 'nullable',
            'spanish_period.image_excerpt' => 'nullable|string',

            'spanish_period.key_developments' => 'nullable|array',
            'spanish_period.key_developments.*.year' => 'nullable|string|max:50',
            'spanish_period.key_developments.*.description' => 'nullable|string',
            'spanish_period.cultural_impact' => 'nullable|string',

            'american_period' => 'nullable|array',
            'american_period.time_period' => 'nullable|string|max:100',
            'american_period.description' => 'nullable|string',
            'american_period.image' => 'nullable',
            'american_period.image_excerpt' => 'nullable|string',

            'post_independence' => 'nullable|array',
            'post_independence.time_period' => 'nullable|string|max:100',
            'post_independence.description' => 'nullable|string',
            'post_independence.highlights' => 'nullable|array',
            'post_independence.highlights.*.year' => 'nullable|string|max:50',
            'post_independence.highlights.*.feat' => 'nullable|string|max:255',
            'post_independence.highlights.*.excerpt' => 'nullable|string',

            'modern_developments' => 'nullable|array',
            'modern_developments.time_period' => 'nullable|string|max:100',
            'modern_developments.description' => 'nullable|string',
            'modern_developments.image' => 'nullable',
            'modern_developments.image_excerpt' => 'nullable|string',

            'modern_developments.highlights' => 'nullable|array',
            'modern_developments.highlights.*.year' => 'nullable|string|max:50',
            'modern_developments.highlights.*.feat' => 'nullable|string|max:255',

            'heritage_traditions' => 'nullable|array',
            'heritage_traditions.highlights' => 'nullable|array',
            'heritage_traditions.highlights.*.image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'heritage_traditions.highlights.*.title' => 'nullable|string|max:255',
            'heritage_traditions.highlights.*.description' => 'nullable|string',
            'heritage_traditions.heritage_description' => 'nullable|string',
            'historical_timeline' => 'nullable|array',
        ]);

        $data = $validated;

        // Process uploaded files (supports nested arrays like early_beginnings.0.image and heritage_traditions.highlights.0.image)
        $files = $request->allFiles();

        $processFiles = function ($files, $prefix = '') use (&$processFiles, &$data) {
            foreach ($files as $key => $file) {
                $fullKey = $prefix === '' ? $key : $prefix . '.' . $key;

                if (is_array($file)) {
                    $processFiles($file, $fullKey);
                    continue;
                }

                $parts = explode('.', $fullKey);
                $last = end($parts);

                // primary_image.image, spanish_period.image, american_period.image, modern_developments.image
                if (count($parts) === 2 && $last === 'image') {
                    $section = $parts[0];
                    $storedPath = $this->storeImage($file);
                    if ($storedPath) {
                        $data[$section]['image'] = $storedPath;
                    }
                    continue;
                }

                if (count($parts) === 2 && $last === 'image') {
                    $section = $parts[0];
                    // Add this check
                    if (in_array($section, ['primary_image', 'early_beginnings', 'spanish_period', 'american_period', 'modern_developments'])) {
                        $storedPath = $this->storeImage($file);
                        if ($storedPath) {
                            $data[$section]['image'] = $storedPath;
                        }
                    }
                    continue;
                }

                // heritage_traditions.highlights.<index>.image
                if ($parts[0] === 'heritage_traditions' && isset($parts[1]) && $parts[1] === 'highlights' && isset($parts[2]) && is_numeric($parts[2]) && $last === 'image') {
                    $idx = (int) $parts[2];
                    $storedPath = $this->storeImage($file);
                    if ($storedPath && isset($data['heritage_traditions']['highlights'][$idx])) {
                        $data['heritage_traditions']['highlights'][$idx]['image'] = $storedPath;
                    }
                    continue;
                }
            }
        };

        $processFiles($files);

        // log data for debugging
        //Log::info('AboutHistory update data', $data);

        $history->update($data);

        return redirect()->route('admin.sitesettings.index')
                        ->with('success', 'History information updated successfully.');
    }
}
