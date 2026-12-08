<?php

namespace App\Http\Requests\Admin\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {

        return [
            'name'      => 'required|string',
            'email'     => 'required|email|unique:users,email,' . $this->user,
            'phone_no'     => 'required|digits_between:10,12|unique:users,phone_no,' . $this->user,
            'profile_pic' => 'image|mimes:jpeg,png,jpg|nullable',
            'role'      => 'required|exists:roles,id',
            'status'    => 'in:0,1',
            'date_of_birth' => 'nullable|date|before:today'
        ];
    }
}
