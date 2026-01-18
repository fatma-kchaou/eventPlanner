<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateEventRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'place' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'capacity' => 'required|integer|min:1',
            'image' => 'nullable|image|max:2048',
            'is_free' => 'required|boolean',
            'status' => 'required|in:active,archived',
        ];
    }

}
