<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isEditor() || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'max:255', 'unique:site_settings,key,' . $this->route('site_setting')],
            'value' => ['nullable', 'string'],
        ];
    }
}
