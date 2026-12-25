<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class MenuItemRequest extends FormRequest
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
        // dd(request()->all());
        return [
            'name' => ['required', 'string', 'min:1', 'max:150'],
            'text' => ['nullable', 'string', 'min:1', 'max:150'],
            'menu_type' => ['required', Rule::in([TYPE_PAGE, TYPE_LINK, TYPE_MAIN_MENU, TYPE_BUTTON_MENU])],
            'page_id' => ['nullable', 'numeric', Rule::exists('pages', 'id')],
            'link_url' => ['nullable'],
            'status' => ['required', Rule::in([ACTIVE, INACTIVE])],
            'selected_language' => ['nullable'],
            'is_external' => ['nullable'],
            'is_mega_menu' => ['nullable'],
            'image' => ['nullable', 'image'],
            'is_target_blank' => ['nullable']
        ];
    }
}
