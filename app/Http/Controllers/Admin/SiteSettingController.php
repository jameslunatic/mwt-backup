<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\SiteSetting;
use App\Http\Requests\Admin\StoreSiteSettingRequest;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class SiteSettingController extends Controller
{
    public function index()
    {
        // Get all site settings and convert to a single settings object
        $siteSettings = SiteSetting::all()->pluck('value', 'key')->toArray();
        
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
        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site settings updated successfully.');
    }

    public function show(SiteSetting $siteSetting)
    {
        return Inertia::render('Admin/SiteSettings/Show', [
            'siteSetting' => $siteSetting,
        ]);
    }

    public function edit()
    {
        // Get all site settings and convert to a single settings object
        $siteSettings = SiteSetting::all()->pluck('value', 'key')->toArray();
        
        return Inertia::render('Admin/SiteSettings/Edit', [
            'settings' => $siteSettings,
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        
        // Update site settings
        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site settings updated successfully.');
    }

    public function destroy(SiteSetting $siteSetting): RedirectResponse
    {
        $siteSetting->delete();
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site setting deleted successfully.');
    }
}
