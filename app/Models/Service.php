<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    //
    protected $table = 'services';

    protected $fillable = [

        // Digital Marketing
        'hero_desc_digital',
        'services_desc_digital',
        'choose_desc_digital',
        'card_desc_1',
        'card_desc_2',
        'card_desc_3',
        'card_desc_4',
        'card_desc_5',
        'card_desc_6',

        'review_desc_digital',
        'review_title_1',
        'review_subtitle_1',
        'review_desc_1',
        'review_title_2',
        'review_subtitle_2',
        'review_desc_2',
        'review_title_3',
        'review_subtitle_3',
        'review_desc_3',

        'cta_text',

        'step_desc_1',
        'step_desc_2',
        'step_desc_3',
        'step_desc_4',
        'step_desc_5',

        // Artificial Intelligence
        'hero_desc_AI',
        'services_desc_AI',
        'choose_desc_AI',
        'ai_card_desc_1',
        'ai_card_desc_2',
        'ai_card_desc_3',
        'ai_card_desc_4',
        'ai_card_desc_5',
        'ai_card_desc_6',

        'review_desc_AI',
        'ai_review_title_1',
        'ai_review_subtitle_1',
        'ai_review_desc_1',
        'ai_review_title_2',
        'ai_review_subtitle_2',
        'ai_review_desc_2',
        'ai_review_title_3',
        'ai_review_subtitle_3',
        'ai_review_desc_3',

        'ai_cta_text',

        'ai_step_desc_1',
        'ai_step_desc_2',
        'ai_step_desc_3',
        'ai_step_desc_4',
        'ai_step_desc_5',

        // Software Development
        'hero_desc_SD',
        'services_desc_SD',
        'choose_desc_SD',
        'sd_card_desc_1',
        'sd_card_desc_2',
        'sd_card_desc_3',
        'sd_card_desc_4',
        'sd_card_desc_5',
        'sd_card_desc_6',

        'review_desc_SD',
        'sd_review_title_1',
        'sd_review_subtitle_1',
        'sd_review_desc_1',
        'sd_review_title_2',
        'sd_review_subtitle_2',
        'sd_review_desc_2',
        'sd_review_title_3',
        'sd_review_subtitle_3',
        'sd_review_desc_3',

        'sd_cta_text',

        'sd_step_desc_1',
        'sd_step_desc_2',
        'sd_step_desc_3',
        'sd_step_desc_4',
        'sd_step_desc_5',
    ];
}
