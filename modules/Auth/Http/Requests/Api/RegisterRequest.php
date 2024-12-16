<?php

namespace Modules\Auth\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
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
                'string',
                'min:3',
                'max:120',
            ],
            'phone' =>
            [
                'required',
                'string',
                'unique:users,phone',
                'regex:' . config('regex_validation.phone'),
            ],
            'password' =>
            [
                'required',
                'string',
                'confirmed',
                'min:8',
                'max:120',
                // Password::min(8)
                //     ->letters()
                //     ->mixedCase()
                //     ->numbers()
                // ->symbols()
                // ->uncompromised()
            ],


            'otp' => [
                'required',
                'numeric',
                'digits:6'
            ],
            'mobile_token' => [
                'nullable',
                'string',
                'min:8',
                'max:200',
            ],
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
     * Prepare the data for validation.
     *
     * @return void
     */
    // protected function prepareForValidation()
    // {
    //     str_contains($this->phone, '+20') ?: $this->phone = '+20' . $this->phone;
    //     $this->merge(['phone' => $this->phone]);
    // }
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