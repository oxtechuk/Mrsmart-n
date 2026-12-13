<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeCutomize extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'hero_banner',
        'banner_first',
        'banner_secend',
        'banner_third',
        'popular_category',
        'two_column_category',
        'feature_category',
        'home_page4',
        'home_4_popular_category',
        'hero_banner_ar',
        'banner_first_ar',
        'banner_secend_ar',
        'banner_third_ar',
        'home_page4_ar',
        'campaign_banner',
        'campaign_banner_ar',
        'search_banner',
        'search_banner_ar',
        'custom_sections',
        'top_header',
        'top_header_ar',
        'popup',
        'popup_ar',
    ];
}
