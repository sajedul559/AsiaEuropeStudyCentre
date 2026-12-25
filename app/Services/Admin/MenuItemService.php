<?php


namespace App\Services\Admin;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\App;
use App\Traits\PageBuilderTrait;
use App\Services\BaseService;
use App\Models\Template;
use App\Models\MenuItem;

class MenuItemService extends BaseService
{
    use PageBuilderTrait;

    protected $file_upload_service;


    public function __construct(MenuItem $model)
    {
        parent::__construct($model);
    }

    public function storeOrUpdate($request, $id = null)
    {
        $data = $request->only(['name', 'menu_type', 'text', 'is_mega_menu', 'link_url', 'page_id', 'status', 'is_external', 'is_target_blank']);
        $menu_item = $id ? $this->model::find($id) : new MenuItem();
        $data['link_url'] = $data['link_url'] ?? null;
        $data['page_id'] = $data['page_id'] ?? null;
        $data['is_external'] = (isset($data['is_external']) && $data['is_external'] == 'on' ? true : false);
        $data['is_mega_menu'] = (isset($data['is_mega_menu']) && $data['is_mega_menu'] == 'on' ? true : false);
        $data['is_target_blank'] = (isset($data['is_target_blank']) && $data['is_target_blank'] == 'on' ? true : false);

        // request has image
        if ($request->hasFile('image')) {
            // $image = $request->file('image');
            $data['image'] = $this->fileUploadService->uploadFile($request, 'image', MenuItem::FILE_STORE_PATH, $menu_item?->image);
        } else {
            $data['image'] = $id ? $menu_item->image : null;
        }
        $selected_language = $request['selected_language'] ?? config('app.fallback_locale');
        App::setLocale($selected_language);
        try {
            DB::beginTransaction();
            $data['slug'] = Str::slug($data['name']);


            if ($id == null) {
                $menu_item->create($data);
            } else {
                $menu_item->update($data);
            }
            DB::commit();
            Cache::forget('main_menu');
            return true;
        } catch (\Exception $ex) {
            DB::rollBack();
            return false;
        }
    }
    public function activeTemplates()
    {
        return Template::where('status', ACTIVE)->get();
    }
    /**
     * Fetch the page details with related content and template.
     */
    public function getPageWithRelations($id)
    {
        return $this->get($id, ['page_contents', 'template']);
    }

    /**
     * Retrieve active templates based on the page template slug.
     */
    public function getActiveTemplates($slug)
    {
        return Template::where('status', ACTIVE)
            ->where('slug', $slug)
            ->get();
    }
}
