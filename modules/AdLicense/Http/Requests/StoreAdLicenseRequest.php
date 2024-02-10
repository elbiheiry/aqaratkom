<?php

namespace Modules\AdLicense\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdLicenseRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'coupon' => 'nullable|string|min:3|max:255',
            'payment_method' => 'required|numeric|min:1',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
