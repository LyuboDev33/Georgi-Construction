<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
     protected $fillable = [

        'blog_name',
        'blog_slug',
        'blog_content',

        'blog_image',
        'blog_gallery',

        'author_id',

    ];
}
