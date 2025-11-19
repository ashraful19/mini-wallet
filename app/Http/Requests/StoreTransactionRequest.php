<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receiver_id' => ['required', 'integer', 'exists:users,id', 'different:' . auth()->id()],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'receiver_id.different' => 'You cannot transfer money to yourself.',
            'receiver_id.exists' => 'The selected receiver does not exist.',
            'amount.min' => 'The amount must be at least 0.01.',
        ];
    }
}
