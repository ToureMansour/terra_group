<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $department = $this->route('department');

        return [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('departments', 'slug')->ignore($department?->id)],
            'name_fr' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'manager_name' => ['nullable', 'string', 'max:255'],
            'manager_title_fr' => ['nullable', 'string', 'max:255'],
            'manager_title_en' => ['nullable', 'string', 'max:255'],
            'assistant_name' => ['nullable', 'string', 'max:255'],
            'support_team_fr' => ['nullable', 'string', 'max:2000'],
            'support_team_en' => ['nullable', 'string', 'max:2000'],
            'description_fr' => ['required', 'string', 'max:5000'],
            'description_en' => ['required', 'string', 'max:5000'],
            'mission_fr' => ['required', 'string', 'max:5000'],
            'mission_en' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'sort_order' => $this->input('sort_order', 0),
        ]);
    }
}
