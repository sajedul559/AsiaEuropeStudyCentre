<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use zahidhassanshaikot\Settings\Models\Settings;

class SettingController extends Controller
{
    public $fileUploadService;
    public function __construct(FileUploadService $fileUploadService){
        $this->fileUploadService = $fileUploadService;
    }
    public function index()
    {
        checkPermission('Site Settings');
        setPageMeta(__('System Settings'));
        return view('admin.settings.index');
    }

    public function store(SettingRequest $request)
    {

        $data = $request->except('_token', 'site_logo', 'small_site_logo', 'site_favicon', 'default_logo', 'footer_section');

        $data = $this->handleFileUpload($request, $data);

        if(isset($request->footer_section['contact_us'])){
            $data['footer_section']['contact_us'] = $this->processContactWithUse($request, $request->footer_section['contact_us']);
        }
        if(isset($request->footer_section['socials'])){
            $data['footer_section']['socials'] = $request->footer_section['socials'];
        }
        $data['cookie_policy'] = $data['cookie_policy'] ?? 'inactive';
        $this->saveSettings($data);

        Cache::forget('system_settings');

        return back()->with('success', __('Setting Successfully Updated.'));
    }

    private function processContactWithUse(Request $request, array $contactWithUse)
    {
        $path = 'settings';

        foreach ($contactWithUse as $key => $value) {
            // Handle file upload
            $path_url = isset($value['image']) ? $this->fileUploadService->uploadFile(
                $request,
                "footer_section.contact_us.{$key}.image",
                $path,

            ) : $value['old_image'] ?? '';

            // Update the contact_us data
            $contactWithUse[$key] = [
                'link_url' => $value['link_url'],
                'is_external' => $this->convertCheckboxToBoolean($value['is_external'] ?? false),
                'is_target_blank' => $this->convertCheckboxToBoolean($value['is_target_blank'] ?? false),
                'image' => $path_url,
            ];
        }
        return $contactWithUse;
    }

    protected function convertCheckboxToBoolean($value): bool
    {
        return $value === 'on' || $value === true;
    }
    private function saveSettings(array $data): void
    {
        foreach ($data as $key => $value) {

            $value = is_array($value) || is_object($value) ? json_encode($value) : $value;
            Settings::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }

    //   handle file upload
    private function handleFileUpload(Request $request, $data)

    {
        // Upload files
        $files = $request->only('site_logo', 'small_site_logo', 'site_favicon', 'default_logo');
        $path = 'settings';

        if (!empty($files)) {
            foreach ($files as $key => $file) {
                $file_upload_service = new FileUploadService();
                $path_url = $file_upload_service->uploadFile($request, $key, $path, config("settings.{$key}"));

                $data[$key] = $path_url;
            }
        }
        return $data;
    }
}
