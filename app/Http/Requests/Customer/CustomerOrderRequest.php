<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CustomerOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'pelanggan';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'id_jenis_pembayaran' => ['required', 'exists:jenis_pembayarans,id'],
            'id_detail_jenis_pembayaran' => ['required', 'exists:detail_jenis_pembayarans,id'],
            'catatan_pelanggan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'id_jenis_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'id_jenis_pembayaran.exists' => 'Metode pembayaran tidak valid.',
            'id_detail_jenis_pembayaran.required' => 'Detail rekening wajib dipilih.',
            'id_detail_jenis_pembayaran.exists' => 'Detail rekening tidak valid.',
            'catatan_pelanggan.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}