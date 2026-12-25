<?php


namespace App\Services\Admin;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use App\Traits\PageBuilderTrait;
use App\Services\BaseService;
use App\Models\Template;
use App\Models\PageModule;
use App\Models\PageContent;
use App\Models\Page;
use App\Models\MenuItem;
use App\Models\FooterLabelContent;

class FooterContentService extends BaseService
{
    use PageBuilderTrait;

    protected $file_upload_service;


    public function __construct(FooterLabelContent $model)
    {
        parent::__construct($model);

    }

    public function storeOrUpdate($request, $id = null)
    {
        $data = $request->only(['footer_label_id','name','link_url','is_external','is_target_blank','content_position','status','menu_type','page_id']);

        $data['link_url'] = $data['link_url'] ?? null;
        $data['page_id'] = $data['page_id'] ?? null;
        $data['content_position'] = $data['content_position'] ?? null;
        $data['is_external'] = (isset($data['is_external']) && $data['is_external'] == 'on' ? true : false) ;
        $data['is_target_blank'] = (isset($data['is_target_blank']) && $data['is_target_blank'] == 'on' ? true : false) ;

        // $selected_language = $request['selected_language'] ?? config('app.fallback_locale');
        // App::setLocale($selected_language);
        // dd($data);
        try {
            DB::beginTransaction();

            $footer_content = $id ? $this->model::find($id) : new FooterLabelContent();
            // dd('store update',$data);
            if($id == null){
                $footer_content->create($data);
            }else{
                $footer_content->update($data);
            }
            DB::commit();
            Cache::forget('footer_menu');
            return true;
        } catch (\Exception $ex) {
            // dd($ex->getMessage());
            DB::rollBack();
            return false;
        }
    }
    public function activeTemplates(){
        return Template::where('status', STATUS_ACTIVE)->get();
    }


    /**
     * Get the language from request or fallback to default.
     */
    public function getLang()
    {

        $lang = request()->get('lang') ?? config('app.fallback_locale');

        App::setLocale($lang);
        return $lang;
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
        return Template::where('status', STATUS_ACTIVE)
            ->where('slug', $slug)
            ->get();
    }


}
