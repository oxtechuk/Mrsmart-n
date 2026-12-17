@php
    $__activeLangRow = DB::table('languages')->where('name', app()->getLocale())->first();
    $__isRtl = $__activeLangRow && $__activeLangRow->rtl == 1;
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if ($__isRtl) dir="rtl" @endif>

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (url()->current() == route('front.index'))
        <title>@yield('hometitle')</title>
    @else
        <title>{{ $setting->title }} -@yield('title')</title>
    @endif

    <!-- SEO Meta Tags-->
    @if (url()->current() == route('front.index'))
        <meta name="author" content="Oxtech.uk">
        <meta name="distribution" content="web">
        <meta name="description" content="{{ $setting->meta_description }}">
        <meta name="keywords" content="{{ $setting->meta_keywords }}">
        <meta name="image" content="{{ url('storage/images/' . $setting->meta_image) }}">
        <meta property="og:title" content="{{ $setting->title }}">
        <meta property="og:description" content="{{ $setting->meta_description }}">
        <meta property="og:image" content="{{ url('storage/images/' . $setting->meta_image) }}">
        <meta property="og:image:secure_url" content="{{ url('storage/images/' . $setting->meta_image) }}" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="627" />
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="{{ $setting->title }}">
        <meta property="og:type" content="website">
    @else
        @yield('meta')
    @endif

    <!-- SEO Hreflang Tags (Bilingual URL Structure) -->
    <link rel="alternate" hreflang="ar" href="{{ \App\Helpers\SlugHelper::getAlternateUrl('ar', $slug_en ?? null, $slug_ar ?? null) }}">
    <link rel="alternate" hreflang="en" href="{{ \App\Helpers\SlugHelper::getAlternateUrl('en', $slug_en ?? null, $slug_ar ?? null) }}">
    <link rel="alternate" hreflang="x-default" href="{{ \App\Helpers\SlugHelper::getAlternateUrl('en', $slug_en ?? null, $slug_ar ?? null) }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Mobile Specific Meta Tag-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <!-- Favicon Icons-->
    <link rel="icon" type="image/png" href="{{ url('storage/images/' . $setting->favicon) }}">
    <link rel="apple-touch-icon" href="{{ url('storage/images/' . $setting->favicon) }}">

    <!-- Preconnect to CDNs for faster asset loading -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- New Template CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" media="print" onload="this.media='all'">
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    
    <!-- Preload Critical Fonts -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/webfonts/fa-solid-900.woff2" as="font" type="font/woff2" crossorigin>
    
    <link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/custom-fonts.css') }}">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Animate.css (non-blocking) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" media="print" onload="this.media='all'">

    @if ($__isRtl)
        <link rel="stylesheet" href="{{ asset('assets/front/css/front-rtl.css') }}">
    @endif

    <script>
        var mainurl = "{{ url('/') }}";
        var decimal_separator = '{!! $setting->decimal_separator !!}';
        var thousand_separator = '{!! $setting->thousand_separator !!}';
        var mainbs = @json(['is_announcement' => $setting->is_announcement, 'announcement_delay' => $setting->announcement_delay, 'overlay' => $setting->overlay]);

        // Fix language reference error in myscript.js
        var language = {
            Days: "{{ __('Days') }}",
            Hrs: "{{ __('Hours') }}",
            Min: "{{ __('Minutes') }}",
            Sec: "{{ __('Seconds') }}"
        };

        // Ensure loader is hidden after page load
        window.addEventListener('load', function() {
            const loader = document.getElementById('siteLoader');
            if (loader) {
                loader.classList.add('hidden');
            }
        });
    </script>
    <!-- JS Files: jQuery/plugins synchronous for inline $, rest deferred for fast First Paint -->
    <script src="{{ asset('assets/front/js/plugins.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js" defer></script>
    <script src="{{ asset('assets/front/js/scripts.min.js') }}" defer></script>
    <script src="{{ asset('assets/front/js/myscript.js?v=' . (@filemtime(public_path('assets/front/js/myscript.js')) ?: '1')) }}" defer></script>
    <script src="{{ asset('assets/front/js/lazy.min.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>


    <style>
        {!! $setting->custom_css !!}

        :root {
            --brand-primary: #d44d16;
            --brand-secondary: #323338;
            --brand-primary-rgb: 212, 77, 22;
            --brand-secondary-rgb: 50, 51, 56;
            --primary-rgb: var(--brand-primary-rgb);
            
            /* Global Font Variables */
            --font-main: 'Outfit', sans-serif;
            --font-arabic: 'Mirsal', sans-serif;

            /* Overriding existing variables in style.css */
            --open-sans-fonts: 'Outfit', sans-serif;
            --rubik-fonts: 'Outfit', sans-serif;
            --inter-fonts: 'Outfit', sans-serif;
            --font-lato: 'Outfit', sans-serif;
        }

        .sticky-header {
            transition: transform 0.3s ease-in-out, background-color 0.3s ease-in-out;
            position: relative;
            z-index: 1030;
            width: 100%;
        }
        .sticky-header.is-focused-parent {
            z-index: 10000 !important;
        }

        .sticky-header.is-sticky {
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .header-hidden {
            transform: translateY(-100%);
        }

        .font-weight-bold {
            font-weight: 700 !important;
        }

        .font-weight-black {
            font-weight: 700 !important;
        }

        /* Hover effects for switchers */
        .header__switchers .dropdown-toggle:hover {
            color: #000 !important;
            opacity: 0.8;
        }

        .header__menu li a {
            transition: color 0.2s;
        }

        .header__menu li a:hover {
            color: #fff !important;
            text-shadow: 0 0 5px rgba(255,255,255,0.3);
        }
        
        /* Force fonts selectively, avoiding breaking icons */
        body, h1, h2, h3, h4, h5, h6, p, span, a, li, button, input, textarea, select {
            font-family: var(--font-main);
        }
        
        

        body {
            font-family: var(--font-main) !important;
            color: #333;
            font-size: 16px;
            padding-top: {{ (request()->is('user/*') && !request()->is('user/login') && !request()->is('user/register') && !request()->is('user/forgot*')) ? '70px' : '50px' }};
        }

        body.has-top-bar {
            padding-top: {{ (request()->is('user/*') && !request()->is('user/login') && !request()->is('user/register') && !request()->is('user/forgot*')) ? '110px' : '90px' }};
        }

       

        @media (max-width: 767px) {
            body {
                font-size: 14px;
            }
        }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: var(--font-main) !important;
            font-weight: 900 !important;
        }

        /* Branding Colors and other overrides */
        .primary__btn {
            background-color: var(--brand-primary) !important;
            color: #fff !important;
            border: none !important;
            transition: all 0.3s ease !important;
        }

        .primary__btn:hover {
            background-color: var(--brand-secondary) !important;
            transform: translateY(-2px);
        }

        .text-primary {
            color: var(--brand-primary) !important;
        }

        .bg-primary {
            background-color: var(--brand-primary) !important;
        }

        .bg-white-10 {
            background: rgba(255, 255, 255, 0.1) !important;
        }

        /* Glassmorphism for Hero Search */
        .glass-widget {
            background: rgba(255, 255, 255, 0.08);
            /* Darker/Sleeker for dark footer */
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            /* More rounded */
            padding: 20px;
            transition: all 0.3s ease;
        }

        .glass-widget:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Section Headings - Image Style */
        .image-section-title {
            text-align: left;
            margin-bottom: 40px;
            position: relative;
            padding-left: 20px;
        }

        .image-section-title::before {
            display: none;
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 5px;
            height: 30px;
            background: var(--brand-primary);
            border-radius: 2px;
        }

        .image-section-title h2 {
               font-size: 1.8rem;
    font-weight: 700 !important;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
        }

        .image-section-title p {
            font-size: 16px;
            color: #666;
            margin: 0;
        }

        /* Product Cards - Precision Style */
        .precision-product-card {
            background: #fff;
            border-radius: 0;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid #f0f0f0;
        }

        .precision-product-card:hover {
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
            transform: translateY(-5px);
            border-color: transparent;
        }

        .square-badge {
            background: var(--brand-primary);
            color: #fff;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            position: absolute;
            top: 15px;
            right: 15px;
           
            z-index: 5;
        }

        .box-shadow-small {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .bg-glass-dark {
            background: rgba(var(--brand-secondary-rgb), 0.7);
            backdrop-filter: blur(8px);
        }

        .font-weight-black {
            font-weight: 700 !important;
        }

        .font-weight-bold {
            font-weight: 700 !important;
        }

        /* Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--brand-secondary);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--brand-primary);
        }

        /* New Header Styles */
        .sticky-header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: #fff;
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .header-hidden {
            transform: translateY(-100%);
        }

        /* Adjust body padding to prevent content jump when header becomes fixed */
        body {
            padding-top: 0;
        }

        @media (max-width: 991px) {
            body {

                padding-top: 0;
            }
        }   

        .header__topbar {
            font-size: 13px;
        }

        .header__topbar .info-links a:hover {
            color: var(--brand-primary) !important;
        }

        .header__menu--link {
            position: relative;
            transition: 0.3s;
            padding: 5px 0;
        }

        .header__menu--link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--brand-primary);
            transition: 0.3s;
        }

        .header__menu--link:hover::after {
            width: 100%;
        }

        /* 3D Menu Icons */
        .menu-icon-3d {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2), 
                        0 2px 4px rgba(0, 0, 0, 0.1),
                        inset 0 -2px 4px rgba(0, 0, 0, 0.2),
                        inset 0 2px 4px rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .menu-icon-3d::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            right: 2px;
            height: 40%;
            background: linear-gradient(180deg, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 100%);
            border-radius: 6px 6px 0 0;
            opacity: 0.8;
        }

        .header__menu--link:hover .menu-icon-3d {
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3), 
                        0 3px 6px rgba(0, 0, 0, 0.15),
                        inset 0 -3px 6px rgba(0, 0, 0, 0.25),
                        inset 0 3px 6px rgba(255, 255, 255, 0.4);
        }

        .header__menu--link:active .menu-icon-3d {
            transform: translateY(-1px) scale(1.05);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .header__account--btn i {
            transition: 0.3s;
        }

        .header__account--btn:hover i {
            color: var(--brand-primary);
            transform: translateY(-2px);
        }

        .category__menu--btn {
            transition: 0.3s;
            border: none;
        }

        .category__menu--btn:hover {
            background: #333 !important;
        }

        .search__box--inner {
            transition: 0.3s;
        }

        .search__box--inner:focus-within {
            border-color: var(--brand-primary) !important;
            box-shadow: 0 0 0 3px rgba(var(--brand-primary-rgb), 0.1);
        }

        @media (max-width: 991px) {
            .header__topbar--inner {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .header__topbar--center {
                width: 100%;
                justify-content: center;
            }

            .header__topbar--right {
                width: 100%;
                justify-content: center;
            }

            .main__header--inner {
               padding-top: 10px; !important
            }

            .header__bottom .col-lg-9 {
                margin-top: 15px;
            }
        }

        .graduation-text {
            background: linear-gradient(90deg, var(--brand-primary), #c84914);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
        }

        .lang-flag {
            width: 24px !important;
            height: 16px !important;
            object-fit: cover !important;
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 2px;
        }
        
        .lang-flag-trigger {
            width: 26px !important;
            height: 18px !important;
            object-fit: cover !important;
            border-radius: 2px;
            box-shadow: 0 0 2px rgba(0,0,0,0.25);
        }

        .dirham-svg-icon {
            width: 20px;
            height: 20px;
            display: inline-block;
            vertical-align: middle;
            flex-shrink: 0;
        }

        .header__switchers .ms-dropdown-trigger {
            font-size: 14px !important;
        }

        /* Prominent Product & Card Prices + Dirham Symbol */
        .dirham-svg-inline {
            height: 1.25em !important;
            width: 1.25em !important;
            display: inline-block !important;
            vertical-align: -0.2em !important;
            margin: 0 0.14em !important;
        }

        .product__card--title a {
            font-size: 16px !important;
            font-weight: 700 !important;
        }

        .product__card--price {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .product__card--price .current__price,
        .premium-price-box .price-current {
            font-size: 22px !important;
            font-weight: 800 !important;
            line-height: 1.3 !important;
        }

        .product__card--price .old__price,
        .premium-price-box .price-old {
            font-size: 16px !important;
            color: #8c8c8c !important;
            text-decoration: line-through !important;
            text-decoration-thickness: 1.8px !important;
            margin-left: 0 !important;
        }

        .old__price .currency-svg-wrapper,
        .price-old .currency-svg-wrapper {
            text-decoration: line-through !important;
            text-decoration-thickness: 1.8px !important;
        }

        .sidebar-product-item .text-danger {
            font-size: 16px !important;
            font-weight: 800 !important;
        }

        .product__details--info__price .current__price,
        #main_price {
            font-size: 32px !important;
            font-weight: 800 !important;
        }

        .product__details--info__price .old__price {
            font-size: 20px !important;
        }

        @media (max-width: 575px) {
            .product__card--price .current__price,
            .premium-price-box .price-current {
                font-size: 17px !important;
            }
            .product__card--price .old__price,
            .premium-price-box .price-old {
                font-size: 13px !important;
            }
            .product__details--info__price .current__price,
            #main_price {
                font-size: 26px !important;
            }
        }
        
        /* Custom Dropdown Switchers */
        .ms-custom-dropdown {
            position: relative;
            display: inline-block;
        }

        .ms-dropdown-trigger {
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 5px 0;
            display: flex;
            align-items: center;
        }
        
        .ms-dropdown-trigger:focus, .ms-dropdown-trigger:active {
            outline: none;
        }

        .ms-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #fff;
            min-width: 180px;
            border-radius: 8px;
            padding: 15px;
            display: none; /* Hidden by default */
            z-index: 10000;
            margin-top: 10px;
        }

        .ms-dropdown-menu::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 20px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-bottom: 8px solid #fff;
        }

        .ms-custom-dropdown.show .ms-dropdown-menu {
            display: block;
            animation: fadeInDown 0.2s ease forwards;
        }

        .ms-dropdown-header {
            text-align: right;
            font-size: 14px;
            color: #333;
            padding: 0 0 10px 0;
            margin-bottom: 10px;
            font-weight: 700;
            border-bottom: 1px solid #eee;
        }

        .ms-dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            color: #333;
            text-decoration: none;
            font-size: 13px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .ms-dropdown-item:hover, .ms-dropdown-item.active {
            background: rgba(var(--brand-primary-rgb), 0.1);
            color: var(--brand-primary);
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- New Smart Search Style (Matching Screenshot) --- */
        .search-suggestions-container {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            z-index: 9999;
            max-height: 550px;
            overflow-y: auto;
            border: 2px solid var(--brand-primary);
            border-top: none;
            margin-top: -2px;
        }
        .suggestion-header {
            padding: 18px 25px 10px 25px;
            font-size: 15px;
            font-weight: 700;
            color: #2c3e50;
            background: #fff;
        }
        .suggestion-item-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .suggestion-list-item {
            display: flex;
            align-items: center;
            padding: 14px 25px;
            color: #444;
            text-decoration: none !important;
            font-size: 15px;
            border-bottom: 1px solid #f2f2f2;
            transition: all 0.2s;
            line-height: 1.4;
        }
        .suggestion-list-item:hover {
            background: #f8f9fa;
            color: var(--brand-primary);
            padding-inline-start: 30px;
        }
        .suggestion-list-item .item-text {
            flex-grow: 1;
        }
        .suggestion-list-item .item-image {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 6px;
            margin-inline-start: 15px;
            background: #fff;
            border: 1px solid #eee;
        }
        .search-view-all-btn {
            display: block;
            padding: 16px;
            text-align: center;
            background: #fbfbfb;
            color: var(--brand-primary);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .main_search_form .input-search {
            padding-inline-start: 10px !important;
            padding-inline-end: 10px !important;
        }
        
        .main_search_form.is-focused {
            z-index: 9999;
        }
        .main_search_form.is-focused .input-group {
            box-shadow: 0 0 20px rgba(var(--brand-primary-rgb), 0.2);
            background: #fff !important;
        }

        /* Top Header Professional Styles */
        .top-header-bar {
            background: #c94914;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1025;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            line-height: 1;
        }

        .top-header-bar .container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            min-height: 44px;
            padding-top: 6px;
            padding-bottom: 6px;
            flex-wrap: wrap;
        }

        .top-header-item {
            display: flex;
            align-items: center;
            white-space: nowrap;
            font-size: 13px;
        }

        .top-header-banner {
            max-height: 36px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
        }

        /* === Single Banner: Full Width Cover === */
        .top-header-single-banner {
            padding: 0 !important;
            overflow: hidden;
        }
        .top-header-full-banner {
            display: block;
            width: 100%;
            height: 56px;
            object-fit: cover;
            object-position: center;
        }

        /* === Multi Items: Cover Row === */
        .top-header-multi {
            display: flex;
            width: 100%;
            align-items: stretch;
            min-height: 44px;
        }
        .top-header-multi .top-header-item {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-right: 1px solid rgba(255,255,255,0.15);
            font-size: 13px;
            white-space: nowrap;
        }
        .top-header-multi .top-header-item:last-child {
            border-right: none;
        }
        /* When item is only a banner image, make it cover its cell */
        .top-header-multi .top-header-item .top-header-banner {
            width: 100%;
            height: 44px;
            object-fit: cover;
            object-position: center;
            max-height: none;
            border-radius: 0;
        }
        .top-header-3cols .top-header-item {
            flex: 1 1 33.33%;
        }

        @media (max-width: 767px) {
            .top-header-full-banner { height: 40px; }
            .top-header-multi { min-height: 36px; overflow-x: auto; flex-wrap: nowrap; scrollbar-width: none; }
            .top-header-multi::-webkit-scrollbar { display: none; }
            .top-header-multi .top-header-item { min-width: max-content; padding: 4px 10px; font-size: 11px; }
            .top-header-multi .top-header-item .top-header-banner { height: 36px; }
        }

        .top-header-bar a {
            color: var(--brand-primary);
            text-decoration: underline;
            margin-left: 5px;
            font-weight: 700;
        }

        .top-header-bar .close-top-bar {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: color 0.2s;
            font-size: 16px;
        }

        .top-header-bar .close-top-bar:hover {
            color: #fff;
        }

        /* Adjust Sticky Header top position when top bar is present */
        .has-top-bar .sticky-header {
            top: 44px;
        }

        .has-top-bar .sticky-header.is-sticky {
            top: 0;
        }

        .top-bar-hidden .top-header-bar {
            display: none !important;
        }

        .top-bar-hidden .sticky-header {
            top: 0 !important;
        }

        .reveal {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.4s ease, visibility 0.4s;
        }

        .reveal.is-visible {
            opacity: 1;
            visibility: visible;
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal {
                opacity: 1 !important;
                visibility: visible !important;
                transition: none !important;
            }
        }

        /* Dynamic Header Scroll Effect - Trendyol Compact Style */
        .main__header {
            padding: 8px 0 !important;
            background: #ffffff;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .main__header--inner {
            min-height: 48px;
        }

        .sticky-header.is-sticky .main__header {
            padding: 6px 0 !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .sticky-header.is-sticky .main__header--inner {
            min-height: 44px;
        }

        /* Logo Shrink Effect on Scroll */
        .main__logo img {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            max-height: 44px;
            width: auto;
            object-fit: contain;
        }

        .sticky-header.is-sticky .main__logo img {
            max-height: 38px !important;
        }

        /* Trendyol-style Compact Search Bar */
        .header__search {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
        }

        .trendyol-search-box {
            background: #f3f3f3;
            border: 1.5px solid transparent;
            border-radius: 8px;
            height: 40px;
            padding: 0 14px;
            transition: all 0.2s ease;
        }

        .trendyol-search-box:focus-within {
            background: #ffffff;
            border-color: var(--brand-primary);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .trendyol-search-box .input-search {
            font-size: 13.5px;
            color: #333;
            background: transparent;
        }

        .trendyol-search-box .input-search::placeholder {
            color: #777;
            font-size: 13px;
        }

        .header__account--btn {
            color: #333 !important;
            transition: color 0.2s ease;
            text-decoration: none;
        }

        .header__account--btn:hover {
            color: var(--brand-primary) !important;
        }

        .main-content-wrapper {
            margin-top: 96px;
        }

        @media (max-width: 991px) {
            .main__header { padding: 8px 0 !important; }
            .main__logo img { max-height: 38px; }
            .sticky-header.is-sticky .main__logo img { max-height: 34px !important; }
            .main-content-wrapper { margin-top: 94px; }
        }

        /* Newsletter placeholder fix */
        .subscriber-form input::placeholder {
            color: rgba(255, 255, 255, 0.9) !important;
            opacity: 1 !important;
        }
        .subscriber-form input {
            color: #fff !important;
        }
    </style>

    @yield('styleplugins')

    <!-- Loader Styles -->
    <style>
        /* Fix Bootstrap Modal visibility - override custom modal CSS */
        .modal.fade {
            visibility: visible !important;
            opacity: 1 !important;
            display: flex !important;
        }

        .modal {
            pointer-events: auto !important;
        }

        .modal-dialog {
            pointer-events: auto !important;
        }

        .modal-content {
            pointer-events: auto !important;
        }

        /* Ensure modal backdrop and content are interactive */
        .modal.show {
            visibility: visible !important;
            opacity: 1 !important;
            display: flex !important;
            pointer-events: auto !important;
        }

        /* Fix modal hide */
        .modal:not(.show) {
            display: none !important;
        }

        .site-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.5s ease, visibility 0.5s ease;
            visibility: visible;
        }

        .site-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-content {
            text-align: center;
        }

        .spinner-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
        }

        .spinner {
            width: 80px;
            height: 80px;
            position: relative;
        }

        .spinner::before,
        .spinner::after {
            content: '';
            position: absolute;
            border-radius: 50%;
        }

        .spinner::before {
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            border: 5px solid rgba(212, 77, 22, 0.2);
            border-top-color: #d44d16;
            animation: spin 1.2s linear infinite;
        }

        .spinner::after {
            width: 80%;
            height: 80%;
            top: 10%;
            left: 10%;
            border: 5px solid rgba(50, 51, 56, 0.2);
            border-right-color: #323338;
            animation: spin 0.8s linear infinite reverse;
        }

        .modal-backdrop {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background-color: rgba(0, 0, 0, 0.5) !important;
            z-index: -1 !important;
        }

        .modal-backdrop.show {
            opacity: 1 !important;
            visibility: visible !important;
            z-index: 1050 !important;
        }

        /* Ensure body scroll is hidden when modal is open */
        body.modal-open {
            overflow: hidden;
            padding-right: var(--bs-body-padding-right, 0) !important;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loader-text {
            font-size: 18px;
            color: #333;
            font-weight: 600;
            letter-spacing: 2px;
            margin: 0;
            animation: pulse-text 1.5s ease-in-out infinite;
        }

        @keyframes pulse-text {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        .subscriber-form input::placeholder {
            color: #fff !important;
            opacity: 0.7 !important;
        }

        span.contact-info-value {
            margin-bottom: 5px !important;
        }

        .contact-info-card.reveal.is-visible.animate__animated.animate__fadeInRight {
            background: #fff !important;
            color: var(--brand-primary) !important;
            border-radius: 12px !important;
            padding: 20px !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
            transition: all 0.3s ease !important;
            border: 1px solid #eee !important;
            margin-bottom: 20px !important;
        }
        .contact-info-card.reveal.animate__animated.animate__fadeInLeft.is-visible {
            background: #fff !important;
            color: var(--brand-primary) !important;
            border-radius: 12px !important;
            padding: 20px !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
            transition: all 0.3s ease !important;
            border: 1px solid #eee !important;
            margin-bottom: 20px !important;
        }   
    </style>
    <style>
        /* Typography & Responsive Container Scaling (Laptop + Large Screens) */
        body {
            font-size: 14px !important;
            line-height: 1.6 !important;
        }
        h1, .h1 { font-size: clamp(24px, 2.4vw, 34px) !important; }
        h2, .h2, .section__heading--maintitle { font-size: clamp(20px, 1.9vw, 26px) !important; line-height: 1.3 !important; }
        h3, .h3 { font-size: clamp(17px, 1.5vw, 21px) !important; }
        h4, .h4 { font-size: 16px !important; }
        h5, .h5 { font-size: 14px !important; }
        h6, .h6 { font-size: 13px !important; }

        @media (min-width: 1400px) {
            .container, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
                max-width: 1360px !important;
            }
        }
        @media (min-width: 1200px) and (max-width: 1399px) {
            .container {
                max-width: 1180px !important;
            }
        }

        /* Global Product Card & Badge Fixes */
        .product__card {
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #ffffff;
            border: 1px solid #eceef2 !important;
            border-radius: 12px !important;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .product__card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
        }
        .product__card--thumbnail {
            padding: 14px !important;
            background: #ffffff;
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .product__card--thumbnail__link {
            width: 100%;
            height: 100%;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }
        .product__card--thumbnail__img {
            max-width: 100%;
            max-height: 100%;
            width: auto !important;
            height: auto !important;
            object-fit: contain;
        }
        .product__badge,
        .product__card .product__badge {
            position: absolute !important;
            top: 10px !important;
            left: 10px !important;
            right: auto !important;
            width: auto !important;
            height: auto !important;
            min-width: unset !important;
            border-radius: 20px !important;
            padding: 4px 10px !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            line-height: 1.2 !important;
            background: var(--brand-primary, #e31837) !important;
            color: #ffffff !important;
            z-index: 5;
            box-shadow: 0 2px 6px rgba(227, 24, 55, 0.25);
        }
        [dir="rtl"] .product__badge,
        [dir="rtl"] .product__card .product__badge {
            left: auto !important;
            right: 10px !important;
        }
        .product__card--action__btn {
            width: 34px !important;
            height: 34px !important;
            font-size: 13px !important;
            border-radius: 50% !important;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
        }
        .product__card--content {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 12px 14px 14px !important;
            text-align: start;
        }
        .product__card--title {
            font-size: 14px !important;
            line-height: 1.4 !important;
            margin-bottom: 6px !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 39px;
        }
        .product__card:hover .product__card--price {
            opacity: 1 !important;
            visibility: visible !important;
        }
        .product__card--footer {
            position: static !important;
            opacity: 1 !important;
            visibility: visible !important;
            padding: 10px 0 0 !important;
            margin-top: auto !important;
            background: transparent !important;
            bottom: auto !important;
        }
        .product__card--footer::before {
            display: none !important;
        }
        .product__card--footer .primary__btn,
        .product__card--footer .product__card--btn,
        .product__card--footer .add_to_single_cart,
        .product__card--footer a.primary__btn {
            width: 100% !important;
            height: 38px !important;
            line-height: 38px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            padding: 0 12px !important;
            border-radius: 8px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px;
            white-space: nowrap !important;
        }
        @media (max-width: 575px) {
            .product__card--thumbnail {
                padding: 10px !important;
            }
            .product__card--content {
                padding: 10px !important;
            }
            .product__card--title {
                font-size: 13px !important;
                min-height: 36px;
            }
            .product__card--footer .primary__btn,
            .product__card--footer .product__card--btn,
            .product__card--footer .add_to_single_cart,
            .product__card--footer a.primary__btn {
                height: 34px !important;
                line-height: 34px !important;
                font-size: 12px !important;
            }
        }
    </style>
</head>

<body class="@if(!empty($top_header_data['text']) && !Cookie::has('hide_top_bar')) has-top-bar @endif">

    <!-- Site Loader with 5-min delayed popup -->
    @if($setting->is_loader == 1)
    <div class="site-loader" id="siteLoader">
        <div class="loader-content">
            <div class="spinner-wrapper">
                @if($setting->loader)
                    <img src="{{ asset('storage/images/' . $setting->loader) }}" alt="Loader" style="max-width: 150px; height: auto;">
                @else
                    <div class="spinner"></div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Start header area -->
        @php
            $all_categories_global = App\Models\Category::whereStatus(1)->withCount('items')->get();
            $all_brands_global = App\Models\Brand::whereStatus(1)->get();
            $all_years_global = App\Models\Year::orderBy('name', 'desc')->get();
            $currencies = App\Models\Currency::get();
            $languages = App\Models\Language::whereType('Website')->get();
            $current_lang = $languages->where('name', app()->getLocale())->first();
            $current_curr = Session::has('currency') ? $currencies->where('id', Session::get('currency'))->first() : $currencies->where('is_default', 1)->first();
            
            $top_header_data = (app()->getLocale() == 'ar') ? json_decode($home_customize->top_header_ar, true) : json_decode($home_customize->top_header, true);
        @endphp

        @php
            $has_top_content = false;
            for($i=1; $i<=3; $i++) {
                if(!empty($top_header_data['text'.$i]) || !empty($top_header_data['banner'.$i])) {
                    $has_top_content = true;
                    break;
                }
            }
        @endphp

        @if($has_top_content)
        @php
            // Count active items
            $active_items = [];
            for($i=1; $i<=3; $i++) {
                if(!empty($top_header_data['banner'.$i]) || !empty($top_header_data['text'.$i])) {
                    $active_items[] = $i;
                }
            }
            $items_count = count($active_items);
            // Single banner only (no text, just 1 banner image)
            $is_single_banner = ($items_count == 1 && !empty($top_header_data['banner'.$active_items[0]]) && empty($top_header_data['text'.$active_items[0]]));
        @endphp

        <div class="top-header-bar {{ $is_single_banner ? 'top-header-single-banner' : '' }} @if(Cookie::has('hide_top_bar')) d-none @endif" id="topHeaderBar">
            @if($is_single_banner)
                {{-- Single Banner: Full Width Cover --}}
                <img src="{{ asset('storage/images/' . $top_header_data['banner'.$active_items[0]]) }}"
                     alt="Top Banner"
                     class="top-header-full-banner">
            @else
                {{-- Multiple Items: Flex Cover Row --}}
                <div class="top-header-multi {{ $items_count >= 3 ? 'top-header-3cols' : '' }}">
                    @foreach($active_items as $i)
                    <div class="top-header-item">
                        @if(!empty($top_header_data['banner'.$i]))
                            <img src="{{ asset('storage/images/' . $top_header_data['banner'.$i]) }}" alt="Banner" class="top-header-banner">
                        @endif
                        @if(!empty($top_header_data['text'.$i]))
                            <span class="top-header-text @if(!empty($top_header_data['banner'.$i])) ms-2 @endif">
                                {!! $top_header_data['text'.$i] !!}
                            </span>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    
        @endif


        <header class="header__section sticky-header shadow-sm" style="background: var(--brand-primary);">
            <!-- Main Header: Logo, Search, Icons -->
            <div class="main__header">
                <div class="container-fluid px-3 px-lg-4">
                    <div class="main__header--inner d-flex justify-content-between align-items-center gap-3">

                        @if(app()->getLocale() == 'ar')
                            {{-- Arabic: Logo RIGHT (first), Search MIDDLE, Icons LEFT (last) --}}

                            <!-- Right: Logo (Arabic) -->
                            <div class="main__logo flex-shrink-0">
                                <a href="{{ route('front.index') }}">
                                    <img src="{{ url('storage/images/' . $setting->logo) }}" alt="logo">
                                </a>
                            </div>

                            <!-- Middle: Search Bar (Arabic) -->
                            <div class="header__search d-none d-lg-block">
                                <form action="{{ route('front.shop') }}" method="GET" class="position-relative main_search_form">
                                    <div class="input-group overflow-hidden align-items-center gap-2 trendyol-search-box">
                                        <i class="fas fa-search" style="color: var(--brand-primary); font-size: 15px;"></i>
                                        
                                        <div class="flex-grow-1 position-relative h-100">
                                            <input type="text" name="search" class="form-control border-0 h-100 px-0 input-search shadow-none" autocomplete="off" 
                                                placeholder="{{ __('I am looking for...') }}">
                                            <div class="search-suggestions-container d-none"></div>
                                        </div>

                                        <i class="fas fa-times-circle text-muted" style="font-size: 14px; cursor: pointer; visibility: hidden;" id="clearSearch"></i>
                                    </div>
                                </form>
                            </div>

                            <!-- Left: Account & Cart Icons (Arabic) -->
                            <div class="header__account flex-shrink-0">
                                <ul class="header__account--wrapper d-flex align-items-center list-unstyled mb-0 gap-3 gap-lg-4">

                                    <li class="header__account--items">
                                        @if(Auth::user())
                                            <a class="header__account--btn d-flex align-items-center gap-2" href="{{ route('user.dashboard') }}">
                                                <i class="fa-regular fa-user" style="font-size: 18px;"></i>
                                                <div class="d-none d-xl-block lh-sm">
                                                    <span class="d-block" style="font-size: 11px; color: #777;">{{ __('My Account') }}</span>
                                                    <b style="font-size: 12px;">{{ Auth::user()->first_name }}</b>
                                                </div>
                                            </a>
                                        @else
                                            <a class="header__account--btn d-flex align-items-center gap-2" href="{{ route('user.login') }}">
                                                <i class="fa-regular fa-user" style="font-size: 18px;"></i>
                                                <div class="d-none d-xl-block lh-sm">
                                                    <span class="d-block" style="font-size: 11px; color: #777;">{{ __('Login') }}</span>
                                                    <b style="font-size: 12px;">{{ __('Register') }}</b>
                                                </div>
                                            </a>
                                        @endif
                                    </li>
                                    <li class="header__account--items position-relative">
                                        <a class="header__account--btn" href="{{ route('front.cart') }}">
                                            <i class="fa-solid fa-cart-shopping" style="font-size: 18px;"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle text-white cart_count" style="font-size: 10px; min-width: 17px; padding: 3px 4px; background: var(--brand-primary);">{{ Session::has('cart') ? count(Session::get('cart')) : '0' }}</span>
                                        </a>
                                    </li>
                                    <li class="header__account--items position-relative">
                                        <a class="header__account--btn" href="{{ route('user.wishlist.index') }}">
                                            <i class="fa-regular fa-heart" style="font-size: 18px;"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle text-white wishlist_count" style="font-size: 10px; min-width: 17px; padding: 3px 4px; background: var(--brand-primary);">{{ (Auth::check() && method_exists(Auth::user(), 'wishlistCount')) ? Auth::user()->wishlistCount() : '0' }}</span>
                                        </a>
                                    </li>
                                    <li class="header__account--items position-relative">
                                        <a class="header__account--btn" href="{{ route('fornt.compare.index') }}">
                                            <i class="fa-solid fa-rotate" style="font-size: 18px;"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle text-white compare_count" id="compare_count" style="font-size: 10px; min-width: 17px; padding: 3px 4px; background: var(--brand-primary);">{{ Session::has('compare') ? count(Session::get('compare')) : '0' }}</span>
                                        </a>
                                    </li>
                                    <li class="header__account--items d-lg-none ms-1">
                                        <button class="btn p-0 border-0 shadow-none" style="color: var(--brand-primary);" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuOffcanvas">
                                            <i class="fa-solid fa-bars" style="font-size: 22px;"></i>
                                        </button>
                                    </li>
                                </ul>
                            </div>

                        @else
                            {{-- English: Logo LEFT (first), Search MIDDLE, Icons RIGHT (last) --}}

                            <!-- Left: Logo (English) -->
                            <div class="main__logo flex-shrink-0">
                                <a href="{{ route('front.index') }}">
                                    <img src="{{ url('storage/images/' . $setting->logo) }}" alt="logo">
                                </a>
                            </div>

                            <!-- Middle: Search Bar (English) -->
                            <div class="header__search d-none d-lg-block">
                                <form action="{{ route('front.shop') }}" method="GET" class="position-relative main_search_form">
                                    <div class="input-group overflow-hidden align-items-center gap-2 trendyol-search-box">
                                        <i class="fas fa-search" style="color: var(--brand-primary); font-size: 15px;"></i>
                                        
                                        <div class="flex-grow-1 position-relative h-100">
                                            <input type="text" name="search" class="form-control border-0 h-100 px-0 input-search shadow-none" autocomplete="off" 
                                                placeholder="{{ __('I am looking for...') }}">
                                            <div class="search-suggestions-container d-none"></div>
                                        </div>

                                        <i class="fas fa-times-circle text-muted" style="font-size: 14px; cursor: pointer; visibility: hidden;" id="clearSearchEn"></i>
                                    </div>
                                </form>
                            </div>

                            <!-- Right: Account & Cart Icons (English) -->
                            <div class="header__account flex-shrink-0">
                                <ul class="header__account--wrapper d-flex align-items-center list-unstyled mb-0 gap-3 gap-lg-4">

                                    <li class="header__account--items">
                                        @if(Auth::user())
                                            <a class="header__account--btn d-flex align-items-center gap-2" href="{{ route('user.dashboard') }}">
                                                <i class="fa-regular fa-user" style="font-size: 18px;"></i>
                                                <div class="d-none d-xl-block lh-sm">
                                                    <span class="d-block" style="font-size: 11px; color: #777;">{{ __('My Account') }}</span>
                                                    <b style="font-size: 12px;">{{ Auth::user()->first_name }}</b>
                                                </div>
                                            </a>
                                        @else
                                            <a class="header__account--btn d-flex align-items-center gap-2" href="{{ route('user.login') }}">
                                                <i class="fa-regular fa-user" style="font-size: 18px;"></i>
                                                <div class="d-none d-xl-block lh-sm">
                                                    <span class="d-block" style="font-size: 11px; color: #777;">{{ __('Login') }}</span>
                                                    <b style="font-size: 12px;">{{ __('Register') }}</b>
                                                </div>
                                            </a>
                                        @endif
                                    </li>
                                    <li class="header__account--items position-relative">
                                        <a class="header__account--btn" href="{{ route('front.cart') }}">
                                            <i class="fa-solid fa-cart-shopping" style="font-size: 18px;"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle text-white cart_count" style="font-size: 10px; min-width: 17px; padding: 3px 4px; background: var(--brand-primary);">{{ Session::has('cart') ? count(Session::get('cart')) : '0' }}</span>
                                        </a>
                                    </li>
                                    <li class="header__account--items position-relative">
                                        <a class="header__account--btn" href="{{ route('user.wishlist.index') }}">
                                            <i class="fa-regular fa-heart" style="font-size: 18px;"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle text-white wishlist_count" style="font-size: 10px; min-width: 17px; padding: 3px 4px; background: var(--brand-primary);">{{ (Auth::check() && method_exists(Auth::user(), 'wishlistCount')) ? Auth::user()->wishlistCount() : '0' }}</span>
                                        </a>
                                    </li>
                                    <li class="header__account--items position-relative">
                                        <a class="header__account--btn" href="{{ route('fornt.compare.index') }}">
                                            <i class="fa-solid fa-rotate" style="font-size: 18px;"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle text-white compare_count" id="compare_count" style="font-size: 10px; min-width: 17px; padding: 3px 4px; background: var(--brand-primary);">{{ Session::has('compare') ? count(Session::get('compare')) : '0' }}</span>
                                        </a>
                                    </li>
                                    <li class="header__account--items d-lg-none ms-1">
                                        <button class="btn p-0 border-0 shadow-none" style="color: var(--brand-primary);" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuOffcanvas">
                                            <i class="fa-solid fa-bars" style="font-size: 22px;"></i>
                                        </button>
                                    </li>
                                </ul>
                            </div>

                        @endif
                    </div>
                    
                    <!-- Mobile Nav Menu (Scrollable) -->
                    <div class="d-lg-none mt-2 mobile-nav-wrapper" style="border-top: 1px solid #f1f1f1; padding-top: 8px;">
                        <ul class="d-flex list-unstyled mb-0" style="gap: 1.2rem; padding: 0 15px; margin: 0; overflow-x: auto; white-space: nowrap; -webkit-overflow-scrolling: touch; scrollbar-width: none;">
                            <li><a class="text-dark text-decoration-none font-weight-bold text-uppercase" style="font-size: 13px;" href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
                            <li><a class="text-dark text-decoration-none font-weight-bold text-uppercase" style="font-size: 13px;" href="{{ route('front.shop') }}">{{ __('Shop') }}</a></li>
                            <li><a class="text-dark text-decoration-none font-weight-bold text-uppercase" style="font-size: 13px;" href="{{ route('front.campaign') }}">{{ __('Mega Sale') }}</a></li>
                            <li><a class="text-dark text-decoration-none font-weight-bold text-uppercase" style="font-size: 13px;" href="{{ route('front.request_part') }}">{{ __('Request Part') }}</a></li>
                            <li><a class="text-dark text-decoration-none font-weight-bold text-uppercase" style="font-size: 13px;" href="{{ route('front.about') }}">{{ __('About Us') }}</a></li>
                            <li><a class="text-dark text-decoration-none font-weight-bold text-uppercase" style="font-size: 13px;" href="{{ route('front.contact') }}">{{ __('Contact') }}</a></li>
                        </ul>
                    </div>

                </div>
            </div>

            <!-- Bottom Navigation: Categories, Nav, Switchers -->
            <div class="header__bottom py-2 d-none d-lg-block" style="background: var(--brand-primary);">
                <div class="container-fluid px-3 px-lg-4">
                    <div class="d-flex align-items-center justify-content-between">
                        
                        <!-- Main Navigation -->
                        <nav class="header__menu">
                            <ul class="header__menu--wrapper d-flex list-unstyled mb-0 gap-4" style="flex-direction: row;">
                                <li><a class="text-light text-decoration-none small font-weight-bold text-uppercase" style="font-size: 12.5px; letter-spacing: 0.3px;" href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
                                <li><a class="text-light text-decoration-none small font-weight-bold text-uppercase" style="font-size: 12.5px; letter-spacing: 0.3px;" href="{{ route('front.shop') }}">{{ __('Shop') }}</a></li>
                                <li><a class="text-light text-decoration-none small font-weight-bold text-uppercase" style="font-size: 12.5px; letter-spacing: 0.3px;" href="{{ route('front.campaign') }}">{{ __('Mega Sale') }}</a></li>
                                <li><a class="text-light text-decoration-none small font-weight-bold text-uppercase" style="font-size: 12.5px; letter-spacing: 0.3px;" href="{{ route('front.request_part') }}">{{ __('Request Part') }}</a></li>
                                <li><a class="text-light text-decoration-none small font-weight-bold text-uppercase" style="font-size: 12.5px; letter-spacing: 0.3px;" href="{{ route('front.about') }}">{{ __('About Us') }}</a></li>
                                <li><a class="text-light text-decoration-none small font-weight-bold text-uppercase" style="font-size: 12.5px; letter-spacing: 0.3px;" href="{{ route('front.contact') }}">{{ __('Contact') }}</a></li>
                            </ul>
                        </nav>

                        <!-- Language & Currency Switchers -->
                        <div class="header__switchers d-flex align-items-center gap-3">
                            @php
                                $header_languages = [
                                    ['code' => 'ar', 'label' => 'العربية', 'flag' => 'ar.png'],
                                    ['code' => 'en', 'label' => 'English', 'flag' => 'en.png'],
                                ];
                                $is_ar = app()->getLocale() === 'ar';
                                $is_aed_currency = function ($curr) {
                                    if (!$curr) return false;
                                    $name = strtoupper(trim((string) $curr->name));
                                    $sign = strtoupper(trim((string) $curr->sign));
                                    return $name === 'AED' || $sign === 'AED' || trim((string) $curr->sign) === '֏' || str_contains((string) $curr->name, 'درهم');
                                };
                            @endphp
                            <!-- Language Dropdown (custom toggle - no Bootstrap JS dependency) -->
                            <div class="ms-custom-dropdown" id="langDropdownWrapper">
                                <button type="button" class="ms-dropdown-trigger text-light d-flex align-items-center gap-2 small font-weight-bold" id="langDropdownTrigger">
                                    <img src="{{ asset('assets/flags/' . ($is_ar ? 'ar.png' : 'en.png')) }}" alt="{{ $is_ar ? 'العربية' : 'English' }}" class="lang-flag-trigger">
                                    <span class="lang-code">{{ $is_ar ? 'العربية' : 'English' }}</span>
                                    <i class="fa-solid fa-caret-down ms-1" style="font-size: 10px;"></i>
                                </button>
                                <div class="ms-dropdown-menu shadow-lg" id="langDropdownMenu">
                                    <div class="ms-dropdown-header">{{ $is_ar ? 'تغيير اللغة' : 'Change Language' }}</div>
                                    @foreach($header_languages as $hLang)
                                        <a href="{{ \App\Helpers\SlugHelper::getAlternateUrl($hLang['code'], $slug_en ?? null, $slug_ar ?? null) }}" class="ms-dropdown-item {{ app()->getLocale() == $hLang['code'] ? 'active' : '' }}">
                                            <img src="{{ asset('assets/flags/' . $hLang['flag']) }}" alt="{{ $hLang['label'] }}" class="lang-flag">
                                            <span>{{ $hLang['label'] }}</span>
                                            @if(app()->getLocale() == $hLang['code'])
                                                <i class="fa-solid fa-check ms-auto" style="color: var(--brand-primary);"></i>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Currency Dropdown (custom toggle - no Bootstrap JS dependency) -->
                            @php
                                $current_curr = Session::has('currency') ? $currencies->where('id', Session::get('currency'))->first() : $currencies->where('is_default', 1)->first();
                            @endphp
                            <div class="ms-custom-dropdown" id="currDropdownWrapper">
                                <button type="button" class="ms-dropdown-trigger text-light d-flex align-items-center gap-1 small font-weight-bold" id="currDropdownTrigger">
                                    @if($is_aed_currency($current_curr))
                                        @include('includes.dirham_svg')
                                        <span>{{ $current_curr->name }}</span>
                                    @else
                                        <span>{{ $current_curr->sign !== $current_curr->name ? $current_curr->sign . ' ' . $current_curr->name : $current_curr->name }}</span>
                                    @endif
                                    <i class="fa-solid fa-caret-down ms-1" style="font-size: 10px;"></i>
                                </button>
                                <div class="ms-dropdown-menu shadow-lg" id="currDropdownMenu">
                                    <div class="ms-dropdown-header">{{ $is_ar ? 'تغيير العملة' : 'Change Currency' }}</div>
                                    @foreach($currencies as $curr)
                                        <a href="{{ route('front.currency.setup', $curr->id) }}" class="ms-dropdown-item {{ $current_curr->id == $curr->id ? 'active' : '' }}">
                                            @if($is_aed_currency($curr))
                                                @include('includes.dirham_svg')
                                                <span>{{ $curr->name }}</span>
                                            @else
                                                @if($curr->flag)
                                                    <img src="{{ asset('storage/images/' . $curr->flag) }}" class="lang-flag" style="width:20px;height:14px;object-fit:cover;">
                                                @endif
                                                <span>{{ $curr->sign !== $curr->name ? $curr->sign . ' - ' . $curr->name : $curr->name }}</span>
                                            @endif
                                            @if($current_curr->id == $curr->id)
                                                <i class="fa-solid fa-check ms-auto" style="color: var(--brand-primary);"></i>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        

                    </div>
                </div>
            </div>
        </header>


    <!-- Page Content-->
    <main class="main-content-wrapper">
        @yield('content')
    </main>

    <!-- Start footer section -->
    <footer class="footer__section" style="background: var(--brand-secondary); color: #fff; padding-top: 80px;">
        <div class="container">
<div class="footer__top mb-50">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="footer__newsletter text-center p-5 position-relative"
                style="
                border-radius: 20px;
                background: linear-gradient(135deg, #1a1a1a, #000);
                box-shadow: 0 15px 40px rgba(0,0,0,0.3);
                overflow:hidden;
                ">

                <!-- Glow effect -->
                <div style="
                    position:absolute;
                    width:300px;
                    height:300px;
                    background: radial-gradient(circle, rgba(255,106,0,0.4), transparent);
                    top:-100px;
                    right:-100px;
                    filter: blur(60px);
                "></div>

                <!-- Logo بدل الأيقونة -->
                <div class="mb-3">
                    <img src="{{ url('storage/images/' . $setting->logo) }}"
                        alt="logo"
                       style="
        width:120px;
        height:auto;
        object-fit:contain;
        display:block;
        margin:0 auto;
        filter: brightness(0) invert(1);
        ">
                </div>

                <!-- Title -->
                <h2 class="text-white mb-2" style="font-weight:800;">
                    Get 15% OFF Your First Order 🚗
                </h2>

                <!-- Subtitle -->
                <p class="text-white-50 mb-4" style="max-width:500px;margin:auto;">
                    Subscribe to receive exclusive car accessories deals, smart upgrades, and special offers.
                </p>

                <!-- Form -->
                <form class="d-flex justify-content-center position-relative flex-wrap gap-2"
                    action="{{ route('front.subscriber.submit') }}"
                    method="post">
                    @csrf

                    <input type="email" name="email"
                        class="form-control border-0"
                        placeholder="Enter your email address"
                        style="
                        height:55px;
                        border-radius:50px;
                        max-width:400px;
                        padding:0 20px;
                        ">

                    <button type="submit"
                        class="btn px-4"
                        style="
                        height:55px;
                        border-radius:50px;
                        background: linear-gradient(90deg,#ff6a00,#ee0979);
                        color:#fff;
                        border:none;
                        font-weight:600;
                        ">
                        Get Offer
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>  
<div class="main__footer pb-50 border-bottom" style="border-color: rgba(255,255,255,0.05) !important;">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                        <div class="footer__widget">
                            <h3 class="footer__widget--title text-white mb-4 font-weight-bold" style="font-size: 18px">
                                {{ __('About Mr Smart') }}
                            </h3>
                            <div class="footer__widget--inner">
                                @php
                                    $default_about_ar = 'في مستر سمارت، نعيد تعريف تجربة القيادة من خلال تقديم إكسسوارات وقطع سيارات مبتكرة تجمع بين الجودة والتكنولوجيا والتصميم العصري. نختار منتجاتنا بعناية لتقديم حلول عملية تعزز راحتك وأمانك وترتقي بأناقة سيارتك.';
                                    $default_about_en = 'At Mr. SMART, we redefine the driving experience by offering innovative car accessories that combine quality, technology, and modern design. We carefully select our products to deliver practical solutions that enhance your comfort, improve safety, and elevate your car’s style.';
                                    $footer_about_text = app()->getLocale() == 'ar'
                                        ? (trim((string) ($setting->meta_description_ar ?? '')) ?: trim((string) ($setting->meta_description ?? '')) ?: $default_about_ar)
                                        : (trim((string) ($setting->meta_description ?? '')) ?: $default_about_en);
                                    $social_data = json_decode($setting->social_link ?? '', true);
                                    $social_links = is_array($social_data['links'] ?? null) ? array_filter($social_data['links']) : [];
                                    $social_icons = $social_data['icons'] ?? [];
                                @endphp
                                <p class="text-white-50 mb-4 small" style="line-height: 1.8;">
                                    {{ $footer_about_text }}
                                </p>
                                <div class="footer__social d-flex gap-3">
                                    @foreach ($social_links as $key => $social)
                                        <a href="{{ $social }}" target="_blank" rel="noopener"
                                            class="footer__social--link rounded-circle d-flex align-items-center justify-content-center text-white p-0 overflow-hidden"
                                            style="width: 35px; height: 35px; background: rgb(212 77 22); transition: 0.3s;"
                                            onmouseover="this.style.background='var(--brand-primary)'"
                                            onmouseout="this.style.background='rgb(212 77 22)'">
                                            @php
                                                $icon = $social_icons[$key] ?? '';
                                            @endphp
                                            @if(strpos($icon, 'fa-') === false && $icon)
                                                <img src="{{ asset('storage/images/'.$icon) }}" 
                                                    style="width: 20px; height: 20px; object-fit: contain;" 
                                                    alt="Social Icon">
                                            @else
                                                <i class="{{ $icon }}"></i>
                                            @endif
                                        </a>
                                    @endforeach
                                    @if(empty($social_links) && env('WHATSAPP_NUMBER'))
                                        <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}" target="_blank" rel="noopener"
                                            class="footer__social--link rounded-circle d-flex align-items-center justify-content-center text-white p-0 overflow-hidden"
                                            style="width: 35px; height: 35px; background: rgb(212 77 22); transition: 0.3s;"
                                            aria-label="WhatsApp">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                        <div class="footer__widget">
                            <h3 class="footer__widget--title text-white mb-4 font-weight-bold" style="font-size: 18px;">
                                {{ __('Quick Links') }}
                            </h3>
                            <ul class="footer__menu list-unstyled p-0 m-0 small">
                                <li class="mb-2"><a href="{{ route('front.index') }}"
                                        class="text-white-50 text-decoration-none transition-all">{{ __('Home') }}</a>
                                </li>
                                <li class="mb-2"><a href="{{ route('front.shop') }}"
                                        class="text-white-50 text-decoration-none transition-all">{{ __('Shop') }}</a>
                                </li>
                                <li class="mb-2"><a href="{{ route('front.page', 'refund-policy') }}"
                                        class="text-white-50 text-decoration-none transition-all">{{ __('Refund Policy') }}</a>
                                </li>
                                <li class="mb-2"><a href="{{ route('front.campaign') }}"
                                        class="text-white-50 text-decoration-none transition-all">{{ __('Mega Sale') }}</a>
                                </li>
                                <li class="mb-2"><a href="{{ route('front.page', 'privacy-policy') }}"
                                        class="text-white-50 text-decoration-none transition-all">{{ __('Privacy Policy') }}</a>
                                </li>
                                <li class="mb-2"><a href="{{ route('front.page', 'return-policy') }}"
                                        class="text-white-50 text-decoration-none transition-all">{{ __('Return and Exchange Policy') }}</a>
                                </li>
                                <li class="mb-2"><a href="{{ route('front.contact') }}"
                                        class="text-white-50 text-decoration-none transition-all">{{ __('Contact Us') }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                        <div class="footer__widget">
                            <h3 class="footer__widget--title text-white mb-4 font-weight-bold" style="font-size: 18px;">
                                {{ __('Contact Us') }}
                            </h3>
                            <ul class="footer__address list-unstyled small">
                                <li class="d-flex mb-3 gap-3"style="10px !important;">
                                    <span class="text-primary"><i class="fas fa-map-marker-alt"></i></span>
                                    <span class="text-white-50">{{ $setting->footer_address }}</span>
                                </li>
                                <li class="d-flex mb-3 gap-3"style="10px !important;">
                                    <span class="text-primary"><i class="fas fa-phone-alt"></i></span>
                                    <span class="text-white-50" dir="ltr">{{ $setting->footer_phone }}</span>
                                </li>
                                <li class="d-flex gap-3"style="10px !important;">
                                    <span class="text-primary"><i class="fas fa-envelope"></i></span>
                                    <span class="text-white-50" dir="ltr">{{ $setting->footer_email }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="footer__widget">
                       <!-- Widget Contacts-->
                        <div class="contact-info-card reveal" data-anim="animate__fadeInLeft">
                    <h3 class="widget-title">{{__('Working Days')}}</h3>
                    <ul class="contact-info-list">
                        <li>
                            <span class="contact-info-label">{{__('Mon - Sat')}}:</span>
                            <span class="contact-info-value">{{ str_replace(['AM', 'PM', 'am', 'pm'], [__('AM'), __('PM'), __('AM'), __('PM')], $setting->friday_start) }} - {{ str_replace(['AM', 'PM', 'am', 'pm'], [__('AM'), __('PM'), __('AM'), __('PM')], $setting->friday_end) }}</span>
                        </li>
                        <li>
                            <span class="contact-info-label">{{__('Sunday')}}:</span>
                            <span class="contact-info-value">{{__('Closed')}}</span>
                        </li>
                        <li>
                            <span class="contact-info-label">{{__('Break Time')}}:</span>
                            <span class="contact-info-value">{{ str_replace(['AM', 'PM', 'am', 'pm'], [__('AM'), __('PM'), __('AM'), __('PM')], __('2:00 PM - 4:00 PM')) }}</span>
                        </li>
                    </ul>
                      </div>



                            <h3 class="footer__widget--title text-white mb-4 font-weight-bold" style="font-size: 18px !important; color: #fff !important; padding-top:15px !important">
                                {{ __('Secure Payment') }}
                            </h3>
                            <div class="d-flex flex-wrap gap-2 mb-4" style="gap: 8px !important; margin-bottom: 1.5rem !important;">
                                <img src="{{ asset('storage/images/Footer-logo/Mastercard3x.webp') }}" style="height: 30px !important; border-radius: 4px !important;" alt="Mastercard">
                                <img src="{{ asset('storage/images/Footer-logo/Visa3x.webp') }}" style="height: 30px !important; border-radius: 4px !important;" alt="Visa">
                                <img src="{{ asset('storage/images/Footer-logo/Applepay3x.webp') }}" style="height: 30px !important; border-radius: 4px !important;" alt="Apple Pay">
                                <img src="{{ asset('storage/images/Footer-logo/tamara_logo_en.webp') }}" style="height: 30px !important; border-radius: 4px !important;" alt="Tamara">
                                <img src="{{ asset('storage/images/Footer-logo/tabby-basket-en.webp') }}" style="height: 30px !important; border-radius: 4px !important;" alt="Tabby">
                                <img src="{{ asset('storage/images/Footer-logo/cod-v4.webp') }}" style="height: 30px !important; border-radius: 4px !important;" alt="COD">
                                <img src="{{ asset('storage/images/Footer-logo/gpay3x.webp') }}" style="height: 30px !important; border-radius: 4px !important;" alt="Google Pay">
                            </div>

                           
                        </div>
                    </div>
                </div>
            </div>

            <div class="visually-hidden">تم التطوير بواسطة <a href="https://oxtech.uk" target="_blank" rel="noopener">Oxtech</a></div>
            <div class="footer__bottom  text-center">
                <p class="copyright__content text-white-50 small mb-0" >{{ $setting->copy_right }} </p>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation Bar -->
    <style>
        .mobile-bottom-nav {
            display: none;
        }
        @media (max-width: 991px) {
            .mobile-bottom-nav {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 1050;
                background: #ffffff;
                border-top: 1px solid #eeeeee;
                box-shadow: 0 -4px 20px rgba(0,0,0,0.10);
                padding: 6px 0 calc(6px + env(safe-area-inset-bottom));
                justify-content: space-around;
                align-items: center;
            }
            /* Push footer content above bottom nav */
            body {
                padding-bottom: 70px;
            }
            /* Move scroll-top button above bottom nav */
            #scroll__top {
                bottom: 85px !important;
            }
        }
        .mobile-bottom-nav__item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1;
            text-decoration: none;
            color: #888;
            font-size: 10px;
            font-weight: 600;
            gap: 4px;
            padding: 4px 2px;
            transition: color 0.2s ease;
            position: relative;
        }
        .mobile-bottom-nav__item i {
            font-size: 20px;
            transition: transform 0.2s ease, color 0.2s ease;
        }
        .mobile-bottom-nav__item:hover,
        .mobile-bottom-nav__item.active {
            color: var(--brand-primary);
        }
        .mobile-bottom-nav__item:hover i,
        .mobile-bottom-nav__item.active i {
            color: var(--brand-primary);
            transform: translateY(-2px);
        }
        .mobile-bottom-nav__item .mobile-nav-badge {
            position: absolute;
            top: 0px;
            left: 50%;
            margin-left: 4px;
            background: var(--brand-primary);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            min-width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 3px;
            line-height: 1;
        }
        /* Active indicator dot */
        .mobile-bottom-nav__item.active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--brand-primary);
        }
        /* Center Cart Button - Elevated */
        .mobile-bottom-nav__center {
            background: var(--brand-primary);
            color: #fff !important;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            box-shadow: 0 4px 16px rgba(212,77,22,0.45);
            margin-top: -18px;
            flex: 0 0 auto;
            justify-content: center;
        }
        .mobile-bottom-nav__center i {
            color: #fff !important;
            font-size: 22px !important;
        }
        .mobile-bottom-nav__center:hover,
        .mobile-bottom-nav__center.active {
            color: #fff;
            background: #c84914;
        }
        .mobile-bottom-nav__center:hover i,
        .mobile-bottom-nav__center.active i {
            color: #fff !important;
            transform: translateY(-2px);
        }
        .mobile-bottom-nav__center::after {
            display: none;
        }
        .mobile-bottom-nav__label {
            font-size: 9.5px;
            letter-spacing: 0.01em;
        }
    </style>

    <nav class="mobile-bottom-nav d-lg-none" id="mobileBottomNav">
        <!-- Home -->
        <a href="{{ route('front.index') }}" class="mobile-bottom-nav__item {{ request()->routeIs('front.index') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span class="mobile-nav-label">{{ __('Home') }}</span>
        </a>

        <!-- Shop -->
        <a href="{{ route('front.shop') }}" class="mobile-bottom-nav__item {{ request()->routeIs('front.shop') ? 'active' : '' }}">
            <i class="fa-solid fa-store"></i>
            <span class="mobile-nav-label">{{ __('Shop') }}</span>
        </a>

        <!-- Cart - Center Elevated -->
        <a href="{{ route('front.cart') }}" class="mobile-bottom-nav__item mobile-bottom-nav__center">
            <i class="fa-solid fa-cart-shopping"></i>
        </a>

        <!-- Wishlist -->
        <a href="{{ route('user.wishlist.index') }}" class="mobile-bottom-nav__item {{ request()->routeIs('user.wishlist.index') ? 'active' : '' }}">
            <i class="fa-regular fa-heart"></i>
            <span class="mobile-nav-label">{{ __('Wishlist') }}</span>
        </a>

        <!-- More / Menu -->
        <button type="button" class="mobile-bottom-nav__item border-0 bg-transparent" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuOffcanvas">
            <i class="fa-solid fa-bars"></i>
            <span class="mobile-nav-label">{{ __('Menu') }}</span>
        </button>
    </nav>

    <!-- Scroll Top Button -->
    <button id="scroll__top" class="primary__btn rounded-circle"
        style="width: 50px; height: 50px; bottom: 30px; right: 30px;"><svg xmlns="http://www.w3.org/2000/svg"
            class="ionicon w-100" viewBox="0 0 512 512">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="48"
                d="M112 244l144-144 144 144M256 120v292" />
        </svg></button>

    <!-- Modern Search Overlay -->
    <div class="search-overlay d-flex align-items-center justify-content-center p-4 d-none" id="mainSearchOverlay"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 2000; background: rgba(0,0,0,0.85); backdrop-filter: blur(15px); transition: all 0.4s ease;">
        <button class="search-close btn text-white position-absolute top-0 end-0 m-4 shadow-none"
            style="font-size: 40px; border: none; background: none;">&times;</button>
        <!-- Search Form -->
        <div class="search-form-wrap w-100" style="max-width: 800px;">
            <form action="{{ route('front.shop') }}" method="GET" class="position-relative main_search_form">
                <div class="input-group align-items-center px-4 gap-3" style="border: 2px solid var(--brand-primary); border-radius: 12px; background: rgba(255,255,255,0.05); height: 70px;">
                    <i class="fa-solid fa-magnifying-glass text-white opacity-75" style="font-size: 24px;"></i>
                    <div class="flex-grow-1 position-relative h-100">
                        <input type="text" name="search"
                            class="form-control bg-transparent border-0 text-white shadow-none fs-2 h-100 px-0 fw-light input-search"
                            placeholder="{{ __('Type to search...') }}" autocomplete="off">
                    </div>
                    <i class="fas fa-times-circle text-white opacity-50" style="font-size: 20px; cursor: pointer; visibility: hidden;" id="clearSearchOverlay"></i>
                </div>
                <div class="search-suggestions-container d-none" style="background: #fff; border-radius: 0 0 12px 12px;"></div>
                
                <div class="popular-searches mt-4">
                    <span class="text-white-50 small text-uppercase fw-bold">{{ __('Trending Categories') }}:</span>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @foreach($all_categories_global->take(5) as $cat)
                            <a href="{{ route('front.shop.category', ['category' => $cat->slug]) }}"
                                class="badge rounded-pill bg-white-10 text-white text-decoration-none px-3 py-2 small transition-all hover-primary">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Mobile Menu Offcanvas -->
    <div class="offcanvas offcanvas-start bg-white" tabindex="-1" id="mobileMenuOffcanvas"
        aria-labelledby="mobileMenuLabel" style="width: 300px;">
        <div class="offcanvas-header border-bottom py-4" style="background: var(--brand-primary);">
            <div class="d-flex align-items-center gap-3">
             
                <h5 class="offcanvas-title font-weight-bold text-uppercase text-light mb-0" id="mobileMenuLabel"
                    style="font-size: 14px; letter-spacing: 1px;">{{ __('Mr Smart') }}</h5>
            </div>
            <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="p-4 border-bottom">
                <form action="{{ route('front.shop') }}" method="GET" class="main_search_form position-relative">
                    <div class="input-group align-items-center px-3" style="border: 2px solid var(--brand-primary); border-radius: 8px; height: 45px;">
                        <i class="fa-solid fa-magnifying-glass me-2" style="color: var(--brand-primary); font-size: 14px;"></i>
                        <input type="text" name="search" class="form-control border-0 h-100 px-0 input-search shadow-none" placeholder="{{ __('Search...') }}" autocomplete="off">
                        <i class="fas fa-times-circle text-muted ms-2" style="font-size: 14px; cursor: pointer; visibility: hidden;" id="clearSearchMobile"></i>
                    </div>
                    <div class="search-suggestions-container d-none"></div>
                </form>
            </div>
            <ul class="list-unstyled mb-0">
                <li class="border-bottom">
                    <a href="{{ route('front.index') }}" class="d-flex align-items-center gap-3 p-4 text-dark text-decoration-none font-weight-bold transition-all hover-primary-bg">
                        <i class="fa-solid fa-house text-primary"></i>
                        <span>{{ __('Home') }}</span>
                    </a>
                </li>
                <li class="border-bottom">
                    <a href="{{ route('front.shop') }}" class="d-flex align-items-center gap-3 p-4 text-dark text-decoration-none font-weight-bold transition-all hover-primary-bg">
                        <i class="fa-solid fa-store text-primary"></i>
                        <span>{{ __('Shop') }}</span>
                    </a>
                </li>
                <li class="border-bottom">
                    <a href="{{ route('front.request_part') }}" class="d-flex align-items-center gap-3 p-4 text-dark text-decoration-none font-weight-bold transition-all hover-primary-bg">
                        <i class="fa-solid fa-wrench text-primary"></i>
                        <span>{{ __('Request Part') }}</span>
                    </a>
                </li>
                <li class="border-bottom">
                    <a href="{{ route('front.campaign') }}" class="d-flex align-items-center gap-3 p-4 text-dark text-decoration-none font-weight-bold transition-all hover-primary-bg">
                        <i class="fa-solid fa-fire text-primary"></i>
                        <span>{{ __('Mega Sale') }}</span>
                    </a>
                </li>
                <li class="border-bottom">
                    <a href="{{ route('front.contact') }}" class="d-flex align-items-center gap-3 p-4 text-dark text-decoration-none font-weight-bold transition-all hover-primary-bg">
                        <i class="fa-solid fa-headset text-primary"></i>
                        <span>{{ __('Contact Us') }}</span>
                    </a>
                </li>
                <!-- Switchers in Mobile -->
                <li class="border-bottom p-4">
                    <p class="small text-muted mb-2 text-uppercase fw-bold">{{ __('Settings') }}</p>
                    <div class="d-flex gap-3">
                        <div class="flex-grow-1">
                            <select class="form-select small shadow-none" onchange="window.location.href=this.value">
                                <option value="{{ \App\Helpers\SlugHelper::getAlternateUrl('ar', $slug_en ?? null, $slug_ar ?? null) }}" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>العربية</option>
                                <option value="{{ \App\Helpers\SlugHelper::getAlternateUrl('en', $slug_en ?? null, $slug_ar ?? null) }}" {{ app()->getLocale() != 'ar' ? 'selected' : '' }}>English</option>
                            </select>
                        </div>
                        <div class="flex-grow-1">
                            <select class="form-select small shadow-none" onchange="window.location.href=this.value">
                                @foreach($currencies as $curr)
                                    <option value="{{ route('front.currency.setup', $curr->id) }}" {{ $current_curr->id == $curr->id ? 'selected' : '' }}>{{ $curr->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    @yield('script')

    <!-- Reveal Animation Engine (Intersection Observer) -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const revealCallback = (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        let anim = el.getAttribute('data-anim') || 'animate__fadeInUp';
                        const delay = el.getAttribute('data-delay') || '0s';
                        
                        // RTL Awareness: Flip Left/Right animations for Arabic
                        const isRTL = document.documentElement.dir === 'rtl' || document.documentElement.lang === 'ar';
                        if (isRTL) {
                            if (anim.includes('Left')) anim = anim.replace('Left', 'Right');
                            else if (anim.includes('Right')) anim = anim.replace('Right', 'Left');
                        }

                        el.style.animationDelay = delay;
                        el.classList.add('animate__animated', anim, 'is-visible');
                        observer.unobserve(el);
                    }
                });
            };

            const revealObserver = new IntersectionObserver(revealCallback, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            document.querySelectorAll('.reveal').forEach(el => {
                revealObserver.observe(el);
            });

            // Fallback for older browsers or if observer fails
            setTimeout(() => {
                document.querySelectorAll('.reveal:not(.is-visible)').forEach(el => {
                    el.classList.add('is-visible');
                });
            }, 3000);
        });

        $(document).ready(function () {

            if (typeof lazy === "function") {
                lazy();
            }

            // --- Smart Search Logic ---
            let searchTimeout = null;

            const $backdrop = $('.search-focused-backdrop');
            const $stickyHeader = $('.sticky-header');

            // Handle Input Search
            $('.input-search').on('focus', function() {
                const $container = $(this).closest('.main_search_form');
                $container.addClass('is-focused');
                
                // If it's the header search, raise the header z-index
                if ($container.closest('.sticky-header').length) {
                    $stickyHeader.addClass('is-focused-parent');
                }
            });

            $('.input-search').on('input', function() {
                const $input = $(this);
                const $container = $input.closest('.main_search_form');
                const $suggestions = $container.find('.search-suggestions-container');
                const $clearBtn = $container.find('#clearSearch, #clearSearchEn, #clearSearchOverlay, #clearSearchMobile');
                const query = $input.val();
                
                // Show/Hide Clear button
                if (query.length > 0) {
                    $clearBtn.css('visibility', 'visible');
                } else {
                    $clearBtn.css('visibility', 'hidden');
                }

                clearTimeout(searchTimeout);

                if (query.length < 2) {
                    $suggestions.addClass('d-none').html('');
                    return;
                }

                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: "{{ route('front.search.suggest') }}",
                        method: "GET",
                        data: {
                            search: query
                        },
                        success: function(res) {
                            $suggestions.html(res).removeClass('d-none');
                        }
                    });
                }, 300);
            });

            // Clear search button logic
            $(document).on('click', '#clearSearch, #clearSearchEn, #clearSearchOverlay, #clearSearchMobile', function() {
                const $container = $(this).closest('.main_search_form');
                const $input = $container.find('.input-search');
                $input.val('').focus();
                $(this).css('visibility', 'hidden');
                $container.find('.search-suggestions-container').addClass('d-none').html('');
            });

            // Close suggestions/backdrop when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.main_search_form').length && !$(e.target).is('.search-focused-backdrop')) {
                    closeSearchFocus();
                }
            });

            function closeSearchFocus() {
                $('.main_search_form').removeClass('is-focused');
                $('.search-suggestions-container').addClass('d-none');
                $stickyHeader.removeClass('is-focused-parent');
            }

            // Handle "View all" in suggestions
            $(document).on('click', '.submit-main-search', function(e) {
                e.preventDefault();
                $(this).closest('form').submit();
            });

            // Search Overlay Toggle
            $('.search-open-btn').on('click', function () {
                $('#mainSearchOverlay').removeClass('d-none').hide().fadeIn(400);
                setTimeout(() => {
                    $('#mainSearchOverlay input').focus();
                }, 100);
            });

            $('.search-close').on('click', function () {
                $('#mainSearchOverlay').fadeOut(400, function () {
                    $(this).addClass('d-none');
                });
            });

            // Close on ESC
            $(document).keyup(function (e) {
                if (e.keyCode === 27) { $('.search-close').click(); }
            });
        });

        // Smart Sticky Header Logic
// Smart Sticky Header Logic
let lastScroll = 0;
const header = document.querySelector('.sticky-header');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    // في أول الصفحة
    if (currentScroll <= 100) {
        header.classList.remove('header-hidden');
        header.classList.remove('is-sticky');
        lastScroll = currentScroll;
        return;
    }

    header.classList.add('is-sticky');

    if (currentScroll > lastScroll) {
        // 🔽 نازل لتحت → اخفي الهيدر
        header.classList.add('header-hidden');
    } else {
        // 🔼 طالع لفوق → اظهر الهيدر
        header.classList.remove('header-hidden');
    }

    lastScroll = currentScroll;
});



// Language flag selection is handled dynamically in Blade template.
    </script>
    
    <!-- Tidio Chat & Automated Responses Integration (Delayed for Speed) -->
    @if(env('TIDIO_PUBLIC_KEY'))
    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                var script = document.createElement('script');
                script.src = "//code.tidio.co/{{ env('TIDIO_PUBLIC_KEY') }}.js";
                script.async = true;
                document.body.appendChild(script);
            }, 5000); // Load Tidio after 5 seconds
        });
    </script>
    @endif

    <!-- Floating WhatsApp Live Support -->
    @if(env('WHATSAPP_NUMBER'))
    <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}?text=Hello%20Mr.%20Smart%20Support,%20I%20have%20an%20inquiry..." 
       class="whatsapp-float desktop-pulse shadow-lg d-flex align-items-center justify-content-center" 
       target="_blank" rel="noopener noreferrer">
        <i class="fab fa-whatsapp" style="font-size: 24px;"></i>
    </a>
    @endif

    <style>
        .whatsapp-float {
            position: fixed;
            width: 46px;
            height: 46px;
            bottom: 22px;
            left: 22px; /* Positioned left to avoid conflicting with Tidio/ToTop which are usually on the right */
            background-color: #25d366;
            color: #FFF;
            border-radius: 50%;
            text-align: center;
            font-size: 24px;
            box-shadow: 0px 6px 18px rgba(37, 211, 102, 0.35);
            z-index: 1000;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .whatsapp-float:hover {
            transform: translateY(-5px) scale(1.05);
            background-color: #128C7E;
            color: #fff;
            box-shadow: 0px 12px 30px rgba(37, 211, 102, 0.5);
        }

        .desktop-pulse {
            animation: whatsapp-pulse 2s infinite;
        }

        @keyframes whatsapp-pulse {
            0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.6); }
            70% { box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }
        
        /* Adjust for mobile screens so it doesn't block UI */
        @media screen and (max-width: 767px){
            .whatsapp-float {
                margin-bottom: 60px;
                width: 40px;
                height: 40px;
                bottom: 20px;
                left: 16px;
            }
            .whatsapp-float i {
                font-size: 21px !important;
            }
        }
    </style>
    @php
        $popup_settings = (app()->getLocale() == 'ar') ? json_decode($home_customize->popup_ar, true) : json_decode($home_customize->popup, true);
    @endphp

    <!-- Modern Auto-Popup -->
    @if(isset($popup_settings['status']) && $popup_settings['status'] == 1 && !Cookie::has('ms_popup_closed') && request()->routeIs('front.index'))
    <style>
        #site-popup .modal-content {
            border-radius: 24px;
            overflow: hidden;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            background: #fff;
        }

        #site-popup .ms-popup-image-container {
            position: relative;
            background: #f8f9fa;
            line-height: 0;
            overflow: hidden;
        }

        #site-popup .ms-popup-image-container img {
            width: 100%;
            height: auto;
            max-height: 450px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        #site-popup .modal-content:hover .ms-popup-image-container img {
            transform: scale(1.02);
        }

        #site-popup .ms-popup-content {
            padding: 2.5rem;
        }

        #site-popup .ms-popup-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        #site-popup .ms-popup-details {
            font-size: 1.05rem;
            color: #555;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        #site-popup .ms-btn-close-custom {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 10;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        [dir="rtl"] #site-popup .ms-btn-close-custom {
            right: auto;
            left: 20px;
        }

        #site-popup .ms-btn-close-custom:hover {
            background: #fff;
            transform: rotate(90deg);
            color: var(--brand-primary);
        }

        #site-popup .ms-popup-action-btn {
            background: var(--brand-primary);
            color: #fff;
            padding: 12px 12px;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            transition: all 0.3s ease;
            width: 100%;
        }

        #site-popup .ms-popup-action-btn:hover {
            background: var(--brand-secondary);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(var(--brand-primary-rgb), 0.2);
        }

        .modal-backdrop.show {
            backdrop-filter: blur(8px);
            opacity: 0.6;
        }
         .contact-info-card {
            background: #fff;
            color: var(--brand-primary);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #eee;
            margin-bottom: 20px;
        }
        [dir="rtl"] .contact-info-card {
            background: #fff;
            color: var(--brand-primary);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #eee;
            margin-bottom: 20px;
        }

        .contact-info-card:hover {
            transform: translateY(-5px);
            border-color: var(--brand-primary);
            box-shadow: 0 15px 40px rgba(var(--brand-primary-rgb), 0.1);
        }

        .contact-info-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .contact-info-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #f0f0f0;
            font-size: 14px;
            gap: 15px;
        }

        .contact-info-list li:last-child {
            border-bottom: none;
        }

        .contact-info-label {
            font-weight: 700;
            color: var(--brand-primary);
            white-space: nowrap;
        }

        .contact-info-value {
            color: #666;
            direction: ltr !important;
            unicode-bidi: embed;
            display: inline-block;
            text-align: right;
        }

        [dir="rtl"] .contact-info-list li {
            flex-direction: row;
        }

        [dir="rtl"] .contact-info-value {
            text-align: left;
        }

        /* Smoothing reveal animations */
        .reveal {
            opacity: 0;
            will-change: transform, opacity;
            backface-visibility: hidden;
        }

        .reveal.is-visible {
            opacity: 1;
        }

        .animate__animated.reveal {
            animation-duration: 1.5s !important; /* Slower and more premium */
            animation-timing-function: cubic-bezier(0.165, 0.84, 0.44, 1) !important; /* Smooth professional curve */
            backface-visibility: hidden;
            -webkit-font-smoothing: antialiased;
            transform: translateZ(0) scale(1.0, 1.0); /* Fix jitter/shake */
        }

    </style>

    <div class="modal fade" id="site-popup" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 550px;">
            <div class="modal-content overflow-hidden">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="ms-btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                    
                    @if(!empty($popup_settings['image']))
                    <div class="ms-popup-image-container">
                        <img src="{{ asset('storage/images/' . $popup_settings['image']) }}" alt="Promotion">
                    </div>
                    @endif

                    <div class="ms-popup-content text-center">
                        @if(!empty($popup_settings['title']))
                        <h3 class="ms-popup-title">{{ $popup_settings['title'] }}</h3>
                        @endif
                        
                        @if(!empty($popup_settings['details']))
                        <p class="ms-popup-details">{{ $popup_settings['details'] }}</p>
                        @endif

                        @if(!Auth::user())
                            <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                                <a href="{{ route('user.login') }}" class="ms-popup-action-btn text-decoration-none text-center" style=" color: #fff;">
                                    {{ __('Login') }}
                                </a>
                                <a href="{{ route('user.register') }}" class="ms-popup-action-btn text-decoration-none text-center" style="background: #333; color: #fff;">
                                    {{ __('Create Account') }}
                                </a>
                            </div>
                        @else
                            <button type="button" class="ms-popup-action-btn" data-bs-dismiss="modal">
                                {{ __('Close') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Popup Test Modal for Debugging -->
    <div class="modal fade" id="test-popup" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 550px;">
            <div class="modal-content overflow-hidden" style="border-radius: 24px; border: none; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); background: #fff;">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top: 20px; right: 20px; z-index: 10;"></button>
                    
                    <div style="background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-secondary) 100%); padding: 40px 30px; text-align: center; color: #fff;">
                        <h3 style="font-size: 28px; font-weight: 800; margin: 0 0 15px 0;">{{ __('أهلاً وسهلاً') }}</h3>
                        <p style="margin: 0; font-size: 16px;">أفضل قطع غيار السيارات الأصلية</p>
                    </div>

                    <div style="padding: 2.5rem; text-align: center;">
                        <p style="font-size: 16px; color: #555; margin-bottom: 20px;">احصل على أفضل العروض والخصومات</p>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">{{ __('حسناً') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endif
    @if(Session::has('payment_success'))
    <!-- Payment Success Modal -->
    <div class="modal fade" id="payment-success-modal" tabindex="-1" role="dialog" style="padding-right: 0 !important; overflow-y: hidden;">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
            <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 24px; background: #fff;">
                <div class="modal-body p-0">
                    <div class="text-center p-5">
                        <div class="mb-4 d-flex justify-content-center">
                            <div class="success-icon-wrapper" style="width: 80px; height: 80px; background: rgba(var(--brand-primary-rgb), 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; position: relative;">
                                <i class="fas fa-check" style="font-size: 40px; color: var(--brand-primary); z-index: 2;"></i>
                                <div class="pulse-ring" style="position: absolute; width: 100%; height: 100%; border: 2px solid var(--brand-primary); border-radius: 50%; animation: ring-pulse 2s infinite;"></div>
                            </div>
                        </div>
                        <h3 class="font-weight-black mb-2" style="font-size: 24px;">{{ __('Congratulations!') }}</h3>
                        <p class="text-muted mb-4" style="font-size: 16px;">{{ Session::get('payment_success') }}</p>
                        
                        <div class="mb-2">
                             <a href="{{ route('user.dashboard') }}" class="btn btn-primary w-100 py-3 font-weight-bold shadow-sm" style="border-radius: 12px; font-size: 14px;">
                                 {{ __('Go to Dashboard') }}
                             </a>
                        </div>
                        <button type="button" class="btn btn-link text-muted btn-sm" data-bs-dismiss="modal" style="font-size: 13px; text-decoration: none;">
                            {{ __('Stay on this Page') }}
                        </button>
                    </div>

                    <div class="py-3 px-4 bg-light text-center" style="border-top: 1px solid #eee;">
                        <span class="text-muted" style="font-size: 12px;">{{ __('Mr Smart Genuine Automotive Parts') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes ring-pulse {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(1.6); opacity: 0; }
        }
    </style>

    <!-- Add to Cart Modal -->
    <div class="modal fade" id="add-to-cart-modal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 400px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-body text-center p-5">
                    <div class="mb-4">
                        <i class="fa-solid fa-circle-check text-success" style="font-size: 60px;"></i>
                    </div>
                    <h3 class="font-weight-black mb-3" style="font-size: 20px;">{{ __('Item Added!') }}</h3>
                    <p class="text-muted mb-4" id="cart-modal-message"></p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('front.cart') }}" class="btn btn-primary py-3" style="border-radius: 10px; font-weight: 700;">
                            {{ __('View Cart and Checkout') }}
                        </a>
                        <button type="button" class="btn btn-outline-secondary py-3" data-bs-dismiss="modal" style="border-radius: 10px;">
                            {{ __('Continue Shopping') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endif

    <script>
        // Hide loader when page fully loads
        window.addEventListener('load', function() {
            const loader = document.getElementById('siteLoader');
            if (loader) {
                setTimeout(function() {
                    loader.classList.add('hidden');
                }, 300);
            }
        });

        // Dismiss popup function (utility)
        function dismissMSPopup() {
            const popupModal = document.getElementById('site-popup');
            if (popupModal) {
                const modal = bootstrap.Modal.getInstance(popupModal);
                if (modal) {
                    modal.hide();
                }
            }
        }

        // Show popup on page load if conditions are met
        document.addEventListener('DOMContentLoaded', function() {
            const popupModal = document.getElementById('site-popup');
            
            // Function to get cookie
            function getStoreCookie(name) {
                let nameEQ = name + "=";
                let ca = document.cookie.split(';');
                for(let i=0;i < ca.length;i++) {
                    let c = ca[i];
                    while (c.charAt(0)==' ') c = c.substring(1,c.length);
                    if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
                }
                return null;
            }

            if (popupModal && !getStoreCookie('ms_popup_closed')) {
                // Initialize the modal
                const myModal = new bootstrap.Modal(popupModal, {
                    backdrop: 'static',
                    keyboard: false
                });
                
                // Set a 20s delay to open popup
                setTimeout(() => {
                    myModal.show();
                }, 20000);

                // Handle cookie on close
                popupModal.addEventListener('hidden.bs.modal', function () {
                    // Set cookie for 24 hours to not show it again
                    const d = new Date();
                    d.setTime(d.getTime() + (24*60*60*1000));
                    let expires = "expires="+ d.toUTCString();
                    document.cookie = "ms_popup_closed=true;" + expires + ";path=/";
                });
            }
            
            // Custom Dropdown Toggles Logic
            const langWrapper = document.getElementById('langDropdownWrapper');
            const langTrigger = document.getElementById('langDropdownTrigger');
            
            const currWrapper = document.getElementById('currDropdownWrapper');
            const currTrigger = document.getElementById('currDropdownTrigger');

            // Language Dropdown Toggle
            if (langTrigger && langWrapper) {
                langTrigger.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    // Close currency if open
                    if (currWrapper) currWrapper.classList.remove('show');
                    langWrapper.classList.toggle('show');
                });
            }

            // Currency Dropdown Toggle
            if (currTrigger && currWrapper) {
                currTrigger.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    // Close language if open
                    if (langWrapper) langWrapper.classList.remove('show');
                    currWrapper.classList.toggle('show');
                });
            }

            // Close when clicking outside of any dropdown
            document.addEventListener('click', function(e) {
                if (langWrapper && !langWrapper.contains(e.target)) {
                    langWrapper.classList.remove('show');
                }
                if (currWrapper && !currWrapper.contains(e.target)) {
                    currWrapper.classList.remove('show');
                }
            });
        });
    </script>

    <!-- Custom Currency Symbol Replacer -->
    <script>
        (function() {
            const dirhamSvgHTML = '<svg class="dirham-svg-inline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="height:1.25em;width:1.25em;display:inline-block;vertical-align:-0.2em;margin:0 0.14em;" aria-label="AED" role="img">'
                + '<path fill-rule="evenodd" clip-rule="evenodd" d="M4.6 3C5.3 3.7 5.7 4.7 5.7 6.2V17.8C5.7 19.3 5.3 20.3 4.6 21H11.5C16.8 21 20.2 17.4 20.2 12C20.2 6.6 16.8 3 11.5 3H4.6ZM8.5 5.2H11.2C14.9 5.2 17.2 7.8 17.2 12C17.2 16.2 14.9 18.8 11.2 18.8H8.5V5.2Z"/>'
                + '<path d="M2 8.2C2.5 8.8 3.3 9 4.4 9H19.6C21 9 22 9.9 22 11.2C21.5 10.7 20.7 10.9 19.6 10.9H4.4C2.9 10.9 2 10 2 8.2Z"/>'
                + '<path d="M2 12.8C2.5 13.4 3.3 13.6 4.4 13.6H19.6C21 13.6 22 14.5 22 15.8C21.5 15.3 20.7 15.5 19.6 15.5H4.4C2.9 15.5 2 14.6 2 12.8Z"/>'
                + '</svg>';

            const skippedTags = new Set(['SCRIPT', 'STYLE', 'TEXTAREA', 'INPUT', 'SELECT', 'OPTION', 'TITLE', 'NOSCRIPT', 'SVG']);

            function shouldSkipElement(el) {
                if (!el || el.nodeType !== 1) return false;
                if (skippedTags.has(el.nodeName)) return true;
                if (el.id === 'currDropdownWrapper') return true;
                if (el.classList && (el.classList.contains('currency-svg-wrapper') || el.classList.contains('no-currency-svg'))) return true;
                return false;
            }

            function replaceCurrencyTokens(text) {
                let changed = false;
                const html = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/(֏|د\.إ)|([A-Za-z]?)AED([A-Za-z]?)/g, function(match, sym, before, after) {
                        if (sym) {
                            changed = true;
                            return dirhamSvgHTML;
                        }
                        if (before || after) {
                            return match;
                        }
                        changed = true;
                        return dirhamSvgHTML;
                    });
                return changed ? html : null;
            }

            function replaceInNodes(node) {
                if (!node) return;
                if (node.nodeType === 3) {
                    const text = node.nodeValue;
                    if (!text || (text.indexOf('AED') === -1 && text.indexOf('֏') === -1 && text.indexOf('د.إ') === -1)) return;

                    if (node.parentNode && (shouldSkipElement(node.parentNode) || (node.parentNode.closest && node.parentNode.closest('#currDropdownWrapper, .currency-svg-wrapper, .no-currency-svg')))) {
                        return;
                    }

                    const replacedHtml = replaceCurrencyTokens(text);
                    if (!replacedHtml) return;

                    const span = document.createElement('span');
                    span.className = 'currency-svg-wrapper';
                    span.innerHTML = replacedHtml;
                    if (node.parentNode) {
                        node.parentNode.replaceChild(span, node);
                    }
                } else if (node.nodeType === 1 && !shouldSkipElement(node)) {
                    const children = Array.prototype.slice.call(node.childNodes);
                    for (let i = 0; i < children.length; i++) {
                        replaceInNodes(children[i]);
                    }
                }
            }

            function initCurrencyReplacer() {
                if (!document.body) return;
                replaceInNodes(document.body);
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.type === 'characterData') {
                            replaceInNodes(mutation.target);
                        } else {
                            mutation.addedNodes.forEach(function(node) {
                                replaceInNodes(node);
                            });
                        }
                    });
                });
                observer.observe(document.body, { childList: true, subtree: true, characterData: true });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initCurrencyReplacer);
            } else {
                initCurrencyReplacer();
            }
        })();
    </script>
</body>

</html>
