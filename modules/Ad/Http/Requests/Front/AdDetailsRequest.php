<?php

namespace Modules\Ad\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;

class AdDetailsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'license_number' => 'required|numeric|min:0',
            'nationality_type' => 'required|in:marketer,company',
            'nationality_number' => 'required|numeric|min:0',
            'media' => 'required|array|min:2|max:10',
            'media.*' => 'required|file|mimes:jpg,png,jpeg,mp4|max:102400',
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
