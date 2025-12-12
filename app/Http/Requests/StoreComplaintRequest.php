<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isCitizen();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id|integer',
            'title' => 'required|string|max:255|min:5',
            'description' => 'required|string|min:10|max:5000',
            'media' => 'nullable|array|max:5',
            'media.*' => 'file|max:5120|mimes:jpeg,png,jpg,gif,mp4,webm',
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori harus dipilih',
            'category_id.exists' => 'Kategori tidak valid',
            'title.required' => 'Judul laporan harus diisi',
            'title.min' => 'Judul minimal 5 karakter',
            'title.max' => 'Judul maksimal 255 karakter',
            'description.required' => 'Deskripsi laporan harus diisi',
            'description.min' => 'Deskripsi minimal 10 karakter',
            'description.max' => 'Deskripsi maksimal 5000 karakter',
            'media.array' => 'Media harus berupa array',
            'media.max' => 'Maksimal 5 file media',
            'media.*.file' => 'File harus valid',
            'media.*.max' => 'Ukuran file maksimal 5MB',
            'media.*.mimes' => 'Tipe file tidak didukung. Gunakan: jpeg, png, jpg, gif, mp4, webm',
        ];
    }
}
