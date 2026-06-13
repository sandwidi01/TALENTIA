<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $templateId = $this->route('template')?->id;

        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:templates,slug,'.$templateId],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', 'string', 'in:cv,lettre,banniere'],
            'thumbnail_path' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'array'],
            'is_published' => ['boolean'],
        ];
    }
}
