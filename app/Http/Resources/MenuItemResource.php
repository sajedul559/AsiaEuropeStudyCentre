<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $local = app()->getLocale() ?? 'en';
        $data = [
            'id'              => $this->id,
            'name'            => $this?->item?->name ?? null,
            'text'            => $this?->item?->text ?? null,
            'menu_type'       => $this?->item?->menu_type ?? null,
            'link_url'        => $this?->item?->link_url ?? null,
            'is_external'     => $this?->item?->is_external ?? false,
            'is_mega_menu'    => $this?->item?->is_mega_menu == true ? true : false,
            'is_target_blank' => $this?->item?->is_target_blank ?? false
        ];
        if(!empty($this?->item?->image)){
            $data['image'] = getStorageImage($this?->item?->image);
        }else{
            $data['image'] = null;
        }
        // if page when loaded
        if ($this?->item?->page) {
            $data['page']['slug'] = $this?->item?->page?->slug ?? null;
        }
        // if ($this?->childs) {
        //     // $data['menu_items'] = MenuItemResource::collection($this?->childs);
        // }
        return $data;
    }
}
