<?php


namespace App\Services;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
// use App\Models\PageModuleTranslation;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use App\Utils\GlobalConstant;
use App\Traits\PageBuilderTrait;
use App\Services\FileUploadService;
use App\Repository\Interfaces\PageBuilderRepositoryInterface;
use App\Models\Template;
use App\Models\PageTranslation;
use App\Models\PageModule;
use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class PageBuilderService extends BaseService
{
    use PageBuilderTrait;

    protected $file_upload_service;


    public function __construct(Page $model, FileUploadService $file_upload_service)
    {
        parent::__construct($model);
        $this->file_upload_service = $file_upload_service;
    }
    public function checkPageNameExist($name){
        $result = Page::where('title', $name)->first();
        if (!$result) return false;
        return true;
    }

    public function storeOrUpdate(Request $request, $id = null)
    {
        // try {
            DB::beginTransaction();
            $page = new Page();
            // Store page
            $page = $this->findOrNew($id);
            // if (!$page) $page = new Page();
            $template = Template::where('id', $request->template_id)->orWhere('slug', $request->template_id)->first();
            if (!$template) return false;
            $page->template         = $template->id;
            $page->title            = $request->title;
            $page->slug             = $request->slug;
            $page->meta_title       = $request->meta_title;
            $page->locale           = $request->locale ?? 'en';
            $page->meta_description = $request->meta_description;
            $page->status           = $request->status == Page::PUBLISH_PAGE ? Page::PUBLISH_PAGE : Page::DRAFT_PAGE;
            $page->save();
            // refresh $page
            $page->refresh();
            if($request->sections && is_array($request->sections) && count($request->sections) > 0)
            {
                if($template->slug == 'about-us'){
                    $this->processAboutUsPagesData($request->sections, $page->id);
                }
                elseif($template->slug == 'media-center' || $template->slug == 'download-center'){
                    // dd($request->sections);
                    $this->processPageSections($page, $request->sections);
                }
                else {
                    $this->processPageModules($page, $request->sections);
                }
            }

            DB::commit();
            return true;
        // }catch (\Exception $ex){
        //     report($ex->getMessage());
        //     report($ex);

        //     DB::rollBack();
        //     return false;
        // }
    }

    // create or upload page modules
    public function processPageModules(Page $page, $sections){
        foreach ($sections as $key => $section) {

            // $old_section = PageModule::where('page_id', $page->id)->where('name', $key)->first();
            // find any img in this section
            // if(isset($section['img'])){
            //     $this->processSectionImg($section, $old_section);
            // }
            // if key == "how_gather_helps"
            // if(isset($sections['how_gather_helps']) && isset($section['video'])){
            //     $this->processHowGatherHelps($section, $old_section);
            // }
            $section_contents = $this->processModule($key, $section);
            if(isset($section['status'])){
                $section_contents['status'] = Page::SECTION_ACTIVE;
            }else{
                $section_contents['status'] = Page::SECTION_INACTIVE;
            }
            //  Normalize section status


            $module = PageModule::updateOrCreate([
                'page_id' => $page->id,
                'name' => $key,
            ],[
                'contents' => $section_contents
            ]);
        }
        DB::commit();
        return true;
    }


    // public function processItemsOverview(&$section, $old_section = null) { // Add & here

    //     if (!isset($section['items']) || !is_array($section['items'])) {
    //         return;
    //     }

    //     $old_items = $old_section?->items ?? [];
    //     $new_items = [];
    //     if(is_array($section['items'])){
    //         foreach ($section['items'] as $index=>$item) {
    //             if(isset($item['id'])){
    //                 $new_item_ids[] = $item['id'];
    //             }else{
    //                 // generate new unique timestamp id
    //                 $item_id = 'item_id_'.time().'_'.rand(1000,9999);
    //                 $new_item_ids[] = $item_id;
    //             }
    //             if (isset($item['img']) && $item['img'] instanceof \Illuminate\Http\UploadedFile) {
    //                 $old_item = $old_items[$index] ?? null;
    //                 $old_item_path = null;
    //                 if($old_item){
    //                     $old_item_path = $old_item['img'];
    //                 }
    //                 $item_img_path = $this->fileUploadService->uploadFileData(
    //                     $item['img'],
    //                     Page::FILE_STORE_PATH,
    //                     $old_item_path
    //                 );
    //                 $item['img']     = $item_img_path;
    //                 $item['img_url'] = getStorageImage($item_img_path);
    //                 $new_items[$index]     = $item;
    //             } else {

    //                 $old_item = $old_items[$index] ?? null;
    //                 if($old_item){
    //                     $item['img'] = $old_item['img'];
    //                     $item['img_url'] = getStorageImage($old_item['img']);
    //                 }
    //                 $new_items[$index]     = $item;
    //             }
    //                 // Process **inner items** (nested array inside an item)
    //         if (isset($item['inner_items']) && is_array($item['inner_items'])) {
    //             $old_inner_items = $old_file_path[$index]['inner_items'] ?? [];

    //             foreach ($item['inner_items'] as $inner_index => $inner_item) {
    //                 if (isset($inner_item['img']) && $inner_item['img'] instanceof \Illuminate\Http\UploadedFile) {
    //                     $old_inner_path = $old_inner_items[$inner_index]['img'] ?? null;
    //                     $inner_img_path = $this->fileUploadService->uploadFileData(
    //                         $inner_item['img'],
    //                         Page::FILE_STORE_PATH,
    //                         $old_inner_path
    //                     );
    //                     $item['inner_items'][$inner_index]['img'] = $inner_img_path;
    //                     $item['inner_items'][$inner_index]['img_url'] = getStorageImage($inner_img_path);
    //                 } else {
    //                     $old_inner_path = $old_inner_items[$inner_index]['img'] ?? null;
    //                     if ($old_inner_path) {
    //                         $item['inner_items'][$inner_index]['img'] = $old_inner_path;
    //                         $item['inner_items'][$inner_index]['img_url'] = getStorageImage($old_inner_path);
    //                     }
    //                 }
    //             }
    //         }

    //         $new_items[] = $item;

    //         }
    //         $new_items[$index] = $item;
    //     }

    //     // Remove obsolete item images
    //     $remaining_items = collect($old_items)
    //         ->whereNotIn('id', $new_item_ids)
    //         ->toArray();

    //     // get items where not match in arrays
    //     $remaining_items = collect($old_items)->whereNotIn('id', $new_item_ids)->toArray();
    //     foreach ($remaining_items as $item) {
    //         if (isset($item['img'])) {
    //             deleteFileFromStorage($item['img']);
    //         }
    //     }

    //     $section['items'] = $new_items;
    // }

    public function processPageSections(Page $page, array $sections): bool
    {
        // DB::beginTransaction();
        // // dd($sections);
        // try {

            foreach ($sections as $key => $section) {
                $old_section = PageModule::where('page_id', $page->id)
                    ->where('name', $key)
                    ->first();
                // Normalize section status
                $section['status'] = $section['status'] ?? Page::SECTION_INACTIVE;

                // if($old_section->name == 'media'){
                    // Process files and nested content recursively
                    $this->processNestedContent($section, $old_section?->contents);
                // }


                // Update or create page module
                PageModule::updateOrCreate(
                    [
                        'page_id' => $page->id,
                        'name' => $key,
                    ],
                    [
                        'contents' => $section
                    ]
                );
            }

            // DB::commit();
            return true;
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     // Log the error or handle it appropriately
        //     throw $e;
        // }
    }
    private function processNestedContent(&$content, $old_content = null): void
{
    if (!is_array($content)) {
        return;
    }

    // Process specific content types

    if (isset($content['img']) && $content['img'] instanceof UploadedFile) {
        $this->processSectionImg($content, $old_content);
    } elseif (isset($old_content['img'])) {
        $content['img'] = $old_content['img'] ?? null;
        $content['img_url'] = getStorageImage($old_content['img']);
    }

    if (isset($content['video']) && $content['video'] instanceof UploadedFile) {
        $this->processSectionVideo($content, $old_content);
    } elseif (isset($old_content['video'])) {
        $content['video'] = $old_content['video'] ?? null;
        $content['video_url'] = getStorageImage($old_content['video']);
    }

    if (isset($content['pdf']) && $content['pdf'] instanceof UploadedFile) {
        $this->processSectionPdf($content, $old_content);
    } elseif (isset($old_content['pdf'])) {
        $content['pdf'] = $old_content['pdf'] ?? null;
        $content['pdf_url'] = getStorageImage($old_content['pdf']);
    }

    if (isset($content['items'])) {
        $this->processItemsOverview($content, $old_content);
    }

    // Recursively process nested arrays and objects
    foreach ($content as $key => &$value) {
        if (is_array($value)) {

            // If old_content is an array and has this key, pass it down
            $old_item_value = ($old_content && is_array($old_content) && array_key_exists($key, $old_content)) ? $old_content[$key] : null;
            if($key !== 'items' && is_array($value)){
                $this->processNestedContent($value, $old_item_value);
            }
        }
    }
}


    private function processSectionImg(&$section, $old_section = null): void
    {
        $old_file_path = $old_section?->img ?? null;

        if ($section['img'] instanceof UploadedFile) {
            $img_path = $this->fileUploadService->uploadFileData(
                $section['img'],
                Page::FILE_STORE_PATH,
                $old_file_path
            );

            $section['img'] = $img_path;
            $section['img_url'] = getStorageImage($img_path);
        } else {
            $section['img'] = $old_file_path;
            $section['img_url'] = getStorageImage($old_file_path);
        }
    }


    private function processSectionVideo(&$section, $old_section = null): void
    {
        $old_file_path = $old_section?->video ?? null;

        if ($section['video'] instanceof UploadedFile) {
            $file_path = $this->fileUploadService->uploadFileData(
                $section['video'],
                Page::FILE_STORE_PATH,
                $old_file_path
            );

            $section['video'] = $file_path;
            $section['video_url'] = getStorageImage($file_path);
        } else {
            $section['video'] = $old_file_path;
            $section['video_url'] = getStorageImage($old_file_path);
        }
    }
    private function processSectionPdf(&$section, $old_section = null): void
    {
        $old_file_path = $old_section?->pdf ?? null;

        if ($section['pdf'] instanceof UploadedFile) {
            $file_path = $this->fileUploadService->uploadFileData(
                $section['pdf'],
                Page::FILE_STORE_PATH,
                $old_file_path
            );

            $section['pdf'] = $file_path;
            $section['pdf_url'] = getStorageImage($file_path);
        } else {
            $section['pdf'] = $old_file_path;
            $section['pdf_url'] = getStorageImage($old_file_path);
        }
    }
 private function processItemsOverview(&$section, $old_section = null): void
{
    if (!isset($section['items']) || !is_array($section['items'])) {
        return;
    }

    $old_items = $old_section['items'] ?? [];
    $new_items = [];
    $new_item_ids = [];

    foreach ($section['items'] as $index => $item) {
        $old_item = $old_items[$index] ?? null;

        // Assign existing or new ID
        $item['id'] = $old_item['id'] ?? $item['id'] ?? 'item_id_' . time() . '_' . rand(1000, 9999);
        $new_item_ids[] = $item['id'];

        // Image processing
        if (isset($item['img']) && $item['img'] instanceof UploadedFile) {
            $old_path = $old_item['img'] ?? null;
            $path = $this->fileUploadService->uploadFileData($item['img'], Page::FILE_STORE_PATH, $old_path);
            $item['img'] = $path;
            $item['img_url'] = getStorageImage($path);
        } elseif (isset($old_item['img'])) {
            $item['img'] = $old_item['img'];
            $item['img_url'] = getStorageImage($old_item['img']);
        }

        // PDF processing
        if (isset($item['pdf']) && $item['pdf'] instanceof UploadedFile) {
            $old_pdf = $old_item['pdf'] ?? null;
            $pdf_path = $this->fileUploadService->uploadFileData($item['pdf'], Page::FILE_STORE_PATH, $old_pdf);
            $item['pdf'] = $pdf_path;
            $item['pdf_url'] = getStorageImage($pdf_path);
        } elseif (isset($old_item['pdf'])) {
            $item['pdf'] = $old_item['pdf'];
            $item['pdf_url'] = getStorageImage($old_item['pdf']);
        }

        // If item type changed from 'pdf' to something else, clean old pdf
        if (isset($old_item['type']) && $old_item['type'] === 'pdf' && $old_item['type'] !== $item['type']) {
            unset($item['pdf'], $item['pdf_url']);
            if (isset($old_item['pdf'])) {
                deleteFileFromStorage($old_item['pdf']);
            }
        }

        // Re-add to new items list
        $new_items[$index] = $item;
    }

    // Remove items that were deleted
    foreach ($old_items as $old_item) {
        if (!isset($old_item['id'])) {
            \Log::warning('Missing ID in old_item', $old_item);
            continue;
        }

        if (!in_array($old_item['id'], $new_item_ids)) {
            if (isset($old_item['img'])) {
                deleteFileFromStorage($old_item['img']);
            }
            if (isset($old_item['pdf'])) {
                deleteFileFromStorage($old_item['pdf']);
            }
        }
    }

    $section['items'] = $new_items;
}

    public function getPageModules($page, $module = null){
        return $this->model
            ->where('name', $page)
            ->when($module, function ($query) use ($module) {
                return $query->with(['page_modules' => function ($query) use ($module) {
                    $query->where('name', $module);
                }]);
            }, function ($query) {
                return $query->with('page_modules');
            })
            ->first();
    }

    private function processAboutUsPagesData($sections, $pageId)
    {



        foreach ($sections as $key => &$section) {


            if ($key == 'statistics') {
                $section['sub_title'] = $this->textareaToHtml($section['sub_title']);
            }
            $existingModule = PageModule::where('page_id', $pageId)->where('name', $key)->first();

            // Process section image
            if (!empty($section['img']) && $section['img'] instanceof UploadedFile) {
                $section['img'] = $this->storeImage($section['img'], "about_us/{$key}_images", $existingModule['img'] ?? null);
            }

            // Process section items images
            if (isset($section['items']) && is_array($section['items'])) {
                foreach ($section['items'] as &$item) {
                    if (!empty($item['img']) && $item['img'] instanceof UploadedFile) {
                        $existingImg = $this->getExistingImage($existingModule, 'items', $item['key'] ?? null);
                        $item['img'] = $this->storeImage($item['img'], "about_us/{$key}_images", $existingImg);
                    }
                }
            }

            // Process sub-sections
            foreach ($section as $sub_key => &$sub_section) {
                if (is_array($sub_section) && isset($sub_section['items'])) {
                    foreach ($sub_section['items'] as &$item) {
                        if (!empty($item['img']) && $item['img'] instanceof UploadedFile) {
                            $existingImg = $this->getExistingImage($existingModule, $sub_key, $item['key'] ?? null);
                            $item['img'] = $this->storeImage($item['img'], "about_us/{$key}_{$sub_key}_images", $existingImg);
                        }
                    }
                }
            }

            // Store or update PageModule
            PageModule::updateOrCreate(
                ['page_id' => $pageId, 'name' => $key],
                ['contents' => $section]
            );
        }
    }
    private function textareaToHtml($text) {
        // Trim input
        $text = trim($text);

        // Convert newlines to <br>
        $html = nl2br($text, false);

        // Wrap in <p> tags if needed
        return "<p>{$html}</p>";
    }

    private function storeImage(UploadedFile $file, $path, $existingImg = null)
    {
        if ($existingImg) {
            Storage::disk('public')->delete(str_replace(asset('storage/'), '', $existingImg));
        }

        $filename = Str::random(10) . '.' . $file->getClientOriginalExtension();
        $storedPath = $file->storeAs($path, $filename, 'public');

        return asset('storage/' . $storedPath);
    }

    private function getExistingImage($existingModule, $sub_key, $itemKey)
    {
        if ($existingModule && isset($existingModule['contents'][$sub_key]['items'])) {
            foreach ($existingModule['contents'][$sub_key]['items'] as $existingItem) {
                if (($existingItem['key'] ?? null) === $itemKey) {
                    return $existingItem['img'] ?? null;
                }
            }
        }
        return null;
    }
}
