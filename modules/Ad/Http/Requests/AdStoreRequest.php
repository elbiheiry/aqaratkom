<?php

namespace Modules\Ad\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            ...config('estate.validation_rules'),
            'media' => 'required|array|min:2|max:10',
            'media.*' => 'required|file|mimes:jpg,png,jpeg,mp4|max:30720',
            'price' => 'required|numeric|min:1',
            'type'  => 'required|string|in:sell,rent',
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