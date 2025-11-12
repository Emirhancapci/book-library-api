<?php

namespace App\Http\Requests\Api\V1\Author;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'biography' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'death_date' => ['nullable', 'date', 'after:birth_date', 'before_or_equal:today'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Yazar adı zorunludur',
            'birth_date.before' => 'Doğum tarihi bugünden önce olmalıdır',
            'death_date.after' => 'Ölüm tarihi doğum tarihinden sonra olmalıdır',
            'website.url' => 'Geçerli bir URL giriniz',
        ];
    }
}
