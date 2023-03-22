<?php

namespace Modules\Ad\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Modules\Estate\Entities\EstateAttribute;
use Illuminate\Foundation\Http\FormRequest;

class AdRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            ...config('estate.validation_rules'),
            'estate.neighborhood'       => [
                'required', 'numeric',
                Rule::exists('neighborhoods', 'id')->where(function ($query) {
                    return $query
                        ->where('city_id', request()->get('estate')['city']);
                })
            ],
            'details'                   => [
                Rule::requiredIf(function () {
                    $status = EstateAttribute::where('category_id', request()->get('estate')['category'])->count() != 0;
                    return $status;
                }), 'array',
            ],
            ...config('estate.media_validation_rule'),
            'price'             => 'required_if:type,rent|numeric|min:1',
            'price_of_meters'   => 'required_if:type,sell|numeric|min:1',
            'type'              => 'required|string|in:rent,sell',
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

    // public function prepareForValidation()
    // {
    //     if ($this->type === 'sell') {
    //         $this->merge([
    //             'price_of_meters' => intval($this->price / $this->estate['area'])
    //         ]);
    //         // $this->price_of_meters = intval($this->price / $this->estate['area']);
    //     }
    // }
}