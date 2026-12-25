<?php

namespace App\Http\Resources\Page;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id'               => $this->id,
            'slug'             => $this->slug,
            'title'            => $this->title,
            'template'          => $this?->page_template?->name ?? '',
            'template_slug'          => $this?->page_template?->slug ?? '',
            'status'           => $this->status,
            'meta_title'       => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];
        $modules = [];
        if($this->page_modules && count($this->page_modules)){
            foreach($this->page_modules as $module){
                if($module->name){
                    $item_module = new PageModuleResource($module);
                    $modules[$module->name] = $item_module;
                }
            }
        }
        $data['sections'] = $modules;
        return $data;
    }
}
