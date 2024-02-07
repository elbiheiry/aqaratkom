<?php

namespace Modules\Auth\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpgradeToMarketerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'whatsapp' => ['required', 'string', 'min:8', 'max:20', 'regex:' . config('regex_validation.phone')],
            'advertisement_number' => ['required', 'numeric',  'regex:/^(11)\d{8,20}$/'],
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