<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    /**
     * Anyone can add a transaction (no authentication required).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating a new transaction.
     *
     * Rules enforced:
     *  - type     : required, must be 'income' or 'expense'
     *  - amount   : required, must be a positive numeric value
     *  - description: optional free-text note
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type'        => ['required', 'in:income,expense'],
            'amount'      => ['required', 'numeric', 'gt:0'],   // Must be greater than zero
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Custom error messages for validation failures.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required'   => 'A transaction type is required.',
            'type.in'         => 'Transaction type must be either "income" or "expense".',
            'amount.required' => 'A transaction amount is required.',
            'amount.numeric'  => 'The amount must be a number.',
            'amount.gt'       => 'The amount must be greater than zero.',
        ];
    }
}
