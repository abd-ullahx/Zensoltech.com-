<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    //
    protected $table = 'blogs';

    protected $fillable = [

    'meta_title',
    'meta_description',
    'meta_keywords',
    'schema',

    'title',
    'slug',
    'content',
    'description',
    'related_articles',
    'image',
    'image_alt',
    'category',
    'status'
    ];
}
