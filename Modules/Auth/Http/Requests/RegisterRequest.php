<?php

namespace Modules\Auth\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 
            [
                'required',
                'string'
            ],
            'email' =>
             [
                'required',
                'email',
                'unique:users,email'
            ],
            'phone' => 
            [
                'unique:users,phone',
                'required',
                'regex:' . config('regex_validation.phone')
            ],
            'password' =>
             [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                // ->symbols()
                // ->uncompromised()
            ],
            'type' => [
                'required',
                'exists:roles,name',
                'not_in:admin'
                ]
        ];
    }

    /**
     * Merge hashed password & return request data.
     * @return array
     */
    public function credentials()
    {
        return $this->merge(['password' => Hash::make($this->password)])->all();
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
