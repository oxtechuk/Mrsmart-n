<?php

namespace App\Http\Controllers\Back;

use App\Models\Sitemap;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Sitemap\SitemapGenerator;

class SitemapController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
    }
    public function index(Request $request)
    {
        $data['sitemaps'] = Sitemap::orderBy('id', 'DESC')->paginate(10);
        return view('back.settings.sitemap.index', $data);
    }

    public function add()
    {
        return view('back.settings.sitemap.add');
    }

    public function download(Request $request) {

        return response()->download('assets/sitemaps/'.$request->filename);
    }

    public function store(Request $request)
    {
        $data = new Sitemap();
        $input = $request->all();

        $filename = 'sitemap' . uniqid() . '.xml';
        
        $sitemap = \Spatie\Sitemap\Sitemap::create();
        $baseUrl = config('app.url');

        // 1. Static Routes
        $staticRoutes = [
            'front.index', 'front.shop', 'front.campaign', 'front.contact', 
            'front.about', 'front.faq', 'front.blog'
        ];
        
        foreach($staticRoutes as $route) {
            $enUrl = route($route, ['lang' => 'en']);
            $arUrl = route($route, ['lang' => 'ar']);
            $sitemap->add(\Spatie\Sitemap\Tags\Url::create($enUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
            $sitemap->add(\Spatie\Sitemap\Tags\Url::create($arUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
        }

        // 2. Items
        \App\Models\Item::where('status', 1)->chunk(500, function($items) use ($sitemap) {
            foreach($items as $item) {
                $enUrl = route('front.product', ['lang' => 'en', 'slug' => $item->slug]);
                $arUrl = route('front.product', ['lang' => 'ar', 'slug' => $item->slug_ar ?: $item->slug]);
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($enUrl)->setLastModificationDate($item->updated_at)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($arUrl)->setLastModificationDate($item->updated_at)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
            }
        });

        // 3. Categories
        \App\Models\Category::where('status', 1)->chunk(500, function($categories) use ($sitemap) {
            foreach($categories as $category) {
                $enUrl = route('front.shop', ['lang' => 'en', 'category' => $category->slug]);
                $arUrl = route('front.shop', ['lang' => 'ar', 'category' => $category->slug_ar ?: $category->slug]);
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($enUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($arUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
            }
        });
        
        // 4. Subcategories
        \App\Models\Subcategory::where('status', 1)->chunk(500, function($subcategories) use ($sitemap) {
            foreach($subcategories as $cat) {
                $enUrl = route('front.shop', ['lang' => 'en', 'subcategory' => $cat->slug]);
                $arUrl = route('front.shop', ['lang' => 'ar', 'subcategory' => $cat->slug_ar ?: $cat->slug]);
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($enUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($arUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
            }
        });
        
        // 5. Brands
        \App\Models\Brand::where('status', 1)->chunk(500, function($brands) use ($sitemap) {
            foreach($brands as $brand) {
                $enUrl = route('front.shop', ['lang' => 'en', 'brand' => $brand->slug]);
                $arUrl = route('front.shop', ['lang' => 'ar', 'brand' => $brand->slug_ar ?: $brand->slug]);
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($enUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($arUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
            }
        });
        
        // 6. Pages
        \App\Models\Page::chunk(100, function($pages) use ($sitemap) {
            foreach($pages as $page) {
                $enUrl = route('front.page', ['lang' => 'en', 'slug' => $page->slug]);
                $arUrl = route('front.page', ['lang' => 'ar', 'slug' => $page->slug_ar ?: $page->slug]);
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($enUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($arUrl)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
            }
        });
        
        // 7. Posts
        \App\Models\Post::chunk(100, function($posts) use ($sitemap) {
            foreach($posts as $post) {
                $enUrl = route('front.blog.details', ['lang' => 'en', 'slug' => $post->slug]);
                $arUrl = route('front.blog.details', ['lang' => 'ar', 'slug' => $post->slug_ar ?: $post->slug]);
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($enUrl)->setLastModificationDate($post->updated_at)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
                $sitemap->add(\Spatie\Sitemap\Tags\Url::create($arUrl)->setLastModificationDate($post->updated_at)->addAlternate($enUrl, 'en')->addAlternate($arUrl, 'ar'));
            }
        });

        $sitemap->writeToFile('assets/sitemaps/' . $filename);
        
        $input['filename']    = $filename;
        $input['sitemap_url'] = $request->sitemap_url ?? url('/');
        $data->fill($input)->save();

        return redirect()->route('admin.sitemap.index')->withSuccess(__('Sitemap Generate Successfully'));

    }

    public function delete($id)
    {

        $sitemap = Sitemap::find($id);
        @unlink('assets/sitemaps/' . $sitemap->filename);
        $sitemap->delete();

        return redirect()->back()->withSuccess(__('Sitemap file deleted successfully!'));

    }

}
