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
        $rules = [
            ...config('estate.validation_rules'),
            'estate.neighborhood'       => [
                'required',
                'numeric',
                Rule::exists('neighborhoods', 'id')->where(function ($query) {
                    return $query
                        ->where('city_id', request()->get('estate')['city']);
                })
            ],
            'details'                   => [
                Rule::requiredIf(function () {
                    if (request()->get('estate') == null) return true;
                    $status = EstateAttribute::where('category_id', request()->get('estate')['category'])->count() != 0;
                    return $status;
                }),
                'array',
            ],
            ...config('estate.media_validation_rule'),
            'price'             => 'required|numeric|min:1',
            'type'              => 'required|string|in:rent,sell',
            'rent_type' => [Rule::requiredIf(fn() => $this->get('type' == 'rent')), 'nullable', 'in:daily,monthly,yearly'],
            'payment_type' => [Rule::requiredIf(fn() => $this->get('type' == 'sell')), 'nullable', 'in:cash,installment'],
            'furniture_type' => ['required', 'string', 'in:none,half_finish,full_finish,full_furniture,half_furniture'],
            'usage' => ['required', 'string', 'in:residential,commercial'],
            'owner_relation' => ['required', 'string', 'in:owner,broker'],
            // 'instrument_number' => 'required|numeric',
        ];
        return $rules;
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

    public function prepareForValidation() {}
}
