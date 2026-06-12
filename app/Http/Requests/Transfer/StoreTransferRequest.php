<?php

namespace App\Http\Requests\Transfer;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'from_wallet_id' => [
                'required',
                'exists:wallets,id',
                'different:to_wallet_id'
            ],

            'to_wallet_id' => [
                'required',
                'exists:wallets,id'
            ],

            'amount' => [
                'required',
                'numeric',
                'min:1'
            ],

            'note' => [
                'nullable',
                'string'
            ],

            'transfer_date' => [
                'required',
                'date'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'from_wallet_id.different'
            => 'Source wallet and destination wallet must be different.'
        ];
    }
}
