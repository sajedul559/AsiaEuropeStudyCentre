<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FooterMenuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id'   => $this->id,
            'name' => $this?->name ?? null,
        ];
        if($this?->footer_label_contents) {
            $data['items'] = FooterMenuItemResource::collection($this?->footer_label_contents);
        }
        return $data;
    }
}
