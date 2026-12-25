<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Page extends Model
{
    protected $guarded = ['id'];
    use HasFactory;
    const PUBLISH_PAGE = 'publish';
    // const PRIVATE_PAGE = 'private';
    const DRAFT_PAGE = 'draft';
    const FILE_STORE_PATH = 'pages';

    const SECTION_ACTIVE = 'active';
    const SECTION_INACTIVE = 'inactive';
    public function page_modules()
    {
        return $this->hasMany(PageModule::class);
    }

    // template
    public function page_template(){
        return $this->belongsTo(Template::class, 'template', 'id');
    }

    // ================== scopes =================>
    // get published
    public function scopePublished($query){
        return $query->where('status', self::PUBLISH_PAGE);
    }
    // ================== scopes =================>

}
