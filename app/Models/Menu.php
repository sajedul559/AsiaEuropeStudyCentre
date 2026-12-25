<?php

namespace App\Models;

use App\Traits\ModelBootHandler;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use ModelBootHandler;
    protected $guarded = ['id'];

    /**
     * Get all menu item relationships
     */
    public function menuItems()
    {
        return $this->hasMany(MenuMenuItem::class, 'menu_id')
                   ->whereNull('parent_id')
                   ->with(['childs', 'item']);
    }
}
