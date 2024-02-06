<?php

namespace Modules\Ad\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Modules\Estate\Entities\EstateAttribute;
use Illuminate\Foundation\Http\FormRequest;

class AdLicenseStoreRequest extends FormRequest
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
            'price'             => 'required|numeric|min:1',
            'type'              => 'required|string|in:rent,sell',
            'type_id'           => 'required|numeric|exists:ad_types,id',
            // 'instrument_number' => 'required|numeric',
            // 'nationality_number' => ['required', 'numeric', 'min:1'],
            'building_number' => ['required', 'numeric'],
            'additional_number' => ['required', 'numeric'],
            'postal_number' => ['required', 'numeric'],
            'ownership' => ['required', 'array'],
            'ownership.type' => ['required', 'string', 'in:individual,company,multi_owners'],
            'ownership.phone' => ['required', 'string', 'regex:' . \config('regex_validation.phone')],
            'ownership.nationality_id' => ['required', 'numeric', 'digits:10'],
            'ownership.birthday' => ['required', 'string', 'regex:/^([1-9]|(0|1|2)[0-9]|30)(-)([1-9]|1[0-2]|0[1-9])(-)(14[0-9]{2})$/'],
            'ownership.instrument_number' => ['required', 'numeric', 'min:1'],
            'ownership.other_id' => [Rule::requiredIf(function () {
                return \in_array(request()->get('ownership')['type'], ['multi_owners', 'company']);
            }), 'numeric', 'min:1'],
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

    public function prepareForValidation()
    {
        if ($this->type === 'sell' && is_null($this->type_id)) {
            $this->merge([
                'type_id' => 1
            ]);
        }
        if ($this->type == 'rent' && is_null($this->type_id)) {
            $this->merge([
                'type_id' => 4
            ]);
        }
        str_contains($this->ownership['phone'], '+966') ?: $this->ownership['phone'] = '+966' . $this->ownership['phone'];
        $this->merge(['ownership' => $this->ownership]);
    }
}
