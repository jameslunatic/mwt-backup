<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDownloadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isEditor() || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:downloads,slug,' . $this->route('download')],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'string', 'max:255'],
            // legacy single category (unused with M2M), kept for BC
            'category' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            // Taxonomy (many-to-many)
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            // Admins may send names to create inline; controller will enforce admin-only creation
            'category_names' => ['sometimes', 'array'],
            'category_names.*' => ['string', 'max:255'],
            'tag_names' => ['sometimes', 'array'],
            'tag_names.*' => ['string', 'max:255'],
        ];
    }
}
