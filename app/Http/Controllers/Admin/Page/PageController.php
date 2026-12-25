<?php

namespace App\Http\Controllers\Admin\Page;

use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\View\View;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Services\PageBuilderService;
// use App\Services\Admin\Page\pageBuilderService;
use App\Models\Template;

use App\Models\Page;
use App\Http\Requests\PageRequest;
use App\Http\Controllers\Controller;
use App\DataTables\PageDataTable;
use Illuminate\Support\Facades\Storage;

/**
 * Class PageController
 *
 * @package App\Http\Controllers\Admin
 */
class PageController extends Controller implements HasMiddleware
{
    // use ApiReturnFormatTrait;

    /** @var pageBuilderService $pageBuilderService */
    public  $pageBuilderService;

    /** @var string|null $locale */
    protected string|null $locale;

    /**
     * PageController constructor.
     *
     * @param pageBuilderService $pageBuilderService
     */
    public function __construct(PageBuilderService $pageBuilderService)
    {
        $this->pageBuilderService = $pageBuilderService;


        $request_locale = request()->lang;
        $hasItSystemLang = $request_locale && array_key_exists($request_locale, config('system.locales')) ? $request_locale : config('app.locale');

        if ($hasItSystemLang) {
            $this->locale = $request_locale;
        }
    }

    /**
     * Provides middleware configurations for various page-related actions.
     *
     * @return array
     */
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('List Page'), only: ['index']),
            new Middleware(PermissionMiddleware::using('Add Page'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('Edit Page'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('Delete Page'), only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the page.
     *
     * @param PageDataTable $dataTable
     * @return mixed
     */
    public function index(PageDataTable $dataTable): mixed
    {
        setPageMeta('Pages');
        setPageMeta(__('List Page'));
        // setBreadcrumb([
        //     ['title' => 'Dashboard', 'url' =>route('dashboard')],
        //     ['title' => 'Pages', 'url' => route('pages.index')],
        // ]);

        return $dataTable->render('common.datatable');
    }

    /**
     * Store a newly created page in storage.
     *
     * @param PageRequest $request
     * @return RedirectResponse
     */
    public function store(PageRequest $request): RedirectResponse
    {
        // dd($request->all());

        try {
            $name = $request->title;
            if ($this->pageBuilderService->checkPageNameExist($name)) {
                sendFlash('Page already exist', 'error');
                return back();
            }
            if ($this->pageBuilderService->storeOrUpdate($request)) {
                sendFlash('Successfully Created');
                return redirect(route('admin.pages.index'));
            } else {
                sendFlash('Page created fail!', 'error');
                return back();
            }
        } catch (\Exception $e) {
            logger($e->getMessage());
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * Update the specified page in storage.
     *
     * @param PageRequest $request
     * @param int $id
     * @return RedirectResponse
     */
    public function update(PageRequest $request, int $id): RedirectResponse
    {
    //  dd($request->all());
        try {
            if ($this->pageBuilderService->storeOrUpdate($request, $id)) {
                sendFlash('Successfully update');
                return redirect(route('admin.pages.index'));
            } else {
                sendFlash('Page update fail!', 'error');
                return back();
            }
        } catch (\Exception $e) {
            logger($e);
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * Show the form for creating a new page.
     *
     * @param Request $request
     * @return View
     */
    public function create(Request $request)
    {
        setPageMeta('Create Page');
        $page = null;
        $template = $request->template ?? 'default';

        $templates = Template::query()
            ->latest()
            ->get();



        $templateImageUrls = asset('images/pages/' . $template . '.png');

        $selected_template = Template::query()
            ->where('name', $template)
            ->first();

        config([
            'temp' => [
                'lang' => $this->locale,
                'data' => '',
            ]
        ]);
        $template_name =  $selected_template->slug ?? 'default';
        // Render the default template preview
        $selectedTemplateData = view("admin.page.template.{$template_name}", [
            'templates' => $templates,
            'page' => null, // No page data for create
            'selected_template' => $selected_template,
            'templateImageUrls' => $templateImageUrls,
        ])->render();
        return view('admin.page.create', compact('selectedTemplateData', 'page', 'template_name', 'templates'));
    }

    /**
     * Display the specified page.
     *
     * @param Request $request
     * @param int $id
     * @return View
     */
    public function show(Request $request, int $id): View
    {

        setPageMeta('Edit Page');

        $page = Page::query()
            ->where('id', $id)
            ->with(['template', 'trans' => function ($trans) {
                $trans->where('locale', $this->locale);
            }])->first();

        config([
            'temp' => [
                'lang' => $this->locale,
                'data' => $page,
            ]
        ]);

        return view('admin.page.edit', compact('page'));
    }

    /**
     * Show the form for editing the specified page.
     *
     * @param int $id
     * @return View
     */
    public function edit(int $id): View
    {
        setPageMeta('Edit Page');

        // Fetch the page with its modules and template
        $page = Page::query()
            ->where('id', $id)
            ->with(['page_template', 'page_modules'])
            ->firstOrFail();
        // dd($page);

        $templates = Template::query()
            ->latest()
            ->get();

        $selected_template = Template::query()
            ->find($page->template);

        $template_name = $selected_template->slug;
        $templateImageUrls = asset('images/pages/' . $template_name . '.png');

        $data = [
            'templates'         => $templates,
            'page'              => $page,
            'template_name'     => $template_name,
            'selected_template' => $selected_template,
            'templateImageUrls' => $templateImageUrls
        ];
        $sections = [];
        foreach ($page->page_modules as $module) {
            $sections[$module->name] = $module;
        }
        $sections = (object)$sections;
        $data['sections'] = $sections;
        // Pass the existing page data to the view
        $selectedTemplateData = view("admin.page.template.{$template_name}", $data)->render();


        return view('admin.page.edit', compact('selectedTemplateData', 'page', 'template_name', 'selected_template', 'sections'));
    }

    /**
     * Remove the specified page from storage.
     *
     * @param int $id
     * @return RedirectResponse
     * @throws \Throwable
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->pageBuilderService->delete($id);

            sendFlash(__('Successfully Deleted'));
            return back();
        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * Get page template by name.
     *
     * @param string $name
     * @return View
     */
    public function get_page_template(string $slug)
    {
        setPageMeta('Edit Page');

        $page = null;

        $templates = Template::query()
            ->latest()
            ->get();

        $selected_template = Template::query()
            ->where('slug', $slug)
            ->first();



        config([
            'temp' => [
                'lang' => $this->locale,
                'data' => $page,
                ]
            ]);
            $template_name =  $selected_template->slug ?? 'default';

            $templateImageUrls = asset('images/pages/' . $template_name . '.png');


        return view("admin.page.template.{$template_name}", compact('templates', 'page', 'selected_template', 'templateImageUrls'))->render();
    }

    /**
     * Bulk change status for pages.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function bulk_status_change(Request $request): JsonResponse
    {
        try {
            $userIds = $request->items;
            $status = $request->status;

            if (count($userIds) > 0) {
                $this->pageBuilderService->changeBulkStatus($userIds, $status);
            }

            return $this->responseWithSuccess('Successfully update status', []);
        } catch (\Exception $e) {
            return $this->responseWithError($e->getMessage(), [], 500);
        }
    }
}
