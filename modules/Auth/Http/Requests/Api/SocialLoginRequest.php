<?php

namespace Modules\Auth\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SocialLoginRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'provider' => 'required|string|in:facebook,google',
            'token' => 'required|string',
            'email' => [Rule::requiredIf(fn() => is_null($this->get('phone'))), 'email', 'max:255'],
            'name' => 'required|string|max:255',
            'phone' => [Rule::requiredIf(fn() => is_null($this->get('email'))), 'string', 'max:255'],
            'mobile_token' => 'required|string|max:255',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
