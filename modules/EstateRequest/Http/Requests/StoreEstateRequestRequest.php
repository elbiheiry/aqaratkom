<?php

namespace Modules\EstateRequest\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEstateRequestRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'nationality_id' => 'required|numeric|min:0',
            'birth_date' => 'required|date',
            'type' => 'required|string|in:rent,sell',
            'description' => 'required|string|max:10000',
            'category_id' => 'required|numeric|min:1|exists:categories,id',
            'city_id' => 'required|numeric|min:1|exists:cities,id',
            'price' => 'required|numeric|min:1|max:4',
            'area' => 'required|numeric|min:1',
            'is_paid_request' => 'required|boolean',
            'coupon' => 'nullable|string',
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