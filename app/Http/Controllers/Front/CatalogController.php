<?php

namespace App\Http\Controllers\Front;

use Illuminate\{
    Http\Request,
};

use App\{
    Models\Item,
    Models\Category,
    Http\Controllers\Controller,
};
use App\Helpers\PriceHelper;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Brand;
use App\Models\ChieldCategory;
use App\Models\Setting;
use App\Models\Subcategory;
use App\Models\CarModel;
use Illuminate\Support\Facades\Session;

class CatalogController extends Controller
{
    public function __construct()
    {
        $this->middleware('localize');
    }

    public function index(Request $request, $lang = 'en')
    {

        // attribute search
        $attr_item_ids = [];
        if ($request->attribute) {
            $attrubutes_get = Attribute::where('name', $request->attribute)->get();
            foreach ($attrubutes_get as $attr_item_id) {
                $attr_item_ids[] = $attr_item_id->item_id;
            }
        }

        $option_attr_ids = [];

        $option_attr_ids = [];
        $option_param = $request->option;

        if ($option_param && (str_starts_with($option_param, '{') || str_starts_with($option_param, '['))) {
            $decoded = json_decode($option_param, true);
            if (isset($decoded['name'])) {
                $option_param = $decoded['name'];
            } elseif (is_array($decoded) && isset($decoded[0]['name'])) {
                $option_param = implode(',', array_column($decoded, 'name'));
            }
        }

        if ($option_param) {
            $option_get = AttributeOption::whereIn('name', explode(',', $option_param))->get();
            foreach ($option_get as $option_attr_id) {
                $option_attr_ids[] = $option_attr_id->attribute_id;
            }
        }


        $option_wise_item_ids = [];
        foreach (Attribute::whereIn('id', $option_attr_ids)->get() as $attr_item_id) {
            $option_wise_item_ids[] = $attr_item_id->item_id;
        }
        $setting = Setting::first();

        $sorting = $request->has('sorting') ? (!empty($request->sorting) ? $request->sorting : null) : null;
        $new = $request->has('new') ? (!empty($request->new) ? 1 : null) : null;
        $feature = $request->has('quick_filter') ? (!empty($request->quick_filter == 'feature') ? 1 : null) : null;
        $top = $request->has('quick_filter') ? (!empty($request->quick_filter == 'top') ? 1 : null) : null;
        $best = $request->has('quick_filter') ? (!empty($request->quick_filter == 'best') ? 1 : null) : null;
        $new = $request->has('quick_filter') ? (!empty($request->quick_filter == 'new') ? 1 : null) : null;
        $brand = $request->has('brand') ? (!empty($request->brand) ? Brand::whereSlug($request->brand)->firstOrFail() : null) : null;
        $search = $request->has('search') ? (!empty($request->search) ? $request->search : null) : null;

        // البحث بالـ category slug الإنجليزي أو العربي
        $category = null;
        if ($request->has('category') && !empty($request->category)) {
            $category = Category::where('slug', $request->category)
                ->orWhere('slug_ar', $request->category)
                ->firstOrFail();
        }
        $subcategory = null;
        if ($request->has('subcategory') && !empty($request->subcategory)) {
            $subcategory = Subcategory::where('slug', $request->subcategory)
                ->orWhere('slug_ar', $request->subcategory)
                ->firstOrFail();
        }
        $childcategory = null;
        if ($request->has('childcategory') && !empty($request->childcategory)) {
            $childcategory = ChieldCategory::where('slug', $request->childcategory)
                ->orWhere('slug_ar', $request->childcategory)
                ->first();
        }
        $subchildcategory = null;
        if ($request->has('subchildcategory') && !empty($request->subchildcategory)) {
            $subchildcategory = \App\Models\SubChildCategory::where('slug', $request->subchildcategory)
                ->orWhere('slug_ar', $request->subchildcategory)
                ->first();
        }
        $grandchildcategory = null;
        if ($request->has('grandchildcategory') && !empty($request->grandchildcategory)) {
            $grandchildcategory = \App\Models\GrandChildCategory::where('slug', $request->grandchildcategory)
                ->orWhere('slug_ar', $request->grandchildcategory)
                ->first();
        }

        $minPrice = $request->has('minPrice') ? (!empty($request->minPrice) ? PriceHelper::convertPrice($request->minPrice) : null) : null;
        $maxPrice = $request->has('maxPrice') ? (!empty($request->maxPrice) ? PriceHelper::convertPrice($request->maxPrice) : null) : null;
        $tag = $request->has('tag') ? (!empty($request->tag) ? $request->tag : null) : null;

        $compatibility_brand_id = $request->has('brand_id') ? $request->brand_id : null;
        $compatibility_model_id = $request->has('car_model_id') ? $request->car_model_id : null;
        $compatibility_year_id = $request->has('year_id') ? $request->year_id : null;

        $items = Item::with('category')
            ->when($category, function ($query, $category) {
                return $query->where('category_id', $category->id);
            })
            ->when($subcategory, function ($query, $subcategory) {
                return $query->where('subcategory_id', $subcategory->id);
            })
            ->when($childcategory, function ($query, $childcategory) {
                return $query->where('childcategory_id', $childcategory->id);
            })
            ->when($subchildcategory, function ($query, $subchildcategory) {
                return $query->where('subchildcategory_id', $subchildcategory->id);
            })
            ->when($grandchildcategory, function ($query, $grandchildcategory) {
                return $query->where('grandchildcategory_id', $grandchildcategory->id);
            })

            ->when($compatibility_brand_id || $compatibility_model_id, function ($query) use ($compatibility_brand_id, $compatibility_model_id, $compatibility_year_id) {
                return $query->whereHas('compatibilities', function ($q) use ($compatibility_brand_id, $compatibility_model_id, $compatibility_year_id) {
                    if ($compatibility_brand_id) {
                        $q->whereHas('carModel', function ($q2) use ($compatibility_brand_id) {
                            $q2->where('brand_id', $compatibility_brand_id);
                        });
                    }
                    if ($compatibility_model_id) {
                        $q->where('car_model_id', $compatibility_model_id);
                    }
                    if ($compatibility_year_id) {
                        $q->where(function ($q3) use ($compatibility_year_id) {
                            $q3->where('year_id', $compatibility_year_id)
                                ->orWhereNull('year_id');
                        });
                    }
                });
            })

            ->when($feature, function ($query) {
                return $query->whereIsType('feature');
            })

            ->when($tag, function ($query, $tag) {
                return $query->where('tags', 'like', '%' . $tag . '%');
            })


            ->when($new, function ($query) {
                return $query->orderby('id', 'desc');
            })
            ->when($top, function ($query) {
                return $query->whereIsType('top');
            })
            ->when($best, function ($query) {
                return $query->whereIsType('best');
            })
            ->when($new, function ($query) {
                return $query->whereIsType('new');
            })

            ->when($brand, function ($query, $brand) {
                return $query->where('brand_id', $brand->id);
            })
            ->when($search, function ($query, $search) {
                return $query->whereStatus(1)->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('part_number', 'like', '%' . $search . '%')
                        ->orWhere('oem_number', 'like', '%' . $search . '%')
                        ->orWhere('vin_compatibility', 'like', '%' . $search . '%');
                });
            })
            ->when($minPrice, function ($query, $minPrice) {
                return $query->where('discount_price', '>=', $minPrice);
            })

            ->when($maxPrice, function ($query, $maxPrice) {
                return $query->where('discount_price', '<=', $maxPrice);
            })

            ->when($sorting, function ($query, $sorting) {
                if ($sorting == 'low_to_high') {
                    return $query->orderby('discount_price', 'asc');
                } else {
                    return $query->orderby('discount_price', 'desc');
                }

            })

            ->when($attr_item_ids, function ($query, $attr_item_ids) {
                return $query->whereIn('id', $attr_item_ids);
            })
            ->when($option_wise_item_ids, function ($query, $option_wise_item_ids) {
                return $query->whereIn('id', $option_wise_item_ids);
            })

            ->where('status', 1)

            ->orderby('id', 'desc')->paginate($setting->view_product);


        $attrubutes_check = [];

        $options = AttributeOption::groupby('name')->select('attribute_id', 'name', 'id', 'keyword')->get();

        foreach ($options as $option) {
            if (!in_array(Attribute::withCount('options')->findOrFail($option->attribute_id)->keyword, $attrubutes_check)) {
                $attrubutes_check[] = Attribute::withCount('options')->findOrFail($option->attribute_id)->keyword;
            }
        }


        $attrubutes = [];

        foreach ($attrubutes_check as $attr_new_get) {
            $attrubutes[] = Attribute::whereKeyword($attr_new_get)->first();
        }

        $blade = 'front.catalog.index';

        if ($request->view_check) {
            Session::put('view_catalog', $request->view_check);

        }

        if (Session::has('view_catalog')) {
            $checkType = Session::get('view_catalog');
            // Migration for old grid9 session to new grid6
            if ($checkType == 'grid9') {
                $checkType = 'grid6';
                Session::put('view_catalog', 'grid6');
            }
            $name_string_count = 55;
        } else {
            Session::put('view_catalog', 'grid');
            $checkType = 'grid';
            $name_string_count = 38;
        }


        if ($request->ajax())
            $blade = 'front.catalog.catalog';

        return view($blade, [
            'attrubutes' => $attrubutes,
            'options' => $options,
            'brand' => $brand,
            'brand' => $brand,
            'brand' => $brand,
            'items' => $items,
            'name_string_count' => $name_string_count,
            'category' => $category,
            'subcategory' => $subcategory,
            'childcategory' => $childcategory,
            'subchildcategory' => $subchildcategory,
            'grandchildcategory' => $grandchildcategory,
            'checkType' => $checkType,
            'brands' => Brand::withCount('items')->whereStatus(1)->get(),
            'categories' => Category::whereStatus(1)->orderby('serial', 'asc')->withCount([
                'items' => function ($query) {
                    $query->where('status', 1);
                }
            ])->get(),
        ]);
    }


    public function viewType($lang, $type)
    {
        Session::put('view_catalog', $type);
        return response()->json($type);
    }


    public function suggestSearch(Request $request, $lang = 'en')
    {
        $category = null;
        if ($request->category) {
            $category = Category::whereSlug($request->category)->first();
        }
        $search = $request->search;
        
        // Smart Guessing for Brands & Models
        $suggested_brands = [];
        $suggested_models = [];
        
        if ($search) {
            $suggested_brands = Brand::where('name', 'like', '%' . $search . '%')->take(2)->get();
            $suggested_models = CarModel::where('name', 'like', '%' . $search . '%')->with('brand')->take(3)->get();
        }

        $items = Item::whereStatus(1)
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('part_number', 'like', '%' . $search . '%')
                      ->orWhere('oem_number', 'like', '%' . $search . '%');
                });
            })
            ->when($category, function ($query, $category) {
                return $query->where('category_id', $category->id);
            })
            ->orderby('id', 'desc')
            ->take(8)
            ->get();

        return view('includes.search_suggest', compact('items', 'search', 'suggested_brands', 'suggested_models'));
    }

}
