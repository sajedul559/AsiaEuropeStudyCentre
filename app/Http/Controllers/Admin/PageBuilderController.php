<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use App\Models\Template;
use Illuminate\Http\Request;

use App\Http\Requests\PageRequest;
use App\Http\Controllers\Controller;
use App\Services\PageBuilderService;

class PageBuilderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public  $pageBuilderService;
    protected string|null $locale;

    public function __construct(PageBuilderService $pageBuilderService)
    {
        // $this->localeRepository = $localeRepository;
        // $this->templateRepository = $templateRepository;
        $this->pageBuilderService = $pageBuilderService;
        // $this->pageRepository = $pageRepository;

        $request_locale = request()->lang;
        $hasItSystemLang = $request_locale && array_key_exists($request_locale, config('system.locales')) ? $request_locale : config('app.locale');

        if ($hasItSystemLang) {
            $this->locale = $request_locale;
        }
    }
    public function index()
    {
        setPageMeta('Page List');

        $pages = Page::all();
        return view('admin.page_builders.index',compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        setbreadcumb("Page Create", "Page Builder", route('admin.page-builders.create'));

        // $templates = Template::select(['name', 'id'])->latest()->get();
        // return view('admin.page_builders.create',compact('templates'));


        $page = null;
        $template = $request->template ?? 'home';

        $templates = Template::query()
            ->latest()
            ->get();

        $selected_template = Template::query()
            ->where('name', $template)
            ->first();

        config([
            'temp' => [
                'lang' => $this->locale,
                'data' => '',
            ]
        ]);
        // dd($selected_template);
        $selectedTemplateData = view("admin.page.template.{$selected_template->slug}", compact('templates', 'page', 'selected_template'));
        return view('admin.page.create', compact('selectedTemplateData', 'page', 'selected_template'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PageRequest $request)
    {

        try {
             $name = $request->title;
             if ($this->pageBuilderService->checkPageNameExist($name)){
                sendFlash('Page already exist','error');
                return back();

            }
            if ($this->pageBuilderService->storeOrUpdate($request)) {
                sendFlash('Successfully Created');
              return back();


            } else {
               sendFlash('Page created fail!','error');
              return back();


            }


        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $page = $this->pageBuilderService->get($id, ['page_modules']);
        // dd($page);
        if (!$page) abort(404);
        $templates = Template::all();

        return view('admin.page_builders.edit',compact('templates','page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PageRequest $request, string $id)
    {
        if ($this->pageBuilderService->storeOrUpdate($request,$id)) {
            $notify[] = ['success', 'Page updated successfully'];
        } else {
            $notify[] = ['error', 'Page updated fail!'];
        }
        return redirect()->route('admin.page-builders.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // $this->authorize('Delete Page');

        if ($this->pageBuilderService->delete($id)) {
            //delete page link in menu item
           // MenuItem::where('page_id',$id)->delete();

           $notify[] = ['success', 'Page deleted successfully'];

        } else {
            $notify[] = ['error', 'Page deleted fail!'];
        }

        return redirect()->route('admin.page-builders.index')->withNotify($notify);
    }
}
