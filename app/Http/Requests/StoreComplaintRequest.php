<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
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
            'category' => ['required', 'string', 'max:60'],
            'location' => ['required', 'string', 'min:3', 'max:250'],
            'occurred_on' => ['nullable', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'anonymous' => ['boolean'],
            'name' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:20'],
            'proofs' => ['nullable', 'array', 'max:3'],
            'proofs.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'privacy' => ['accepted'],
        ];
    }
}
