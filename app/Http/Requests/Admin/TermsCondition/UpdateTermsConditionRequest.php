<?php

namespace App\Http\Requests\Admin\TermsCondition;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTermsConditionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        abort_if(!auth()->user()->can('terms-condition-edit'), 403);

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
            'title' => 'required|regex:/^[A-Za-z ]+$/|max:50|unique:terms_conditions,title,' . $this->terms_condition,
            'status' => 'in:0,1'
        ];
    }
}
