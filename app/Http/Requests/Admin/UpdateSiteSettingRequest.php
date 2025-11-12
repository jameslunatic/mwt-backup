<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isEditor() || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'site_title' => ['required', 'string', 'max:255'],
            'site_description' => ['nullable', 'string', 'max:500'],
            'site_keywords' => ['nullable', 'string', 'max:500'],
            'logo' => [
                'nullable',
                Rule::when($this->hasFile('logo'),
                    ['file', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'], // Rules if a NEW FILE is present
                    ['string'] // Rules if the field contains an existing string path/URL
                ),
            ],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_twitter' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'map_embed' => ['nullable', 'string'],
            // 'og_image' => ['nullable', 'url', 'max:500'],
            'footer_text' => ['nullable', 'string', 'max:500'],
            'banner_image_1' => [
                'nullable',
                Rule::when($this->hasFile('banner_image_1'),
                    ['file', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'],
                    ['string']
                ),
            ],
            'banner_image_2' => [
                'nullable',
                Rule::when($this->hasFile('banner_image_2'),
                    ['file', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'],
                    ['string']
                ),
            ],
            'banner_image_3' => [
                'nullable',
                Rule::when($this->hasFile('banner_image_3'),
                    ['file', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'],
                    ['string']
                ),
            ],
            // Banner content
            'banner_slide_1_title' => ['nullable', 'string', 'max:255'],
            'banner_slide_1_subtitle' => ['nullable', 'string', 'max:255'],
            'banner_slide_2_title' => ['nullable', 'string', 'max:255'],
            'banner_slide_2_subtitle' => ['nullable', 'string', 'max:255'],
            'banner_slide_3_title' => ['nullable', 'string', 'max:255'],
            'banner_slide_3_subtitle' => ['nullable', 'string', 'max:255'],
            // Masthead content
            'agency_name' => ['nullable', 'string', 'max:255'],
            'agency_tagline' => ['nullable', 'string', 'max:255'],
            // Content area
            'mission' => ['nullable', 'string', 'max:700'],
            'vision' => ['nullable', 'string', 'max:700'],
        ];
    }
}
