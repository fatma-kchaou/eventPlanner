<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'date',
            'end_date' => 'date|after_or_equal:start_date',
            'place' => 'string|max:255',
            'price' => 'nullable|numeric|min:0',
            'category_id' => 'exists:categories,id',
            'capacity' => 'integer|min:1',
            'image' => 'nullable|image|max:2048',
            'is_free' => 'boolean',
            'status' => 'in:active,archived',
        ];
    }
}
