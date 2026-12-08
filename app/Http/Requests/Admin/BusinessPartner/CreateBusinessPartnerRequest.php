<?php

namespace App\Http\Requests\Admin\BusinessPartner;

use Illuminate\Foundation\Http\FormRequest;

class CreateBusinessPartnerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        abort_if(!auth()->user()->can('business-partner-create'), 403);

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
            'name' => 'required|unique:business_partners,name|regex:/^[A-Za-z ]+$/|max:50',
            'image' => 'image|mimes:jpeg,png,jpg|nullable',
            'status' => 'in:0,1'
        ];
    }
}
