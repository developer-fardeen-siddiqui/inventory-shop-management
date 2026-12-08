<?php

namespace App\Http\Requests\Admin\ConscentColumn;

use Illuminate\Foundation\Http\FormRequest;

class CreateConscentColumnRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        abort_if(!auth()->user()->can('conscent-column-create'), 403);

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
            'name.*' => 'required|string|unique:conscent_form_columns,name',
            'sort_order' => 'required|integer|min:0'
        ];
    }
}
