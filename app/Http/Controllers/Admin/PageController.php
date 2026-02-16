<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Page;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getAvailableIcons(): array
    {
        $directory = public_path('icons');

        if (!File::exists($directory)) {
            return [];
        }

        $files = File::files($directory);

        return array_map(function ($file) {
            return '/icons/' . $file->getFilename();
        }, $files);
    }
    public function index(Request $request)
    {
        $query = Page::query();

        // Apply search filter
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Apply status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $pages = $query->orderByDesc('published_at')->paginate(20);

        return Inertia::render('Admin/Pages/Index', [
            'pages' => $pages,
            'filters' => [
                'search' => $request->search || '',
                'status' => $request->status || 'all',
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Pages/Create', [
            'availableIcons' => $this->getAvailableIcons(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at' => 'nullable|date',
            'status' => 'required|in:draft,published,archived',
            'services_offered' => 'nullable|array',
            'services_offered.*.icon' => 'nullable|string',
            'services_offered.*.service_name' => 'nullable|string|max:255',
            'services_offered.*.description' => 'nullable|string',
            'organization' => 'nullable|array',
            'organization.*.name' => 'nullable|string|max:255',
            'organization.*.position' => 'nullable|string|max:255',
        ]);

        $data = $validatedData;

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = Str::slug($validatedData['title']) . '-logo.' . $extension;
            $path = $file->storeAs('NGA-Logo', $filename, 'public');
            $data['logo'] = $path;
        }

        // Generate slug as "nga-{title}"
        $data['slug'] = 'nga-' . Str::slug($data['title']);

        // Handle slug uniqueness
        $originalSlug = $data['slug'];
        $count = 1;
        while (Page::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $count++;
        }

        // Assign author
        //$data['author_id'] = Auth::id();

        // Handle services_offered as JSON
        if (!empty($data['services_offered'])) {
            $data['services_offered'] = json_encode($data['services_offered']);
        }

        // Handle organization as JSON
        if (!empty($data['organization'])) {
            $data['organization'] = json_encode($data['organization']);
        }

        Page::create($data);
        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function show(Page $page)
    {
        return Inertia::render('Admin/Pages/Show', [
            'page' => $page,
        ]);
    }

    public function edit(Page $page)
    {
        return Inertia::render('Admin/Pages/Edit', [
            'page' => $page,
            'availableIcons' => $this->getAvailableIcons(),
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at' => 'nullable|date',
            'status' => 'required|in:draft,published,archived',
            'services_offered' => 'nullable|array',
            'services_offered.*.icon' => 'nullable|string',
            'services_offered.*.service_name' => 'nullable|string|max:255',
            'services_offered.*.description' => 'nullable|string',
            'organization' => 'nullable|array',
            'organization.*.name' => 'nullable|string|max:255',
            'organization.*.position' => 'nullable|string|max:255',
        ]);

        $data = $validatedData;

        // Handle logo upload - only update if new file is provided
        if ($request->hasFile('logo')) {
            // Delete old logo if it exists
            if ($page->logo && Storage::disk('public')->exists($page->logo)) {
                Storage::disk('public')->delete($page->logo);
            }

            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = Str::slug($validatedData['title']) . '-logo.' . $extension;
            $path = $file->storeAs('NGA-Logo', $filename, 'public');
            $data['logo'] = $path;
        } else {
            // Keep existing logo if no new file provided
            unset($data['logo']);
        }

        // Handle slug - only regenerate if title changed
        if ($data['title'] !== $page->title) {
            $slug = 'nga-' . Str::slug($data['title']);
            $originalSlug = $slug;
            $count = 1;
            while (Page::where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
            $data['slug'] = $slug;
        } else {
            // Keep existing slug if title didn't change
            unset($data['slug']);
        }

        // Handle services_offered as JSON
        if (!empty($data['services_offered'])) {
            $data['services_offered'] = json_encode($data['services_offered']);
        }

        // Handle organization as JSON
        if (!empty($data['organization'])) {
            $data['organization'] = json_encode($data['organization']);
        }

        $page->update($data);
        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully.');
    }
}
