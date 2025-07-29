<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTransparencyDocRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isEditor() || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:transparency_docs,slug,' . $this->route('transparency_doc')],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
