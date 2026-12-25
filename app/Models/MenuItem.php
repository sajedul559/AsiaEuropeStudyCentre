<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $guarded = ['id'];

    const FILE_STORE_PATH = 'menu_items';
    const TYPE_PAGE = 'page';
    const TYPE_LINK = 'link';
    const TYPE_CATEGORY = 'category';
    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id', 'id');
    }
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Get all menu relationships
     */
    public function menuRelationships()
    {
        return $this->hasMany(MenuMenuItem::class, 'menu_item_id');
    }

     /**
     * Get formatted URL for this menu item
     */
    public function getMenuUrl()
    {
        if ($this->menu_type === self::TYPE_LINK) {
            return $this->link_url;
        } else if ($this->menu_type === self::TYPE_PAGE && $this->page) {
            return $this->page->slug;
        } else {
            return '#';
        }
    }
}
