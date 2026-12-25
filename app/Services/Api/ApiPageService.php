<?php

namespace App\Services\Api;

use Illuminate\Support\Facades\Cache;
use App\Services\BaseService;
use App\Models\Page;
use App\Models\MenuMenuItem;
use App\Models\FooterLabel;

class ApiPageService extends BaseService
{
    public function __construct(Page $model)
    {
        parent::__construct($model);
    }
    public function getPageDetails($slug)
    {
        $page = Page::where('slug', $slug)->with(['page_template:id,name,slug', 'page_modules:id,page_id,order,name,contents'])->published()->first();
        if (!$page) return false;
        return $page;
    }

    // get active menus
    public function getActiveMenus()
    {
        // cache forever
        return Cache::rememberForever('main_menu', function () {
            return MenuMenuItem::with([
                'item.page:id,title,slug',
                'childs.item.page:id,title,slug'
                ])
            ->select(['id', 'menu_item_id', 'parent_id'])
            ->where('parent_id', null)
            ->get();
        });
    }

    // get active footer menus
    public function getActiveFooterMenus()
    {
        // cache forever
        return Cache::rememberForever('footer_menu', function () {
            return FooterLabel::with([
                'footer_label_contents:id,footer_label_id,name,link_url,is_external,is_target_blank,content_position,status',
                ])
            ->select(['id', 'name', 'status'])
            ->get();
        });
    }
}
