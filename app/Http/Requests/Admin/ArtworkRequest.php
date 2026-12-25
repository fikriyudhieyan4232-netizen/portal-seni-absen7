<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArtworkRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $artwork = $this->route('artwork');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('artworks', 'slug')->ignore($artwork)],
            'artist_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'medium' => ['required', 'string'],
            'description' => ['required', 'string'],
            'image_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Persiapkan data untuk validasi.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('is_published') && $this->input('is_published') === 'on') {
            $this->merge(['is_published' => '1']);
        }
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'image_path.max' => 'Ukuran gambar maksimal 2 MB.',
            'image_path.mimes' => 'Format gambar yang didukung: JPG, PNG, atau WebP.',
            'year.max' => 'Tahun tidak boleh melebihi tahun depan.',
        ];
    }
}
