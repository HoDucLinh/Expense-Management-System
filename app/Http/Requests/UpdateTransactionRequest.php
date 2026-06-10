<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'wallet_id' => [
                'required',
                'exists:wallets,id'
            ],

            'type' => [
                'required',
                'in:income,expense'
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0'
            ],

            'note' => [
                'nullable',
                'string'
            ],

            'transaction_date' => [
                'required',
                'date'
            ]
        ];
    }
}
