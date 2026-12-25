<?php

namespace App\Traits;

use App\Models\Page;
use App\Models\PageModule;
use App\Models\TeamMember;
use Illuminate\Support\Str;
use App\Models\PageModuleTranslation;
use App\Services\Utilities\GlobalConstant;

trait PageBuilderTrait
{

    public function processModule($module, $data, $page_id = null, $old_modules = null)
    {
        switch ($module) {
            case 'banner':
                return $this->processBannerModule($data);
                break;
            case 'financial_overview':
                return $this->processFinancialOverviewModule($data);
                break;
            case 'how_gather_helps':
                return $this->processHowGatherHelpsModule($data);
                break;
            case 'testimonial':
                return $this->processTestimonialModule($data);
                break;
            case 'get_started':
                return $this->processGetStartedModule($data);
                break;
            case 'gather_features':
                return $this->processGatherFeaturesModule($data);
                break;
            case 'gather_data':
                return $this->processGatherDataModule($data);
                break;
            case 'trusted_by':
                return $this->processTrustedByModule($data);
                break;
            case 'client':
                return $this->processTrustedByModule($data);
                break;
            case 'get_in_touch':
                return $this->processGetInTouchModule($data);
                break;
            case 'explore':
                return $this->processExploreModule($data);
                break;
            case 'card':
                return $this->processCardModule($data);
                break;
            case 'recruitment':
                return $this->processRecruitmentModule($data);

                break;
            case 'vision':
                return $this->processVisionModule($data);
                break;
            case 'work_together':
                return $this->processWorkTogetherModule($data);
                break;
            case 'media':
                return $this->processMediaModule($data);
                break;
            case 'download':
                return $this->processDownloadModule($data);
                break;
            case 'contact':
                return $this->processContactModule($data);
                break;
            case 'gather':
                    return $this->processGatherModule($data);
                break;
            case 'details':
                return $this->processDetailsModule($data);
                break;
            default:
                # code...
                break;
        }
    }

    public function processBannerModule($data)
    {

        if (isset($data['first_button_type']) && $data['first_button_type'] === 'pdf') {
            $data['first_button_link'] = null;
        } elseif (isset($data['first_button_type']) && $data['first_button_type'] === 'link') {
            $data['first_button_pdf'] = null;
            $data['old_first_button_pdf'] = null;
        }

        if (isset($data['second_button_type']) && $data['second_button_type'] === 'pdf') {
            $data['second_button_link'] = null;
        } elseif (isset($data['second_button_type']) && $data['second_button_type'] === 'link') {
            $data['second_button_pdf'] = null;
            $data['old_second_button_pdf'] = null;
        }

        $return_data = $data;

        $this->processImage($data, 'img', 'old_img', $return_data);
        $this->processPdf($data, 'first_button_pdf', 'old_first_button_pdf', $return_data);
        $this->processPdf($data, 'second_button_pdf', 'old_second_button_pdf', $return_data);


        return $return_data;
    }
    public function processHowToAdvertiseModule($data)
    {
        // dd($data);
        $return_data = $data;

        //this module show in site or not
        $return_data['is_show'] = $this->isShowField(isset($data['is_show']));

        // $this->processImage($data, 'img', 'old_img', $return_data);


        //Process advertising images
        if (isset($data['items']) && is_array($data['items'])) {
            // dd($data['items']);
            $return_data['items'] = $data['items'];
            foreach ($data['items'] as $key => $item) {
                // $this->processImage($item, 'thumbnail', 'old_thumbnail', $return_data['items'][$key]);
                $this->processImage($item, 'logo', 'old_logo', $return_data['items'][$key]);

            }
        }


        return $return_data;
    }
    public function processAboutAdvertisingPlatformModule($data)
    {
        // dd($data);
        $return_data = $data;

        //this module show in site or not
        $return_data['is_show'] = $this->isShowField(isset($data['is_show']));

        $this->processImage($data, 'img', 'old_img', $return_data);


        //Process advertising images
        // if (isset($data['galleries']) && is_array($data['galleries'])) {
        //     // dd($data['galleries']);
        //     $return_data['galleries'] = $data['galleries'];
        //     foreach ($data['galleries'] as $key => $item) {
        //         $this->processImage($item, 'thumbnail', 'old_thumbnail', $return_data['galleries'][$key]);
        //         $this->processImage($item, 'image', 'old_image', $return_data['galleries'][$key]);

        //     }
        // }


        return $return_data;
    }
    public function processAdvertisingJourneyModule($data)
    {
        // dd($data);
        $return_data = $data;

        //this module show in site or not
        $return_data['is_show'] = $this->isShowField(isset($data['is_show']));



        //Process advertising images
        if (isset($data['galleries']) && is_array($data['galleries'])) {
            // dd($data['galleries']);
            $return_data['galleries'] = $data['galleries'];
            foreach ($data['galleries'] as $key => $item) {
                $this->processImage($item, 'thumbnail', 'old_thumbnail', $return_data['galleries'][$key]);
                $this->processImage($item, 'image', 'old_image', $return_data['galleries'][$key]);

            }
        }


        return $return_data;
    }
    public function processWorkTogetherModule($data)
    {
        // dd($data);
        $return_data = $data;
        $return_data['is_show'] = $this->isShowField(isset($data['is_show']));
        $this->processImage($data, 'image', 'old_image', $return_data);

        return $return_data;

    }
    public function processDetailsModule($data)
    {
        // dd($data);
        $return_data = $data;
        $return_data['is_show'] = $this->isShowField(isset($data['is_show']));
        // $this->processImage($data, 'image', 'old_image', $return_data);

        return $return_data;

    }


    public function processTrustedByModule($data)
    {
        // dd($data);
        $return_data = $data;
        //Process advertising images
        if (isset($data['items']) && is_array($data['items'])) {
            // dd($data['items']);
            $return_data['items'] = $data['items'];
            foreach ($data['items'] as $key => $item) {
                // $this->processImage($item, 'thumbnail', 'old_thumbnail', $return_data['items'][$key]);
                $this->processImage($item, 'img', 'old_img', $return_data['items'][$key]);

            }
        }
        return $return_data;

    }

    public function processDriverOfferModule($data)
    {
        // dd($data);
        $return_data = $data;
        $return_data['is_show'] = $this->isShowField(isset($data['is_show']));
        return $return_data;

    }

    public function processGetInTouchModule($data)
    {
        $return_data = $data;
        // $return_data['is_show'] = $this->isShowField(isset($data['is_show']));

         // Process item images
         if (isset($data['items']) && is_array($data['items'])) {
            $return_data['items'] = $data['items'];
            foreach ($data['items'] as $key => $item) {
                $this->processImage($item, 'img', 'old_img', $return_data['items'][$key]);
            }
        }

        return $return_data;

    }

    public function processGetStartedModule($data)
    {
        $return_data = $data;


        // Process item images
        if (isset($data['items']) && is_array($data['items'])) {
            $return_data['items'] = $data['items'];
            foreach ($data['items'] as $key => $item) {
                $this->processImage($item, 'img', 'old_img', $return_data['items'][$key]);
                if (isset($data['items'][$key]['bg_color_default'])) {
                    $return_data['items'][$key]['bg_color'] = null; // or set your default color here
                } else {
                    $return_data['items'][$key]['bg_color'] = $data['items'][$key]['bg_color'] ?? null;
                }
            }
        }

        return $return_data;
    }




    public function processGatherModule($data)
    {
        $return_data = $data;

        return $return_data;
    }

    public function processGatherDataModule($data)
    {
        $return_data = $data;
        $this->processImage($data, 'img', 'old_img', $return_data);



        return $return_data;
    }

    public function processGatherFeaturesModule($data)
    {
        $return_data = $data;

        if (isset($data['items']) && is_array($data['items'])) {
            $return_data['items'] = $data['items'];
            foreach ($data['items'] as $key => $item) {
                $this->processImage($item, 'img', 'old_img', $return_data['items'][$key]);
            }
        }


        return $return_data;
    }
    public function processExploreModule($data)
    {
        $return_data = $data;

        return $return_data;
    }
    public function processContactModule($data)
    {
        $return_data = $data;

        return $return_data;
    }

public function processHowGatherHelpsModule($data)
{

    if (isset($data['first_button_type']) && $data['first_button_type'] === 'pdf') {
        $data['first_button_link'] = null;
    } elseif (isset($data['first_button_type']) && $data['first_button_type'] === 'link') {
        $data['first_button_pdf'] = null;
        $data['old_first_button_pdf'] = null;
    }

    if (isset($data['second_button_type']) && $data['second_button_type'] === 'pdf') {
        $data['second_button_link'] = null;
    } elseif (isset($data['second_button_type']) && $data['second_button_type'] === 'link') {
        $data['second_button_pdf'] = null;
        $data['old_second_button_pdf'] = null;
    }


    $return_data = $data;

    $this->processImage($data, 'video', 'old_video', $return_data);
    $this->processImage($data, 'img', 'old_img', $return_data);
    $this->processPdf($data, 'first_button_pdf', 'old_first_button_pdf', $return_data);
    $this->processPdf($data, 'second_button_pdf', 'old_second_button_pdf', $return_data);

    return $return_data;
}

    public function processTestimonialModule($data)
    {
        $return_data = $data;

        return $return_data;
    }

    public function processDownloadModule($data)
    {
        $return_data = $data;

        // Process item images
        if (isset($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $key => $item) {
                $this->processImage($item, 'img', 'old_img', $return_data['items'][$key]);
                $this->processInnerPdf($item, 'pdf', 'old_pdf', $return_data['items'][$key]);

            }
        }
        // dd($return_data);
        return $return_data;
    }

public function processMediaModule($data)
{
    $return_data = $data;

    // Process item images
    if (isset($data['items']) && is_array($data['items'])) {
        foreach ($data['items'] as $key => $item) {
            $this->processInnerImage($item, 'img', 'old_img', $return_data['items'][$key]);
            $this->processInnerPdf($item, 'pdf', 'old_pdf', $return_data['items'][$key]);

        }
    }
    // dd($return_data);
    return $return_data;
}
  private function processPdf($data, $key, $oldKey, &$returnData): void
{
    try {
        // If user uploads a new image
        if (isset($data[$key]) && $data[$key] instanceof \Illuminate\Http\UploadedFile) {
            // Delete the old image if it exists
            if (isset($data[$oldKey])) {
                $this->deleteImageFromFile($data[$oldKey]);
            }

            $image = $data[$key];
            $imageName = $this->generateImageName($image);

            // Store the image in the public disk
            $image->storeAs(Page::FILE_STORE_PATH, $imageName);
            $returnData[$key] = Page::FILE_STORE_PATH . '/' . $imageName;
            if($key == 'first_button_pdf'){
               $returnData['first_button_pdf_url'] = app('url')->asset('storage/' . Page::FILE_STORE_PATH . '/' . $imageName);
            }else{
                $returnData['second_button_pdf_url'] = app('url')->asset('storage/' . Page::FILE_STORE_PATH . '/' . $imageName);
            }
        } else {
            // If no new image is uploaded but there is an old image
            if (isset($data[$oldKey])) {
                unset($returnData[$oldKey]);
                $returnData[$key] = $data[$oldKey];
                if($key == 'first_button_pdf'){
                    $returnData['first_button_pdf_url'] = app('url')->asset('storage/' . $data[$oldKey]);
                }else{
                    $returnData['second_button_pdf_url'] = app('url')->asset('storage/' . $data[$oldKey]);
                }
            }
        }
    } catch (\Exception $exception) {
        logger($exception->getMessage());
        report($exception);
    }
}
private function processInnerPdf($data, $key, $oldKey, &$returnData): void
{
    try {
        $newFiles = $data[$key] ?? [];
        $oldFiles = $data[$oldKey] ?? [];

        $returnData[$key] = [];
        $returnData['pdf_url'] = [];

        $allIndices = array_unique(array_merge(
            array_keys($newFiles),
            array_keys($oldFiles)
        ));

        // ✅ Only proceed if there are indices to process
        if (!empty($allIndices)) {
            $maxIndex = max($allIndices);

            for ($i = 0; $i <= $maxIndex; $i++) {
                $newFile = $newFiles[$i] ?? null;
                $oldFile = $oldFiles[$i] ?? null;

                if ($newFile instanceof \Illuminate\Http\UploadedFile) {
                    if (!empty($oldFile)) {
                        $this->deleteImageFromFile($oldFile);
                    }

                    $imageName = $this->generateImageName($newFile);
                    $newFile->storeAs(Page::FILE_STORE_PATH, $imageName);
                    $fullPath = Page::FILE_STORE_PATH . '/' . $imageName;

                    $returnData[$key][$i] = $fullPath;
                    $returnData['pdf_url'][$i] = asset('storage/' . $fullPath);

                } elseif (!empty($oldFile)) {
                    $returnData[$key][$i] = $oldFile;
                    $returnData['pdf_url'][$i] = asset('storage/' . $oldFile);

                } else {
                    $returnData[$key][$i] = null;
                    $returnData['pdf_url'][$i] = null;
                }
            }
        }

    } catch (\Exception $exception) {
        logger($exception->getMessage());
        report($exception);
    }
}






private function processInnerImage($data, $key, $oldKey, &$returnData): void
{
    try {
        $newImages = $data[$key] ?? [];
        $oldImages = $data[$oldKey] ?? [];

        $returnData[$key] = [];
        $returnData['img_url'] = [];

        // 1. Keep old images first
        if (is_array($oldImages) && count($oldImages) > 0) {
            foreach ($oldImages as $oldImage) {
                $returnData[$key][] = $oldImage;
                $returnData['img_url'][] = app('url')->asset('storage/' . $oldImage);
            }
        }

        // 2. Process new images and add them at the end
        if (is_array($newImages) && count($newImages) > 0) {
            foreach ($newImages as $index => $image) {
                if (!$image) continue;

                if (isset($oldImages[$index])) {
                    $this->deleteImageFromFile($oldImages[$index]);
                    $returnData[$key][$index] = null;
                    $returnData['img_url'][$index] = null;
                }

                $imageName = $this->generateImageName($image);
                $image->storeAs(Page::FILE_STORE_PATH, $imageName);

                $fullPath = Page::FILE_STORE_PATH . '/' . $imageName;
                $returnData[$key][] = $fullPath;
                $returnData['img_url'][] = app('url')->asset('storage/' . $fullPath);
            }
        }
    } catch (\Exception $exception) {
        logger($exception->getMessage());
        report($exception);
    }
}




  private function processImage($data, $key, $oldKey, &$returnData): void
{
    try {
        // If user uploads a new image
        if (isset($data[$key]) && $data[$key] instanceof \Illuminate\Http\UploadedFile) {
            // Delete the old image if it exists
            if (isset($data[$oldKey])) {
                $this->deleteImageFromFile($data[$oldKey]);
            }

            $image = $data[$key];
            $imageName = $this->generateImageName($image);

            // Store the image in the public disk
            $image->storeAs(Page::FILE_STORE_PATH, $imageName);
            $returnData[$key] = Page::FILE_STORE_PATH . '/' . $imageName;
            $returnData['img_url'] = app('url')->asset('storage/' . Page::FILE_STORE_PATH . '/' . $imageName);
        } else {
            // If no new image is uploaded but there is an old image
            if (isset($data[$oldKey])) {
                unset($returnData[$oldKey]);
                $returnData[$key] = $data[$oldKey];
                $returnData['img_url'] = app('url')->asset('storage/' . $data[$oldKey]);
            }
        }
    } catch (\Exception $exception) {
        logger($exception->getMessage());
        report($exception);
    }
}




    protected function processFinancialOverviewModule($data)
    {
        $return_data = $data;
        if (isset($data['user_count_title'])) {
            $pattern = '/\*(.*?)\*/'; // Match text wrapped in asterisks (*text*)

            // Replace the matched text with a <span> element
            $replacement = '<span>$1</span>';

            $return_data['user_count_title'] = preg_replace($pattern, $replacement, $data['user_count_title']);
        }

        // dd($data);
        //this module show in site or not
        $this->processImage($data, 'img', 'old_img', $return_data);

        // Process item images
        if (isset($data['items']) && is_array($data['items'])) {
            $return_data['items'] = $data['items'];
            foreach ($data['items'] as $key => $item) {
                $this->processImage($item, 'img', 'old_img', $return_data['items'][$key]);

            }
        }

    //    dd($return_data);
        return $return_data;
    }
    protected function processCardModule($data)
    {
            $return_data = $data;

            if (isset($data['items']) && is_array($data['items'])) {
                $return_data['items'] = $data['items'];
                foreach ($data['items'] as $key => $item) {
                    $this->processImage($item, 'img', 'old_img', $return_data['items'][$key]);
                }
            }


            return $return_data;
    }

    protected function processRecruitMentModule($data)
    {
        // dd($data);
        $return_data = $data;

        //this module show in site or not
        // $return_data['is_show'] = $this->isShowField(isset($data['is_show']));
        $this->processImage($data, 'img', 'old_img', $return_data);


        return $return_data;
    }
    protected function processVisionModule($data)
    {
        // dd($data);
        $return_data = $data;

        //this module show in site or not
        $return_data['is_show'] = $this->isShowField(isset($data['is_show']));
        $this->processImage($data, 'image', 'old_image', $return_data);


        return $return_data;
    }

    protected function generateImageName($image)
    {
        $original_img_name = explode('.', strtolower(str_replace(' ', '', $image->getClientOriginalName())))[0];
        $name = $original_img_name . '__' . time() . Str::random(60) . '.' . $image->getClientOriginalExtension();

        return  $name;
    }

    public function deleteImageFromFile($file_name)
    {

        try {
            // Delete image form public directory
            $path = storage_path("app/public/" . $file_name);
            if (file_exists($path)) unlink($path);
        } catch (\Exception $ex) {
        }
    }

    protected function isShowField($status)
    {
        return $status ? PageModule::ACTIVE : PageModule::IN_ACTIVE;
    }



}
