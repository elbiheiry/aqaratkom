<?php

namespace Modules\Message\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string',
            'selectusers' => 'required|array|min:1',
            'selectusers.*' => 'sometimes|required|exists:users,id'
        ];
    }

    public function messages()
    {
        return [
            'selectusers.required' => 'يجب ان تقوم باختيار مستخدمين',
            'selectusers.array' => 'يجب ان تقوم باختيار مستخدمين'
        ];
    }

    public function attributes()
    {
        return [
            'selectusers' => 'المستخدمين',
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
        $this->merge([
            'selectusers' => $this->input('selectusers') != null ? explode(',', $this->input('selectusers')) : null
        ]);
    }
}
