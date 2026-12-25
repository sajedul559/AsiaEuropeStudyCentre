<?php

namespace App\Traits;

use App\Models\PageModule;

trait JsonStringifyTrait
{
    protected static function boot()
    {
        parent::boot();

        // Event listener for retrieving the model
        static::retrieved(function ($model) {
            if(get_class($model) == PageModule::class){
                $model->jsonDecodeData();
            }
        });

        // Event listener for saving the model
        static::saving(function ($model) {
            if(get_class($model) == PageModule::class){
                $model->jsonEncodeData();
            }
        });
    }

    protected function jsonDecodeData()
    {
        $this->contents = json_decode($this->contents);
    }

    protected function jsonEncodeData()
    {
        $this->contents = json_encode($this->contents);
    }
}
