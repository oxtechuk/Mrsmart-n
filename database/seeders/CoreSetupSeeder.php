<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Currency;
use App\Models\DeliveryPartner;
use App\Models\ExtraSetting;
use App\Models\HomeCutomize;
use App\Models\Item;
use App\Models\Language;
use App\Models\Menu;
use App\Models\PaymentSetting;
use App\Models\Setting;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CoreSetupSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin (id = 1 is required by Admin::IsSuper())
        if (Admin::where('id', 1)->count() == 0) {
            Admin::create([
                'id' => 1,
                'name' => 'Super Admin',
                'email' => 'admin@mrsmart.com',
                'phone' => '+971500000000',
                'role_id' => 0,
                'password' => Hash::make('password'),
            ]);
        }

        // 2. Core Settings (id = 1 required by AppServiceProvider)
        if (Setting::where('id', 1)->count() == 0) {
            Setting::create([
                'id' => 1,
                'title' => 'Mr. Smart',
                'home_page_title' => 'Mr. Smart - Genuine Auto Parts',
                'logo' => 'Logo.png',
                'favicon' => 'icon.png',
                'footer_gateway_img' => '16305963101621960148credit-cards-footer.png',
                'primary_color' => '#e31837',
                'contact_email' => 'info@mrsmartauto.com',
                'footer_email' => 'info@mrsmartauto.com',
                'footer_phone' => '+971 56 506 9992',
                'footer_address' => 'Dubai, United Arab Emirates',
                'copy_right' => '© Mr. Smart. All Rights Reserved.',
                'theme' => 'theme1',
                'currency_direction' => 1,
                'decimal_separator' => '.',
                'thousand_separator' => ',',
                'is_decimal' => 1,
                'view_product' => 12,
                'min_price' => 0,
                'max_price' => 10000,
                'is_shop' => 1,
                'is_blog' => 1,
                'is_faq' => 1,
                'is_contact' => 1,
                'is_slider' => 1,
                'is_category' => 1,
                'is_product' => 1,
                'is_garage' => 1,
                'is_part_request' => 1,
                'is_car_search' => 1,
                'is_guest_checkout' => 1,
                'is_show_category' => '1',
                'working_days_from_to' => 'Saturday-Thursday :',
                'attribute_type' => 'selectbox',
                'social_link' => json_encode(['links' => [], 'icons' => []]),
            ]);
        }

        // 3. Extra Settings (id = 1)
        if (ExtraSetting::where('id', 1)->count() == 0) {
            ExtraSetting::create(['id' => 1]);
        }

        // 4. Menus (id = 1)
        if (Menu::where('id', 1)->count() == 0) {
            Menu::create([
                'id' => 1,
                'language_id' => 1,
                'menus' => json_encode([]),
            ]);
        }

        // 5. Home Customize (id = 1)
        if (HomeCutomize::where('id', 1)->count() == 0) {
            $emptyJson = json_encode([]);
            $heroBanners = json_encode([
                'img1' => 'OM_1775635630HJms2Ngb.jpg',
                'img2' => 'OM_1776321395NeSYCazU.png',
                'img3' => 'OM_1776332737YszJvOdq.png',
                'img4' => 'OM_1776347434zcfxllLX.png',
            ]);
            $promoBanners = json_encode([
                'img1' => 'OM_1775834142eb4fwLx2.png',
                'img2' => 'OM_1775891527Yllfg5RN.jpg',
                'img3' => 'OM_1775924189oKK9Qy0Z.jpg',
                'img4' => 'OM_1775924190ENELi1qH.jpg',
                'img5' => 'OM_1775924190uC3APcYj.jpg',
                'img6' => 'OM_1775924268jjg5thNf.jpg',
                'img7' => 'OM_1776332960CUkgJ36t.jpg',
            ]);
            $spotBanner = json_encode([
                'img1' => 'OM_1776147170mAPyH5lL.png',
                'hotspots' => '[]',
                'sidebar_products' => [1, 2, 3, 4],
            ]);
            $searchBanner = json_encode([
                'img1' => 'OM_1775924189oKK9Qy0Z.jpg',
                'title' => 'Find The Right Parts',
                'subtitle' => 'Select your vehicle category to get started',
            ]);
            HomeCutomize::create([
                'id' => 1,
                'hero_banner' => $heroBanners,
                'hero_banner_ar' => $heroBanners,
                'banner_first' => $promoBanners,
                'banner_first_ar' => $promoBanners,
                'banner_secend' => $emptyJson,
                'banner_secend_ar' => $emptyJson,
                'banner_third' => $emptyJson,
                'banner_third_ar' => $emptyJson,
                'popular_category' => $emptyJson,
                'two_column_category' => $emptyJson,
                'feature_category' => $emptyJson,
                'home_page4' => $emptyJson,
                'home_page4_ar' => $emptyJson,
                'home_4_popular_category' => $emptyJson,
                'campaign_banner' => $spotBanner,
                'campaign_banner_ar' => $spotBanner,
                'search_banner' => $searchBanner,
                'search_banner_ar' => $searchBanner,
                'custom_sections' => $emptyJson,
                'custom_sections_ar' => $emptyJson,
            ]);
        }

        // 6. Default Currency (AED)
        if (Currency::count() == 0) {
            Currency::create([
                'name' => 'AED',
                'sign' => 'AED',
                'value' => 1,
                'is_default' => 1,
            ]);
        }

        // 7. Languages (Website + Dashboard)
        $languages = [
            ['name' => 'en', 'language' => 'English', 'file' => 'en.json', 'rtl' => 0, 'is_default' => 1, 'type' => 'Website'],
            ['name' => 'ar', 'language' => 'Arabic', 'file' => 'ar.json', 'rtl' => 1, 'is_default' => 0, 'type' => 'Website'],
            ['name' => 'admin-en', 'language' => 'English', 'file' => 'admin-en.json', 'rtl' => 0, 'is_default' => 1, 'type' => 'Dashboard'],
            ['name' => 'admin-ar', 'language' => 'Arabic', 'file' => 'admin-ar.json', 'rtl' => 1, 'is_default' => 0, 'type' => 'Dashboard'],
        ];
        foreach ($languages as $lang) {
            Language::firstOrCreate(
                ['file' => $lang['file'], 'type' => $lang['type']],
                $lang
            );
        }

        // 8. Default Payment Settings
        $payments = [
            [
                'name' => 'Cash On Delivery',
                'type' => 'normal',
                'unique_keyword' => 'cod',
                'status' => 1,
                'information' => json_encode([]),
                'text' => 'Pay with cash upon delivery.',
            ],
            [
                'name' => 'Stripe',
                'type' => 'normal',
                'unique_keyword' => 'stripe',
                'status' => 0,
                'information' => json_encode(['key' => '', 'secret' => '']),
                'text' => 'Pay securely using credit/debit card via Stripe.',
            ],
            [
                'name' => 'Tabby - Pay Later',
                'type' => 'normal',
                'unique_keyword' => 'tabby',
                'status' => 1,
                'information' => json_encode([
                    'merchant_code' => env('TABBY_MERCHANT_CODE', 'default'),
                    'public_key' => env('TABBY_PUBLIC_KEY', ''),
                    'secret_key' => env('TABBY_SECRET_KEY', ''),
                ]),
                'text' => 'Split your purchase into 4 interest-free payments with Tabby (Test Mode).',
            ],
            [
                'name' => 'Tamara - Split Pay',
                'type' => 'normal',
                'unique_keyword' => 'tamara',
                'status' => 1,
                'information' => json_encode([
                    'mode' => env('TAMARA_MODE', 'test'),
                    'token' => env('TAMARA_TOKEN', ''),
                ]),
                'text' => 'Split your purchase into 3 or 4 interest-free payments with Tamara (Test Mode).',
            ],
        ];
        foreach ($payments as $payment) {
            PaymentSetting::firstOrCreate(
                ['unique_keyword' => $payment['unique_keyword']],
                $payment
            );
        }

        // 9. UAE Delivery Partner & All 7 Emirates Shipping Regions
        $partner = DeliveryPartner::firstOrCreate(
            ['name' => 'UAE Express Delivery'],
            ['status' => 1]
        );

        $uaeEmirates = [
            ['name' => 'Dubai', 'price' => 20, 'type' => 'fixed', 'status' => 1, 'delivery_partner_id' => $partner->id],
            ['name' => 'Abu Dhabi', 'price' => 25, 'type' => 'fixed', 'status' => 1, 'delivery_partner_id' => $partner->id],
            ['name' => 'Sharjah', 'price' => 20, 'type' => 'fixed', 'status' => 1, 'delivery_partner_id' => $partner->id],
            ['name' => 'Ajman', 'price' => 20, 'type' => 'fixed', 'status' => 1, 'delivery_partner_id' => $partner->id],
            ['name' => 'Ras Al Khaimah', 'price' => 30, 'type' => 'fixed', 'status' => 1, 'delivery_partner_id' => $partner->id],
            ['name' => 'Fujairah', 'price' => 30, 'type' => 'fixed', 'status' => 1, 'delivery_partner_id' => $partner->id],
            ['name' => 'Umm Al Quwain', 'price' => 25, 'type' => 'fixed', 'status' => 1, 'delivery_partner_id' => $partner->id],
        ];
        foreach ($uaeEmirates as $emirate) {
            State::firstOrCreate(
                ['name' => $emirate['name']],
                $emirate
            );
        }

        // 9. Link existing images from public/storage/images into initial Category, Brand, and Items
        $this->seedCatalogFromExistingImages();
    }

    protected function seedCatalogFromExistingImages(): void
    {
        if (Category::count() == 0) {
            $categoriesData = [
                ['Car Cameras', 'كاميرات السيارات', 'OM_17763480799l3aNFtU.png'],
                ['Jump Starters & Compressors', 'شواحن البطاريات ومنفاخ الإطارات', 'OM_17763554315qNK3SlP.png'],
                ['Car Horns', 'كلاكسات السيارات', 'OM_17763557191i86IHif.png'],
                ['Car Amplifiers', 'مضخمات الصوت', 'OM_17763568519MTJCAqG.png'],
                ['Air Filters', 'فلاتر الهواء الرياضية', 'OM_17767523011fHecOxZ.png'],
                ['Subwoofers', 'صب ووفر', 'OM_1776348070GBY4CxMo.png'],
                ['Car Screens', 'شاشات السيارات', 'OM_1776348090qaqcKmFU.png'],
                ['Headlight Bulbs', 'لمبات الإضاءة', 'OM_1776355444C6rJK8AT.png'],
                ['Dash Cams', 'كاميرات الداش كام', 'OM_1776355456qDEvXVJ8.png'],
                ['Work & Camping Lights', 'كشافات التخييم والعمل', 'OM_1776355468samTderX.png'],
                ['Car Ashtrays', 'طفايات السيارة', 'OM_1776355572VLy9exnM.png'],
                ['Air Fresheners', 'معطرات السيارة', 'OM_1776355615VMOeHrWX.png'],
                ['Car Antennas', 'إريال السيارة', 'OM_1776355664xbACq2mk.png'],
                ['Car Keys & Remotes', 'مفاتيح وريموتات', 'OM_1776355792F5hUyR3A.png'],
                ['Projector Lenses', 'عدسات الإضاءة', 'OM_1776355828H0vJRONY.png'],
                ['Car Audio Players', 'مسجلات السيارات', 'OM_1776355865doGN05lj.png'],
                ['Exhaust Tips', 'مخارج الشكمان', 'OM_1776355884LMZGP0Qp.png'],
                ['Car Speakers', 'سماعات السيارات', 'OM_1776356115YGKuwJMs.png'],
                ['Air Blowers', 'منفاخ هواء السيارات', 'OM_1776356669RnzkcaWy.png'],
                ['Car Chargers', 'شواحن السيارة', 'OM_1776357648XBTUzwed.png'],
                ['Car Sunshades', 'شمسيات السيارة', 'OM_1776753726ZKvcUAMu.png'],
                ['LED Headlights', 'ليد أمامي', 'OM_1776753754yh3r7hLH.png'],
                ['Bass Boxes', 'بوكس صب ووفر', 'OM_1776777060rgowMUTA.png'],
                ['Xenon & D-Series LED', 'لمبات زينون وليد', 'OM_1776777756PnyW4FFl.png'],
            ];

            foreach ($categoriesData as $idx => [$en, $ar, $photo]) {
                Category::create([
                    'name' => $en,
                    'name_ar' => $ar,
                    'slug' => Str::slug($en),
                    'slug_ar' => str_replace(' ', '-', $ar),
                    'photo' => $photo,
                    'status' => 1,
                    'is_feature' => 1,
                    'serial' => $idx + 1,
                ]);
            }
        }

        $category = Category::first();

        if (Brand::count() == 0) {
            $brand = Brand::create([
                'name' => 'Mr. Smart',
                'slug' => 'mr-smart',
                'slug_ar' => 'مستر-سمارت',
                'photo' => 'Logo.png',
                'status' => 1,
                'is_popular' => 1,
            ]);
        } else {
            $brand = Brand::first();
        }

        if (Item::count() > 0) {
            return;
        }

        $productsData = [
            ['photo' => 'OM_1775483818dLcNInAw.jpg', 'thumb' => 'THUMB_OM_1775483818dLcNInAw.jpg', 'sku' => 'MRS-0001'],
            ['photo' => 'OM_1775484269OypFf52n.jpg', 'thumb' => 'THUMB_OM_1775484269OypFf52n.jpg', 'sku' => 'MRS-0002'],
            ['photo' => 'OM_1775569004hNtr6Vji.jpeg', 'thumb' => 'THUMB_OM_1775569004hNtr6Vji.jpeg', 'sku' => 'MRS-0003'],
            ['photo' => 'OM_1775569093BNyAMQ1L.jpeg', 'thumb' => 'OM_1775569093BNyAMQ1L.jpeg', 'sku' => 'MRS-0004'],
            ['photo' => 'OM_1775569093fRpqOSxb.jpeg', 'thumb' => 'OM_1775569093fRpqOSxb.jpeg', 'sku' => 'MRS-0005'],
            ['photo' => 'OM_1775569093FTTSd6CM.jpeg', 'thumb' => 'OM_1775569093FTTSd6CM.jpeg', 'sku' => 'MRS-0006'],
            ['photo' => 'OM_1775569093MFM1ac7Z.jpeg', 'thumb' => 'OM_1775569093MFM1ac7Z.jpeg', 'sku' => 'MRS-0007'],
            ['photo' => 'OM_1775569094cANnMzks.jpeg', 'thumb' => 'OM_1775569094cANnMzks.jpeg', 'sku' => 'MRS-0008'],
            ['photo' => 'qAOkAR-61BP.jpg', 'thumb' => 'qAOkAR-61BP.jpg', 'sku' => 'AR-61BP'],
            ['photo' => 'KPnEAP-120.jpg', 'thumb' => 'KPnEAP-120.jpg', 'sku' => 'AP-120'],
        ];

        $categories = Category::all();

        foreach ($productsData as $index => $prod) {
            $num = $index + 1;
            $cat = $categories[$index % max(1, $categories->count())];

            Item::create([
                'category_id' => $cat->id ?? $category->id,
                'brand_id' => $brand->id,
                'name' => 'Mr. Smart Product #' . $num,
                'name_ar' => 'منتج مستر سمارت #' . $num,
                'slug' => 'mr-smart-product-' . $num,
                'slug_ar' => 'منتج-مستر-سمارت-' . $num,
                'sku' => $prod['sku'],
                'photo' => $prod['photo'],
                'thumbnail' => $prod['thumb'],
                'discount_price' => 150,
                'previous_price' => 190,
                'stock' => 15,
                'status' => 1,
                'is_type' => $index < 4 ? 'best' : ($index < 8 ? 'new' : 'feature'),
                'item_type' => 'normal',
                'sort_details' => 'Genuine Mr. Smart automotive accessory.',
                'sort_details_ar' => 'إكسسوار سيارات أصلي من مستر سمارت.',
                'details' => '<p>Genuine Mr. Smart product.</p>',
                'details_ar' => '<p>منتج أصلي من مستر سمارت.</p>',
            ]);
        }
    }
}
