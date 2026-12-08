<?php

namespace App\Http\Requests\Api\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use App\Models\Profile;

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
        $profile = Profile::find($this->user_profile);
        return [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'date_of_birth' => 'required|date|date_format:Y-m-d',
            'address' => 'string|nullable',
            'phone_no' => 'required|digits_between:10,12|unique:users,phone_no',
            'password' => ['required', Password::min(8)->mixedCase()],
            'confirm_password' => 'required|same:password',
            'user_profile' => 'required|exists:profiles,id',
            'affiliated_clinic' => 'nullable|machine_details:exists,address',
            'professional_license_no' => [
                Rule::requiredIf($profile && strtolower($profile->name) === 'medical professional'),
                'string',
                Rule::unique('users', 'professional_license_no')
            ],
            'health_insurance_number' => 'nullable|string|unique:users,health_insurance_number'
        ];
    }
}
