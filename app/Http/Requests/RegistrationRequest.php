<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\SanitizesInputs;
use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    use SanitizesInputs;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => $this->sanitizeString($this->input('full_name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => $this->sanitizePhone($this->input('phone')),
            'utm_source' => $this->sanitizeString($this->input('utm_source')),
            'utm_medium' => $this->sanitizeString($this->input('utm_medium')),
            'utm_campaign' => $this->sanitizeString($this->input('utm_campaign')),
            'utm_content' => $this->sanitizeString($this->input('utm_content')),
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'country_code' => ['nullable', 'string', 'max:5'],
            'ticket_category_id' => ['required_without:items', 'nullable', 'integer', 'exists:ticket_categories,id'],
            'quantity' => ['required_without:items', 'nullable', 'integer', 'min:1', 'max:10'],
            'items' => ['required_without:ticket_category_id', 'nullable', 'array', 'min:1', 'max:10'],
            'items.*.ticket_category_id' => ['required_with:items', 'integer', 'exists:ticket_categories,id'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1', 'max:20'],
            'items.*.seat_codes' => ['nullable', 'array', 'max:20'],
            'items.*.seat_codes.*' => ['required', 'string', 'max:24'],
            'seat_codes' => ['nullable', 'array', 'max:20'],
            'seat_codes.*' => ['required', 'string', 'max:24'],
            'attending' => ['nullable', 'in:yes,no,true,false,1,0'],
            'attendee_names' => ['nullable', 'array'],
            'attendee_names.*' => ['nullable', 'string', 'max:255'],
            'marketing_opt_in' => ['nullable', 'boolean'],
            'privacy_consent' => ['required', 'accepted'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_medium' => ['nullable', 'string', 'max:100'],
            'utm_campaign' => ['nullable', 'string', 'max:100'],
            'utm_content' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $items = $this->input('items');
            if (is_array($items) && count($items) > 0) {
                $totalQty = collect($items)->sum(fn ($row) => (int) ($row['quantity'] ?? 0));
                if ($totalQty < 1) {
                    $validator->errors()->add('quantity', 'Please select at least 1 ticket.');
                } elseif ($totalQty > 20) {
                    $validator->errors()->add('quantity', 'Maximum 20 seats per combined reservation request.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid 10-digit WhatsApp number.',
            'privacy_consent.accepted' => 'Please confirm the privacy & charitable booking notice to proceed.',
            'ticket_category_id.required_without' => 'Please select at least one seat or ticket category (Platinum, Gold, Silver, or Bronze).',
            'ticket_category_id.exists' => 'Please select a valid ticket category (Platinum, Gold, Silver, or Bronze).',
            'items.*.ticket_category_id.exists' => 'Please select a valid ticket category (Platinum, Gold, Silver, or Bronze).',
            'quantity.min' => 'Please select at least 1 guest.',
            'quantity.max' => 'Maximum 10 guests per single tier selection.',
            'items.*.quantity.min' => 'Each selected category must have at least 1 seat.',
            'items.*.quantity.max' => 'Maximum 20 seats per category.',
        ];
    }
}
