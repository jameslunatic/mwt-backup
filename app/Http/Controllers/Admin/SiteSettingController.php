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
        $siteSettings = SiteSetting::orderBy('key')->paginate(20);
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
        SiteSetting::create($data);
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site setting created successfully.');
    }

    public function show(SiteSetting $siteSetting)
    {
        return Inertia::render('Admin/SiteSettings/Show', [
            'siteSetting' => $siteSetting,
        ]);
    }

    public function edit(SiteSetting $siteSetting)
    {
        return Inertia::render('Admin/SiteSettings/Edit', [
            'siteSetting' => $siteSetting,
        ]);
    }

    public function update(UpdateSiteSettingRequest $request, SiteSetting $siteSetting): RedirectResponse
    {
        $data = $request->validated();
        $siteSetting->update($data);
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site setting updated successfully.');
    }

    public function destroy(SiteSetting $siteSetting): RedirectResponse
    {
        $siteSetting->delete();
        return redirect()->route('admin.sitesettings.index')->with('success', 'Site setting deleted successfully.');
    }
}
