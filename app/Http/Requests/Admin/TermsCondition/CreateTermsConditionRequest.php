<?php

namespace App\Http\Requests\Admin\TermsCondition;

use Illuminate\Foundation\Http\FormRequest;

class CreateTermsConditionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        abort_if(!auth()->user()->can('terms-condition-create'), 403);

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
            'title' => 'required|regex:/^[A-Za-z ]+$/|max:50|unique:terms_conditions',
            'content.*'  => 'required',
            'status' => 'in:0,1'
        ];
    }

    /**
     * Custom validation error messages for the content fields in different languages.
     *
     * This method returns custom messages for each language-specific 'content' field
     * when the validation fails (e.g., when the content is missing).
     * Each key corresponds to a language ID, and the message provides a
     * human-readable label indicating which language is missing content.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'content.1' => 'The content(ENGLISH) field is required.',
            'content.2' => 'The content(ITALIAN) field is required.',
            'content.3' => 'The content(GERMAN) field is required.',
            'content.4' => 'The content(SPANISH) field is required.',
            'content.5' => 'The content(FRENCH) field is required.',
            'content.6' => 'The content(ARABIC) field is required.',
        ];
    }
}
