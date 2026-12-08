<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortfolioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('portfolios', 'slug')->ignore($this->route('portfolio'))],
            'category' => ['required', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'technologies' => ['nullable', 'string', 'max:1000'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'repository_url' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'slug' => Str::slug($this->input('slug') ?: $this->input('title', '')),
        ]);
    }

    /**
     * Get the validated portfolio attributes with technologies parsed into a list.
     *
     * @return array<string, mixed>
     */
    public function portfolioData(): array
    {
        $data = $this->safe()->except('image');
        $data['technologies'] = collect(explode(',', (string) ($data['technologies'] ?? '')))
            ->map(fn (string $technology): string => trim($technology))
            ->filter()
            ->values()
            ->all();

        return $data;
    }
}
