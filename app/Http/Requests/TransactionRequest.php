<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route sudah dilindungi middleware login
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'payment_method' => ['required', Rule::in(['cash', 'qris', 'transfer'])],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.service_id' => ['required', 'integer', 'exists:services,id'],
            'items.*.barber_id' => [
                'required',
                'integer',
                Rule::exists('barbers', 'id')->where('is_active', true),
            ],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'pelanggan',
            'payment_method' => 'metode bayar',
            'items' => 'daftar layanan',
            'items.*.service_id' => 'layanan',
            'items.*.barber_id' => 'barber',
            'items.*.qty' => 'jumlah',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'items.required' => 'Tambahkan minimal satu layanan.',
            'items.min' => 'Tambahkan minimal satu layanan.',
            'exists' => ':attribute tidak valid.',
            'items.*.barber_id.exists' => 'Barber tidak valid atau sedang nonaktif.',
            'in' => ':attribute tidak valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
        ];
    }
}
