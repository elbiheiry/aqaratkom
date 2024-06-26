<?php

namespace Modules\Banner\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBannerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'image' => 'required|file|mimes:jpg,png,jpeg,mp4|max:30720',
            'type' => 'required|string',
            'ad_id' => [Rule::requiredIf($this->get('type') == 'ad')],
            'marketer_id' => [Rule::requiredIf($this->get('type') == 'marketer')],
            'company_id' => [Rule::requiredIf($this->get('type') == 'company')],
            'link' => [Rule::requiredIf($this->get('type') == 'external_link'),'nullable','url'],
        ];
    }
    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'mimes' => 'الملف المرفوع ليس مدعوما'
        ];
    }
}
