<?php

namespace App\Http\Requests;

use App\PartnershipType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'company' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:20', function (string $attribute, mixed $value, \Closure $fail): void {
                if ($value === null || $value === '') {
                    return;
                }

                $digits = preg_replace('/\D+/', '', (string) $value);

                if (strlen((string) $digits) < 7 || strlen((string) $digits) > 20) {
                    $fail('Nomor telepon harus 7–20 digit.');
                }
            }],
            'partnership_type' => ['required', Rule::enum(PartnershipType::class)],
            'product_id' => ['nullable', 'uuid', Rule::exists('products', 'id')->where('status', 'published')],
            'requirements' => ['nullable', 'string', 'max:300'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'privacy' => ['accepted'],
            'proposal' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'idempotency_key' => ['nullable', 'uuid'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website.prohibited' => 'Permintaan tidak dapat diproses.',
            'privacy.accepted' => 'Persetujuan privasi diperlukan.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->input('phone');

        if (is_string($phone) && trim($phone) !== '') {
            $normalized = preg_replace('/(?!^\+)[^\d]+/', ' ', $phone);
            $this->merge(['phone' => trim((string) $normalized)]);
        }
    }
}
