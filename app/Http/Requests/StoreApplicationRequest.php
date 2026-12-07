<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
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
        return [
            'website' => ['prohibited'],
            'full_name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['required', 'string', 'max:20'],
            'domicile' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:1000'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
            'privacy' => ['accepted'],
        ];
    }
}
