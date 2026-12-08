<?php

namespace App\Http\Requests\Admin\Machine;

use Illuminate\Foundation\Http\FormRequest;

class CsvFileImportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        abort_if(!auth()->user()->can('machine-detail-create'), 403);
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
            'csv_file' => 'required|mimes:csv,txt|max:2048',
        ];
    }

    /**
     * function for validating the csv file headers and whether file is empty or not
     *
     * @param mixed $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->hasFile('csv_file')) {
                $file = $this->file('csv_file');
                $csvData = array_map('str_getcsv', file($file->getRealPath()));
                if (empty($csvData)) {
                    $validator->errors()->add('csv_file', trans('validation.invalid_csv_headers'));
                    return;
                }
                $headers = array_map('trim', $csvData[0]);
                $expectedHeaders = ['serial-number', 'name-en', 'name-fr', 'name-ar', 'name-it', 'name-de', 'name-es', 'country-en', 'country-it', 'country-fr', 'country-ar', 'country-de', 'country-es', 'city-en', 'city-ar', 'city-es', 'city-de', 'city-it', 'city-fr', 'address-en', 'address-ar', 'address-de', 'address-fr', 'address-es', 'address-it', 'e-mail', 'contact-person', 'telephone', 'mft-m', 'mft-s', 'sn-mft'];

                if (array_map('strtolower', $headers) !== array_map('strtolower', $expectedHeaders)) {
                    $validator->errors()->add(
                        'csv_file',
                        trans('validation.invalid_csv_headers', ['expected' => implode(', ', $expectedHeaders)])
                    );
                }
            }
        });
    }
}