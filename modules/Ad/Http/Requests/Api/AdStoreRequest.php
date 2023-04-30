<?php

namespace Modules\Ad\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AdStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|min:3|max:120',
            'phone' =>
            [
                'required',
                'string',
                'regex:' . config('regex_validation.phone'),
            ],
            'city_id'       => 'required|integer|exists:cities,id',
            'category_id'   => 'required|integer|exists:categories,id',
            'notes'         => 'nullable|string|max:500',
            'units_number'  => 'required|string|min:1|max:3'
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
