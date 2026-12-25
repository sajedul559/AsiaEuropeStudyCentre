<?php

namespace App\Http\Resources\Page;

use App\Http\Resources\Testimonial\TestimonialResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use App\Services\Admin\ReviewService;

class PageModuleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $module = [
            'id' => $this->id,
            'contents' => $this->contents
        ];
        // Check all other contents' status
        $module['status'] = isset($this->contents['status']) && $this->contents['status'] === 'active'
                ? 'active'
                : 'inactive';

        if($this->name == 'testimonial' && isset($this->contents['status']) && $this->contents['status'] == 'active'){
            $testimonials = $this->getTestimonialData();
            $module['testimonials'] = TestimonialResource::collection($testimonials);
        }

        return $module;
    }

    private function getTestimonialData()
    {
        $testimonialService = new ReviewService();
        $data = $testimonialService->getMainPageReviews(10);
        return $data;
    }
}
