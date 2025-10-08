<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
{
    $eventId = $this->route('event')->id ?? null;

    return [
        'title' => ['required', 'string', 'max:255'],
        'slug' => [
            'required',
            'string',
            'max:255',
            Rule::unique('events', 'slug')->ignore($eventId),
        ],
        'excerpt' => ['nullable', 'string', 'max:500'],
        'body' => ['required', 'string'],
        'description' => ['nullable', 'string'],
        'location' => ['nullable', 'string', 'max:255'],
        'start_date' => ['required', 'date'],
        'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        'image' => [
            'nullable',
            Rule::when($this->hasFile('image'), ['file', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'], ['string']),
        ],
        'status' => ['required', 'in:draft,published,archived'],
        'published_at' => ['nullable', 'date'],
        // Taxonomy
        'category_ids' => ['sometimes', 'array'],
        'category_ids.*' => ['integer', 'exists:categories,id'],
        'tag_ids' => ['sometimes', 'array'],
        'tag_ids.*' => ['integer', 'exists:tags,id'],
        // Admins may send names to create inline
        'category_names' => ['sometimes', 'array'],
        'category_names.*' => ['string', 'max:255'],
        'tag_names' => ['sometimes', 'array'],
        'tag_names.*' => ['string', 'max:255'],
    ];
}

}
