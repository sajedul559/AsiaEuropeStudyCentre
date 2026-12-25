<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FooterMenuItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id'              => $this->id,
            'name'            => $this?->name ?? null,
            'link_url'        => $this?->link_url ?? null,
            'is_external'     => $this?->is_external ?? false,
            'is_target_blank' => $this?->is_target_blank ?? false,
            'content_position' => $this?->content_position ?? null,
            'menu_type'       => $this?->menu_type ?? null
        ];
        // if page when loaded
        if ($this?->page) {
            $data['page']['slug'] = $this?->page?->slug ?? null;
        }
        return $data;
    }
}
