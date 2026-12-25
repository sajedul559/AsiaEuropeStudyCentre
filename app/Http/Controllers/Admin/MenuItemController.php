<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use App\Models\Template;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\MenuItemDataTable;
use App\Services\Admin\MenuItemService;
use Illuminate\Routing\Controllers\Middleware;
use App\Http\Requests\Admin\MenuItemRequest;
use Spatie\Permission\Middleware\PermissionMiddleware;

class MenuItemController extends Controller
{
    protected $menuItemService;

    public function __construct(MenuItemService $menuItemService)

    {
        $this->menuItemService = $menuItemService;
    }
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('List Menu Item'), only: ['index']),
            new Middleware(PermissionMiddleware::using('Add Menu Item'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('Edit Menu Item'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('Delete Menu Item'), only: ['destroy']),
        ];
    }

    public function index(MenuItemDataTable $dataTable)
    {

        setPageMeta('List Menu Item');
        return $dataTable->render('admin.menu-items.index');
    }

    public function create()
    {
        setPageMeta('Create Menu Item');
        $pages = Page::latest()->select(['id', 'title'])->published()->get();

        return view('admin.menu-items.create', compact('pages'));
    }



    public function store(MenuItemRequest $request)
    {
        $data = $request->validated();
        $this->menuItemService->storeOrUpdate($request);
        $notify[] = ['success', 'Page Create successful'];
        return redirect()->route('admin.menu-items.index')->withNotify($notify);
    }
    public function edit($id)
    {
        setPageMeta(" Edit Menu Item");
        $pages = Page::latest()->select(['id', 'title'])->published()->get();
        $menu_item = $this->menuItemService->get($id);
        return view(
            'admin.menu-items.edit',
            compact('pages', 'menu_item')
        );
    }


    public function update(MenuItemRequest $request, $id)
    {
        $data = $request->validated();
        try {
            $this->menuItemService->storeOrUpdate($request, $id);
            sendFlash('Successful updated.');
            return redirect()->route('admin.menu-items.index');
        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    public function destroy($id)
    {
        try {
            $menu_item = $this->menuItemService->get($id);
            deleteFileFromStorage($menu_item?->image);
            $this->menuItemService->delete($id);
            sendFlash('Successful deleted.');
            return back();
        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    public function getTemplate($id)
    {
        $template_name = Template::find($id)->slug;
        return view('admin.templates.' . $template_name);
    }
}
