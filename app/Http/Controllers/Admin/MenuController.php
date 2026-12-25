<?php

namespace App\Http\Controllers\Admin;

use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Http\Request;
use App\Services\Admin\MenuService;
use App\Models\MenuItem;
use App\Http\Controllers\Controller;

class MenuController extends Controller
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('List Menu'), only: ['index']),
            new Middleware(PermissionMiddleware::using('Add Menu Items'), only: ['addMenuItems', 'addMenuItemsStore']),
        ];
    }
    public function addMenuItems($slug)
    {
        // setPageMeta("Add Menu Items");
        // // Get menu with proper error handling
        // $menu = $this->menuService->getByMenuSlug($slug);
        // // Check if menu exists
        // if (!$menu) {
        //     return redirect()->back()->withErrors(['error' => 'Menu not found']);
        // }

        // $menu_items = MenuItem::where('status', ACTIVE)->get();
        // // Get menu items with proper error handling
        // try {
        //     $menu_menu_items = $this->menuService->menuItems($menu->id);
        // } catch (\Exception $e) {
        //     Log::error('Menu items retrieval failed: ' . $e->getMessage());
        //     $menu_menu_items = collect();
        // }
        // // dd($menu_menu_items);
        // return view('admin.menus.add-items', compact('menu', 'menu_items', 'menu_menu_items'));

        // Get menu with proper error handling
        $menu = $this->menuService->getByMenuSlug($slug);

        // Check if menu exists
        if (!$menu) {
            return redirect()->back()->withErrors(['error' => 'Menu not found']);
        }

        $menu_items = MenuItem::where('status', ACTIVE)->get();

        // Get menu items with proper error handling
        try {
            $menu_menu_items = $this->menuService->menuItems($menu->id);
        } catch (\Exception $e) {
            Log::error('Menu items retrieval failed: ' . $e->getMessage());
            $menu_menu_items = collect();
        }

        return view('admin.menus.add-items', compact('menu', 'menu_items', 'menu_menu_items'));
    }

    public function addMenuItemsStore(Request $request, $menu_id)
    {
        try {
            // Get and validate menu items data
            $menuItemsJson = $request->get('menu_items');
            $menuItems = json_decode($menuItemsJson);

            if (json_last_error() !== JSON_ERROR_NONE) {
                sendFlash('Menu structure may not change', 'info');
                return back();
            }
            // Check if menu items are empty
            if (empty($menuItems) || !is_array($menuItems) || count($menuItems) === 0) {
                sendFlash('Menu structure may not change', 'info');
                return back();
            }
            $result = $this->menuService->updateMenuItem($request, $menu_id);

            if ($result) {
                sendFlash('Menu structure updated successfully.');
            } else {
                sendFlash('Menu structure update failed', 'error');
            }

            return redirect()->back();
        } catch (\Exception $e) {
            Log::error('Menu update error: ' . $e->getMessage());
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }
}
