<?php

namespace Modules\Auth\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpgradeToCompanyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'advertisement_number' => [
                'required',
                'regex:/^(12)\d{8,20}$/',
                'numeric',
            ],
            'whatsapp' => [
                'required',
                'string',
                'min:8',
                'max:20',
                'regex:' . config('regex_validation.phone'),
            ],
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
                'min:3',
                'max:1000',
            ],
            'logo' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:10240',
            ],
            'lat' => [
                'required',
                'numeric',
                'min:-180',
                'max:180',
            ],
            'lng' => [
                'required',
                'numeric',
                'min:-180',
                'max:180',
            ],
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