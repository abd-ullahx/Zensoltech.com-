<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqSchema extends Model
{
    use HasFactory;

    protected $table = 'faq_schemas';

    protected $fillable = [
        'page',
        'is_enabled',
        'custom_schema',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];
}
