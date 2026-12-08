<?php

namespace App\Http\Requests\Api\ConscentDetails;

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
            'name' => 'required|string',
            'email' => 'required|email',
            'date_of_birth' => 'required|date|date_format:Y-m-d',
            'address' => 'required|string',
            'phone_number' => 'required|digits_between:10,12',
            'conscent_data' => 'required|array',
            'conscent_data.*.id' => 'required|exists:conscent_form_columns,id',
            'conscent_data.*.value' => 'required|boolean',
        ];
    }
}
