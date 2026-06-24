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
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if (!($user && $user->isAdmin())) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }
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

                // Store the file and get the internal path (e.g., 'sitesettings/filename.ext')
                $path = $request->file($field)->store('sitesettings', 'public');

                // FIX: Convert the internal path to a public URL before saving to the database.
                $data[$field] = Storage::url($path);

            } elseif (!isset($data[$field])) {
                // Skips fields that were not sent in the request (existing/unchanged settings)
                continue;
            }
            // Cleared fields ('') and existing strings (URLs) are handled by array_merge.
        }

        // Preserve Unsubmitted Settings
        $existing_settings = SiteSettingsHelper::getAll();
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
