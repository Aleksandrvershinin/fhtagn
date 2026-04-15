<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],

            'delivery' => ['required', 'array'],
            'delivery.type' => ['required', Rule::in(['pickup', 'courier'])],
            'delivery.pickup_point_id' => [
                Rule::requiredIf(fn () => $this->input('delivery.type') === 'pickup'),
                'integer',
            ],
            'delivery.city' => [
                Rule::requiredIf(fn () => $this->input('delivery.type') === 'courier'),
                'string',
                'max:255',
            ],
            'delivery.street' => [
                Rule::requiredIf(fn () => $this->input('delivery.type') === 'courier'),
                'string',
                'max:255',
            ],
            'delivery.house' => [
                Rule::requiredIf(fn () => $this->input('delivery.type') === 'courier'),
                'string',
                'max:50',
            ],
            'delivery.apartment' => ['nullable', 'string', 'max:50'],

            'payment' => ['required', 'array'],
            'payment.type' => ['required', Rule::in(['card', 'credit'])],
            'payment.provider_name' => [
                Rule::requiredIf(fn () => $this->input('payment.type') === 'credit'),
                'string',
                'max:255',
            ],
            'payment.term_months' => [
                Rule::requiredIf(fn () => $this->input('payment.type') === 'credit'),
                'integer',
                'min:1',
                'max:60',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'delivery.type.in' => 'Delivery type must be pickup or courier.',
            'payment.type.in' => 'Payment type must be card or credit.',
        ];
    }
}

