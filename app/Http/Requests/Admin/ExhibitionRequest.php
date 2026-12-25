<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExhibitionRequest extends FormRequest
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
        $exhibition = $this->route('exhibition');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('exhibitions', 'slug')->ignore($exhibition)],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'poster_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['sometimes', 'boolean'],
            'artwork_ids' => ['nullable', 'array'],
            'artwork_ids.*' => ['exists:artworks,id'],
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
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
            'poster_path.max' => 'Ukuran poster maksimal 2 MB.',
            'poster_path.mimes' => 'Format poster yang didukung: JPG, PNG, atau WebP.',
        ];
    }
}
