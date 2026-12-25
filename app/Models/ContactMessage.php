<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'country',
        'intake',
        'preferred_course',
        'message',
    ];
}
