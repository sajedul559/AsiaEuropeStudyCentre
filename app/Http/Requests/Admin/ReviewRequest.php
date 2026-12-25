<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name'              => 'required|string',
            'reviewer_image'    => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
            'star_rating'       => 'required|numeric|between:1,5',
            'review_date'       => 'nullable|date',
            'review_text'       => 'required|string',
            'is_approved'       => 'nullable',
        ];

        return $rules;
    }
}
