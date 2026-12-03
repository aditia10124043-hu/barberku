<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => [
                'required',
                'integer',
                'exists:customers,id',
            ],

            'payment_method' => [
                'required',
                Rule::in(['cash', 'qris']),
            ],

            'paid_amount' => [
                'sometimes',
                'nullable',
                'integer',
                'min:0',
            ],

            'haircut_notes' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],

            'items.*.service_id' => [
                'required',
                'integer',
                'exists:services,id',
            ],

            'items.*.barber_id' => [
                'required',
                'integer',
                Rule::exists('barbers', 'id')->where('is_active', true),
            ],

            'items.*.qty' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'pelanggan',
            'payment_method' => 'metode pembayaran',
            'paid_amount' => ['required', 'integer', 'min:0'],
            'haircut_notes' => 'catatan potongan rambut',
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
            'exists' => ':attribute tidak valid.',
            'items.required' => 'Tambahkan minimal satu layanan.',
            'items.min' => 'Tambahkan minimal satu layanan.',
            'items.*.barber_id.exists' => 'Barber tidak valid atau sedang nonaktif.',
            'in' => ':attribute tidak valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
        ];
    }
}