<?php

namespace App\Http\Controllers\Admin;

use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Http\Request;
use App\Services\Admin\FooterContentService;
use App\Models\Template;
use App\Models\Page;
use App\Models\FooterLabelContent;
use App\Models\FooterLabel;
use App\Http\Requests\FooterContentRequest;
use App\Http\Controllers\Controller;
use App\DataTables\Footer\FooterContentDataTable;

class FooterContentController extends Controller
{
    protected $footerContentService;

  public function __construct(FooterContentService $footerContentService)

    {
        $this->footerContentService = $footerContentService;

    }
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('List Footer Content'), only: ['index']),
            new Middleware(PermissionMiddleware::using('Add Footer Content'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('Edit Footer Content'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('Delete Footer Content'), only: ['destroy']),
        ];
    }

    public function index(FooterContentDataTable $dataTable)
    {

        setPageMeta('List Footer Content');
        return $dataTable->render('admin.footer-content.index');
    }

    public function create()
    {
        setPageMeta('Create Footer Content');
        $footer_labels = FooterLabel::latest()->select(['id','name'])->where('status',STATUS_ACTIVE)->get();
        $pages = Page::latest()->select(['id','title'])->published()->get();
        return view('admin.footer-content.create', compact('footer_labels','pages'));
    }



    public function store(FooterContentRequest $request)
    {
        $data = $request->validated();
        // dd($data);
        $this->footerContentService->storeOrUpdate($request);
        $notify[] = ['success', ' Create successful'];
        return redirect()->route('admin.footer-contents.index')->withNotify($notify);
    }


    public function edit($id)
    {
        setPageMeta(" Edit Footer Content");

        $footer_content = FooterLabelContent::latest()->find($id);
        $footer_labels = FooterLabel::latest()->select(['id','name'])->where('status',STATUS_ACTIVE)->get();
        $pages = Page::latest()->select(['id','title'])->published()->get();

        return view('admin.footer-content.edit',
            compact('footer_content', 'footer_labels','pages')
        );
    }


    public function update(FooterContentRequest $request, $id)
    {

        $data = $request->validated();
        // dd($data);
        try {
            $this->footerContentService->storeOrUpdate($request, $id);

            sendFlash('Successful updated.');
            return redirect()->route('admin.footer-contents.index');
        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    public function destroy($id)
    {

        try {
            $this->footerContentService->delete($id);

            sendFlash('Successful deleted.');
            return back();
        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    public function getTemplate($id)
    {
        $template_name = Template::find($id)->slug;
        return view('admin.templates.' . $template_name);
    }
}
