<?php

namespace Modules\Auth\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyBranchRequest extends FormRequest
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
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:' . config('regex_validation.phone'), 'unique:users,phone'],
            'password' => 'required|string|min:8|max:120|confirmed',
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

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        str_contains($this->phone, '+9665') ?: $this->phone = '+9665' . $this->phone;
        $this->merge(['phone' => $this->phone]);
    }
}
