<?php

namespace App\Http\Controllers\API\Page;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Services\Api\ApiPageService;
use App\Http\Resources\Page\PageResource;
use App\Http\Resources\MenuResource;
use App\Http\Resources\FooterMenuResource;
use App\Http\Controllers\Controller;

class ApiPageController extends Controller
{
    use ApiResponse;

    public  $pageService;

    public function __construct(ApiPageService $pageService)
    {
        $this->pageService = $pageService;
    }
    public function getPageDetails($slug)
    {
        try{
            $page = $this->pageService->getPageDetails($slug);
            if(!$page){
                return $this->notFound('Page not found');
            }
            return $this->success(new PageResource($page));
            return $this->success($page);
        } catch (\Exception $e){
            logger($e->getMessage(), [], 500);
            return $this->error('Internal server error');
        }

    }

    // get active menus
    public function getActiveMenus()
    {
        try {
            $menus = $this->pageService->getActiveMenus();
            return $this->success(MenuResource::collection($menus));
        } catch (\Exception $e) {
            logger($e->getMessage());
            return $this->error($e->getMessage());
        }
    }

    // get active menus
    public function getActiveFooterMenus()
    {
        try {
            $menus = $this->pageService->getActiveFooterMenus();

            $menuData = FooterMenuResource::collection($menus);
            $social_links = (object)config('settings.footer_section.socials');
            $footer_content = config('settings.footer_content') ?? '';
            $logo = config('settings.site_logo');
            $small_logo = config('settings.small_site_logo');

            if(empty($social_links)){
                $social_links = (object) config('app_custom_config.socials');
            }

            $response = [
                'menus' => $menuData,
                'social_links' => $social_links,
                'site_logo' => getStorageImage($logo),
                'small_site_logo' => getStorageImage($small_logo),
                'footer_content' => $footer_content
            ];
            return $this->success($response);
        } catch (\Exception $e) {
            logger($e->getMessage());
            return $this->error($e->getMessage());
        }
    }
    public function getSettings()
    {
        try {
            $menus = $this->pageService->getActiveFooterMenus();

            $menuData = FooterMenuResource::collection($menus);
            $social_links = (object)config('settings.footer_section.socials');
            $header_content = config('settings.header_content') ?? '';
            $footer_content = config('settings.footer_content') ?? '';
            $cookie_policy = config('settings.cookie_policy') ?? '';
            $contact_mail = config('settings.contact_mail') ?? '';
            $contact_phone = config('settings.contact_phone') ?? '';
            $logo = config('settings.site_logo');
            $small_logo = config('settings.small_site_logo');
            if(empty($social_links)){
                $social_links = (object) config('app_custom_config.socials');
            }

            $response = [
                'contact_mail'   => $contact_mail,
                'contact_phone'  => $contact_phone,
                'site_logo'      => getStorageImage($logo),
                'social_links'   => $social_links,
                'header_content' => $header_content,
                'footer_content' => $footer_content,
                'cookie_policy'  => $cookie_policy,
                'footer_menus'   => $menuData,
                'small_site_logo' => getStorageImage($small_logo)
            ];
            return $this->success($response);
        } catch (\Exception $e) {
            logger($e->getMessage());
            return $this->error($e->getMessage());
        }
    }
}
