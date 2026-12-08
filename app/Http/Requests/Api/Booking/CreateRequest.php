<?php

namespace App\Http\Requests\Api\Booking;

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
        return  [
            'conscent_form_detail_id' => 'required|exists:conscent_form_details,id',
            'country_id' => 'required|exists:countries,id',
            'consultation_type' => 'required',
            'address_id' => 'required|exists:machine_details,id',
            'booking_date'=> 'required|date|date_format:Y-m-d',
            'booking_time' => 'required',
            'user_id' => 'required|exists:users,id',
            'timezone' => 'required|timezone'
        ];
    }
}
