<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\SiteSetting;
use App\Http\Requests\Admin\StoreSiteSettingRequest;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Helpers\SiteSettingsHelper;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class SiteSettingController extends Controller
{
    public function index()
    {
        // Get all site settings and convert to a single settings object
        $siteSettings = SiteSettingsHelper::getAll();
        
        return Inertia::render('Admin/SiteSettings/Index', [
            'siteSettings' => $siteSettings,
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
            'siteSetting' => $siteSetting,
        ]);
    }

    public function edit(SiteSetting $siteSetting)
    {
        // Get all site settings and convert to a single settings object
        $siteSettings = SiteSettingsHelper::getAll();
        
        return Inertia::render('Admin/SiteSettings/Edit', [
            'siteSetting' => $siteSetting,
        ]);
    }

    public function update(UpdateSiteSettingRequest $request, SiteSetting $siteSetting): RedirectResponse
    {
        $data = $request->validated();
        
        // Update site settings
        SiteSettingsHelper::setMultiple($data);
        
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site settings updated successfully.');
    }

    public function destroy(SiteSetting $siteSetting): RedirectResponse
    {
        $siteSetting->delete();
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site setting deleted successfully.');
    }
}
