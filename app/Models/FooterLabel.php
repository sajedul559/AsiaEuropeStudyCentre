<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\ModelBootHandler;

class FooterLabel extends Model
{
    use HasFactory, ModelBootHandler;
    public $translatable = ['name'];
    protected $guarded = ['id'];
    protected $fillable = ['name', 'slug', 'status'];
    //------- Relationship ----------
    public function footer_label_contents()
    {
        return $this->hasMany(FooterLabelContent::class,'footer_label_id','id');
    }
}
