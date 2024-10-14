<?php

namespace Modules\Ad\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Estate\Entities\EstateAttribute;

class AdUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            // ...config('estate.media_validation_rule'),
            'media'                     => 'sometimes|array|max:15',
            'media.*'                   => 'required|string|uuid|exists:media,uuid',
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
                    $status = EstateAttribute::where('category_id', request()->get('estate')['category'])->count() != 0;
                    return $status;
                }),
                'array',
            ],
            'rent_type' => [Rule::requiredIf(fn() => $this->get('type' == 'rent')), 'nullable', 'in:daily,monthly,yearly'],
            'payment_type' => [Rule::requiredIf(fn() => $this->get('type' == 'sell')), 'nullable', 'in:cash,installment'],
            'furniture_type' => ['required', 'string', 'in:none,half_finish,full_finish,full_furniture,half_furniture'],
            'usage' => ['required', 'string', 'in:residential,commercial'],
            'owner_relation' => ['required', 'string', 'in:owner,broker'],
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
