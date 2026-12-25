<?php


namespace App\Services\Admin;

use Illuminate\Support\Str;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Traits\PageBuilderTrait;
use App\Services\BaseService;
use App\Models\MenuMenuItem;
use App\Models\MenuItem;
use App\Models\Menu;

class MenuService extends BaseService
{
    use PageBuilderTrait;


    public function __construct(Menu $model)
    {
        parent::__construct($model);
    }

    public function storeOrUpdate($request, $id = null)
    {
        $data = $request->only(['name', 'menu_type', 'link_url', 'page_id', 'status']);


        $data['link_url'] = $data['link_url'] ?? null;
        $data['page_id'] = $data['page_id'] ?? null;
        try {
            DB::beginTransaction();

            $data['slug'] = Str::slug($data['name']);
            $menu_item = $id ? $this->model::find($id) : new MenuItem();

            if ($id == null) {
                $menu_item->create($data);
            } else {
                $menu_item->update($data);
            }
            DB::commit();
            return true;
        } catch (\Exception $ex) {
            DB::rollBack();
            return false;
        }
    }
    public function updateMenuItem(Request $request, $menu_id)
    {
        DB::beginTransaction();

        try {
            // Get and validate menu items data
            $menuItemsJson = $request->get('menu_items');

            if (empty($menuItemsJson)) {
                DB::commit();
                return true; // No items to save (empty menu)
            }

            $menuItems = json_decode($menuItemsJson);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Invalid JSON in menu items: ' . json_last_error_msg());
                throw new \Exception('Invalid menu structure data');
            }

            // Delete all existing menu item relationships for this menu
            MenuMenuItem::where('menu_id', $menu_id)->delete();

            // Save the new menu structure
            $this->extractAndSaveMenuItem($menu_id, $menuItems);

            // Clear menu cache
            Cache::forget('main_menu');
            Cache::forget('menu_' . $menu_id);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Menu update failed: ' . $e->getMessage());
            throw $e;
        }
    }

    protected function extractAndSaveMenuItem($menu_id, $items, $parent_id = null)
    {
        if (!is_array($items) && !is_object($items)) {
            return;
        }

        foreach ($items as $item) {
            // Skip items with null or missing IDs
            if (!isset($item->id) || $item->id === null || $item->id === 'null') {
                continue;
            }

            // Create the menu item relationship
            $menuMenuItem = new MenuMenuItem();
            $menuMenuItem->menu_id = $menu_id;
            $menuMenuItem->menu_item_id = $item->id;
            $menuMenuItem->parent_id = $parent_id;
            $menuMenuItem->save();

            // Process children if they exist
            if (isset($item->children) && !empty($item->children)) {
                $this->extractAndSaveMenuItem($menu_id, $item->children, $menuMenuItem->id);
            }
        }
    }

    // public function updateMenuItem(Request $request, $menu_id)
    // {
    //     // try {
    //         MenuMenuItem::where('menu_id', $request->menu_id)->delete();
    //         // Insert new item
    //         $menu_items = json_decode($request->menu_items);
    //         $this->extractAndSaveMenuItem($request->menu_id, $menu_items);
    //         Cache::forget('main_menu');
    //         return true;
    //     // } catch (\Throwable $th) {
    //     //     return false;
    //     // }
    // }

    // protected function extractAndSaveMenuItem($menu_id, $items, $parent_id = null)
    // {
    //     foreach ($items as $item) {
    //         if (isset($item->children) && $item->children) {
    //             $menu_menu_item = new MenuMenuItem();
    //             $menu_menu_item->menu_id = $menu_id;
    //             $menu_menu_item->menu_item_id = $item->id;
    //             $menu_menu_item->parent_id = $parent_id;
    //             $menu_menu_item->save();
    //             $this->extractAndSaveMenuItem($menu_id, $item->children, $item->id);
    //         } else {
    //             if ($item->id) {
    //                 $menu_menu_item = new MenuMenuItem();
    //                 $menu_menu_item->menu_id = $menu_id;
    //                 $menu_menu_item->menu_item_id = $item->id;
    //                 $menu_menu_item->parent_id = $parent_id;
    //                 $menu_menu_item->save();
    //             }
    //         }
    //     }
    // }

        // protected function extractAndSaveMenuItem($menu_id, $items, $parent_id = null)
        // {
        //     // dd($items);
        //     foreach ($items as $item) {
        //         // Skip items with null IDs
        //         if (!isset($item->id) || $item->id === null) {
        //             continue;
        //         }

        //         // Create the menu item first
        //         $menu_menu_item = new MenuMenuItem();
        //         $menu_menu_item->menu_id = $menu_id;
        //         $menu_menu_item->menu_item_id = $item->id;
        //         $menu_menu_item->parent_id = $parent_id;
        //         $menu_menu_item->save();

        //         // Now for children, pass the new MenuMenuItem id as parent
        //         if (isset($item->children) && $item->children) {
        //             $this->extractAndSaveMenuItem($menu_id, $item->children, $menu_menu_item->id);
        //         }
        //     }
        // }


    // public function menuItems($menu_id)
    // {
    //     $menuItems = MenuMenuItem::with([
    //         // 'item.page:id,title',
    //         // 'childs.item.page:id,title' // Same here for nested eager loading
    //         'item.page' => function($q) {
    //             $q->select('id', 'title');
    //         },
    //         'childs.item.page' => function($q) {
    //             $q->select('id', 'title');
    //         },

    //     ])
    //         ->where('menu_id', $menu_id)
    //         ->whereNull('parent_id')
    //         ->get();

    //     return $menuItems;
    // }

    public function menuItems($menu_id)
    {
        return MenuMenuItem::with([
            'item.page' => function($q) {
                $q->select('id', 'title');
            },
            'childs.item.page' => function($q) {
                $q->select('id', 'title');
            },
            'childs.childs.item.page' => function($q) {
                $q->select('id', 'title');
            }
        ])
        ->where('menu_id', $menu_id)
        ->whereNull('parent_id')
        ->get();
    }

    public function getByMenuId($slug)
    {
        $menu = $this->model::where('slug', $slug)->first();
        if ($menu) {
            return $menu->id;
        }
        return null;
    }
    public function getByMenuSlug($slug)
    {
        $menu = $this->model::where('slug', $slug)->first();
        if ($menu) {
            return $menu;
        }
        return null;
    }
}
