<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Models\Download;
use App\Models\Models\Category;
use App\Models\Models\Tag;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DownloadController extends Controller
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

    private function allowedDownloadExtensions(): array
    {
        return ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'png', 'jpg', 'jpeg', 'webp'];
    }

    private function allowedDownloadMimetypes(): array
    {
        return [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/csv',
            'image/png',
            'image/jpeg',
            'image/webp',
        ];
    }

    private function generateDownloadStoredFilename(string $extension): string
    {
        return Str::uuid()->toString() . '.' . strtolower($extension);
    }

    private function sanitizeOriginalFileName(string $originalName, string $fallbackExtension = 'bin'): string
    {
        $name = pathinfo($originalName, PATHINFO_FILENAME);
        $name = preg_replace('/[\\\\\/]+/', '_', $name);
        $name = preg_replace('/[^A-Za-z0-9 _\.\-()]+/', '', $name);
        $name = trim($name);

        if ($name === '') {
            $name = 'download';
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION) ?: $fallbackExtension);

        return $name . '.' . $extension;
    }

    private function storeAttachedDownloadFile(UploadedFile $attachedFile): array
    {
        $extension = strtolower($attachedFile->getClientOriginalExtension() ?: $attachedFile->extension() ?: 'bin');
        $storedFilename = $this->generateDownloadStoredFilename($extension);

        $path = Storage::disk('local')->putFileAs('downloads', $attachedFile, $storedFilename);
        if (!$path) {
            throw new \RuntimeException('Failed to store download file.');
        }

        return [
            'original_name' => $this->sanitizeOriginalFileName($attachedFile->getClientOriginalName(), $extension),
            'filename' => $storedFilename,
            'path' => $path,
            'size' => $attachedFile->getSize(),
            'mime_type' => $attachedFile->getMimeType(),
            'uploaded_at' => now()->toISOString(),
        ];
    }

    public function index()
    {
        $downloads = Download::with(['categories:id,name', 'tags:id,name'])
            ->orderByDesc('published_at')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Downloads/Index', [
            'downloads' => $downloads,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Downloads/Create', [
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
            'availableIcons' => $this->getAvailableIcons(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:downloads,slug'],
            'description' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string', 'max:255'],
            'icon_path' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'attached_file' => [
                'required',
                'file',
                'mimes:' . implode(',', $this->allowedDownloadExtensions()),
                'mimetypes:' . implode(',', $this->allowedDownloadMimetypes()),
                'max:20480',
            ],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'category_names' => ['sometimes', 'array'],
            'category_names.*' => ['string', 'max:255'],
            'tag_names' => ['sometimes', 'array'],
            'tag_names.*' => ['string', 'max:255'],
        ]);

        Log::info('DownloadController@store: Initial Validation Passed.', ['title' => $validatedData['title']]);

        $data = $validatedData;
        $categoryIds = $data['category_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        $attachedFile = $request->file('attached_file');

        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names'], $data['attached_file']);

        // Slug generation
        $slug = Str::slug($data['title']);
        $originalSlug = $slug;
        $count = 1;
        while (Download::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $data['slug'] = $slug;

        unset($data['category']);
        Log::info('DownloadController@store: Final Slug Used.', ['slug' => $data['slug']]);

        // Fille Upload
        try {
            $fileMetadata = $this->storeAttachedDownloadFile($attachedFile);
            $data['file'] = $fileMetadata;
            Log::info('DownloadController@store: File stored successfully.', ['metadata' => $fileMetadata]);
        } catch (\Exception $e) {
            Log::error('DownloadController@store: File upload error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['attached_file' => 'An error occurred during file upload.']);
        }

        $user = $request->user();
        $canCreateTaxonomy = method_exists($user, 'isAdmin') ? $user->isAdmin() : false;

        if ($canCreateTaxonomy && is_array($categoryNames) && !empty($categoryNames)) {
            foreach ($categoryNames as $rawName) {
                $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                if ($name === '') { continue; }
                $category = Category::firstOrCreate(['name' => $name]);
                $categoryIds[] = $category->id;
            }
        }
        if ($canCreateTaxonomy && is_array($tagNames) && !empty($tagNames)) {
            foreach ($tagNames as $rawName) {
                $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                if ($name === '') { continue; }
                $tag = Tag::firstOrCreate(['name' => $name]);
                $tagIds[] = $tag->id;
            }
        }

        $download = Download::create($data);
        $finalCategoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
        $finalTagIds = array_values(array_unique(array_map('intval', $tagIds)));
        if (!empty($finalCategoryIds)) {
            $download->categories()->sync($finalCategoryIds);
        }
        if (!empty($finalTagIds)) {
            $download->tags()->sync($finalTagIds);
        }
        return redirect()->route('admin.downloads.index')->with('success', 'Download created successfully.');
    }

    public function show(Download $download)
    {
        return Inertia::render('Admin/Downloads/Show', [
            'download' => $download,
            'metaTitle' => $download->title,
            'metaDescription' => str()->limit(strip_tags($download->description), 150),
            'metaImage' => null,
        ]);
    }

    public function edit(Download $download)
    {
        $download->load([
            'categories:id,name',
            'tags:id,name',
        ]);
        return Inertia::render('Admin/Downloads/Edit', [
            'download' => $download,
            'categories' => Category::query()->select('id', 'name')->orderBy('name')->get(),
            'tags' => Tag::query()->select('id', 'name')->orderBy('name')->get(),
            'availableIcons' => $this->getAvailableIcons(),
        ]);
    }

    public function update(Request $request, Download $download): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:downloads,slug,' . $download->id],
            'description' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string', 'max:255'],
            'icon_path' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'attached_file' => [
                'nullable',
                'file',
                'mimes:' . implode(',', $this->allowedDownloadExtensions()),
                'mimetypes:' . implode(',', $this->allowedDownloadMimetypes()),
                'max:20480',
            ],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'category_names' => ['sometimes', 'array'],
            'category_names.*' => ['string', 'max:255'],
            'tag_names' => ['sometimes', 'array'],
            'tag_names.*' => ['string', 'max:255'],
        ]);

        $data = $validatedData;
        $categoryIds = $data['category_ids'] ?? null; // nullable means no change if omitted
        $tagIds = $data['tag_ids'] ?? null;
        $categoryNames = $data['category_names'] ?? [];
        $tagNames = $data['tag_names'] ?? [];
        $attachedFile = $request->file('attached_file');

        unset($data['category_ids'], $data['tag_ids'], $data['category_names'], $data['tag_names'], $data['attached_file']);
        unset($data['category']);

        if ($data['title'] !== $download->title) {
            $slug = Str::slug($data['title']);
            $originalSlug = $slug;
            $count = 1;
            // Check for uniqueness, ignoring the current download's ID
            while (Download::where('slug', $slug)->where('id', '!=', $download->id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
            $data['slug'] = $slug;
            Log::info('DownloadController@update: New unique slug generated.', ['slug' => $data['slug']]);
        } else {
            // Title didn't change, keep the existing slug
            $data['slug'] = $download->slug;
        }

        if ($attachedFile) {
            try {
                if ($download->file && isset($download->file['path'])) {
                    Storage::disk('local')->delete($download->file['path']);
                }
                $data['file'] = $this->storeAttachedDownloadFile($attachedFile);
            } catch (\Exception $e) {
                Log::error('Download file update error: ' . $e->getMessage());
                return redirect()->back()->withErrors(['attached_file' => 'An error occurred during file upload.']);
            }
        }

        $download->update($data);

        $user = $request->user();
        $canCreateTaxonomy = method_exists($user, 'isAdmin') ? $user->isAdmin() : false;

        if (is_array($categoryIds)) {
            if ($canCreateTaxonomy && is_array($categoryNames) && !empty($categoryNames)) {
                foreach ($categoryNames as $rawName) {
                    $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                    if ($name === '') { continue; }
                    $category = Category::firstOrCreate(['name' => $name]);
                    $categoryIds[] = $category->id;
                }
            }
            $categoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
            $download->categories()->sync($categoryIds);
        }
        if (is_array($tagIds)) {
            if ($canCreateTaxonomy && is_array($tagNames) && !empty($tagNames)) {
                foreach ($tagNames as $rawName) {
                    $name = trim(preg_replace('/\s+/', ' ', (string)$rawName));
                    if ($name === '') { continue; }
                    $tag = Tag::firstOrCreate(['name' => $name]);
                    $tagIds[] = $tag->id;
                }
            }
            $tagIds = array_values(array_unique(array_map('intval', $tagIds)));
            $download->tags()->sync($tagIds);
        }
        return redirect()->route('admin.downloads.index')->with('success', 'Download updated successfully.');
    }

    public function destroy(Download $download): RedirectResponse
    {
        if ($download->file && isset($download->file['path'])) {
            Storage::disk('public')->delete($download->file['path']);
        }

        $download->delete();
        return redirect()->route('admin.downloads.index')->with('success', 'Download deleted successfully.');
    }
}
