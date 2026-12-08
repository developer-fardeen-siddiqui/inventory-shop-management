<?php

namespace App\Http\Requests\Admin\Machine;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMachineRequest extends FormRequest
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
            'name.*' => 'required|unique:machine_details,name,' . $this->machine,
            'address.*' => 'required|unique:machine_details,address,' . $this->machine,
            'email' => 'required|email|unique:machine_details,email,' . $this->machine,
            'contact_person' => 'required|unique:machine_details,contact_person,' . $this->machine,
            'telephone' => 'required|digits_between:10,12|unique:machine_details,telephone,' . $this->machine,
            'is_medical_location' => 'required|in:0,1',
            'status' => 'in:0,1',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
        ];
    }
}
