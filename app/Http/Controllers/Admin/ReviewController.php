<?php

namespace App\Http\Controllers\Admin;

use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use App\Services\Admin\ReviewService;
use App\Http\Requests\Admin\ReviewRequest;
use App\Http\Controllers\Controller;
use App\DataTables\ReviewDataTable;

class ReviewController extends Controller implements HasMiddleware
{
    protected $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Provides middleware configurations for various page-related actions.
     *
     * @return array
     */
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('List Review'), only: ['index']),
            new Middleware(PermissionMiddleware::using('Add Review'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('Edit Review'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('Delete Review'), only: ['destroy']),
        ];
    }


    public function index(ReviewDataTable $dataTable)
    {
        setPageMeta(__('Review List'));
        setBreadcrumb([
            ['title' => 'Dashboard', 'url' =>route('dashboard')],
            ['title' => 'Reviews', 'url' => route('admin.reviews.index')],
        ]);
        return $dataTable->render('common.datatable');
    }

    public function create()
    {
        setPageMeta(__('Create Review'));
        setBreadcrumb([
            ['title' => 'Dashboard', 'url' =>route('dashboard')],
            ['title' => 'Reviews', 'url' => route('admin.reviews.index')],
            ['title' => 'Create', 'url' => route('admin.reviews.create')],
        ]);
        return view('admin.review.create');
    }

    public function store(ReviewRequest $request) // Use Request class
    {
        try {
            $this->reviewService->createOrUpdateHandler($request);

            sendFlash(__('Successfully Created'));
            return redirect()->route('admin.reviews.index');
        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }

    public function edit($id)
    {
      setPageMeta(__('Edit Review'));
      setBreadcrumb([
        ['title' => 'Dashboard', 'url' =>route('dashboard')],
        ['title' => 'Reviews', 'url' => route('admin.reviews.index')],
        ['title' => 'Edit', 'url' => route('admin.reviews.edit',$id)],
    ]);
      $review = $this->reviewService->get($id);
      return view('admin.review.edit', compact('review'));
    }

    public function update(ReviewRequest $request, $id)
    {
      try {
        $this->reviewService->createOrUpdateHandler($request, $id);

        sendFlash(__('Successfully Updated'));
        return redirect()->route('admin.reviews.index');
      } catch (\Exception $e) {
        sendFlash(__($e->getMessage()), 'error');
        return back();
      }
    }

    public function destroy($id)
    {
        $response = $this->reviewService->delete($id);

        if(optional($response)->status == 'success'){
            sendFlash(__(optional($response)->message));
            return redirect()->route('admin.reviews.index');
        }else{
            sendFlash(__(optional($response)->message));
            return redirect()->route('admin.reviews.index');
        }
    }

    public function bulk_destroy(Request $request)
    {
        try {
            $reviewIds = explode(",", $request->id);

            if (count($reviewIds) > 0) {
                $this->reviewService->bulkDeleteReviews($reviewIds);
            }

            sendFlash(__('Successfully Deleted'));
            return back();
        } catch (\Exception $e) {
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }
}
