<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\SiteSetting;
use App\Http\Requests\Admin\StoreSiteSettingRequest;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Helpers\SiteSettingsHelper;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function index()
    {
        // Get all site settings and convert to a single settings object
        $siteSettings = SiteSettingsHelper::getAll();

        return Inertia::render('Admin/SiteSettings/Index', [
            'settings' => $siteSettings,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/SiteSettings/Create');
    }

    public function store(StoreSiteSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Create or update site settings
        SiteSettingsHelper::setMultiple($data);

        return redirect()->route('admin.sitesettings.index')->with('success', 'Site settings updated successfully.');
    }

    public function show(SiteSetting $siteSetting)
    {
        return Inertia::render('Admin/SiteSettings/Show', [
            'settings' => $siteSetting,
        ]);
    }

    public function edit(SiteSetting $siteSetting)
    {
        // Get all site settings and convert to a single settings object
        $siteSetting = SiteSettingsHelper::getAll();

        return Inertia::render('Admin/SiteSettings/Edit', [
            'settings' => $siteSetting,
        ]);
    }

    public function update(UpdateSiteSettingRequest $request, SiteSetting $siteSetting): RedirectResponse
    {
        // $data contains all validated inputs (modified text, new file objects, cleared fields).
        $data = $request->validated();

        $imageFields = ['logo', 'banner_image_1', 'banner_image_2', 'banner_image_3'];

        // 1. Process New File Uploads
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Store the new file and replace the File object in $data with the string path
                // Using 'sitesettings' folder on the 'public' disk
                $data[$field] = $request->file($field)->store('sitesettings', 'public');
            }
            // Note: If the field was explicitly cleared (''), $data[$field] is already ''.
            // If the field was untouched (existing URL), it's missing from $data, which is handled next.
        }

        // 2. Preserve Unsubmitted Settings (CRITICAL FIX)
        // Fetch all existing settings.
        $existing_settings = SiteSettingsHelper::getAll();

        // Merge the existing settings with the submitted data ($data).
        // This preserves all untouched settings and overwrites only the submitted/modified ones.
        $final_data = array_merge($existing_settings, $data);

        // Update site settings
        SiteSettingsHelper::setMultiple($final_data);

        return redirect()->route('admin.sitesettings.index')->with('success', 'Site settings updated successfully.');
    }

    public function destroy(SiteSetting $siteSetting): RedirectResponse
    {
        $siteSetting->delete();
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site setting deleted successfully.');
    }
}
