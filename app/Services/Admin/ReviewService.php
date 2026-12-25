<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Auth;
use App\Services\BaseService;
use App\Models\Review;


class ReviewService extends BaseService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $review = new Review();
        parent::__construct($review);
    }

    public function createOrUpdateHandler($request, $id = null)
    {
        $data = $request->all();

        if ($id) {
            // Update existing review
            $review = $this->model::findOrFail($id);
        } else {
            // Create new review
            $review = new Review();
            $data['created_by'] = Auth::id();
        }

        $review->name                   = isset($data['name']) ? $data['name'] : '';
        $review->title                  = isset($data['title']) ? $data['title'] : '';
        $review->review_text            = isset($data['review_text']) ? $data['review_text'] : '';
        $review->star_rating            = isset($data['star_rating']) ? $data['star_rating'] : '';
        $review->designation            = isset($data['designation']) ? $data['designation'] : '';
        $review->review_date            = isset($data['review_date']) ? \Carbon\Carbon::parse($data['review_date'])->format('Y-m-d') : '';
        $review->is_approved            = isset($data['is_approved']) ? $data['is_approved'] : 0;
        $review->updated_by             = Auth::id();

        // Upload reviewer image if provided
        if (isset($data['reviewer_image']) && $data['reviewer_image'] != null) {
            $review->reviewer_image = $this->fileUploadService->uploadFile($request, 'reviewer_image', Review::FILE_STORE_PATH, $review->reviewer_image);
        }

        $review->save();

        return $review;
    }
    public function bulkDeleteReviews($reviewIds)
    {
        try {
            // Fetch reviews and force delete them in bulk
            $this->model::whereIn('id', $reviewIds)->forceDelete();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
     public function delete($reviewId)
    {
        try {
            // Fetch reviews and force delete them in bulk
            $this->model::findOrFail($reviewId)->forceDelete();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getMainPageReviews($limit = null)
    {
        try{
            $reviews = $this->model
                ->latest()
                ->approved();
            if($limit){
                $reviews = $reviews->limit($limit);
            }
            return $reviews->get();
        }
        catch(\Exception $ex){
            return [];
        }
    }
}
