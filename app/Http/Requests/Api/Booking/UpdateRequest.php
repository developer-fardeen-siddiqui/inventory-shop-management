<?php

namespace App\Http\Requests\Api\Booking;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            'conscent_form_detail_id' => 'nullable|exists:conscent_form_details,id',
            'country_id' => 'nullable|exists:countries,id',
            'consultation_type' => 'prohibited',
            'address_id' => 'nullable|exists:machine_details,id',
            'booking_date'=> 'nullable|date|date_format:Y-m-d',
            'booking_time' => 'nullable',
            'user_id' => 'nullable|exists:users,id',
            'timezone' => 'required|timezone'
        ];
    }
}
