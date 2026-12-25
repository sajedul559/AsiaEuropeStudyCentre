<?php

namespace App\Services\Admin\Page;

use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use App\Services\BaseService;
use App\Models\Template;
use App\Models\Page;
use App\Models\MenuMenuItem;

/**
 * Class PageService
 *
 * @package App\Services\Page
 */
class PageService extends BaseService
{
    /** @var object $page */
    public object $page;

    /** @var array $requestData */
    public array $requestData;

    /** @var string $locale */
    protected string $locale;

    /**
     * PageService constructor.
     *
     * @param Page $model
     */
    public function __construct(Page $model)
    {
        parent::__construct($model);

        $request_locale = request()->lang;
        $this->locale = $request_locale && array_key_exists($request_locale, config('system.locales'))
            ? $request_locale
            : config('app.locale');
    }

    /**
     * Create or update a page based on the incoming request.
     *
     * @param Request $request The incoming page creation/update request.
     * @return bool Returns true if the operation is successful, false otherwise.
     */
    public function createOrUpdatePage(Request $request): bool
    {
        // Retrieving page data
        $page = $this->model::with('trans')->where('slug', $request->slug);
        $this->requestData = $request->all();
        $this->page = $page;

        // Handling special cases for certain templates
        // if ($request->template_id == 'home') {
        //     $this->bannerImageHandler($request);
        //     $this->aboutUsImageHandler($request);
        // }

        // Updating or creating page content based on locale
        if (!empty($this->locale) && $this->locale != 'en') {
            $this->updateOrCreateTranslation($request);
        } else {
            $this->updateOrCreatePageContent($request);
        }

        return true;
    }

    /**
     * Update an existing page.
     *
     * @param Request $request The incoming page update request.
     * @param int $id The ID of the page to be updated.
     * @return bool Returns true if the operation is successful, false otherwise.
     */
    public function updatePage(Request $request, int $id): bool
    {
        // Retrieving page data
        $page = $this->model::with('trans')
            ->find($id);

        $this->requestData = $request->all();
        $this->page = $page;

        // prevent unwantend content for course - content
        if($page->slug == 'course-contents') {
            $this->handlePracticeImages($request);
        } else {
            $this->handleBannerImages($request);
            $this->aboutUsImageHandler($request);
            $this->handleDeliverImages($request);
            $this->handleProfileAvatarImages($request);
        }

        // Determine whether to update translation or page content
        if (!empty($this->locale) && $this->locale != 'en') {
            $this->updateOrCreateTranslation($request);
        } else {
            $this->updatePageContent($request);
        }

        return true;
    }

    /**
     * Updates or creates a translation for the current page.
     *
     * @param Request $request The incoming page request.
     * @return void
     */
    protected function updateOrCreateTranslation(Request $request): void
    {
        $this->page->trans()
            ->updateOrCreate(
                ['locale' => $this->locale],
                [
                    'title' => $request['title'],
                    'sections' => $this->requestData['sections']
                ]
            );
    }

    /**
     * Updates the content of the page based on the incoming request.
     *
     * @param Request $request The incoming request containing the updated page content.
     * @return void
     */
    protected function updatePageContent(Request $request): void
    {
        $this->page->update([
            'title' => $request['title'],
            'status' => $request['status'],
            'sections' => $this->requestData['sections'],
        ]);
    }

    /**
     * Updates or creates a new page content based on the incoming request.
     *
     * @param Request $request The incoming request containing the page data.
     * @return void
     */
    protected function updateOrCreatePageContent(Request $request): void
    {
        // Retrieve the template based on the template ID from the request
        $template = Template::query()
            ->where('name', $request['template_id'])
            ->first();

        // Update or create the page based on the provided slug
        $this->model::updateOrCreate(
            ['slug' => $request['slug']],
            [
                'title' => $request['title'],
                'template_id' => $template->id,
                'status' => $request['status'],
                'sections' => $this->requestData['sections'],
            ]
        );
    }

    /**
     * Handles the uploading of banner images for the page content.
     *
     * @param Request $request The incoming request containing the banner images.
     * @return void
     */
    public function bannerImageHandler(Request $request): void
    {
        // Check if banner images are present in the request
        $hasBannerBackgroundImage = $request->hasFile('sections.banner.bg_img');

        // Retrieve existing banner images
        $old_banner_img = @$this->page->content['banner']['image_items'];
        $old_banner_bg_img = @$this->page->content['banner']['bg_img'];

        // Check for localized banner images and update variables if available
        if (!empty($this->locale) && $this->locale != 'en') {
            if (@$this->page->trans['sections']['banner']['image_items']) {
                $old_banner_img = @$this->page->trans['sections']['banner']['image_items'];
            }

            if (@$this->page->trans['sections']['banner']['bg_img']) {
                $old_banner_bg_img = @$this->page->trans['sections']['banner']['bg_img'];
            }
        }

        // Handle banner image_items upload
        if (isset($request['sections']['banner']['image_items']) && count($request['sections']['banner']['image_items']) > 0) {

            $bnr_images = [];
            $request_banner_image_items = $request['sections']['banner']['image_items'];
            foreach ($request_banner_image_items as $key => $image) {
                $hasBannerBackgroundImage = $request->hasFile("content.banner.image_items.{$key}.img");

                if($hasBannerBackgroundImage){
                    // store new image
                    $new_image = $this->fileUploadService->uploadFile($request, "content.banner.image_items.{$key}.img", Page::FILE_STORE_PATH);
                    $bnr_images[] = [
                        'img' => $new_image,
                        'img_url' => getFileUrl($new_image),
                    ];
                    // remove old image
                    $this->fileUploadService->delete($image);
                }else{
                    $bnr_images[] = isset($old_banner_img[$key]['img']) ? $old_banner_img[$key]['img'] : '';
                }
            }

            $this->requestData['sections']['banner']['image_items'] = $bnr_images;
        } else {
            if ($old_banner_img) {
                $this->requestData['sections']['banner']['image_items'] = $old_banner_img;
            }
        }


        // Handle banner background image upload
        if ($hasBannerBackgroundImage) {
            if ($old_banner_bg_img) {
                $this->fileUploadService->delete($old_banner_bg_img);
            }
            $bg_img = $this->fileUploadService->uploadFile($request, "content.banner.bg_img", Page::FILE_STORE_PATH);

            $this->requestData['sections']['banner']['bg_img'] = $bg_img;
            $this->requestData['sections']['banner']['bg_img_url'] = getFileUrl($bg_img);
        } else {
            if ($old_banner_bg_img) {
                $this->requestData['sections']['banner']['bg_img'] = $old_banner_bg_img;
                $this->requestData['sections']['banner']['bg_img_url'] = getFileUrl($old_banner_bg_img);
            }
        }
    }
    public function handleBannerImages(Request $request): void
    {
        // Check if banner images are present in the request
        $hasBannerBgImage = $request->hasFile('sections.banner.bg_img');

        // Retrieve existing banner images
        $existingBannerImages = $this->page->content['banner']['image_items'] ?? [];
        $existingBannerBgImage = $this->page->content['banner']['bg_img'] ?? null;

        // Check for localized banner images and update variables if available
        if (!empty($this->locale) && $this->locale != 'en') {
            $existingBannerImages = $this->page->trans['sections']['banner']['image_items'] ?? $existingBannerImages;
            $existingBannerBgImage = $this->page->trans['sections']['banner']['bg_img'] ?? $existingBannerBgImage;
        }

        // Handle banner image items upload
        $this->handleBannerImageItems($request, $existingBannerImages);

        // Handle banner background image upload
        $this->handleBannerBackgroundImage($request, $existingBannerBgImage, $hasBannerBgImage);
    }
    private function handleBannerImageItems(Request $request, array $existingBannerImages): void
    {

        if (isset($request['sections']['banner']['image_items']) && count($request['sections']['banner']['image_items']) > 0) {
            $bannerImages = [];
            $requestBannerImageItems = $request['sections']['banner']['image_items'];

            for($i = 0; $i <= 2; $i++){
                $hasImage = $request->hasFile("content.banner.image_items.{$i}.img");

                if ($hasImage) {
                    // Store new image
                    $newImage = $this->fileUploadService->uploadFile($request, "content.banner.image_items.{$i}.img", Page::FILE_STORE_PATH);
                    $bannerImages[$i] = [
                        'img'     => $newImage,
                        'img_url' => getFileUrl($newImage),
                    ];

                    // Remove old image
                    if (isset($existingBannerImages[$i]['img'])) {
                        $this->fileUploadService->delete($existingBannerImages[$i]['img']);
                    }
                } else {
                    // Use existing image
                    $existingImage = $existingBannerImages[$i]['img'];
                    if(isset($existingImage)){
                        $bannerImages[$i] = [
                            'img'     => $existingImage,
                            'img_url' => getFileUrl($existingImage),
                        ];
                    }else{
                        // set default image
                        $bannerImages[$i] = [
                            'img'     => getDefaultImagePath(),
                            'img_url' => getDefaultImage(),
                        ];
                    }
                }
            }
            $this->requestData['sections']['banner']['image_items'] = $bannerImages;
        } else {
            $bannerImages = [];

            for($i = 0; $i <= 2; $i++){
                if(!isset($existingBannerImages[$i]['img'])){
                    $bannerImages[$i] = [
                        'img'     => getDefaultImagePath(),
                        'img_url' => getDefaultImage(),
                    ];
                }else{
                    $bannerImages[$i] = [
                        'img'     => $existingBannerImages[$i]['img'],
                        'img_url' => getFileUrl($existingBannerImages[$i]['img']),
                    ];
                }
            }
            $this->requestData['sections']['banner']['image_items'] = $bannerImages;
        }
    }

    private function handleBannerBackgroundImage(Request $request, ?string $existingBannerBgImage, bool $hasBannerBgImage): void
    {
        if ($hasBannerBgImage) {
            if ($existingBannerBgImage) {
                $this->fileUploadService->delete($existingBannerBgImage);
            }

            $bgImage = $this->fileUploadService->uploadFile($request, "content.banner.bg_img", Page::FILE_STORE_PATH);

            $this->requestData['sections']['banner']['bg_img'] = $bgImage;
            $this->requestData['sections']['banner']['bg_img_url'] = getFileUrl($bgImage);
        } else {
            if ($existingBannerBgImage) {
                $this->requestData['sections']['banner']['bg_img'] = $existingBannerBgImage;
                $this->requestData['sections']['banner']['bg_img_url'] = getFileUrl($existingBannerBgImage);
            }
        }
    }


    public function handleDeliverImages(Request $request): void
    {

        // Retrieve existing deliver images
        $existingDeliverImageItems = $this->page->content['our_deliver']['items'] ?? [];

        // Check for localized deliver images and update variables if available
        if (!empty($this->locale) && $this->locale != 'en') {
            $existingDeliverImageItems = $this->page->trans['sections']['our_deliver']['items'] ?? $existingDeliverImageItems;
        }

        // Handle deliver image items upload
        $reqDeliverItems = $request['sections']['our_deliver']['items'] ?? [];

        if (isset($reqDeliverItems) && count($reqDeliverItems) > 0) {
            $newDeliverItems = [];

            for($i=0; $i <= 3; $i++){
                $hasImage = $request->hasFile("content.our_deliver.items.{$i}.img");
                if ($hasImage) {
                    // Store new image
                    $newImage = $this->fileUploadService->uploadFile($request, "content.our_deliver.items.{$i}.img", Page::FILE_STORE_PATH);
                    $newDeliverItems[$i] = [
                        'text'    => $reqDeliverItems[$i]['text'] ?? '',
                        'count'   => $reqDeliverItems[$i]['count'] ?? 0,
                        'img'     => $newImage,
                        'img_url' => getFileUrl($newImage),
                    ];

                    // Remove old image
                    if (isset($existingDeliverImageItems[$i]['img'])) {
                        $this->fileUploadService->delete($existingDeliverImageItems[$i]['img']);
                    }
                }else{
                    $existingDeliveryImage = $existingDeliverImageItems[$i]['img'] ?? null;

                    $newDeliverItems[$i] = [
                        'text'    => $reqDeliverItems[$i]['text'] ?? '',
                        'count'   => $reqDeliverItems[$i]['count'] ?? 0,
                        'img'     => $existingDeliveryImage ?? getDefaultImagePath(),
                        'img_url' => getFileUrl($existingDeliveryImage ?? getDefaultImagePath()),
                    ];
                }
            }
            $this->requestData['sections']['our_deliver']['items'] = $newDeliverItems;
        } else {
            $newDeliverItems = [];
            for($i = 0; $i <= 3; $i++){
                if(!isset($existingDeliverImageItems[$i]['img'])){
                    $newDeliverItems[$i] = [
                        'text'    => '',
                        'count'   => '',
                        'img'     => getDefaultImagePath(),
                        'img_url' => getDefaultImage(),
                    ];
                }else{
                    $newDeliverItems[$i] = [
                        'text'    => $existingDeliverImageItems[$i]['text'] ?? '',
                        'count'   => $existingDeliverImageItems[$i]['count'] ?? 0,
                        'img'     => $existingDeliverImageItems[$i]['img'] ?? getDefaultImagePath(),
                        'img_url' => getFileUrl($existingDeliverImageItems[$i]['img']) ?? getDefaultImage(),
                    ];
                }
            }

            $this->requestData['sections']['our_deliver']['items'] = $newDeliverItems;
        }
    }

    public function handleProfileAvatarImages(Request $request): void
    {

        // Retrieve existing deliver images
        $existingAvatars = $this->page->content['banner']['profile_avatars'] ?? [];

        // Check for localized deliver images and update variables if available
        if (!empty($this->locale) && $this->locale != 'en') {
            $existingAvatars = $this->page->trans['sections']['banner']['profile_avatars'] ?? $existingAvatars;
        }

        // Handle deliver image items upload
        $reqAvatarItems = $request['sections']['banner']['profile_avatars'] ?? [];

        if (isset($reqAvatarItems) && count($reqAvatarItems) > 0) {
            $newAvatarItems = [];

            for($i=0; $i <= 2; $i++){
                $hasImage = $request->hasFile("content.banner.profile_avatars.{$i}.img");
                if ($hasImage) {
                    // Store new image
                    $newImage = $this->fileUploadService->uploadFile($request, "content.banner.profile_avatars.{$i}.img", Page::FILE_STORE_PATH);
                    $newAvatarItems[$i] = [
                        'img'     => $newImage,
                        'img_url' => getFileUrl($newImage),
                    ];

                    // Remove old image
                    if (isset($existingAvatars[$i]['img'])) {
                        $this->fileUploadService->delete($existingAvatars[$i]['img']);
                    }
                }else{
                    $existingDeliveryImage = $existingAvatars[$i]['img'] ?? null;

                    $newAvatarItems[$i] = [
                        'img'     => $existingDeliveryImage ?? getDefaultImagePath(),
                        'img_url' => getFileUrl($existingDeliveryImage ?? getDefaultImagePath()),
                    ];
                }
            }

            $this->requestData['sections']['banner']['profile_avatars'] = $newAvatarItems;
        } else {
            $newAvatarItems = [];
            for($i = 0; $i <= 2; $i++){
                if(!isset($existingAvatars[$i]['img'])){
                    $newAvatarItems[$i] = [
                        'img'     => getDefaultImagePath(),
                        'img_url' => getDefaultImage(),
                    ];
                }else{
                    $newAvatarItems[$i] = [
                        'img'     => $existingAvatars[$i]['img'] ?? getDefaultImagePath(),
                        'img_url' => getFileUrl($existingAvatars[$i]['img']) ?? getDefaultImage(),
                    ];
                }
            }

            $this->requestData['sections']['banner']['profile_avatars'] = $newAvatarItems;
        }
    }


    /**
     * Handles the uploading of "about_us" images for the page content.
     *
     * @param Request $request The incoming request containing the "about_us" images.
     * @return void
     */
    public function aboutUsImageHandler(Request $request): void
    {
        $hasGetStartedImage = $request->hasFile('sections.about_us.img');

        $existingAboutUsImage = $this->page->content['about_us']['img'] ?? null;

        // Check for localized images and update variables if available
        if (!empty($this->locale) && $this->locale != 'en') {
            $transAboutUs = $this->page->trans['sections']['about_us']['img'] ?? null;
            if ($transAboutUs) {
                $existingAboutUsImage = $transAboutUs;
            }
        }

        // Handle image upload
        if ($hasGetStartedImage) {
            if ($existingAboutUsImage) {
                $this->fileUploadService->delete($existingAboutUsImage);
            }
            $image = $this->fileUploadService->uploadFile($request, "content.about_us.img", Page::FILE_STORE_PATH);

            $this->requestData['sections']['about_us']['img'] = $image;
            $this->requestData['sections']['about_us']['img_url'] = getFileUrl($image);
        } else {
            if ($existingAboutUsImage) {
                $this->requestData['sections']['about_us']['img'] = $existingAboutUsImage;
                $this->requestData['sections']['about_us']['img_url'] = getFileUrl($existingAboutUsImage);
            }
        }

    }

    /**
     * Handles the uploading of "practice" images for the page content.
     *
     * @param Request $request The incoming request containing the "practice" images.
     * @return void
     */
    public function handlePracticeImages(Request $request): void
    {
        $practices = ['sat', 'shsat', 'grade'];
        $imageKeys = ['accessible', 'effective', 'affordable'];

        foreach ($practices as $practice) {
            foreach ($imageKeys as $key) {
                $hasImage = $request->hasFile("content.practice.$practice.$key.img");
                $existingImage = $this->page->content['practice'][$practice][$key]['img'] ?? null;

                if ($hasImage) {
                    if ($existingImage) {
                        $this->fileUploadService->delete($existingImage);
                    }
                    $image = $this->fileUploadService->uploadFile($request, "content.practice.$practice.$key.img", Page::FILE_STORE_PATH);
                } else {
                    $image = $existingImage;
                }

                if ($image) {
                    $this->requestData['sections']['practice'][$practice][$key]['img'] = $image;
                    $this->requestData['sections']['practice'][$practice][$key]['img_url'] = getFileUrl($image);
                }
            }
        }

    }


    /**
     * Retrieves page data by slug.
     *
     * @param string|null $slug The slug of the page to retrieve.
     * @return mixed Returns the page data if found, null otherwise.
     */
    public function getPageBySlugData(string|null $slug): mixed
    {
        // Get locale
        $locale = request()->header('locale')
            ? request()->header('locale')
            : $this->locale;

        // Retrieve page data based on the provided slug or default to the home page
        if ($slug) {
            $page = $this->model::where('slug', $slug)
                ->with(['template', 'trans' => function ($trans) use ($locale) {
                    $trans->where('locale', $locale);
                }])
                ->first();
        } else {
            $page = $this->model::where('slug', 'home')
                ->with(['template', 'trans' => function ($trans) use ($locale) {
                    $trans->where('locale', $locale);
                }])->first();
        }

        return $page;
    }

    /**
     * Changes the status of multiple pages in bulk.
     *
     * @param array $ids An array of page IDs to update.
     * @param string $status The new status value to set.
     * @return bool Returns true on success, false on failure.
     */
    public function changeBulkStatus(array $ids, string $status): bool
    {
        try {
            if (count($ids) > 0) {
                Page::query()
                    ->whereIn('id', $ids)
                    ->update(['status' => $status]);
            }
            return true;
        } catch (\Exception $ex) {
            logger($ex->getMessage());
            return false;
        }
    }

    /**
     * Retrieves all active pages with their associated data based on the current locale.
     *
     * @return Collection Returns a collection of active pages.
     */
    public function getActivePages(): Collection
    {
        $locale = request()->header('locale')
            ? request()->header('locale')
            : $this->locale;

        return $this->model::where('status', Page::PUBLISH_PAGE)
            ->with(['template', 'trans' => function ($trans) use ($locale) {
                $trans->where('locale', $locale);
            }])->get();
    }

    // get active menus
    public function getActiveMenus()
    {
        // cache forever
        return Cache::rememberForever('main_menu', function () {
            return MenuMenuItem::with([
                'item:id,name,menu_type,status,link_url,is_external,is_target_blank,page_id',
                'item.page:id,slug',
                'childs:id,menu_item_id,parent_id',
                'childs.item:id,name,menu_type,status,link_url,is_external,is_target_blank,page_id',
                'childs.item.page:id,slug'
                ])
            ->select(['id', 'menu_item_id', 'parent_id'])
            ->where('parent_id', null)
            ->get();
        });
    }

}
