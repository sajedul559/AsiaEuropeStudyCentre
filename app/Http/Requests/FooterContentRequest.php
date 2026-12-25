<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class FooterContentRequest extends FormRequest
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
        return [
            'footer_label_id' => ['nullable', 'numeric', Rule::exists('footer_labels', 'id')],
            'name' => ['required', 'string', 'min:1', 'max:150'],
            'menu_type' => ['required', Rule::in([TYPE_PAGE, TYPE_LINK])],
            'page_id' => ['nullable', 'numeric', Rule::exists('pages', 'id')],
            'link_url' => ['nullable'],
            'is_external' => ['nullable'],
            'is_target_blank' => ['nullable'],
            'content_position' => ['nullable'],
            'status' => ['required', Rule::in([STATUS_ACTIVE, STATUS_INACTIVE])],
            'selected_language' => ['nullable'],
        ];
    }
}
