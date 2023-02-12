<?php

namespace Modules\SEO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'og:title' => 'requred|string|max:255',
            'title' => 'requred|string|max:255',
            'og:type' => 'requred|string|max:255',
            'og:url' => 'requred|string|max:255',
            'og:description' => 'requred|string|max:255',
            'og:image:alt' => 'requred|string|max:255',
            // 'og:image' => 'requred|image',
            'og:site_name' => 'requred|string|max:255',
            'og:locale' => 'requred|string|max:255',
            'article:author' => 'requred|string|max:255',
            'twitter:card' => 'requred|string|max:255',
            'twitter:site' => 'requred|string|max:255',
            'twitter:creator' => 'requred|string|max:255',
            'twitter:url' => 'requred|string|max:255',
            'twitter:title' => 'requred|string|max:255',
            'twitter:description' => 'requred|string|max:255',
            // 'twitter:image' => 'requred|image',
            'twitter:image:alt' => 'requred|string|max:255',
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