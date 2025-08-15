<?php

namespace App\Http\Requests\Admin;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isEditor() || $this->user()->isAdmin();
    }

    public function rules(): array
    {
        // Allow PATCH to update status only (inline toggle on Index)
        if ($this->isMethod('patch')) {
            return [
                'status' => ['required', 'in:draft,published,archived'],
            ];
        }

        // Full validation for PUT update
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['sometimes', 'nullable', 'string', 'max:255', 'unique:news,slug,' . ($this->route('news')->id ?? '')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'], // 2MB max
            'published_at' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published,archived'],
            
            // Handle both array and string inputs for categories and tags
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'category_names' => ['sometimes', 'array'],
            'category_names.*' => ['string', 'min:1', 'max:50'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'tag_names' => ['sometimes', 'array'],
            'tag_names.*' => ['string', 'min:1', 'max:50'],
        ];
    }
    
    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        $payload = [
            'category_ids' => $this->prepareArrayInput('category_ids'),
            'category_names' => $this->prepareArrayInput('category_names'),
            'tag_ids' => $this->prepareArrayInput('tag_ids'),
            'tag_names' => $this->prepareArrayInput('tag_names'),
        ];

        // If the client explicitly sends image as an empty string (to clear), coerce to null
        if ($this->has('image') && $this->input('image') === '') {
            $payload['image'] = null;
        }

        $this->merge($payload);
    }
    
    /**
     * Prepare array input by converting string to array if needed.
     * 
     * @param string $key
     * @return array
     */
    protected function prepareArrayInput($key)
    {
        if (!$this->has($key)) {
            return [];
        }
        
        $value = $this->input($key);
        
        if (is_string($value)) {
            return array_filter(explode(',', $value));
        }
        
        if (is_array($value)) {
            // Filter out any empty values and reset array keys
            return array_values(array_filter($value, function ($item) {
                return $item !== null && $item !== '';
            }));
        }
        
        return [];
    }
}
