<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\JsonStringifyTrait;

class PageModule extends Model
{
    use JsonStringifyTrait;
    protected $guarded = ['id'];
    use HasFactory;
    protected $casts=['contents' => 'array'];
    CONST ACTIVE = 1;
    CONST IN_ACTIVE = 0;
    public function page(){
        return $this->belongsTo(Page::class, 'page_id');
    }
}
