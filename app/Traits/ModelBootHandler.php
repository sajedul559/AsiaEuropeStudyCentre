<?php

namespace App\Traits;

use App\Models\Review;

trait ModelBootHandler
{
    public static function booted()
    {
        parent::boot();

        static::creating(function($model){
            $model->created_by = auth()->id() ?? null;
        });

        static::updating(function($model){
            $model->updated_by = auth()->id() ?? null;
        });

        static::deleted(function ($model) {
            try {
                // Example: Delete associated files
                $fileFields = ['image', 'avatar', 'banner', 'file', 'video', 'thumbnail'];
                foreach ($fileFields as $field) {
                    if ($model->{$field}) {
                        deleteFileFromStorage($model->{$field});
                    }
                }

                // id model is Review
                if(get_class($model) == Review::class) {
                    // delete reviewer image from storage
                    deleteFileFromStorage($model?->reviewer_image);
                }
            } catch (\Throwable $th) {
                throw $th;
            }
        });
    }
}
