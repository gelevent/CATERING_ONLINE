<?php

namespace App\Http\Requests\Kurir;

use Illuminate\Foundation\Http\FormRequest;

class DeliveryUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'kurir';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'status_pengiriman' => ['required', 'in:in_transit,delivered,failed'],
            'catatan_kurir' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'status_pengiriman.required' => 'Status pengiriman wajib dipilih.',
            'status_pengiriman.in' => 'Status pengiriman tidak valid.',
            'catatan_kurir.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}