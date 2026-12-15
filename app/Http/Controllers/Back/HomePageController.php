<?php

namespace App\Http\Controllers\Back;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\HomeCutomize;
use Illuminate\Http\Request;

class HomePageController extends Controller
{

    /**
     * Constructor Method.
     *
     * Setting Authentication
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
    }


    public function index()
    {
        $data = HomeCutomize::first();
        $products = \App\Models\Item::whereStatus(1)->select('id', 'name')->get();

        return view('back.home-page.index', [
            'hero_banner' => json_decode($data->hero_banner, true),
            'hero_banner_ar' => json_decode($data->hero_banner_ar, true),
            'first_banner' => json_decode($data->banner_first, true),
            'first_banner_ar' => json_decode($data->banner_first_ar, true),
            'secend_banner' => json_decode($data->banner_secend, true),
            'secend_banner_ar' => json_decode($data->banner_secend_ar, true),
            'third_banner' => json_decode($data->banner_third, true),
            'third_banner_ar' => json_decode($data->banner_third_ar, true),
            'popular_category' => json_decode($data->popular_category, true),
            'three_column_category' => json_decode($data->two_column_category, true),
            'feature_category' => json_decode($data->feature_category, true),
            'home4_banner' => json_decode($data->home_page4, true),
            'home4_banner_ar' => json_decode($data->home_page4_ar, true),
            'home_4_popular_category' => json_decode($data->home_4_popular_category, true),
            'campaign_banner' => json_decode($data->campaign_banner, true),
            'campaign_banner_ar' => json_decode($data->campaign_banner_ar, true),
            'search_banner' => json_decode($data->search_banner, true),
            'search_banner_ar' => json_decode($data->search_banner_ar, true),
            'custom_sections' => json_decode($data->custom_sections, true),
            'top_header' => json_decode($data->top_header, true),
            'top_header_ar' => json_decode($data->top_header_ar, true),
            'popup' => json_decode($data->popup, true),
            'popup_ar' => json_decode($data->popup_ar, true),
            'products' => $products,
        ]);
    }

    public function hero_banner_update(Request $request)
    {
        $request->validate([
            'img1' => 'image',
            'img2' => 'image',
            'img3' => 'image',
            'title1' => 'nullable|max:200',
            'title2' => 'nullable|max:200',
            'title3' => 'nullable|max:200',
            'subtitle1' => 'nullable|max:200',
            'subtitle2' => 'nullable|max:200',
            'subtitle3' => 'nullable|max:200',
            'url1' => 'nullable|max:200',
            'url2' => 'nullable|max:200',
            'url3' => 'nullable|max:200',
        ]);
        $all_images_names = ['img1', 'img2', 'img3'];
        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'hero_banner_ar' : 'hero_banner';

        foreach ($all_images_names as $single_image) {
            if ($request->hasFile($single_image)) {
                $data = HomeCutomize::first();
                $check = json_decode($data->$column, true);
                $input[$single_image] = ImageHelper::handleUploadedImage($request->$single_image, 'images', isset($check[$single_image]) ? $check[$single_image] : null, 1920, 1080, 75);
            }
        }

        unset($input['_token']);
        unset($input['language']);
        $data = HomeCutomize::first();
        $existing_data = json_decode($data->$column, true) ?? [];

        foreach ($existing_data as $key => $value) {
            if (!isset($input[$key])) {
                $input[$key] = $value;
            }
        }

        $data->$column = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Banner Update Successfully'));

    }
    public function first_banner_update(Request $request)
    {
        $request->validate([
            'img1' => 'image',
            'img2' => 'image',
            'img3' => 'image',
            'firsturl1' => 'nullable|max:200',
            'firsturl2' => 'nullable|max:200',
            'firsturl3' => 'nullable|max:200',
        ]);
        $all_images_names = ['img1', 'img2', 'img3'];
        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'banner_first_ar' : 'banner_first';

        $data = HomeCutomize::first();

        foreach ($all_images_names as $single_image) {
            if ($request->hasFile($single_image)) {
                $check = json_decode($data->$column, true);
                $input[$single_image] = ImageHelper::handleUploadedImage($request->$single_image, 'images', isset($check[$single_image]) ? $check[$single_image] : null);
            } else {
                $check = json_decode($data->$column, true);
                $input[$single_image] = isset($check[$single_image]) ? $check[$single_image] : null;
            }
        }

        unset($input['_token']);
        unset($input['language']);


        $data->$column = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Banner Update Successfully'));

    }

    public function secend_banner_update(Request $request)
    {
        $request->validate([
            'img1' => 'image',
            'img2' => 'image',
            'url1' => 'nullable|max:200',
            'url2' => 'nullable|max:200',
        ]);
        $all_images_names = ['img1', 'img2'];
        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'banner_secend_ar' : 'banner_secend';

        $data = HomeCutomize::first();

        foreach ($all_images_names as $single_image) {
            if ($request->hasFile($single_image)) {
                $check = json_decode($data->$column, true);
                $input[$single_image] = ImageHelper::handleUploadedImage($request->$single_image, 'images', isset($check[$single_image]) ? $check[$single_image] : null);
            } else {
                $check = json_decode($data->$column, true);
                $input[$single_image] = isset($check[$single_image]) ? $check[$single_image] : null;
            }
        }

        unset($input['_token']);
        unset($input['language']);


        $data->$column = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Banner Update Successfully'));

    }

    public function third_banner_update(Request $request)
    {

        $request->validate([
            'img1' => 'image',
            'img2' => 'image',
            'url1' => 'required|max:200',
            'url2' => 'required|max:200',
        ]);
        $all_images_names = ['img1', 'img2'];
        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'banner_third_ar' : 'banner_third';

        $data = HomeCutomize::first();

        foreach ($all_images_names as $single_image) {
            if ($request->hasFile($single_image)) {
                $check = json_decode($data->$column, true);
                $input[$single_image] = ImageHelper::handleUploadedImage($request->$single_image, 'images', $check[$single_image]);
            } else {
                $check = json_decode($data->$column, true);
                $input[$single_image] = $check[$single_image];
            }
        }
        unset($input['_token']);
        unset($input['language']);

        $data->$column = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Banner Update Successfully'));

    }


    public function popular_category_update(Request $request)
    {
        $request->validate([
            'popular_title' => 'required|max:255',
        ]);
        $input = $request->all();
        unset($input['_token']);
        $data = HomeCutomize::first();
        $data->popular_category = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Popular Category Update Successfully'));
    }

    public function tree_column_category_update(Request $request)
    {
        $input = $request->all();
        unset($input['_token']);
        $data = HomeCutomize::first();
        $data->two_column_category = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Tree Column Category Update Successfully'));
    }


    public function feature_category_update(Request $request)
    {
        $request->validate([
            'feature_title' => 'required|max:255',
        ]);
        $input = $request->all();
        unset($input['_token']);
        $data = HomeCutomize::first();
        $data->feature_category = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Popular Category Update Successfully'));
    }


    public function homepage4update(Request $request)
    {
        $request->validate([
            'img1' => 'image',
            'img2' => 'image',
            'img3' => 'image',
            'img4' => 'image',
            'img5' => 'image',
            'url1' => 'required|max:200',
            'url2' => 'required|max:200',
            'url3' => 'required|max:200',
            'url4' => 'required|max:200',
            'url5' => 'required|max:200',
            'label1' => 'required|max:200',
            'label2' => 'required|max:200',
            'label3' => 'required|max:200',
            'label4' => 'required|max:200',
            'label5' => 'required|max:200',
        ]);
        $all_images_names = ['img1', 'img2', 'img3', 'img4', 'img5'];
        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'home_page4_ar' : 'home_page4';

        $data = HomeCutomize::first();
        foreach ($all_images_names as $single_image) {
            if ($request->hasFile($single_image)) {
                $check = json_decode($data->$column, true);
                $input[$single_image] = ImageHelper::handleUploadedImage($request->$single_image, 'images', isset($check[$single_image]) ? $check[$single_image] : null);
            }
        }

        unset($input['_token']);
        unset($input['language']);

        if (!$data->$column) {
            $data->$column = json_encode($input, true);
            $data->update();
        } else {
            $existing_data = json_decode($data->$column, true);
            foreach ($existing_data as $key => $value) {
                if (!isset($input[$key])) {
                    $input[$key] = $value;
                }
            }
            $data->$column = json_encode($input, true);
            $data->update();
        }

        return redirect()->back()->withSuccess(__('Banner Update Successfully'));


    }


    public function homepage4categoryupdate(Request $request)
    {
        $category = json_encode($request->home_4_popular_category, true);
        $data = HomeCutomize::first();
        $data->home_4_popular_category = $category;
        $data->update();
        return redirect()->back()->withSuccess(__('Banner Update Successfully'));

    }

    public function campaign_banner_update(Request $request)
    {
        $request->validate([
            'img1' => 'image',
        ]);
        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'campaign_banner_ar' : 'campaign_banner';

        $data = HomeCutomize::first();
        $check = json_decode($data->$column, true);

        if ($request->hasFile('img1')) {
            $input['img1'] = ImageHelper::handleUploadedImage($request->img1, 'images', isset($check['img1']) ? $check['img1'] : null);
        } else {
            $input['img1'] = isset($check['img1']) ? $check['img1'] : null;
        }

        // Handle Hotspots and Sidebar Products
        if ($request->has('hotspots')) {
            $input['hotspots'] = $request->hotspots; // JSON string from hidden input
        }
        if ($request->has('sidebar_products')) {
            $input['sidebar_products'] = $request->sidebar_products; // Array from select2
        }

        unset($input['_token']);
        unset($input['language']);

        $data->$column = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Banner Update Successfully'));
    }

    public function search_banner_update(Request $request)
    {
        $request->validate([
            'img1' => 'image',
        ]);
        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'search_banner_ar' : 'search_banner';

        $data = HomeCutomize::first();

        if ($request->hasFile('img1')) {
            $check = json_decode($data->$column, true);
            $input['img1'] = ImageHelper::handleUploadedImage($request->img1, 'images', isset($check['img1']) ? $check['img1'] : null);
        } else {
            $check = json_decode($data->$column, true);
            $input['img1'] = isset($check['img1']) ? $check['img1'] : null;
        }

        unset($input['_token']);
        unset($input['language']);

        $data->$column = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Banner Update Successfully'));
    }

    public function custom_sections_update(Request $request)
    {
        $data = HomeCutomize::first();
        $existing_sections = json_decode($data->custom_sections, true) ?? [];
        $new_sections = [];

        for ($i = 1; $i <= 5; $i++) {
            $section = [
                'title_en' => $request->input("title_en$i"),
                'title_ar' => $request->input("title_ar$i"),
                'category_id' => $request->input("category_id$i"),
                'button_link' => $request->input("button_link$i"),
                'banner' => isset($existing_sections[$i - 1]['banner']) ? $existing_sections[$i - 1]['banner'] : null,
                'banner_ar' => isset($existing_sections[$i - 1]['banner_ar']) ? $existing_sections[$i - 1]['banner_ar'] : null,
            ];

            if ($request->hasFile("banner$i")) {
                $section['banner'] = ImageHelper::handleUploadedImage($request->file("banner$i"), 'images', $section['banner']);
            }

            if ($request->hasFile("banner_ar$i")) {
                $section['banner_ar'] = ImageHelper::handleUploadedImage($request->file("banner_ar$i"), 'images', $section['banner_ar']);
            }

            $new_sections[] = $section;
        }

        $data->custom_sections = json_encode($new_sections, true);
        $data->update();

        return redirect()->back()->withSuccess(__('Custom Sections Updated Successfully'));
    }

    public function breadcrumb_image_update(Request $request)
    {
        $request->validate([
            'breadcrumb_image_home' => 'image',
            'breadcrumb_image_catalog' => 'image',
            'breadcrumb_image_brand' => 'image',
            'breadcrumb_image_contact' => 'image',
            'breadcrumb_image_campaign' => 'image',
            'breadcrumb_image_request_part' => 'image',
        ]);
        
        $setting = \App\Models\Setting::first();
        
        $image_fields = ['breadcrumb_image_home', 'breadcrumb_image_catalog', 'breadcrumb_image_brand', 'breadcrumb_image_contact', 'breadcrumb_image_campaign', 'breadcrumb_image_request_part'];
        
        foreach ($image_fields as $field) {
            if ($request->hasFile($field)) {
                $setting->$field = ImageHelper::handleUploadedImage($request->$field, 'images', $setting->$field);
            }
        }

        $setting->update();
        return redirect()->back()->withSuccess(__('Breadcrumb Images Updated Successfully'));
    }

    public function top_header_update(Request $request)
    {
        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'top_header_ar' : 'top_header';

        $data = HomeCutomize::first();
        $check = json_decode($data->$column, true);

        // Handle 3 parts for Top Header
        for ($i = 1; $i <= 3; $i++) {
            if ($request->hasFile("banner$i")) {
                $input["banner$i"] = ImageHelper::handleUploadedImage($request->file("banner$i"), 'images', isset($check["banner$i"]) ? $check["banner$i"] : null);
            } else {
                $input["banner$i"] = isset($check["banner$i"]) ? $check["banner$i"] : null;
            }
        }

        unset($input['_token']);
        unset($input['language']);

        $data->$column = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Top Header Updated Successfully'));
    }

    public function top_header_banner_delete($index, $lang)
    {
        $column = ($lang == 'ar') ? 'top_header_ar' : 'top_header';
        $data = HomeCutomize::first();
        $check = json_decode($data->$column, true);

        if (isset($check['banner' . $index])) {
            $oldFile = public_path('storage/images/' . $check['banner' . $index]);
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
            unset($check['banner' . $index]);
            $data->$column = json_encode($check, true);
            $data->update();
        }

        return redirect()->back()->withSuccess(__('Image Deleted Successfully'));
    }

    public function popup_update(Request $request)
    {
        $request->validate([
            'image' => 'image',
        ]);

        $input = $request->all();
        $language = $request->input('language', 'en');
        $column = $language == 'ar' ? 'popup_ar' : 'popup';

        $data = HomeCutomize::first();
        $check = json_decode($data->$column, true);

        if ($request->hasFile('image')) {
            $input['image'] = ImageHelper::handleUploadedImage($request->image, 'images', isset($check['image']) ? $check['image'] : null);
        } else {
            $input['image'] = isset($check['image']) ? $check['image'] : null;
        }

        unset($input['_token']);
        unset($input['language']);

        $data->$column = json_encode($input, true);
        $data->update();
        return redirect()->back()->withSuccess(__('Popup Updated Successfully'));
    }

    /**
     * Delete an image from any homepage customization section or breadcrumb setting.
     */
    public function delete_section_image($section, $key, $lang = 'en')
    {
        $isAr = ($lang === 'ar');

        if ($section === 'breadcrumb') {
            $allowedFields = [
                'breadcrumb_image_home',
                'breadcrumb_image_catalog',
                'breadcrumb_image_brand',
                'breadcrumb_image_contact',
                'breadcrumb_image_campaign',
                'breadcrumb_image_request_part',
            ];
            if (!in_array($key, $allowedFields, true)) {
                return redirect()->back()->withErrors(__('Invalid image field'));
            }
            $setting = \App\Models\Setting::first();
            if ($setting && !empty($setting->$key)) {
                $oldFile = public_path('storage/images/' . $setting->$key);
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
                $setting->$key = null;
                $setting->save();
            }
            return redirect()->back()->withSuccess(__('Image Deleted Successfully'));
        }

        $data = HomeCutomize::first();
        if (!$data) {
            return redirect()->back();
        }

        if ($section === 'custom_section') {
            // key format: "{index}_{field}" e.g. "0_banner" or "0_banner_ar"
            if (!preg_match('/^(\d+)_(banner|banner_ar)$/', $key, $matches)) {
                return redirect()->back()->withErrors(__('Invalid image field'));
            }
            $idx = (int)$matches[1];
            $field = $matches[2];
            $sections = json_decode($data->custom_sections, true) ?? [];
            if (isset($sections[$idx][$field]) && !empty($sections[$idx][$field])) {
                $oldFile = public_path('storage/images/' . $sections[$idx][$field]);
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
                $sections[$idx][$field] = null;
                $data->custom_sections = json_encode($sections, true);
                $data->save();
            }
            return redirect()->back()->withSuccess(__('Image Deleted Successfully'));
        }

        $columnMap = [
            'hero' => $isAr ? 'hero_banner_ar' : 'hero_banner',
            'first_banner' => $isAr ? 'banner_first_ar' : 'banner_first',
            'campaign' => $isAr ? 'campaign_banner_ar' : 'campaign_banner',
            'search' => $isAr ? 'search_banner_ar' : 'search_banner',
            'popup' => $isAr ? 'popup_ar' : 'popup',
        ];

        if (!isset($columnMap[$section])) {
            return redirect()->back()->withErrors(__('Invalid section'));
        }

        $column = $columnMap[$section];
        $payload = json_decode($data->$column, true) ?? [];

        if (!empty($payload[$key])) {
            $oldFile = public_path('storage/images/' . $payload[$key]);
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
            unset($payload[$key]);
            $data->$column = json_encode($payload, true);
            $data->save();
        }

        return redirect()->back()->withSuccess(__('Image Deleted Successfully'));
    }
}
