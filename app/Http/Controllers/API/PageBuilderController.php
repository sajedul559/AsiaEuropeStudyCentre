<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;

use App\Services\PageBuilderService;

class PageBuilderController extends Controller
{

    public  $pageBuilderService;

    public function __construct(PageBuilderService $pageBuilderService)
    {
        // $this->localeRepository = $localeRepository;
        // $this->templateRepository = $templateRepository;
        $this->pageBuilderService = $pageBuilderService;
    }

   public function getPageModules($page_name,$module_name=null){
    try {
      $page= $this->pageBuilderService->getPageModules($page_name,$module_name);
     // return
      return response()->json([
          'status' => 'success',
          'message' => 'Page fetched successfully',
          'data' => !is_null($page) ? new PageResource($page) : [],
      ], Response::HTTP_OK);
      // return $this->successResponse(__('Success'), $page_resource);
  } catch (\Throwable $th) {
      return $this->errorResponse($th->getMessage(), [], 500);
  }
   }
}
