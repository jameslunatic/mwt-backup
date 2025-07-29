<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isEditor() || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:bids,slug,' . $this->route('bid')],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:open,closed,awarded,cancelled'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
