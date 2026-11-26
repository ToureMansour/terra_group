<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'training_category_id' => ['nullable', 'integer', 'exists:training_categories,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'description_fr' => ['nullable', 'string', 'max:5000'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'objectives_fr' => ['nullable', 'string', 'max:5000'],
            'objectives_en' => ['nullable', 'string', 'max:5000'],
            'skills_fr' => ['nullable', 'string', 'max:5000'],
            'skills_en' => ['nullable', 'string', 'max:5000'],
            'modalities_fr' => ['nullable', 'string', 'max:2000'],
            'modalities_en' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_published' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'sort_order' => $this->input('sort_order', 0),
        ]);
    }
}
