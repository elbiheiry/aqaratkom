<?php

namespace Modules\Ad\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdDetailRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'media'                     => 'nullable|array|min:1|max:15',
            'media.*'                   => 'required|string|uuid|exists:media,uuid',
            'title'              => 'required|string|min:3|max:50',
            'description'        => 'required|string|min:3|max:3000',
            // 'price'              => 'required|numeric|min:1',
            'user_price'         => 'required|numeric|min:1'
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
