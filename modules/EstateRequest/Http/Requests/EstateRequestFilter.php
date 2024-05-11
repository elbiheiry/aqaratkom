<?php

namespace Modules\EstateRequest\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstateRequestFilter extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'status' => 'nullable|string|in:pending,approved',
            'type' => 'nullable|string|in:rent,sell',
            'request_type' => 'nullable|boolean',
            'payment_status' => 'nullable|string|in:pending,approved',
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