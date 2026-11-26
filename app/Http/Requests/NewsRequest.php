<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $post = $this->route('news_post');

        return [
            'news_category_id' => ['nullable', 'integer', 'exists:news_categories,id'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'slug_fr' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('news_posts', 'slug_fr')->ignore($post?->id)],
            'slug_en' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('news_posts', 'slug_en')->ignore($post?->id)],
            'excerpt_fr' => ['nullable', 'string', 'max:1000'],
            'excerpt_en' => ['nullable', 'string', 'max:1000'],
            'content_fr' => ['nullable', 'string', 'max:50000'],
            'content_en' => ['nullable', 'string', 'max:50000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
