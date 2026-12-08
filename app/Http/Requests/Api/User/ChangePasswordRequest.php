<?php

namespace App\Http\Requests\Api\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Helpers\UserHelper;

class ChangePasswordRequest extends FormRequest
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
            'old_password' => [
                 'required',
                 function ($attribute, $value, $fail) {
                     if (!Hash::check($value, UserHelper::getLoggedInUserData()->password)) {
                         $fail('The old password is incorrect.');
                     }
                 }
             ],
             'password' => ['required', 'different:old_password', Password::min(8)->mixedCase()],
             'confirm_password' => 'required|same:password',
         ];
    }
}
