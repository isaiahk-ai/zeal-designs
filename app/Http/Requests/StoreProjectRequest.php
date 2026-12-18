<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->route('project') !== null;

        return [
            'title' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image_alt' => ['required', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpeg,png,webp',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Give the project a title.',
            'image_alt.required' => 'Describe the photograph for people who cannot see it.',
            'image.required' => 'Choose a photograph to upload.',
            'image.image' => 'That file is not a valid image.',
            'image.mimes' => 'Upload a JPEG, PNG or WebP image.',
            'image.max' => 'Keep the image under 5 MB. Resize it to 1600 pixels before uploading.',
            'sort_order.integer' => 'Sort order must be a whole number.',
        ];
    }
}