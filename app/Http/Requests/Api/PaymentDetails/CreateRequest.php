<?php

namespace App\Http\Requests\Api\PaymentDetails;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'transaction_id' => 'required|unique:payment_details,transaction_id',
            'booking_id' =>  'required|exists:bookings,id',
            'amount' => 'required',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:0,1,2'
        ];
    }
}
