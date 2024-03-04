<?php

namespace Modules\AdLicense\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdLicensePropertyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'ownership' => ['required', 'array'],
            'ownership.type' => ['required', 'string', 'in:individual,company,multi_owners'],
            'ownership.phone' => ['required', 'string', 'regex:/^(05|5)([0-9]{8})$/'],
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
}
