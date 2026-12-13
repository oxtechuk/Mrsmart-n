<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->text('section')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('admins')) {
            Schema::create('admins', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->unsignedBigInteger('role_id')->default(0);
                $table->string('photo')->nullable();
                $table->string('email_token')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('first_name')->nullable();
                $table->string('last_name')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->unique();
                $table->string('password')->nullable();
                $table->string('photo')->nullable();
                $table->string('email_token')->nullable();
                $table->string('ship_address1')->nullable();
                $table->string('ship_address2')->nullable();
                $table->string('ship_zip')->nullable();
                $table->string('ship_city')->nullable();
                $table->string('ship_country')->nullable();
                $table->string('ship_company')->nullable();
                $table->string('bill_address1')->nullable();
                $table->string('bill_address2')->nullable();
                $table->string('bill_zip')->nullable();
                $table->string('bill_city')->nullable();
                $table->string('bill_country')->nullable();
                $table->string('bill_company')->nullable();
                $table->unsignedBigInteger('state_id')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('password_resets')) {
            Schema::create('password_resets', function (Blueprint $table) {
                $table->string('email')->index();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (!Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            });
        }

        if (!Schema::hasTable('social_providers')) {
            Schema::create('social_providers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('provider_id');
                $table->string('provider');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->string('photo')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->tinyInteger('is_feature')->default(0);
                $table->text('meta_keywords')->nullable();
                $table->text('meta_descriptions')->nullable();
                $table->integer('serial')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('subcategories')) {
            Schema::create('subcategories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->unsignedBigInteger('category_id');
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('chield_categories')) {
            Schema::create('chield_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->unsignedBigInteger('category_id');
                $table->unsignedBigInteger('subcategory_id');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('brands')) {
            Schema::create('brands', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->string('photo')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->tinyInteger('is_popular')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('taxes')) {
            Schema::create('taxes', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->double('value')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('items')) {
            Schema::create('items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id')->default(0);
                $table->unsignedBigInteger('subcategory_id')->nullable();
                $table->unsignedBigInteger('childcategory_id')->nullable();
                $table->unsignedBigInteger('brand_id')->nullable();
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->string('sku')->nullable();
                $table->string('tags')->nullable();
                $table->text('video')->nullable();
                $table->text('sort_details')->nullable();
                $table->text('specification_name')->nullable();
                $table->text('specification_description')->nullable();
                $table->tinyInteger('is_specification')->default(0);
                $table->longText('details')->nullable();
                $table->string('photo')->nullable();
                $table->string('thumbnail')->nullable();
                $table->double('discount_price')->default(0);
                $table->double('previous_price')->nullable();
                $table->integer('stock')->default(0);
                $table->text('meta_keywords')->nullable();
                $table->text('meta_description')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->string('is_type')->nullable();
                $table->unsignedBigInteger('tax_id')->nullable();
                $table->string('date')->nullable();
                $table->string('item_type')->default('normal');
                $table->string('file')->nullable();
                $table->text('link')->nullable();
                $table->string('file_type')->nullable();
                $table->text('license_name')->nullable();
                $table->text('license_key')->nullable();
                $table->text('affiliate_link')->nullable();
                $table->unsignedBigInteger('seller_id')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('attributes')) {
            Schema::create('attributes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('item_id');
                $table->string('name')->nullable();
                $table->string('keyword')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('attribute_options')) {
            Schema::create('attribute_options', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('attribute_id');
                $table->string('name')->nullable();
                $table->string('keyword')->nullable();
                $table->double('price')->default(0);
                $table->string('stock')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('galleries')) {
            Schema::create('galleries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('item_id');
                $table->string('photo')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('campaign_items')) {
            Schema::create('campaign_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('item_id');
                $table->tinyInteger('status')->default(1);
                $table->tinyInteger('is_feature')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('item_id');
                $table->text('review')->nullable();
                $table->integer('rating')->default(5);
                $table->tinyInteger('status')->default(1);
                $table->string('subject')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('wishlists')) {
            Schema::create('wishlists', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('item_id');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('delivery_partners')) {
            Schema::create('delivery_partners', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('logo')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('shipping_services')) {
            Schema::create('shipping_services', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->double('price')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->tinyInteger('is_condition')->default(0);
                $table->double('minimum_price')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('states')) {
            Schema::create('states', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->double('price')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->string('type')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('promo_codes')) {
            Schema::create('promo_codes', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('code_name')->nullable();
                $table->double('discount')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->integer('no_of_times')->default(0);
                $table->string('type')->default('percentage');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->default(0);
                $table->text('user_info')->nullable();
                $table->longText('cart')->nullable();
                $table->text('shipping')->nullable();
                $table->text('discount')->nullable();
                $table->string('payment_method')->nullable();
                $table->string('txnid')->nullable();
                $table->string('charge_id')->nullable();
                $table->string('transaction_number')->nullable();
                $table->string('order_status')->default('Pending');
                $table->string('payment_status')->default('Unpaid');
                $table->text('shipping_info')->nullable();
                $table->text('billing_info')->nullable();
                $table->string('currency_sign')->nullable();
                $table->string('currency_value')->nullable();
                $table->double('tax')->default(0);
                $table->double('state_price')->default(0);
                $table->text('state')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('track_orders')) {
            Schema::create('track_orders', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->unsignedBigInteger('item_id')->nullable();
                $table->unsignedBigInteger('order_id');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->double('amount')->default(0);
                $table->string('email')->nullable();
                $table->string('txn_id')->nullable();
                $table->string('currency_sign')->nullable();
                $table->string('currency_value')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->tinyInteger('is_read')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('bcategories')) {
            Schema::create('bcategories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('title_ar')->nullable();
                $table->string('slug')->nullable();
                $table->longText('details')->nullable();
                $table->string('photo')->nullable();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('tags')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->text('meta_descriptions')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('fcategories')) {
            Schema::create('fcategories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->text('text')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->text('meta_keywords')->nullable();
                $table->text('meta_descriptions')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->text('details')->nullable();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('title_ar')->nullable();
                $table->string('slug')->nullable();
                $table->longText('details')->nullable();
                $table->longText('details_ar')->nullable();
                $table->tinyInteger('pos')->default(0);
                $table->text('meta_keywords')->nullable();
                $table->text('meta_descriptions')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sliders')) {
            Schema::create('sliders', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('logo')->nullable();
                $table->string('photo')->nullable();
                $table->string('link')->nullable();
                $table->text('details')->nullable();
                $table->string('home_page')->default('theme1');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->text('details')->nullable();
                $table->string('photo')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('features')) {
            Schema::create('features', function (Blueprint $table) {
                $table->id();
                $table->string('icon')->nullable();
                $table->string('title')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('socials')) {
            Schema::create('socials', function (Blueprint $table) {
                $table->id();
                $table->string('link')->nullable();
                $table->string('icon')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('subscribers')) {
            Schema::create('subscribers', function (Blueprint $table) {
                $table->id();
                $table->string('email')->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('tickets')) {
            Schema::create('tickets', function (Blueprint $table) {
                $table->id();
                $table->string('subject')->nullable();
                $table->unsignedBigInteger('user_id');
                $table->string('file')->nullable();
                $table->text('message')->nullable();
                $table->string('status')->default('Pending');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ticket_id');
                $table->unsignedBigInteger('user_id');
                $table->text('message')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('email_templates')) {
            Schema::create('email_templates', function (Blueprint $table) {
                $table->id();
                $table->string('type')->nullable();
                $table->string('subject')->nullable();
                $table->longText('body')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('languages')) {
            Schema::create('languages', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('file')->nullable();
                $table->string('language')->nullable();
                $table->tinyInteger('rtl')->default(0);
                $table->tinyInteger('is_default')->default(0);
                $table->string('type')->default('Website');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('currencies')) {
            Schema::create('currencies', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('sign')->nullable();
                $table->double('value')->default(1);
                $table->tinyInteger('is_default')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payment_settings')) {
            Schema::create('payment_settings', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('type')->nullable();
                $table->text('information')->nullable();
                $table->string('unique_keyword')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->string('photo')->nullable();
                $table->text('text')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sitemaps')) {
            Schema::create('sitemaps', function (Blueprint $table) {
                $table->id();
                $table->string('sitemap_url')->nullable();
                $table->string('filename')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('estimated_deliveries')) {
            Schema::create('estimated_deliveries', function (Blueprint $table) {
                $table->id();
                $table->string('duration')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('return_policies')) {
            Schema::create('return_policies', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->text('details')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('home_cutomizes')) {
            Schema::create('home_cutomizes', function (Blueprint $table) {
                $table->id();
                $table->text('banner_first')->nullable();
                $table->text('banner_secend')->nullable();
                $table->text('banner_third')->nullable();
                $table->text('popular_category')->nullable();
                $table->text('two_column_category')->nullable();
                $table->text('feature_category')->nullable();
                $table->text('home_page4')->nullable();
                $table->text('home_4_popular_category')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('extra_settings')) {
            Schema::create('extra_settings', function (Blueprint $table) {
                $table->id();
                $table->tinyInteger('is_t4_slider')->default(1);
                $table->tinyInteger('is_t4_featured_banner')->default(1);
                $table->tinyInteger('is_t4_specialpick')->default(1);
                $table->tinyInteger('is_t4_3_column_banner_first')->default(1);
                $table->tinyInteger('is_t4_flashdeal')->default(1);
                $table->tinyInteger('is_t4_3_column_banner_second')->default(1);
                $table->tinyInteger('is_t4_popular_category')->default(1);
                $table->tinyInteger('is_t4_2_column_banner')->default(1);
                $table->tinyInteger('is_t4_blog_section')->default(1);
                $table->tinyInteger('is_t4_brand_section')->default(1);
                $table->tinyInteger('is_t4_service_section')->default(1);
                $table->tinyInteger('is_t3_slider')->default(1);
                $table->tinyInteger('is_t3_service_section')->default(1);
                $table->tinyInteger('is_t3_3_column_banner_first')->default(1);
                $table->tinyInteger('is_t3_popular_category')->default(1);
                $table->tinyInteger('is_t3_flashdeal')->default(1);
                $table->tinyInteger('is_t3_3_column_banner_second')->default(1);
                $table->tinyInteger('is_t3_pecialpick')->default(1);
                $table->tinyInteger('is_t3_brand_section')->default(1);
                $table->tinyInteger('is_t3_2_column_banner')->default(1);
                $table->tinyInteger('is_t3_blog_section')->default(1);
                $table->tinyInteger('is_t2_slider')->default(1);
                $table->tinyInteger('is_t2_service_section')->default(1);
                $table->tinyInteger('is_t2_3_column_banner_first')->default(1);
                $table->tinyInteger('is_t2_flashdeal')->default(1);
                $table->tinyInteger('is_t2_new_product')->default(1);
                $table->tinyInteger('is_t2_3_column_banner_second')->default(1);
                $table->tinyInteger('is_t2_featured_product')->default(1);
                $table->tinyInteger('is_t2_bestseller_product')->default(1);
                $table->tinyInteger('is_t2_toprated_product')->default(1);
                $table->tinyInteger('is_t2_2_column_banner')->default(1);
                $table->tinyInteger('is_t2_blog_section')->default(1);
                $table->tinyInteger('is_t2_brand_section')->default(1);
                $table->tinyInteger('is_t3_three_column_category')->default(1);
                $table->tinyInteger('is_t2_three_column_category')->default(1);
                $table->tinyInteger('is_t1_falsh')->default(1);
                $table->tinyInteger('is_t2_falsh')->default(1);
                $table->tinyInteger('is_t3_falsh')->default(1);
                $table->tinyInteger('is_t4_falsh')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('home_page_title')->nullable();
                $table->string('logo')->nullable();
                $table->string('favicon')->nullable();
                $table->string('loader')->nullable();
                $table->tinyInteger('is_loader')->default(0);
                $table->string('feature_image')->nullable();
                $table->string('primary_color')->nullable();
                $table->tinyInteger('smtp_check')->default(0);
                $table->string('email_host')->nullable();
                $table->string('email_port')->nullable();
                $table->string('email_encryption')->nullable();
                $table->string('email_user')->nullable();
                $table->string('email_pass')->nullable();
                $table->string('email_from')->nullable();
                $table->string('email_from_name')->nullable();
                $table->string('contact_email')->nullable();
                $table->string('version')->nullable();
                $table->string('google_analytics_id')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->text('meta_description')->nullable();
                $table->tinyInteger('is_shop')->default(1);
                $table->tinyInteger('is_blog')->default(1);
                $table->tinyInteger('is_faq')->default(1);
                $table->tinyInteger('is_contact')->default(1);
                $table->tinyInteger('facebook_check')->default(0);
                $table->string('facebook_client_id')->nullable();
                $table->string('facebook_client_secret')->nullable();
                $table->string('facebook_redirect')->nullable();
                $table->tinyInteger('google_check')->default(0);
                $table->string('google_client_id')->nullable();
                $table->string('google_client_secret')->nullable();
                $table->string('google_redirect')->nullable();
                $table->double('min_price')->default(0);
                $table->double('max_price')->default(10000);
                $table->integer('view_product')->default(12);
                $table->tinyInteger('is_attribute_search')->default(1);
                $table->tinyInteger('is_range_search')->default(1);
                $table->string('footer_phone')->nullable();
                $table->string('footer_address')->nullable();
                $table->string('footer_email')->nullable();
                $table->string('footer_gateway_img')->nullable();
                $table->text('social_link')->nullable();
                $table->string('friday_start')->nullable();
                $table->string('friday_end')->nullable();
                $table->string('satureday_start')->nullable();
                $table->string('satureday_end')->nullable();
                $table->string('copy_right')->nullable();
                $table->tinyInteger('is_slider')->default(1);
                $table->tinyInteger('is_category')->default(1);
                $table->tinyInteger('is_product')->default(1);
                $table->tinyInteger('is_top_banner')->default(1);
                $table->tinyInteger('is_recent')->default(1);
                $table->tinyInteger('is_top')->default(1);
                $table->tinyInteger('is_best')->default(1);
                $table->tinyInteger('is_flash')->default(1);
                $table->tinyInteger('is_brand')->default(1);
                $table->tinyInteger('is_blogs')->default(1);
                $table->tinyInteger('is_campaign')->default(1);
                $table->tinyInteger('is_brands')->default(1);
                $table->tinyInteger('is_bottom_banner')->default(1);
                $table->tinyInteger('is_service')->default(1);
                $table->string('campaign_title')->nullable();
                $table->string('campaign_end_date')->nullable();
                $table->tinyInteger('campaign_status')->default(1);
                $table->string('twilio_sid')->nullable();
                $table->string('twilio_token')->nullable();
                $table->string('twilio_form_number')->nullable();
                $table->string('twilio_country_code')->nullable();
                $table->tinyInteger('is_twilio')->default(0);
                $table->text('twilio_section')->nullable();
                $table->tinyInteger('is_announcement')->default(0);
                $table->text('announcement')->nullable();
                $table->integer('announcement_delay')->default(0);
                $table->tinyInteger('is_maintainance')->default(0);
                $table->string('maintainance_image')->nullable();
                $table->text('maintainance_text')->nullable();
                $table->tinyInteger('is_three_c_b_first')->default(1);
                $table->tinyInteger('is_popular_category')->default(1);
                $table->tinyInteger('is_section_track')->default(1);
                $table->tinyInteger('is_three_c_b_second')->default(1);
                $table->tinyInteger('is_featured_category')->default(1);
                $table->tinyInteger('is_highlighted')->default(1);
                $table->tinyInteger('is_two_column_category')->default(1);
                $table->tinyInteger('is_popular_brand')->default(1);
                $table->tinyInteger('is_two_c_b')->default(1);
                $table->string('theme')->default('theme1');
                $table->tinyInteger('recaptcha')->default(0);
                $table->string('google_recaptcha_secret_key')->nullable();
                $table->string('google_recaptcha_site_key')->nullable();
                $table->tinyInteger('currency_direction')->default(1);
                $table->text('google_analytics')->nullable();
                $table->text('google_adsense')->nullable();
                $table->text('facebook_pixel')->nullable();
                $table->text('facebook_messenger')->nullable();
                $table->tinyInteger('is_google_analytics')->default(0);
                $table->tinyInteger('is_google_adsense')->default(0);
                $table->tinyInteger('is_facebook_pixel')->default(0);
                $table->tinyInteger('is_facebook_messenger')->default(0);
                $table->string('announcement_link')->nullable();
                $table->tinyInteger('is_privacy_trams')->default(1);
                $table->string('policy_link')->nullable();
                $table->string('terms_link')->nullable();
                $table->tinyInteger('is_guest_checkout')->default(1);
                $table->longText('custom_css')->nullable();
                $table->string('announcement_type')->nullable();
                $table->string('announcement_title')->nullable();
                $table->text('announcement_details')->nullable();
                $table->text('disqus')->nullable();
                $table->tinyInteger('is_disqus')->default(0);
                $table->tinyInteger('is_cookie')->default(0);
                $table->text('cookie_text')->nullable();
                $table->string('decimal_separator')->default('.');
                $table->string('thousand_separator')->default(',');
                $table->tinyInteger('is_decimal')->default(1);
                $table->tinyInteger('order_mail')->default(1);
                $table->tinyInteger('ticket_mail')->default(1);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'settings', 'extra_settings', 'home_cutomizes', 'return_policies', 'estimated_deliveries',
            'sitemaps', 'payment_settings', 'currencies', 'languages', 'email_templates', 'messages',
            'tickets', 'subscribers', 'socials', 'features', 'services', 'sliders', 'pages', 'faqs',
            'fcategories', 'posts', 'bcategories', 'notifications', 'transactions', 'track_orders',
            'orders', 'promo_codes', 'states', 'shipping_services', 'delivery_partners', 'wishlists',
            'reviews', 'campaign_items', 'galleries', 'attribute_options', 'attributes', 'items',
            'taxes', 'brands', 'chield_categories', 'subcategories', 'categories', 'social_providers',
            'failed_jobs', 'password_resets', 'users', 'admins', 'roles',
        ];
        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
