<?php

// ************************************ ADMIN PANEL **********************************************

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['adminlocalize', 'demo']], function () {
    Route::prefix('admin')->group(function () {
        //------------ AUTH ------------
        Route::get('/login', 'Auth\Back\LoginController@showForm')->name('back.login');
        Route::post('/login-submit', 'Auth\Back\LoginController@login')->name('back.login.submit');
        Route::get('/logout', 'Auth\Back\LoginController@logout')->name('back.logout');

        //------------ FORGOT ------------
        Route::get('/forgot', 'Auth\Back\ForgotController@showForm')->name('back.forgot');
        Route::post('/forgot-submit', 'Auth\Back\ForgotController@forgot')->name('back.forgot.submit');
        Route::get('/change-password/{token}', 'Auth\Back\ForgotController@showChangePassForm')->name('back.change.token');
        Route::post('/change-password-submit', 'Auth\Back\ForgotController@changepass')->name('back.change.password');

        //------------ DASHBOARD & PROFILE ------------
        Route::get('/dashbourd', 'Back\AccountController@index')->name('back.dashboard');
        
        // Clear Cache
        Route::get('/clear-homepage-cache', function() {
            $languages = \App\Models\Language::all();
            foreach ($languages as $lang) {
                \Illuminate\Support\Facades\Cache::forget('homepage_data_' . $lang->name);
            }
            return redirect()->back()->withSuccess(__('Homepage cache cleared successfully.'));
        })->name('back.clear.homepage.cache');

        Route::get('/profile', 'Back\AccountController@profileForm')->name('back.profile');
        Route::post('/profile/update', 'Back\AccountController@updateProfile')->name('back.profile.update');
        Route::get('/password', 'Back\AccountController@passwordResetForm')->name('back.password');
        Route::post('/password/update', 'Back\AccountController@updatePassword')->name('back.password.update');

        Route::get('bulk/deletes', 'Back\BulkDeleteController@bulkDelete')->name('back.bulk.delete');


        // Full order management (admin)
        Route::group(['middleware' => 'permissions:Manage Orders'], function () {
            Route::delete('/order/delete/{id}', 'Back\OrderController@delete')->name('back.order.delete');
            Route::get('/order/edit/{id}', 'Back\OrderController@edit')->name('back.order.edit');
            Route::post('/order/update/{id}', 'Back\OrderController@update')->name('back.order.update');
            Route::get('/order/print/{id}', 'Back\OrderController@printOrder')->name('back.order.print');
            Route::get('/order/invoice/{id}', 'Back\OrderController@invoice')->name('back.order.invoice');

            //------------ PART REQUESTS ------------
            Route::delete('part-request/delete/{id}', 'Back\PartRequestController@delete')->name('back.part_request.delete');
        });

        // View orders (Warehouse / Support / Customer Support) — no financial access required
        Route::group(['middleware' => 'permissions:View Orders,Manage Orders'], function () {
            //------------ ORDER ------------
            Route::get('orders', 'Back\OrderController@index')->name('back.order.index');

            //------------ RETURN REQUESTS ------------
            Route::get('return-requests', 'Back\ReturnRequestController@index')->name('back.return_request.index');
            Route::get('return-request/status/{id}/{status}', 'Back\ReturnRequestController@status')->name('back.return_request.status');
            Route::delete('return-request/delete/{id}', 'Back\ReturnRequestController@delete')->name('back.return_request.delete');
        });

        Route::group(['middleware' => 'permissions:Update Order Status,Manage Orders,Customer Care'], function () {
            Route::get('/order/status/{id}/{field}/{value}', 'Back\OrderController@status')->name('back.order.status');
            Route::get('part-request/status/{id}/{status}', 'Back\PartRequestController@status')->name('back.part_request.status');
        });

        Route::group(['middleware' => 'permissions:Manage Site,Customer Care,View Orders'], function () {
            //------------ PART REQUESTS ------------
            Route::get('part-requests', 'Back\PartRequestController@index')->name('back.part_request.index');
            Route::delete('part-request/delete/{id}', 'Back\PartRequestController@delete')->name('back.part_request.delete');

            //------------ CONTACT MESSAGES ------------
            Route::get('contact-messages', 'Back\ContactMessageController@index')->name('back.contact_message.index');
            Route::get('contact-message/status/{id}/{status}', 'Back\ContactMessageController@status')->name('back.contact_message.status');
            Route::delete('contact-message/delete/{id}', 'Back\ContactMessageController@delete')->name('back.contact_message.delete');
        });

        // Full product management
        Route::group(['middleware' => 'permissions:Manage Products'], function () {

            //------------ ITEM ------------
            Route::get('item/add', 'Back\ItemController@add')->name('back.item.add');
            // ——— Standalone product type pages ———
            Route::get('item/create-simple',    'Back\ItemController@createSimple')->name('back.item.create.simple');
            Route::get('item/create-variation', 'Back\ItemController@createVariation')->name('back.item.create.variation');
            Route::post('item/store-variation', 'Back\ItemController@storeVariation')->name('back.item.store.variation');
            Route::get('item/status/{item}/{status}', 'Back\ItemController@status')->name('back.item.status');
            Route::get('get/subcategory', 'Back\ItemController@getsubCategory')->name('back.get.subcategory');
            Route::get('get/childcategory', 'Back\ItemController@getChildCategory')->name('back.get.childcategory');
            Route::get('get/subchildcategory', 'Back\ItemController@getSubChildCategory')->name('back.get.subchildcategory');
            Route::get('get/grandchildcategory', 'Back\ItemController@getGrandChildCategory')->name('back.get.grandchildcategory');
            Route::resource('item', 'Back\ItemController', ['as' => 'back', 'except' => 'show', 'getsubCategory']);
            Route::get('item/highlight/{item}', 'Back\ItemController@highlight')->name('back.item.highlight');
            Route::post('item/highlight/update/{item}', 'Back\ItemController@highlight_update')->name('back.item.highlight.update');
            Route::get('item/galleries/{item}', 'Back\ItemController@galleries')->name('back.item.gallery');
            Route::post('item/galleries/update', 'Back\ItemController@galleriesUpdate')->name('back.item.galleries.update');
            Route::delete('item/gallery/{gallery}/delete', 'Back\ItemController@galleryDelete')->name('back.item.gallery.delete');

            // Bulk product upload
            Route::get('/product/csv/export', 'Back\CsvProductController@export')->name('back.csv.export');
            Route::get('bulk/product/index', 'Back\CsvProductController@index')->name('back.bulk.product.index');
            Route::post('csv/import', 'Back\CsvProductController@import')->name('back.csv.import');
            Route::get('order/csv/export', 'Back\CsvProductController@orderExport')->name('back.csv.order.export');

            // summernote image upload
            Route::post('/summernote/image/upload', 'Back\ItemController@summernoteUpload')->name('back.summernote.image.upload');

            // Campaign offer
            Route::resource('/campaign', 'Back\CampaignController', ['as' => 'back', 'except' => 'show']);
            Route::get('campaign/status/{id}/{status}/{type}', 'Back\CampaignController@status')->name('back.campaign.status');

            // --------- DIGITAL PRODUCT -----------//
            Route::get('/digital/create', 'Back\ItemController@deigitalItemCreate')->name('back.digital.item.create');
            Route::post('/digital/store', 'Back\ItemController@deigitalItemStore')->name('back.digital.item.store');
            Route::get('/digital/edit/{id}', 'Back\ItemController@deigitalItemEdit')->name('back.digital.item.edit');

            // --------- LICENSE PRODUCT -----------//
            Route::get('/license/create', 'Back\ItemController@licenseItemCreate')->name('back.license.item.create');
            Route::post('/license/store', 'Back\ItemController@licenseItemStore')->name('back.license.item.store');
            Route::get('/license/edit/{id}', 'Back\ItemController@licenseItemEdit')->name('back.license.item.edit');

            // ----------- AFFILIATE PRODUCT -----------//
            Route::resource('affiliate', 'Back\AffiliateController', ['as' => 'back']);

            /* Redundant External Attribute Routes - Now Handled Inline
            Route::prefix('{item}')->group(function () {
                Route::resource('attribute', 'Back\AttributeController', ['as' => 'back', 'except' => 'show']);
                Route::resource('option', 'Back\AttributeOptionController', ['as' => 'back', 'except' => 'show']);
            });
            */

            //------------ BRAND ------------
            Route::get('brand/status/{id}/{status}/{type}', 'Back\BrandController@status')->name('back.brand.status');
            Route::resource('brand', 'Back\BrandController', ['as' => 'back', 'except' => 'show']);

            //------------ CAR MODEL ------------
            Route::get('car-model/status/{carModel}/{status}', 'Back\CarModelController@status')->name('back.car_model.status');
            Route::get('car-model/get-models', 'Back\CarModelController@getModels')->name('back.car_model.get_models');
            Route::resource('car-model', 'Back\CarModelController', ['as' => 'back', 'except' => 'show']);

            //------------ REVIEW ----------------//
            Route::get('review/status/{id}/{status}', 'Back\ReviewController@status')->name('back.review.status');
            Route::resource('review', 'Back\ReviewController', ['as' => 'back', 'except' => ['create', 'store', 'edit', 'update']]);

            //------------ SHIPPING PROPERTY ------------
            Route::get('shipping-property', 'Back\ShippingPropertyController@index')->name('back.shipping_property.index');
            Route::get('shipping-property/status/{type}/{id}/{status}', 'Back\ShippingPropertyController@status')->name('back.shipping_property.status');

            // Delivery Partner
            Route::post('shipping-property/delivery-partner/store', 'Back\ShippingPropertyController@store_delivery_partner')->name('back.delivery_partner.store');
            Route::post('shipping-property/delivery-partner/update/{id}', 'Back\ShippingPropertyController@update_delivery_partner')->name('back.delivery_partner.update');
            Route::get('shipping-property/delivery-partner/delete/{id}', 'Back\ShippingPropertyController@delete_delivery_partner')->name('back.delivery_partner.delete');

            // Estimated Delivery
            Route::post('shipping-property/estimated-delivery/store', 'Back\ShippingPropertyController@store_estimated_delivery')->name('back.estimated_delivery.store');
            Route::post('shipping-property/estimated-delivery/update/{id}', 'Back\ShippingPropertyController@update_estimated_delivery')->name('back.estimated_delivery.update');
            Route::get('shipping-property/estimated-delivery/delete/{id}', 'Back\ShippingPropertyController@delete_estimated_delivery')->name('back.estimated_delivery.delete');

            // Return Policy
            Route::post('shipping-property/return-policy/store', 'Back\ShippingPropertyController@store_return_policy')->name('back.return_policy.store');
            Route::post('shipping-property/return-policy/update/{id}', 'Back\ShippingPropertyController@update_return_policy')->name('back.return_policy.update');
            Route::get('shipping-property/return-policy/delete/{id}', 'Back\ShippingPropertyController@delete_return_policy')->name('back.return_policy.delete');
        });

        // View products only (Marketing) — read-only, no create/edit/delete
        Route::group(['middleware' => 'permissions:View Products,Manage Products'], function () {
            Route::get('stock/out/product', 'Back\ItemController@stockOut')->name('back.item.stock.out');
            Route::get('item', 'Back\ItemController@index')->name('back.item.index');
        });

        // Manage stock quantities (Warehouse)
        Route::group(['middleware' => 'permissions:Manage Stock,Manage Products'], function () {
            Route::get('transaction/csv/export', 'Back\CsvProductController@transactionExport')->name('back.csv.transaction.export');
        });

        // View promotions / campaign list (Marketing)
        Route::group(['middleware' => 'permissions:View Promotions,Manage Products'], function () {
            Route::get('campaign', 'Back\CampaignController@index')->name('back.campaign.index');
        });

        //------------ NOTIFICATIONS ------------
        Route::get('/notifications', 'Back\NotificationController@notifications')->name('back.notifications');
        Route::get('/notifications/all', 'Back\NotificationController@notifications')->name('back.notification.index');
        Route::get('/notifications/view', 'Back\NotificationController@view_notification')->name('back.view.notification');
        Route::get('/notification/delete/{id}', 'Back\NotificationController@delete')->name('back.notification.delete');
        Route::get('/notifications/clear', 'Back\NotificationController@clear_notf')->name('back.notifications.clear');


        Route::group(['middleware' => 'permissions:Manage Categories'], function () {
            //------------ CATEGORY ------------
            Route::get('category/status/{id}/{status}', 'Back\CategoryController@status')->name('back.category.status');
            Route::get('category/feature/{id}/{status}', 'Back\CategoryController@feature')->name('back.category.feature');
            Route::resource('category', 'Back\CategoryController', ['as' => 'back', 'except' => 'show']);

            //------------ SUB CATEGORY ------------
            Route::get('subcategory/status/{id}/{status}', 'Back\SubCategoryController@status')->name('back.subcategory.status');
            Route::resource('subcategory', 'Back\SubCategoryController', ['as' => 'back', 'except' => 'show']);

            //------------ CHILD CATEGORY ------------
            Route::get('childcategory/status/{id}/{status}', 'Back\ChieldCategoryController@status')->name('back.childcategory.status');
            Route::resource('childcategory', 'Back\ChieldCategoryController', ['as' => 'back', 'except' => 'show']);

            //------------ SUB CHILD CATEGORY ------------
            Route::get('subchildcategory/status/{id}/{status}', 'Back\SubChildCategoryController@status')->name('back.subchildcategory.status');
            Route::resource('subchildcategory', 'Back\SubChildCategoryController', ['as' => 'back', 'except' => 'show']);

            //------------ GRAND CHILD CATEGORY ------------
            Route::get('grandchildcategory/status/{id}/{status}', 'Back\GrandChildCategoryController@status')->name('back.grandchildcategory.status');
            Route::resource('grandchildcategory', 'Back\GrandChildCategoryController', ['as' => 'back', 'except' => 'show']);
        });

        // Global Attribute Routes (Deprecated)
        // Route::get('attributes/create/global', 'Back\AttributeController@createGlobal')->name('back.attribute.create.global');
        // Route::post('attributes/store/global', 'Back\AttributeController@storeGlobal')->name('back.attribute.store.global');


        Route::group(['middleware' => 'permissions:Customer List'], function () {
            //------------ USER ------------
            Route::resource('user', 'Back\UserController', ['as' => 'back', 'except' => ['create', 'store', 'edit']]);
        });

        Route::group(['middleware' => 'permissions:Ecommerce,Manage Prices'], function () {
            //------------ PROMO CODE ------------
            Route::get('code/status/{id}/{status}', 'Back\PromoCodeController@status')->name('back.code.status');
            Route::resource('code', 'Back\PromoCodeController', ['as' => 'back', 'except' => 'show']);
        });

        Route::group(['middleware' => 'permissions:Ecommerce'], function () {

            //------------ TAX SETTING ------------
            Route::get('tax/status/{id}/{status}', 'Back\TaxController@status')->name('back.tax.status');
            Route::resource('tax', 'Back\TaxController', ['as' => 'back', 'except' => 'show']);

            Route::get('state/status/{id}/{status}', 'Back\StateController@status')->name('back.state.status');
            Route::resource('state', 'Back\StateController', ['as' => 'back', 'except' => 'show']);

            //------------ SHIPPING SERVICE ------------
            Route::get('shipping/status/{id}/{status}', 'Back\ShippingServiceController@status')->name('back.shipping.status');
            Route::resource('shipping', 'Back\ShippingServiceController', ['as' => 'back', 'except' => 'show']);

            //------------ CURRENCY ------------
            Route::get('currency/status/{id}/{status}', 'Back\CurrencyController@status')->name('back.currency.status');
            Route::resource('currency', 'Back\CurrencyController', ['as' => 'back', 'except' => 'show']);

        });

        //------------ PAYMENT SETTING (Ecommerce OR Manage Payments) ------------
        Route::group(['middleware' => 'permissions:Ecommerce,Manage Payments'], function () {
            Route::get('/setting/payment', 'Back\PaymentSettingController@payment')->name('back.setting.payment');
            Route::post('/setting/payment/update', 'Back\PaymentSettingController@update')->name('back.setting.payment.update');
        });

        // Manage prices, discounts, VAT (Accountant)
        // Group merged above.



        // CSV export — restricted to Export Customer Data permission
        Route::group(['middleware' => 'permissions:Export Customer Data,Manage Products'], function () {
            Route::get('/customers/csv/export', 'Back\CsvProductController@export')->name('back.csv.export.customers');
        });

        // View financial reports (Accountant)
        Route::group(['middleware' => 'permissions:View Financial Reports,Transactions'], function () {
            Route::get('/transactions', 'Back\TranactionController@index')->name('back.transaction.index.financial');
        });

        Route::group(['middleware' => 'permissions:System Backup'], function () {

            // -------------- SYSTEM BACKUP ---------------//
            Route::get('system/backup', 'Back\BackupController@systemBackup')->name('back.system.backup');
            Route::get('database/backup', 'Back\BackupController@databaseBackup')->name('back.database.backup');
        });

        Route::group(['middleware' => 'permissions:Manages Tickets'], function () {
            //------------ TICKET ------------
            Route::resource('ticket', 'Back\TicketController', ['as' => 'back', 'except' => 'show']);
            Route::get('ticket/status/{id}', 'Back\TicketController@status')->name('back.ticket.status');
        });

        Route::group(['middleware' => 'permissions:Manage Blogs'], function () {
            //------------ CATEGORY ------------
            Route::get('bcategory/status/{id}/{status}', 'Back\BcategoryController@status')->name('back.bcategory.status');
            Route::resource('bcategory', 'Back\BcategoryController', ['as' => 'back', 'except' => 'show']);

            //------------ POST ------------
            Route::resource('post', 'Back\PostController', ['as' => 'back', 'except' => 'show']);
            Route::delete('post/delete/{key}/{id}', 'Back\PostController@delete')->name('back.post.photo.delete');
        });

        Route::group(['middleware' => 'permissions:Transactions'], function () {
            //------------ TRANSACTION ----------------//
            Route::get('/transactions', 'Back\TranactionController@index')->name('back.transaction.index');
            Route::delete('/transaction/delete/{id}', 'Back\TranactionController@delete')->name('back.transaction.delete');
        });

        Route::group(['middleware' => 'permissions:View Basic Sales,Transactions'], function () {
            // Basic sales view for Marketing role (no detailed financial breakdown)
            Route::get('/sales/basic', 'Back\TranactionController@index')->name('back.sales.basic');
        });

        Route::group(['middleware' => 'permissions:Manage Faqs Contents'], function () {

            //------------ FAQ CATEGORY ------------
            Route::get('faq-category/status/{id}/{status}', 'Back\FcategoryController@status')->name('back.fcategory.status');
            Route::resource('fcategory', 'Back\FcategoryController', ['as' => 'back', 'except' => 'show']);

            //------------ FAQ ------------
            Route::resource('faq', 'Back\FaqController', ['as' => 'back', 'except' => 'show']);
        });

        Route::group(['middleware' => 'permissions:Manage System User'], function () {

            //------------ ROLE ------------
            Route::resource('role', 'Back\RoleController', ['as' => 'back', 'except' => 'show']);

            //------------ STAFF ------------
            Route::resource('staff', 'Back\StaffController', ['as' => 'back', 'except' => 'show']);
        });

        Route::group(['middleware' => 'permissions:Manages Pages'], function () {

            //------------ PAGE ------------
            Route::get('page/pos/{id}/{pos}', 'Back\PageController@pos')->name('back.page.pos');
            Route::resource('page', 'Back\PageController', ['as' => 'back', 'except' => 'show']);
        });

        Route::group(['middleware' => 'permissions:Manage Site'], function () {

            //------------ SOCIAL ------------
            Route::resource('social', 'Back\SocialController', ['as' => 'back', 'except' => 'show']);

            //------------ FEATURE ------------
            Route::get('feature/image', 'Back\FeatureController@featureImage')->name('back.feature.image');
            Route::resource('feature', 'Back\FeatureController', ['as' => 'back', 'except' => 'show']);

            //------------ SETTING ------------
            Route::get('/setting/menu', 'Back\SettingController@menu')->name('back.setting.menu');
            Route::get('/setting/social', 'Back\SettingController@social')->name('back.setting.social');
            Route::get('/setting/system', 'Back\SettingController@system')->name('back.setting.system');
            Route::post('/setting/update', 'Back\SettingController@update')->name('back.setting.update');
            Route::post('/setting/update/visiable', 'Back\SettingController@visiable')->name('back.setting.visible.update');
            Route::get('/announcement', 'Back\SettingController@announcement')->name('back.subscribers.announcement');
            Route::get('/cookie/alert', 'Back\SettingController@cookie')->name('back.cookie.alert');
            Route::get('/maintainance', 'Back\SettingController@maintainance')->name('back.setting.maintainance');

            // ------ Menu Builder 
            Route::get('/menu', 'Back\MenuController@index')->name('back.menu.index');
            Route::post('/menu/update', 'Back\MenuController@update')->name('back.menu.update');

            //   Home Page Customizations
            Route::get('home-page', 'Back\HomePageController@index')->name('back.homePage');
            Route::post('home-page/hero/banner/update', 'Back\HomePageController@hero_banner_update')->name('back.hero.banner.update');
            Route::post('home-page/first/banner/update', 'Back\HomePageController@first_banner_update')->name('back.first.banner.update');
            Route::post('home-page/secend/banner/update', 'Back\HomePageController@secend_banner_update')->name('back.secend.banner.update');
            Route::post('home-page/third/banner/update', 'Back\HomePageController@third_banner_update')->name('back.third.banner.update');
            Route::post('home-page/popular/category/update', 'Back\HomePageController@popular_category_update')->name('back.popular.category.update');
            Route::post('home-page/tree/cloumn/category/update', 'Back\HomePageController@tree_column_category_update')->name('back.tree.column.category.update');
            Route::post('home-page/feature/category/category/update', 'Back\HomePageController@feature_category_update')->name('back.feature.category.update');
            Route::post('home-page4/banner/update', 'Back\HomePageController@homepage4update')->name('back.home_page4.banner.update');
            Route::post('home-page4/category/update', 'Back\HomePageController@homepage4categoryupdate')->name('back.home4.category.update');
            Route::post('home-page/campaign/banner/update', 'Back\HomePageController@campaign_banner_update')->name('back.campaign.banner.update');
            Route::post('home-page/search/banner/update', 'Back\HomePageController@search_banner_update')->name('back.search.banner.update');
            Route::post('home-page/custom-sections/update', 'Back\HomePageController@custom_sections_update')->name('back.custom_sections.update');
            Route::post('home-page/breadcrumb-image/update', 'Back\HomePageController@breadcrumb_image_update')->name('back.breadcrumb.image.update');
            Route::post('home-page/top-header/update', 'Back\HomePageController@top_header_update')->name('back.top_header.update');
            Route::get('home-page/top-header/banner-delete/{index}/{lang}', 'Back\HomePageController@top_header_banner_delete')->name('back.top_header.banner.delete');
            Route::get('home-page/image-delete/{section}/{key}/{lang?}', 'Back\HomePageController@delete_section_image')->name('back.homePage.image.delete');
            Route::post('home-page/popup/update', 'Back\HomePageController@popup_update')->name('back.popup.update');


            //----------- SECTION SETTING -----------//
            Route::get('/setting/section', 'Back\SettingController@section')->name('back.setting.section');
            Route::get('/setting/storage', 'Back\SettingController@storage')->name('back.setting.storage');
            Route::post('/setting/storage/link', 'Back\SettingController@storageLink')->name('back.setting.storage.link');
            //------------ EMAIL TEMPLATE ------------
            Route::get('/setting/email', 'Back\EmailSettingController@email')->name('back.setting.email');
            Route::post('/setting/email/update', 'Back\EmailSettingController@emailUpdate')->name('back.email.update');
            Route::get('email/template/{template}/edit', 'Back\EmailSettingController@edit')->name('back.template.edit');
            Route::put('email/template/update/{template}', 'Back\EmailSettingController@update')->name('back.template.update');

            // ----------- SMS SETTING ---------------//
            Route::get('/setting/configuration/sms', 'Back\SmsSettingController@sms')->name('back.setting.sms');
            Route::post('/setting/sms/update', 'Back\SmsSettingController@smsUpdate')->name('back.sms.update');
            // ----------- SMS SETTING ---------------//

            //------------ LANGUAGE SETTING ------------
            Route::resource('language', 'Back\LanguageController', ['as' => 'back']);
            Route::get('language/status/{id}/{status}', 'Back\LanguageController@status')->name('back.language.status');
            Route::get('language/sync/{id}', 'Back\LanguageController@sync')->name('back.language.sync');

            //------------ SLIDER ------------
            Route::resource('slider', 'Back\SliderController', ['as' => 'back', 'except' => 'show']);

            //------------ SERVICE ------------
            Route::resource('service', 'Back\ServiceController', ['as' => 'back', 'except' => 'show']);


            // --------- Genarate Sitemap _______
            Route::get('/sitemap', 'Back\SitemapController@index')->name('admin.sitemap.index');
            Route::get('/sitemap/add', 'Back\SitemapController@add')->name('admin.sitemap.add');
            Route::post('/sitemap/store', 'Back\SitemapController@store')->name('admin.sitemap.store');
            Route::delete('/sitemap/delete/{id}/', 'Back\SitemapController@delete')->name('admin.sitemap.delete');
            Route::post('/sitemap/download', 'Back\SitemapController@download')->name('admin.sitemap.download');
        });

        Route::group(['middleware' => 'permissions:Subscribers List'], function () {
            //------------ SUBSCRIBER ------------
            Route::get('/subscribers', 'Back\SubscriberController@index')->name('back.subscribers.index');
            Route::delete('/subscriber/delete/{id}', 'Back\SubscriberController@delete')->name('back.subscriber.delete');
            Route::get('/subscribers/send-mail', 'Back\SubscriberController@sendMail')->name('back.subscribers.mail');
            Route::post('/subscribers/send-mail/submit', 'Back\SubscriberController@sendMailSubmit')->name('back.subscribers.mail.submit');
        });
    });
});


// ************************************ ADMIN PANEL ENDS**********************************************



// ************************************ GLOBAL LOCALIZATION **********************************************

Route::group(['middleware' => 'maintainance'], function () {
    Route::group(['middleware' => 'localize'], function () {

        // ************************************ USER PANEL **********************************************

        Route::prefix('user')->group(function () {

            //------------ AUTH ------------
            Route::get('/verify', 'Auth\User\LoginController@showVerifyForm')->name('user.verify');
            Route::post('/email/verify/submit/asdfasdf', 'Auth\User\LoginController@verifySubmit')->name('user.verify.submit');
            Route::get('/login', 'Auth\User\LoginController@showForm')->name('user.login');
            Route::post('/login-submit', 'Auth\User\LoginController@login')->name('user.login.submit');
            Route::get('/logout', 'Auth\User\LoginController@logout')->name('user.logout');
            Route::get('/remove/account', 'User\AccountController@removeAccount')->name('user.account.remove');

            //------------ REGISTER ------------
            Route::get('/register', 'Auth\User\RegisterController@showForm')->name('user.register');
            Route::post('/register-submit', 'Auth\User\RegisterController@register')->name('user.register.submit');
            Route::get('/verify-link/{token}', 'Auth\User\RegisterController@verify')->name('user.account.verify');

            //------------ FORGOT ------------
            Route::get('/forgot', 'Auth\User\ForgotController@showForm')->name('user.forgot');
            Route::post('/forgot-submit', 'Auth\User\ForgotController@forgot')->name('user.forgot.submit');
            Route::get('/change-password/{token}', 'Auth\User\ForgotController@showChangePassForm')->name('user.change.token');
            Route::post('/change-password-submit', 'Auth\User\ForgotController@changepass')->name('user.change.password');



            //------------ DASHBOARD ------------
            Route::get('/dashboard', 'User\AccountController@index')->name('user.dashboard');
            Route::get('/profile', 'User\AccountController@profile')->name('user.profile');
            Route::get('/notifications', 'User\AccountController@notifications')->name('user.notifications');

            // ----------- TICKET ---------------//
            Route::get('/ticket', 'User\TicketController@ticket')->name('user.ticket');
            Route::get('/ticket/new', 'User\TicketController@ticketNew')->name('user.ticket.create');
            Route::post('/ticket/store', 'User\TicketController@ticketStore')->name('user.ticket.store');
            Route::get('/ticket/view/{id}', 'User\TicketController@ticketView')->name('user.ticket.view');
            Route::post('/ticket/reply/store', 'User\TicketController@ticketReply')->name('user.ticket.reply');
            Route::get('/ticket/delete/{id}', 'User\TicketController@ticketDelete')->name('user.ticket.delete');

            //------------ SETTING ------------
            Route::post('/profile/update', 'User\AccountController@profileUpdate')->name('user.profile.update');
            Route::get('/addresses', 'User\AccountController@addresses')->name('user.address');
            Route::post('/billing/addresses', 'User\AccountController@billingSubmit')->name('user.billing.submit');
            Route::post('/shipping/addresses', 'User\AccountController@shippingSubmit')->name('user.shipping.submit');

            //------------ ORDER ------------
            Route::get('/orders', 'User\OrderController@index')->name('user.order.index');
            Route::get('/order/print/{id}', 'User\OrderController@printOrder')->name('user.order.print');
            Route::get('/order/invoice/{id}', 'User\OrderController@details')->name('user.order.invoice');
            Route::get('/order/cancel/{id}', 'User\OrderController@cancelOrder')->name('user.order.cancel');
            Route::get('/order/return/{id}/{item_id}', 'User\OrderController@returnProduct')->name('user.order.return');
            Route::post('/order/return/submit', 'User\OrderController@returnProductSubmit')->name('user.order.return.submit');
            //------------ WISHLIST ------------
            Route::get('/wishlists', 'User\WishlistController@index')->name('user.wishlist.index');
            Route::get('/wishlist/store/{id}', 'User\WishlistController@store')->name('user.wishlist.store');
            Route::get('/wishlist/delete/{id}', 'User\WishlistController@delete')->name('user.wishlist.delete');
            Route::get('/wishlista/delete/all', 'User\WishlistController@alldelete')->name('user.wishlist.delete.all');

            //------------ GARAGE ------------
            Route::get('/garage', 'User\GarageController@index')->name('user.garage.index');
            Route::get('/garage/create', 'User\GarageController@create')->name('user.garage.create');
            Route::post('/garage/store', 'User\GarageController@store')->name('user.garage.store');
            Route::get('/garage/delete/{id}', 'User\GarageController@destroy')->name('user.garage.delete');
            Route::get('/garage/default/{id}', 'User\GarageController@setDefault')->name('user.garage.default');
        });


        Route::get('auth/{provider}', 'User\SocialLoginController@redirectToProvider')->name('social.provider');
        Route::get('auth/{provider}/callback', 'User\SocialLoginController@handleProviderCallback');

        // ************************************ USER PANEL ENDS**********************************************



        // ************************************ FRONTEND **********************************************

        Route::get('/debug-lang', function() {
            return response()->json(['res_path' => resource_path('lang/'), 'locale' => app()->getLocale()]);
        });

        // ---- إعادة توجيه الجذر / إلى اللغة الافتراضية ----
        Route::get('/', function () {
            $lang = \App\Models\Language::whereType('Website')->where('is_default', 1)->first();
            $code = $lang ? $lang->name : 'en';
            return redirect('/' . $code . '/');
        })->name('front.root');

        // =====================================================================
        // روابط مشتركة بين اللغتين — {lang} = ar أو en
        // =====================================================================
        Route::prefix('{lang}')
            ->where(['lang' => 'ar|en'])
            ->group(function () {

                //------------ FRONT HOME ------------
                Route::get('/', 'Front\FrontendController@index')->name('front.index');
                Route::get('/extra-index', 'Front\FrontendController@extraIndex')->name('front.extraindex');

                //------------ PRODUCT ------------
                Route::get('/product/{slug}', 'Front\FrontendController@product')->name('front.product');

                //------------ CAMPAIGN ------------
                Route::get('/campaign/products', 'Front\FrontendController@compaignProduct')->name('front.campaign');

                //------------ BLOG ------------
                Route::get('/blog', 'Front\FrontendController@blog')->name('front.blog');
                Route::get('/blog/{slug}', 'Front\FrontendController@blogDetails')->name('front.blog.details');

                //------------ BRANDS ------------
                Route::get('/brands', 'Front\FrontendController@brands')->name('front.brand');

                //------------ FAQ ------------
                Route::get('/faq', 'Front\FrontendController@faq')->name('front.faq');
                Route::get('/faq/{slug}', 'Front\FrontendController@show')->name('front.faq.details');

                //------------ CONTACT ------------
                Route::get('/contact', 'Front\FrontendController@contact')->name('front.contact');
                Route::post('/contact/submit', 'Front\FrontendController@contactEmail')->name('front.contact.submit');

                //------------ ABOUT ------------
                Route::get('/about', 'Front\FrontendController@about')->name('front.about');

                //------------ REVIEWS ------------
                Route::get('/reviews', 'Front\FrontendController@reviews')->name('front.reviews');
                Route::get('/top-reviews', 'Front\FrontendController@topReviews')->name('front.top.reviews');
                Route::post('/review/submit', 'Front\FrontendController@reviewSubmit')->name('front.review.submit');

                //------------ MISC ------------
                Route::post('/subscriber/submit', 'Front\FrontendController@subscribeSubmit')->name('front.subscriber.submit');
                Route::get('set/currency/{id}', 'Front\FrontendController@currency')->name('front.currency.setup');
                Route::get('set/language/{id}', 'Front\FrontendController@language')->name('front.language.setup');

                // Car Search AJAX
                Route::get('get/car-models', 'Front\CarController@getModels')->name('front.get.car_models');
                Route::get('get/car-years', 'Front\CarController@getYears')->name('front.get.car_years');

                // Request Part
                Route::get('/request-part', 'Front\PartRequestController@index')->name('front.request_part');
                Route::post('/request-part/submit', 'Front\PartRequestController@store')->name('front.request_part.submit');

                // ---------- EXTRA INDEX ROUTE ----------
                Route::get('popular/category/get/{slug}/{type}/{check}', 'Front\HomeCustomizeController@CategoryGet')->name('front.popular.category');
                Route::get('product/get/type/{type}', 'Front\HomeCustomizeController@productGet')->name('front.get.product');

                // Category Search AJAX
                Route::get('get/subcategory', 'Front\FrontendController@getSubCategory')->name('front.get.subcategory');
                Route::get('get/childcategory', 'Front\FrontendController@getChildCategory')->name('front.get.childcategory');
                Route::get('get/subchildcategory', 'Front\FrontendController@getSubChildCategory')->name('front.get.subchildcategory');
                Route::get('get/grandchildcategory', 'Front\FrontendController@getGrandChildCategory')->name('front.get.grandchildcategory');

                //------------ COMPARE ------------
                Route::get('compare/product/{id}', 'Front\CompareController@compare')->name('fornt.compare.product');
                Route::get('compare/remove/{id}', 'Front\CompareController@compareRemove')->name('front.compare.remove');
                Route::get('compare/products', 'Front\CompareController@compare_product')->name('fornt.compare.index');

                //------------ CART ------------
                Route::get('/cart', 'Front\CartController@index')->name('front.cart');
                Route::get('/front/cart/clear', 'Front\CartController@cartClear')->name('front.cart.clear');
                Route::get('/header/cart/load', 'Front\CartController@headerCartLoad')->name('front.header.cart');
                Route::get('/main/cart/load', 'Front\CartController@CartLoad')->name('cart.get.load');
                Route::post('/cart/submit', 'Front\CartController@store')->name('front.cart.submit');
                Route::get('product/add/cart', 'Front\CartController@addToCart')->name('product.addcart');
                Route::get('/product/cart/update/{id}', 'Front\CartController@update')->name('product.update.single');
                Route::post('/promo/submit', 'Front\CartController@promoStore')->name('front.promo.submit');
                Route::get('/promo/destroy', 'Front\CartController@promoDelete')->name('front.promo.destroy');
                Route::get('/cart/destroy/{id}', 'Front\CartController@destroy')->name('front.cart.destroy');
                Route::post('/shipping/submit', 'Front\CartController@shippingStore')->name('front.shipping.submit');
                Route::post('/shipping/charge/get', 'Front\CartController@shippingCharge')->name('front.shipping.charge');

                // ============================================================
                // SHOP — Clean SEO URL Segments
                // Priority: specific segment routes BEFORE the base /shop route
                // ============================================================

                // Single-filter clean URLs (most common, best for SEO)
                Route::get('/shop/category/{category}',                   'Front\CatalogController@index')->name('front.shop.category');
                Route::get('/shop/subcategory/{subcategory}',             'Front\CatalogController@index')->name('front.shop.subcategory');
                Route::get('/shop/brand/{brand}',                         'Front\CatalogController@index')->name('front.shop.brand');
                Route::get('/shop/option/{option}',                       'Front\CatalogController@index')->name('front.shop.option');

                // Multi-filter combinations
                Route::get('/shop/category/{category}/brand/{brand}',     'Front\CatalogController@index')->name('front.shop.category.brand');
                Route::get('/shop/category/{category}/subcategory/{subcategory}', 'Front\CatalogController@index')->name('front.shop.category.subcategory');

                // Base shop route (no filters, or AJAX/complex multi-filter)
                Route::get('/shop', 'Front\CatalogController@index')->name('front.shop');

                // View type toggle
                Route::get('/search/suggest', 'Front\CatalogController@suggestSearch')->name('front.search.suggest');
                Route::get('/shop/view/{type}', 'Front\CatalogController@viewType')->name('front.shop.view');

                // 301 Redirect: legacy ?category=X and ?brand=X query strings → clean path segments
                Route::get('/catalog', function(\Illuminate\Http\Request $req) {
                    $lang = app()->getLocale();
                    if ($req->category && !$req->brand) return redirect("/{$lang}/shop/category/{$req->category}", 301);
                    if ($req->brand && !$req->category) return redirect("/{$lang}/shop/brand/{$req->brand}", 301);
                    if ($req->category && $req->brand) return redirect("/{$lang}/shop/category/{$req->category}/brand/{$req->brand}", 301);
                    return redirect("/{$lang}/shop", 301);
                });

                //------------ CHECKOUT ------------
                Route::get('/checkout/billing/address', 'Front\CheckoutController@ship_address')->name('front.checkout.billing');
                Route::post('/checkout/billing/store', 'Front\CheckoutController@billingStore')->name('front.checkout.store');
                Route::get('/checkout/shpping/address', 'Front\CheckoutController@shipping')->name('front.checkout.shipping');
                Route::post('/checkout/shpping/store', 'Front\CheckoutController@shippingStore')->name('front.checkout.shipping.store');
                Route::get('/checkout/review/payment', 'Front\CheckoutController@payment')->name('front.checkout.payment');
                Route::get('/checkout/state/setup', 'Front\CheckoutController@stateSetUp')->name('front.state.setup');
                Route::get('/checkout/shipping/setup', 'Front\CheckoutController@shippingSetUp')->name('front.shipping.setup');
                Route::post('/checkout-submit', 'Front\CheckoutController@checkout')->name('front.checkout.submit');
                Route::get('/checkout/success', 'Front\CheckoutController@paymentSuccess')->name('front.checkout.success');
                Route::post('/checkout-signup', 'Front\CheckoutController@checkoutSignup')->name('front.checkout.signup');
                Route::get('/checkout/cancle', 'Front\CheckoutController@paymentCancle')->name('front.checkout.cancle');
                Route::get('/checkout/redirect', 'Front\CheckoutController@paymentRedirect')->name('front.checkout.redirect');
                Route::get('/checkout/mollie/notify', 'Front\CheckoutController@mollieRedirect')->name('front.checkout.mollie.redirect');
                Route::get('/checkout', 'Front\CheckoutController@checkoutPage')->name('front.checkout');

                //------------ PAYMENT GATEWAYS ------------
                Route::post('/flutterwave/notify', 'Payment\FlutterwaveController@notify')->name('front.flutterwave.notify');
                Route::post('/flutterwave/submit', 'Payment\FlutterwaveController@store')->name('front.flutterwave.submit');
                Route::post('/authorize/submit', 'Payment\AuthorizeController@store')->name('front.authorize.submit');
                Route::post('/tabby/submit', 'Payment\TabbyController@store')->name('front.tabby.submit');
                Route::get('/tabby/callback', 'Payment\TabbyController@callback')->name('front.tabby.callback');
                Route::post('/tamara/submit', 'Payment\TamaraController@store')->name('front.tamara.submit');
                Route::get('/tamara/callback', 'Payment\TamaraController@callback')->name('front.tamara.callback');

                //------------ TRACK ORDER ------------
                Route::get('/track/order', 'Front\FrontendController@trackOrder')->name('front.order.track');
                Route::get('/order/track/submit', 'Front\FrontendController@track')->name('front.order.track.submit');

                Route::get('/cache/clear', function () {
                    Artisan::call('cache:clear');
                    Artisan::call('config:clear');
                    Artisan::call('route:clear');
                    Artisan::call('view:clear');
                    return redirect()->route('back.dashboard')->withSuccess(__('System Cache Has Been Removed.'));
                })->name('front.cache.clear');

                //------------ PAGE (يجب أن يكون آخر route) ------------
                Route::get('/{slug}', 'Front\FrontendController@page')->name('front.page');

            }); // END {lang} prefix group

        // =====================================================================
        // 301 Redirect: الروابط القديمة بدون /ar/ أو /en/ → اللغة الافتراضية
        // يحفظ الـ SEO القديم ولا يكسر أي روابط موجودة
        // =====================================================================
        Route::get('/product/{slug}', function ($slug) {
            $lang = \App\Models\Language::whereType('Website')->where('is_default', 1)->first();
            $code = $lang ? $lang->name : 'en';
            return redirect("/{$code}/product/{$slug}", 301);
        });
        Route::get('/shop', function () {
            $lang = \App\Models\Language::whereType('Website')->where('is_default', 1)->first();
            $code = $lang ? $lang->name : 'en';
            return redirect("/{$code}/shop" . (request()->getQueryString() ? '?' . request()->getQueryString() : ''), 301);
        });

        // 301 redirects for old catalog URLs
        Route::get('/catalog', function () {
            $lang = \App\Models\Language::whereType('Website')->where('is_default', 1)->first();
            $code = $lang ? $lang->name : 'en';
            return redirect("/{$code}/shop" . (request()->getQueryString() ? '?' . request()->getQueryString() : ''), 301);
        });

        Route::get('/{lang}/catalog', function ($lang) {
            return redirect("/{$lang}/shop" . (request()->getQueryString() ? '?' . request()->getQueryString() : ''), 301);
        })->where('lang', 'ar|en');
        Route::get('/blog', function () {
            $lang = \App\Models\Language::whereType('Website')->where('is_default', 1)->first();
            $code = $lang ? $lang->name : 'en';
            return redirect("/{$code}/blog", 301);
        });
        Route::get('/about', function () {
            $lang = \App\Models\Language::whereType('Website')->where('is_default', 1)->first();
            $code = $lang ? $lang->name : 'en';
            return redirect("/{$code}/about", 301);
        });
        Route::get('/contact', function () {
            $lang = \App\Models\Language::whereType('Website')->where('is_default', 1)->first();
            $code = $lang ? $lang->name : 'en';
            return redirect("/{$code}/contact", 301);
        });

        // ************************************ FRONTEND ENDS**********************************************

        // ************************************ GLOBAL LOCALIZATION ENDS **********************************************

    });
});
Route::get('/website/maintainance', 'Front\FrontendController@maintainance')->name('front.maintainance');
Route::get('/updater/finalize', 'Front\FrontendController@finalize');

// Unprefixed AJAX fallbacks for frontend scripts using mainurl without /{lang}
Route::group(['middleware' => ['web', 'localize']], function () {
    Route::get('/product/add/cart', 'Front\CartController@addToCart');
    Route::get('/compare/product/{id}', 'Front\CompareController@compare');
    Route::get('/header/cart/load', 'Front\CartController@headerCartLoad');
    Route::get('/main/cart/load', 'Front\CartController@CartLoad');
});


// run queue word route after finish all task then stop
Route::get('/run/queue', function () {
    Artisan::call('queue:work --stop-when-empty');
    return "Queue is running";
});


