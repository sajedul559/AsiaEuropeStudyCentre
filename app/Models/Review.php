<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ModelBootHandler;

class Review extends Model
{
    use ModelBootHandler;
    protected $guarded = ['id'];

    protected $appends = ['reviewer_image_url'];


    const IS_APPROVED = 1;
    const IS_NOT_APPROVED = 0;

    public const FILE_STORE_PATH    = 'reviews';

    public function model()
    {
        return $this->morphTo('model_type', 'model_id');
    }

    // users relationship
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeNotApproved($query)
    {
        return $query->where('is_approved', false);
    }


    public function getReviewerImageUrlAttribute()
    {
        return getStorageImage($this->reviewer_image);
    }
}
