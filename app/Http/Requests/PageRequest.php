<?php

namespace App\Http\Requests;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        $rules = [
            'title'            => 'required|string',
            'slug'             => ['required', 'string', Rule::unique('pages')->ignore($this->page)],
            'meta_title'       => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'template_id'      => 'required',
            'contents'         => 'nullable|array',
            'sections.how_gather_helps.video' => 'nullable|file|mimes:mp4,avi,mkv,webm,flv,wmv,mov,3gp|max:20480',
         // added more formats
        ];
        // in sections.media.status == active
        if ($this->has('sections')) {
            foreach ($this->sections as $section => $data) {
                if (isset($data['status']) && $data['status'] == Page::SECTION_ACTIVE) {
                    // if ($section == 'media' && empty($this->page)) {
                    //     // then validate media.*.sliders.*.items.img required
                    //     $rules['sections.' . $section . '.sliders.*.items.img'] = 'required|file|mimes:jpg,jpeg,png,gif,webp|max:15360';
                    // }
                }
            }
        }
        return $rules;
    }
    public function messages()
    {
        return [
            'sections.how_gather_helps.video.mimes' => 'The video must be a file of type: mp4, avi, mkv, webm, flv, wmv, mov, or 3gp.',
            'sections.how_gather_helps.video.max'   => 'The video size cannot exceed 15MB.',
        ];
    }
}
