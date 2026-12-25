<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\ModelBootHandler;

class FooterLabelContent extends Model
{
    use HasFactory, ModelBootHandler;
    public $translatable = ['name'];
    protected $guarded = ['id'];

    //----------- Const --------------
    public const CONTENT_POSITION_LEFT = 'left';
    public const CONTENT_POSITION_RIGHT = 'right';
    public const CONTENT_POSITION_NONE = 'none';

    //--------- Relationship ---------

    public function page(){
        return $this->belongsTo(Page::class,'page_id','id');
    }
    public function footer_label()
    {
        return $this->belongsTo(FooterLabel::class,'footer_label_id','id');
    }
}
