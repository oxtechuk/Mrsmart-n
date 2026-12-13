<?php

namespace App\Models;

use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{

    protected $fillable = ['category_id', 'subcategory_id', 'childcategory_id', 'subchildcategory_id', 'grandchildcategory_id', 'brand_id', 'name', 'name_ar', 'slug', 'slug_ar', 'sku', 'part_number', 'oem_number', 'vin_compatibility', 'tags', 'video', 'video_type', 'sort_details', 'sort_details_ar', 'specification_name', 'specification_description', 'is_specification', 'details', 'details_ar', 'photo', 'thumbnail', 'discount_price', 'previous_price', 'stock', 'meta_keywords', 'meta_description', 'status', 'is_type', 'tax_id', 'date', 'item_type', 'file', 'link', 'file_type', 'license_name', 'license_key', 'affiliate_link', "seller_id", 'estimated_delivery', 'shipped_from', 'delivery_partners', 'highlighted_features', 'sold_by_store', 'custom_return_policy', 'sale_price_start_date', 'sale_price_end_date'];

    protected $casts = [
        'delivery_partners' => 'array',
        'highlighted_features' => 'array',
        'sale_price_start_date' => 'datetime',
        'sale_price_end_date' => 'datetime',
    ];

    public function getDiscountPriceAttribute($value)
    {
        if (request()->is('admin/*') || request()->routeIs('back.*')) {
            return $value;
        }

        if ($this->sale_price_start_date && $this->sale_price_end_date) {
            $now = now();
            if (!$now->between($this->sale_price_start_date, $this->sale_price_end_date)) {
                return $this->attributes['previous_price'] ?: $value;
            }
        }
        return $value;
    }

    public function getPreviousPriceAttribute($value)
    {
        if (request()->is('admin/*') || request()->routeIs('back.*')) {
            return $value;
        }

        if ($this->sale_price_start_date && $this->sale_price_end_date) {
            $now = now();
            if (!$now->between($this->sale_price_start_date, $this->sale_price_end_date)) {
                return null;
            }
        }
        return $value;
    }

    public function getNameAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() == 'ar') {
            return $this->name_ar ?: $value;
        }
        return $value;
    }

    /**
     * إرجاع الـ slug الصحيح حسب اللغة الحالية (للـ frontend فقط)
     */
    public function getSlugAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() === 'ar') {
            return $this->attributes['slug_ar'] ?: $value;
        }
        return $value;
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category')->withDefault();
    }

    public function subcategory()
    {
        return $this->belongsTo('App\Models\Subcategory')->withDefault();
    }

    public function subchildcategory()
    {
        return $this->belongsTo('App\Models\SubChildCategory', 'subchildcategory_id')->withDefault();
    }

    public function grandchildcategory()
    {
        return $this->belongsTo('App\Models\GrandChildCategory', 'grandchildcategory_id')->withDefault();
    }

    public function childcategory()
    {
        return $this->belongsTo('App\Models\ChieldCategory')->withDefault();
    }

    public function brand()
    {
        return $this->belongsTo('App\Models\Brand')->withDefault();
    }

    public function campaigns()
    {
        return $this->hasMany('App\Models\CampaignItem');
    }

    public function tax()
    {
        return $this->belongsTo('App\Models\Tax')->withDefault();
    }

    public function attributes()
    {
        return $this->hasMany('App\Models\Attribute');
    }

    public function galleries()
    {
        return $this->hasMany('App\Models\Gallery');
    }

    public function reviews()
    {
        return $this->hasMany('App\Models\Review');
    }

    public function compatibilities()
    {
        return $this->hasMany('App\Models\Compatibility');
    }

    public static function taxCalculate($item)
    {
        if ($item->tax) {
            $price = $item->discount_price;
            $percentage = $item->tax->value;
            $tax = ($price * $percentage) / 100;
            return $tax;
        } else {
            return 0;
        }

    }




    public function getWishlistItemId()
    {
        return Wishlist::whereItemId($this->id)->first()->id;
    }


    public function user()
    {
        return $this->belongsTo('App\Models\User', 'vendor_id')->withDefault();
    }


    public function is_stock()
    {
        $item = $this;
        // license product stock check------------
        if ($item->item_type == 'license') {
            if ($item->license_key) {
                $lisense_key = json_decode($item->license_key, true);
                if (count($lisense_key) > 0) {
                    return true;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }

        // digital product stock check-------------

        if ($item->item_type == 'digital') {
            return true;
        }
        if ($item->item_type == 'affiliate') {
            return true;
        }

        // physical product stock check

        if ($item->item_type == 'normal') {
            // Priority: Check if any variation has stock for variable products
            if ($item->is_type == 'variable') {
                foreach ($item->attributes()->get() as $attr) {
                    foreach ($attr->options as $opt) {
                        if ($opt->stock != 0) return true;
                    }
                }
                // If we reach here and no stock was found in any option, return false
                return false;
            }

            // Fallback: Check main stock field (for simple products or legacy data)
            if ($item->stock == -1) return true;
            if ($item->stock === null || $item->stock === '') return false;
            return (int)$item->stock > 0;
        }

    }

}
