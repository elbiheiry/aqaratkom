<?php

namespace Modules\Message\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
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
            'template_id' => 'required|exists:message_templates,id',
            'groups' => 'required|array|min:1',
            'groups.*' => 'required|exists:groups,id',
        ];
    }

    public function attributes()
    {
        return [
            'template_id' => 'القالب',
            'groups' => 'المجموعات'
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
