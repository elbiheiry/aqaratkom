<?php

namespace Modules\Ad\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdUserFilterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type'          => 'sometimes|string|in:rent,sell',
            'prices'        => 'sometimes|array|size:2',
            'prices.0'      => 'numeric|lt:prices.1',
            'prices.1'      => 'numeric|gt:prices.0',
            'age'           => 'sometimes|array|size:2',
            'age.0'         => 'numeric|lt:age.1',
            'age.1'         => 'numeric|gt:age.0',
            'bedroom'        => 'sometimes|array|min:1',
            'area'        => 'sometimes|array|size:2',
            'area.0'      => 'numeric|lt:area.1',
            'area.1'      => 'numeric|gt:area.0',
            'category'      => 'sometimes|numeric|exists:categories,id',
            'category_array'      => 'sometimes|array',
            'category_array.*'      => 'sometimes|numeric|exists:categories,id',
            'city'          => 'sometimes|numeric|exists:cities,id',
            'neighborhood'  => 'sometimes|numeric|exists:neighborhoods,id',
            "center"        => 'sometimes|array|size:2',
            'center.lat'    => [Rule::requiredIf($this->has('center')), 'numeric'],
            'center.long'    => [Rule::requiredIf($this->has('center')), 'numeric'],
            "second_point"        => 'sometimes|array|size:2',
            'second_point.lat'    => [Rule::requiredIf($this->has('second_point')), 'numeric'],
            'second_point.long'    => [Rule::requiredIf($this->has('second_point')), 'numeric'],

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