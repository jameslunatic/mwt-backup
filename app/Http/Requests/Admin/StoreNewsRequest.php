<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isEditor() || $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            // Slug is optional; will be auto-generated on the server if omitted
            'slug' => ['sometimes', 'nullable', 'string', 'max:255', 'unique:news,slug'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            // Accept either a file upload or an existing string path; controller will handle storage
            'image' => ['nullable'],
            'published_at' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published,archived'],
            // Taxonomy
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            // Optional: allow creating new categories by name
            'category_names' => ['sometimes', 'array'],
            'category_names.*' => ['string', 'min:1', 'max:50'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            // Optional: allow creating new tags by name
            'tag_names' => ['sometimes', 'array'],
            'tag_names.*' => ['string', 'min:1', 'max:50'],
        ];
    }
}
