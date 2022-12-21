<?php

namespace Modules\Ad\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AdUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            // ...config('estate.media_validation_rule'),
            'media'                     => 'sometimes|array|min:1|max:10',
            'media.*'                   => 'required|string|uuid|exists:media,uuid',
            ...config('estate.validation_rules'),
            'price' => 'required|numeric|min:1',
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