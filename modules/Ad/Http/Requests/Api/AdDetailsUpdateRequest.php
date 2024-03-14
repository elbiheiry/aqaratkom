<?php

namespace Modules\Ad\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AdDetailsUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'media'                     => 'sometimes|array|max:15',
            'media.*'                   => 'required|string|uuid|exists:media,uuid',
            'price'                     => 'required|numeric|min:1',
            'title'                     => 'required|string|min:3|max:50',
            'description'               => 'required|string|min:3|max:1000',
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
