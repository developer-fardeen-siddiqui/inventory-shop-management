<?php

namespace App\Http\Requests\Admin\Shop;

use App\Enums\StatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShopRequest extends FormRequest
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
        $shopId = $this->route('shop') ?? $this->shop;

        return [
            'shop_name'       => 'required|string|max:150',
            'shop_code'       => 'nullable|string|max:30|unique:shops,shop_code,' . $shopId,
            'business_type'   => ['required', 'string', Rule::in(array_keys(config('constants.business_types', [])))],
            'shop_phone'      => 'required|digits_between:10,15',
            'alternate_phone' => 'nullable|digits_between:10,15',
            'shop_email'      => 'nullable|email|max:150|unique:shops,email,' . $shopId,
            'gst_number'      => 'nullable|alpha_num|max:15',
            'pan_number'      => 'nullable|alpha_num|max:10',
            'country_id'      => 'nullable|integer|exists:countries,id',
            'state_id'        => 'required|integer|exists:states,id',
            'city_id'         => 'required|integer|exists:cities,id',
            'postal_code'     => 'required|digits_between:4,10',
            'shop_address'    => 'required|string|max:500',
            'shop_logo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status'          => ['nullable', Rule::in([...StatusEnum::values(), 'active', 'inactive'])],
        ];
    }
}
