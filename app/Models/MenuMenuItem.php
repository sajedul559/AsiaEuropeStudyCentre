<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuMenuItem extends Model
{
    protected $guarded = ['id'];
    const ACTIVE = 'active';
    const INACTIVE = 'inactive';
    public function item()
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }

    /**
     * Get the parent menu item relationship
     */
    public function parent()
    {
        return $this->belongsTo(MenuMenuItem::class, 'parent_id');
    }
    // public function childs()
    // {
    //     // return $this->hasMany(MenuMenuItem::class, 'parent_id', 'menu_item_id')->with(['childs']);
    //     return $this->hasMany(MenuMenuItem::class, 'parent_id', 'menu_item_id')
    //             ->with(['childs']);
    // }
    /**
     * Get child menu item relationships
     */
    public function childs()
    {
        return $this->hasMany(MenuMenuItem::class, 'parent_id', 'id')
                   ->with(['childs', 'item']);
    }

    /**
     * Get all descendant menu items with their items preloaded
     */
    public function allChildren()
    {
        return $this->childs()->with('item')->with('allChildren');
    }

    /**
     * Get the menu this relationship belongs to
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

}
