<?php

namespace App\Http\Controllers\Front;

use Illuminate\{
Http\Request,
Support\Facades\Session
};

use App\{
Models\Item,
Models\Setting,
Models\Subscriber,
Helpers\EmailHelper,
Http\Controllers\Controller,
Http\Requests\ReviewRequest,
Http\Requests\SubscribeRequest,
Repositories\Front\FrontRepository
};
use App\Jobs\EmailSendJob;
use App\Models\Brand;
use App\Models\Menu;
use App\Models\CampaignItem;
use App\Models\Category;
use App\Models\Fcategory;
use App\Models\HomeCutomize;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Models\Post;
use App\Models\Service;
use App\Models\Slider;
use App\Models\TrackOrder;
use App\Models\Language;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Cache;

class FrontendController extends Controller
{

    /**
     * Constructor Method.
     *
     * @param  \App\Repositories\Front\FrontRepository $repository
     *
     */
    protected $repository;
    public function __construct(FrontRepository $repository)
    {
        $this->repository = $repository;
        $setting = Setting::first();
        if ($setting->recaptcha == 1) {
            Config::set('captcha.sitekey', $setting->google_recaptcha_site_key);
            Config::set('captcha.secret', $setting->google_recaptcha_secret_key);
        }

        $this->middleware('localize');
    }

    // -------------------------------- HOME ----------------------------------------

    public function index($lang = 'en')
    {
        $current_lang_code = app()->getLocale();
        $cache_key = 'homepage_data_' . $current_lang_code;

        return Cache::remember($cache_key, 3600, function () use ($current_lang_code) {
            $setting = Setting::first();
            $home_customize = HomeCutomize::first();

        // feature category
        $feature_category_ids = json_decode($home_customize->feature_category, true);
        $feature_category_title = isset($feature_category_ids['feature_title']) ? $feature_category_ids['feature_title'] : '';
        $feature_category = [];
        for ($i = 1; $i <= 4; $i++) {
            if (isset($feature_category_ids['category_id' . $i]) && !in_array($feature_category_ids['category_id' . $i], $feature_category)) {
                if ($feature_category_ids['category_id' . $i]) {
                    $feature_category[] = $feature_category_ids['category_id' . $i];
                }
            }
        }

        $feature_categories = [];
        foreach ($feature_category as $key => $cat) {
            $feature_categories[] = Category::findOrFail($cat);
        }

        $feature_category_items = [];
        if (count($feature_categories)) {
            $index = 0;
            foreach ($feature_categories as $key => $data) {
                if ($data->id == $feature_category_ids['category_id1']) {
                    $index = $key;
                }
            }

            $category = $feature_categories[$index]->id;
            $subcategory = isset($feature_category_ids['subcategory_id1']) ? $feature_category_ids['subcategory_id1'] : null;
            $childcategory = isset($feature_category_ids['childcategory_id1']) ? $feature_category_ids['childcategory_id1'] : null;

            $feature_category_items = Item::when($category, function ($query, $category) {
                return $query->where('category_id', $category);
            })
                ->when($subcategory, function ($query, $subcategory) {
                return $query->where('subcategory_id', $subcategory);
            })
                ->when($childcategory, function ($query, $childcategory) {
                return $query->where('childcategory_id', $childcategory);
            })
                ->whereStatus(1)->take(10)->orderby('id', 'desc')->get();
        }


        // feature category end
        $home_customize = HomeCutomize::first();
        // popular category

        $popular_category_ids = json_decode($home_customize->popular_category, true);
        $popular_category_title = isset($popular_category_ids['popular_title']) ? $popular_category_ids['popular_title'] : '';

        $popular_category = [];
        for ($i = 1; $i <= 4; $i++) {
            if (isset($popular_category_ids['category_id' . $i]) && !in_array($popular_category_ids['category_id' . $i], $popular_category)) {
                if ($popular_category_ids['category_id' . $i]) {
                    $popular_category[] = $popular_category_ids['category_id' . $i];
                }
            }
        }
        $popular_categories = [];
        foreach ($popular_category as $key => $cat) {
            $popular_categories[] = Category::findOrFail($cat);
        }

        $popular_category_items = [];

        if (count($popular_categories) > 0) {
            $index = 0;
            foreach ($popular_categories as $key => $data) {
                if (isset($popular_category_ids['category_id1']) && $data->id == $popular_category_ids['category_id1']) {
                    $index = $key;
                }
            }
            $pupular_cateogry_home4 = null;
            if ($setting->theme == 'theme4') {
                $pupular_cateogries_home4 = json_decode($home_customize->home_4_popular_category, true);
                $pupular_cateogry_home4 = [];
                foreach ($pupular_cateogries_home4 as $home4category) {
                    $pupular_cateogry_home4[] = Category::with('items')->findOrFail($home4category);
                }
            }

            // dd($pupular_cateogry_home4);
            $category = $popular_categories[$index]->id;
            $subcategory = isset($popular_category_ids['subcategory_id1']) ? $popular_category_ids['subcategory_id1'] : null;
            $childcategory = isset($popular_category_ids['childcategory_id1']) ? $popular_category_ids['childcategory_id1'] : null;

            $popular_category_items = Item::when($category, function ($query, $category) {
                return $query->where('category_id', $category);
            })
                ->when($subcategory, function ($query, $subcategory) {
                return $query->where('subcategory_id', $subcategory);
            })
                ->when($childcategory, function ($query, $childcategory) {
                return $query->where('childcategory_id', $childcategory);
            })
                ->whereStatus(1)->get();
        }


        // two column category
        $two_column_category_ids = json_decode($home_customize->two_column_category, true);

        $two_column_category = [];
        for ($i = 1; $i <= 3; $i++) {
            if (isset($two_column_category_ids['category_id' . $i]) && !in_array($two_column_category_ids['category_id' . $i], $two_column_category)) {
                if ($two_column_category_ids['category_id' . $i]) {
                    $two_column_category[] = $two_column_category_ids['category_id' . $i];
                }
            }
        }

        $two_column_categories = Category::whereStatus(1)->whereIn('id', $two_column_category)->orderby('id', 'desc')->get();

        $two_column_category_items1 = [];
        if (isset($two_column_category_ids['category_id1']) && $two_column_category_ids['category_id1']) {
            $two_column_category_items1 = Item::where('category_id', $two_column_category_ids['category_id1'])->orderby('id', 'desc')->whereStatus(1)->take(10)->get();
        }
        if (isset($two_column_category_ids['subcategory_id1']) && $two_column_category_ids['subcategory_id1']) {
            $two_column_category_items1 = Item::where('subcategory_id', $two_column_category_ids['subcategory_id1'])->whereStatus(1)->where('category_id', $two_column_category_ids['category_id1'])->orderby('id', 'desc')->take(10)->get();
        }
        if (isset($two_column_category_ids['childcategory_id1']) && $two_column_category_ids['childcategory_id1']) {
            $two_column_category_items1 = Item::where('childcategory_id', $two_column_category_ids['childcategory_id1'])->whereStatus(1)->where('category_id', $two_column_category_ids['category_id1'])->orderby('id', 'desc')->take(10)->get();
        }

        $two_column_category_items2 = [];
        if (isset($two_column_category_ids['category_id2']) && $two_column_category_ids['category_id2']) {
            $two_column_category_items2 = Item::where('category_id', $two_column_category_ids['category_id2'])->orderby('id', 'desc')->whereStatus(1)->take(10)->get();
        }
        if (isset($two_column_category_ids['subcategory_id2']) && $two_column_category_ids['subcategory_id2']) {
            $two_column_category_items2 = Item::where('subcategory_id', $two_column_category_ids['subcategory_id2'])->whereStatus(1)->where('category_id', $two_column_category_ids['category_id2'])->orderby('id', 'desc')->take(10)->get();
        }
        if (isset($two_column_category_ids['childcategory_id2']) && $two_column_category_ids['childcategory_id2']) {
            $two_column_category_items2 = Item::where('childcategory_id', $two_column_category_ids['childcategory_id2'])->whereStatus(1)->where('category_id', $two_column_category_ids['category_id2'])->orderby('id', 'desc')->take(10)->get();
        }

        $two_column_category_items3 = [];
        if (isset($two_column_category_ids['category_id3'])) {
            if (isset($two_column_category_ids['category_id3']) && $two_column_category_ids['category_id3']) {
                $two_column_category_items3 = Item::where('category_id', $two_column_category_ids['category_id3'])->orderby('id', 'desc')->whereStatus(1)->take(10)->get();
            }
            if (isset($two_column_category_ids['subcategory_id3']) && $two_column_category_ids['subcategory_id3']) {
                $two_column_category_items3 = Item::where('subcategory_id', $two_column_category_ids['subcategory_id3'])->whereStatus(1)->where('category_id', $two_column_category_ids['category_id3'])->orderby('id', 'desc')->take(10)->get();
            }
            if (isset($two_column_category_ids['childcategory_id3']) && $two_column_category_ids['childcategory_id3']) {
                $two_column_category_items3 = Item::where('childcategory_id', $two_column_category_ids['childcategory_id3'])->whereStatus(1)->where('category_id', $two_column_category_ids['category_id3'])->orderby('id', 'desc')->take(10)->get();
            }
        }




        $two_column_categoriess = [];
        foreach ($two_column_categories as $key => $two_category) {
            if ($key == 0) {
                $two_column_categoriess[$key]['name'] = $two_category;
                $two_column_categoriess[$key]['items'] = $two_column_category_items1;
            }
            elseif ($key == 1) {
                $two_column_categoriess[$key]['name'] = $two_category;
                $two_column_categoriess[$key]['items'] = $two_column_category_items2;
            }
            else {
                $two_column_categoriess[$key]['name'] = $two_category;
                $two_column_categoriess[$key]['items'] = $two_column_category_items3;
            }
        }


        if ($setting->theme == 'theme1') {
            $sliders = Slider::where('home_page', 'theme1')->get();
        }
        elseif ($setting->theme == 'theme2') {
            $sliders = Slider::where('home_page', 'theme2')->get();
        }
        elseif ($setting->theme == 'theme3') {
            $sliders = Slider::where('home_page', 'theme3')->get();
        }
        else {
            $sliders = Slider::where('home_page', 'theme4')->get();
        }


        // {"title1":"Watchtt","subtitle1":"50% OFF","url1":"#","title2":"Man","subtitle2":"40% OFF","url2":"#","img1":"1637766462banner-h2-4-1.jpeg","img2":"1637766420banner-h2-4-1.jpeg"}

        // Check current language
        $current_lang = Language::where('name', App::getLocale())->first();
        $is_arabic = $current_lang && $current_lang->rtl == 1;

        $hero_banner_data = ($is_arabic && $home_customize->hero_banner_ar && $home_customize->hero_banner_ar != '[]') ? $home_customize->hero_banner_ar : $home_customize->hero_banner;
        $banner_first_data = ($is_arabic && $home_customize->banner_first_ar && $home_customize->banner_first_ar != '[]') ? $home_customize->banner_first_ar : $home_customize->banner_first;
        $banner_secend_data = ($is_arabic && $home_customize->banner_secend_ar && $home_customize->banner_secend_ar != '[]') ? $home_customize->banner_secend_ar : $home_customize->banner_secend;
        $banner_third_data = ($is_arabic && $home_customize->banner_third_ar && $home_customize->banner_third_ar != '[]') ? $home_customize->banner_third_ar : $home_customize->banner_third;
        $home_page4_banner_data = ($is_arabic && $home_customize->home_page4_ar && $home_customize->home_page4_ar != '[]') ? $home_customize->home_page4_ar : $home_customize->home_page4;
        $campaign_banner_data = ($is_arabic && $home_customize->campaign_banner_ar && $home_customize->campaign_banner_ar != '[]') ? $home_customize->campaign_banner_ar : $home_customize->campaign_banner;
        $search_banner_data = ($is_arabic && $home_customize->search_banner_ar && $home_customize->search_banner_ar != '[]') ? $home_customize->search_banner_ar : $home_customize->search_banner;

            return view('front.index', [
                'hero_banner' => $hero_banner_data != '[]' ? json_decode($hero_banner_data, true) : null,
                'banner_first' => json_decode($banner_first_data, true),
                'sliders' => $sliders,
                'campaign_items' => CampaignItem::with('item')->whereStatus(1)->whereIsFeature(1)->orderby('id', 'desc')->get(),
                'services' => Service::orderby('id', 'desc')->get(),
                'posts' => Post::with('category')->orderby('id', 'desc')->take(8)->get(),
                'banner_secend' => json_decode($banner_secend_data, true),
                'banner_third' => json_decode($banner_third_data, true),
                'brands' => Brand::whereStatus(1)->whereIsPopular(1)->get(),
                'products' => Item::with('category')->whereStatus(1)->get(), // Fixed missing get() and added eager loading
                'home_page4_banner' => json_decode($home_page4_banner_data, true),
                'campaign_banner' => json_decode($campaign_banner_data, true),
                'search_banner' => json_decode($search_banner_data, true),
                'pupular_cateogry_home4' => isset($pupular_cateogry_home4) ? $pupular_cateogry_home4 : [],
                // feature category
                'feature_category_items' => $feature_category_items,
                'feature_categories' => $feature_categories,
                'feature_category_title' => $feature_category_title,

                // feature category
                'popular_category_items' => $popular_category_items,
                'popular_categories' => $popular_categories,
                'popular_category_title' => $popular_category_title,

                // two column category
                'two_column_categoriess' => $two_column_categoriess,
                'custom_sections' => json_decode($home_customize->custom_sections, true) ?? [],

            ])->render(); // Render to cache the full HTML fragment
        });
    }



    public function review_submit()
    {
        return view('back.overlay.index');
    }

    public function slider_o_update(Request $request)
    {
        $setting = Setting::find(1);
        $setting->overlay = $request->slider_overlay;
        $setting->save();
        return redirect()->back();
    }


    public function product($lang, $slug)
    {
        // البحث بـ slug الإنجليزي أو العربي
        $item = Item::with('category')
            ->whereStatus(1)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                  ->orWhere('slug_ar', $slug);
            })
            ->firstOrFail();

        $video = explode('=', $item->video);
        return view('front.catalog.product', [
            'item'          => $item,
            'reviews'       => $item->reviews()->where('status', 1)->paginate(3),
            'galleries'     => $item->galleries,
            'video'         => $item->video ? end($video) : '',
            'sec_name'      => isset($item->specification_name) ? json_decode($item->specification_name, true) : [],
            'sec_details'   => isset($item->specification_description) ? json_decode($item->specification_description, true) : [],
            'attributes'    => $item->attributes,
            'related_items' => $item->category->items()->whereStatus(1)->where('id', '!=', $item->id)->take(8)->get()->count() > 0
                ? $item->category->items()->whereStatus(1)->where('id', '!=', $item->id)->take(8)->get()
                : Item::whereStatus(1)->where('id', '!=', $item->id)->take(8)->get(),
            'bought_together' => $item->subcategory_id
                ? Item::whereStatus(1)->where('subcategory_id', $item->subcategory_id)->where('id', '!=', $item->id)->inRandomOrder()->take(3)->get()
                : Item::whereStatus(1)->where('id', '!=', $item->id)->inRandomOrder()->take(3)->get(),
            // SEO alternates
            'slug_en' => $item->attributes['slug'] ?? $item->slug,
            'slug_ar' => $item->attributes['slug_ar'] ?? null,
        ]);
    }



    public function brands($lang = 'en')
    {
        if (Setting::first()->is_brands == 0) {
            return back();
        }
        return view('front.brand', [
            'brands' => Brand::whereStatus(1)->get()
        ]);
    }


    public function blog(Request $request, $lang = 'en')
    {

        $tagz = '';
        $tags = null;
        $name = Post::pluck('tags')->toArray();
        foreach ($name as $nm) {
            $tagz .= $nm . ',';
        }
        $tags = array_unique(explode(',', $tagz));

        if (Setting::first()->is_blog == 0)
            return back();

        if ($request->ajax())
            return view('front.blog.list', ['posts' => $this->repository->displayPosts($request)]);

        return view('front.blog.index', [
            'posts' => $this->repository->displayPosts($request),
            'recent_posts' => Post::orderby('id', 'desc')->take(4)->get(),
            'categories' => \App\Models\Bcategory::withCount('posts')->whereStatus(1)->get(),
            'tags' => array_filter($tags)
        ]);
    }

    public function blogDetails($lang, $id)
    {
        $items = $this->repository->displayPost($id);

        return view('front.blog.show', [
            'post' => $items['post'],
            'categories' => $items['categories'],
            'tags' => $items['tags'],
            'posts' => $items['posts'],

        ]);
    }


    // -------------------------------- FAQ ----------------------------------------

    public function faq($lang = 'en')
    {
        if (Setting::first()->is_faq == 0) {
            return back();
        }
        $fcategories = Fcategory::whereStatus(1)->withCount('faqs')->latest('id')->get();
        return view('front.faq.index', ['fcategories' => $fcategories]);
    }

    public function show($lang, $slug)
    {
        if (Setting::first()->is_faq == 0) {
            return back();
        }
        $category = Fcategory::whereSlug($slug)->first();
        return view('front.faq.show', ['category' => $category]);
    }

    // -------------------------------- FAQ ----------------------------------------

    // -------------------------------- CAMPAIGN ----------------------------------------

    public function compaignProduct($lang = 'en')
    {
        if (Setting::first()->is_campaign == 0) {
            return back();
        }
        $compaign_items = CampaignItem::whereStatus(1)->orderby('id', 'desc')->get();
        $discounted_items = \App\Models\Item::whereNotNull('previous_price')->whereStatus(1)->get()->filter(function($item) {
            return $item->previous_price !== null;
        })->sortByDesc('id');
        
        return view('front.campaign', [
            'campaign_items' => $compaign_items,
            'discounted_items' => $discounted_items
        ]);
    }

    // -------------------------------- CAMPAIGN ----------------------------------------


    // -------------------------------- CURRENCY ----------------------------------------
    public function currency($lang, $id)
    {
        Session::put('currency', $id);
        return back();
    }
    // -------------------------------- CURRENCY ----------------------------------------


    // -------------------------------- LANGUAGE ----------------------------------------
    public function language($lang, $id)
    {
        Session::put('language', $id);
        return back();
    }
    // -------------------------------- LANGUAGE ----------------------------------------


    // -------------------------------- FAQ ----------------------------------------

    public function page($lang, $slug)
    {
        $setting   = Setting::first();
        $is_arabic = app()->getLocale() == 'ar';

        $pages = [
            'privacy-policy' => [
                'title'   => __('Privacy Policy'),
                'details' => $is_arabic ? $setting->privacy_policy_ar : $setting->privacy_policy,
            ],
            'refund-policy' => [
                'title'   => __('Refund Policy'),
                'details' => $is_arabic ? $setting->refund_policy_ar : $setting->refund_policy,
            ],
            'terms-conditions' => [
                'title'   => __('Terms and Conditions'),
                'details' => $is_arabic ? $setting->terms_conditions_ar : $setting->terms_conditions,
            ],
            'terms-and-service' => [
                'title'   => __('Terms and Conditions'),
                'details' => $is_arabic ? $setting->terms_conditions_ar : $setting->terms_conditions,
            ],
            'return-policy' => [
                'title'   => __('Return Policy'),
                'details' => $is_arabic ? $setting->return_policy_ar : $setting->return_policy,
            ],
        ];

        if (array_key_exists($slug, $pages)) {
            $page = (object) $pages[$slug];
            return view('front.page', compact('page'));
        }

        // البحث بالـ slug الإنجليزي أو العربي
        $pageModel = \App\Models\Page::where('slug', $slug)
            ->orWhere('slug_ar', $slug)
            ->first();

        if ($pageModel) {
            return view('front.page', ['page' => $pageModel]);
        }

        return view('front.page', [
            'page' => $this->repository->displayPage($slug)
        ]);
    }

    // -------------------------------- CONTACT ----------------------------------------

    public function contact($lang = 'en')
    {
        if (Setting::first()->is_contact == 0) {
            return back();
        }
        return view('front.contact');
    }

    // -------------------------------- ABOUT ----------------------------------------

    public function about($lang = 'en')
    {
        return view('front.about');
    }

    public function contactEmail(Request $request)
    {
        $setting = Setting::first();

        $request->validate([
            'g-recaptcha-response' => $setting->recaptcha == 1 ? 'required|captcha' : '',
            'first_name' => 'required|max:50',
            'last_name' => 'required|max:50',
            'email' => 'required|email|max:50',
            'phone' => 'required|max:50',
            'message' => 'required|max:250',
            'honeypot' => 'max:0',
        ]);

        $input = $request->all();




        $name = $input['first_name'] . ' ' . $input['last_name'];
        $subject = "Email From " . $name;
        $to = $setting->contact_email;
        $phone = $request->phone;
        $from = $request->email;
        $msg = "Name: " . $name . "<br/>Email: " . $from . "<br/>Phone: " . $phone . "<br/>Message: " . $request->message;

        // Store in database
        ContactMessage::create([
            'name' => $name,
            'email' => $from,
            'phone' => $phone,
            'message' => $request->message,
            'status' => 0
        ]);

        $emailData = [
            'to' => $to,
            'subject' => $subject,
            'body' => $msg,
        ];



        $setting = Setting::first();
        if ($setting->is_queue_enabled == 1) {
            dispatch(new EmailSendJob($emailData));
        }
        else {
            $email = new EmailHelper();
            $email->sendCustomMail($emailData);
        }


        Session::flash('success', __('Thank you for contacting with us, we will get back to you shortly.'));
        return redirect()->back();
    }

    // -------------------------------- REVIEW ----------------------------------------

    public function reviews()
    {
        return view('front.reviews');
    }

    public function topReviews()
    {
        return view('front.top-reviews');
    }

    public function reviewSubmit(ReviewRequest $request)
    {
        return response()->json($this->repository->reviewSubmit($request));
    }



    // -------------------------------- SUBSCRIBE ----------------------------------------

    public function subscribeSubmit(SubscribeRequest $request)
    {
        Subscriber::create($request->all());
        return response()->json(__('You Have Subscribed Successfully.'));
    }


    // ---------------------------- TRACK ORDER ----------------------------------------//
    public function trackOrder()
    {
        return view('front.track_order');
    }

    public function track(Request $request)
    {
        $order = Order::where('transaction_number', $request->order_number)->first();

        if ($order) {
            return view('user.order.track', [
                'numbers' => 3,
                'track_orders' => TrackOrder::whereOrderId($order->id)->get()->toArray()
            ]);
        }
        else {
            return view('user.order.track', [
                'numbers' => 3,
                'error' => 1,
            ]);
        }
    }


    public function maintainance()
    {
        $setting = Setting::first();
        if ($setting->is_maintainance == 0) {
            return redirect(route('front.index'));
        }
        return view('front.maintainance');
    }




    // -------------------------------- CATEGORY SEARCH AJAX ----------------------------------------
    public function getSubCategory(Request $request)
    {
        $data = \App\Models\Subcategory::where('category_id', $request->category_id)->where('status', 1)->get();
        return response()->json($data);
    }

    public function getChildCategory(Request $request)
    {
        $data = \App\Models\ChieldCategory::where('subcategory_id', $request->subcategory_id)->where('status', 1)->get();
        return response()->json($data);
    }

    public function getSubChildCategory(Request $request)
    {
        $data = \App\Models\SubChildCategory::where('childcategory_id', $request->childcategory_id)->where('status', 1)->get();
        return response()->json($data);
    }

    public function getGrandChildCategory(Request $request)
    {
        $data = \App\Models\GrandChildCategory::where('subchildcategory_id', $request->subchildcategory_id)->where('status', 1)->get();
        return response()->json($data);
    }
    // -------------------------------- CATEGORY SEARCH AJAX ----------------------------------------

    public function finalize()
    {

        Artisan::call('migrate', ['--seed' => true]);
        copy(str_replace('core', '', base_path() . "updater/composer.json"), base_path('composer.json'));
        copy(str_replace('core', '', base_path() . "updater/composer.lock"), base_path('composer.lock'));

        $exists = PaymentSetting::where("unique_keyword", "paytabs")->exists();
        if (!$exists) {
            $jsonString = '{"profile_id":"159330","client_secret":"SNJ9BGGL9W-JKLRTKJ6DR-MTMZ2GMTNW","check_sandbox":1}';
            $gateway = new PaymentSetting();
            $gateway->name = "Paytabs";
            $gateway->unique_keyword = "paytabs";
            $gateway->information = $jsonString;
            $gateway->text = "Paytabs is the faster & safer way to send money. Make an online payment via Paytabs.";
            $gateway->status = 0;

            $gateway->save();
        }


        $menu = Menu::where('language_id', 1)->exists();

        if ($menu == false) {
            $menu = new Menu();
            $menu->language_id = 1;
            $menu->menus = '[{"text":"Home","href":"","icon":"empty","target":"_self","title":"","type":"home"},{"text":"Shop","href":"","icon":"empty","target":"_self","title":"","type":"shop"},{"text":"Campaign","href":"","icon":"empty","target":"_self","title":"","type":"campaign"},{"type":"blog","text":"Blog","href":"","target":"_self"},{"type":"pages","text":"Pages","href":"","target":"_self","children":[{"type":"7","text":"About Us","href":"","target":"_self"},{"type":"14","text":"How It Works","href":"","target":"_self"},{"type":"10","text":"Privacy Policy","href":"","target":"_self"},{"type":"11","text":"Terms & Service","href":"","target":"_self"},{"type":"12","text":"Return Policy","href":"","target":"_self"}]},{"text":"Contact","href":"","icon":"empty","target":"_self","title":"","type":"contact"}]';
            $menu->created_at = Carbon::now();
            $menu->save();
        }

        $setting = Setting::first();
        $setting->version = '6.2';
        $setting->save();


        $sourcePath = 'assets/images';
        $destinationPath = storage_path('app/public/images');



        // Ensure the destination exists
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true, true);
        }

        if (File::exists($sourcePath)) {
            // Move files and folders
            File::moveDirectory($sourcePath, $destinationPath, true);
        }


        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        // storage:link 
        Artisan::call('storage:unlink');
        Artisan::call('storage:link');

        return redirect(route('front.index'));
    }
}
