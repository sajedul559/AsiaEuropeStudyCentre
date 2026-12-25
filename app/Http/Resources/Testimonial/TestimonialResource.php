<?php

namespace App\Http\Resources\Testimonial;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id'             => $this->id,
            'name'           => $this->name ?? '',
            'title'          => $this->title ?? '',
            'designation'    => $this->designation ?? '',
            'review_text'    => $this->review_text ?? '',
            'star_rating'    => $this->star_rating ?? 0,
            'reviewer_image' => getStorageImage($this->reviewer_image) ?? '',
        ];

        return $data;
    }
}
