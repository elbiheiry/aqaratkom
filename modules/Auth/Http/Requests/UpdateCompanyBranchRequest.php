<?php

namespace Modules\Auth\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyBranchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:' . config('regex_validation.phone'), 'unique:users,phone,' . $this->branch->id],
            'password' => 'nullable|string|min:8|max:120',
            'password_confirmation' => [
                Rule::requiredIf(!is_null($this->get('password'))),
                'string', 'min:8', 'max:120'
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
