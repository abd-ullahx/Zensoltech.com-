<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Home extends Model
{
    //
    protected $table = 'home';

    protected $fillable = [

        // HERO
        'hero_description',

        // SERVICES
        'services_description',
        'ai_description',
        'ai_bottom_text',
        'marketing_description',
        'marketing_bottom_text',
        'development_description',
        'development_bottom_text',

        // ABOUT
        'about_description',
        'about_content',

        // WHY CHOOSE
        'why_choose_description',
        'feature_desc_1',
        'feature_desc_2',
        'feature_desc_3',
        'feature_desc_4',

        // REVIEW
        'review_title_1',
        'review_desc_1',
        'review_title_2',
        'review_desc_2',
        'review_title_3',
        'review_desc_3',

        // PROCESS
        'process_description',
        'step_desc_1',
        'step_desc_2',
        'step_desc_3',
        'step_desc_4',
        'step_desc_5',

        // CERTIFICATES
        'certificates_text',

        // CTA
        'cta_text',
    ];
}
