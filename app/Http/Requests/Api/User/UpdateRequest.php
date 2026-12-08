<?php

namespace App\Http\Requests\Api\User;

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
            'name' => 'nullable|string',
            'phone_no' => 'nullable|numeric|digits_between:10,12',
            'address' => 'nullable|string',
            'email' => 'prohibited',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'dummy' => 'required_without_all:name,phone_no,address,profile_photo'
        ];
    }
}
