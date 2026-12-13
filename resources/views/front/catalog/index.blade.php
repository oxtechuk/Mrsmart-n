@extends('master.front')
@section('meta')
    <meta name="keywords" content="{{$setting->meta_keywords}}">
    <meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('title')
    {{__('Products')}}
@endsection

@section('content')
    <style>
        .precision-product-card {
            transition: all 0.3s ease;
            border: 1px solid #eee;
        }



span.currency-svg-wrapper {
    font-size: 15px;
}


        .precision-product-card:hover {
            border-color: var(--brand-primary);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transform: translateY(-5px);
        }

        .product__list .precision-product-card {
            flex-direction: row;
            align-items: center;
        }

        /* Sticky Sidebar Setup */
        .shop__sidebar--widget {
            position: sticky;
            top: 20px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
        }
        .shop__sidebar--widget::-webkit-scrollbar {
            width: 5px;
        }
        .shop__sidebar--widget::-webkit-scrollbar-thumb {
            background-color: var(--brand-primary);
            border-radius: 5px;
        }

        /* Premium Sidebar Styles (Trendyol/Amazon) */
        .widget__title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 16px;
            color: #333;
            margin-bottom: 0;
            padding: 15px 0;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ebebeb;
            transition: all 0.3s ease;
        }

        .widget__title:hover {
            color: var(--brand-primary);
        }

        .widget__title i {
            font-size: 14px;
            color: #999;
            transition: transform 0.3s ease;
        }

        .widget__title[aria-expanded="true"] i {
            transform: rotate(180deg);
        }

        .widget__content {
            padding: 15px 0;
            border-bottom: 1px solid #ebebeb;
        }

        /* Border removal for the wrapper since accordion borders handle it */
        .single__widget {
            border-bottom: none !important;
            padding-bottom: 0 !important;
            margin-bottom: 0 !important;
        }

        /* Checkbox & Radio Styles */
        .form-check-label {
            font-size: 15px;
            color: #555;
            cursor: pointer;
            transition: color 0.2s;
            display: flex;
            align-items: center;
        }
        
        .form-check-label:hover {
            color: var(--brand-primary);
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            border-color: #ddd;
            margin-right: 10px;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* Category Hierarchy */
        .category-level-1 { font-weight: 600; color: #333; margin-bottom: 10px; display: block; }
        .category-level-2 { padding-left: 15px; margin-bottom: 8px; font-size: 14px; }
        .category-level-3 { padding-left: 30px; margin-bottom: 8px; font-size: 14px; }
        
        .category_search { color: #555; text-decoration: none; transition: color 0.2s;}
        .category_search:hover, .category_search.active { color: var(--brand-primary); font-weight: 600; }

        /* Price Inputs */
        .price-inputs-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .price-input-box {
            position: relative;
            flex: 1;
        }
        .price-input-box input {
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px 12px;
            font-size: 14px;
            padding-left: 20px;
        }
        .price-input-box input:focus {
            border-color: var(--brand-primary);
            outline: none;
            box-shadow: 0 0 0 2px rgba(var(--brand-primary-rgb), 0.1);
        }

        /* 3x3 Grid System */
        .view-grid6 .product__card--thumbnail {
            height: auto; /* Allow natural height for larger view */
        }
        @media (max-width: 1399px) {
             /* Standard Bootstrap classes handle responsiveness for the 3x3 view */
        }

        .view-mode-buttons .btn-view {
            width: 45px;
            height: 40px;
            transition: all 0.3s;
            border: 1px solid #eee !important;
            background: #fff;
            color: #777;
        }
        .view-mode-buttons .btn-view.active {
            background: var(--brand-primary) !important;
            color: #fff !important;
            border-color: var(--brand-primary) !important;
            box-shadow: 0 4px 10px rgba(var(--brand-primary-rgb), 0.3);
        }
        .view-mode-buttons .btn-view i {
            font-size: 18px;
        }
        .price-input-box::before {
            content: ''; /* Placeholder for currency symbol inside if needed */
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 12px;
        }
        
        .price-search-btn {
            background: var(--brand-primary);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px 12px;
            cursor: pointer;
            transition: 0.2s;
        }
        .price-search-btn:hover {
            opacity: 0.9;
        }

        /* Toggle Switch */
        .form-switch .form-check-input {
            width: 36px;
            height: 20px;
            margin-top: 2px;
        }

        .promo-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #ebebeb;
            font-weight: 700;
            font-size: 16px;
        }
    </style>
    <!-- Start breadcrumb section -->
    <section class="breadcrumb__section breadcrumb__bg position-relative overflow-hidden"
        style="padding: 140px 0; @if($setting->breadcrumb_image_catalog) background-image: url('{{ url('storage/images/' . $setting->breadcrumb_image_catalog) }}'); background-size: cover; background-position: center; @endif">
        <div class="container">
            <div class="row row-cols-1">
                <div class="col">
                    <div class="breadcrumb__content text-center">
                        <h1 class="breadcrumb__content--title text-white h2 font-weight-black mb-10">{{__('Products')}}</h1>
                        <ul class="breadcrumb__content--menu d-flex justify-content-center">
                            <li class="breadcrumb__content--menu__items"><a class="text-white font-weight-medium"
                                    href="{{route('front.index')}}">{{__('Home')}}</a></li>
                            <li class="breadcrumb__content--menu__items"><span class="text-white-50">{{__('Shop')}}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End breadcrumb section -->

    <!-- Start shop section -->
    <div class="shop__section section--padding py-5">
        <div class="container-fluid px-md-5">
            <div class="row g-4">
                <div class="col-xl-2 col-lg-3 shop-col-width-lg-4">
                    <div class="shop__sidebar--widget widget__area d-none d-lg-block">

                        <!-- Widget Categories-->
                        <div class="single__widget">
                            <h2 class="widget__title" data-bs-toggle="collapse" href="#collapseCategory" aria-expanded="true">
                                {{__('Category')}} <i class="fas fa-chevron-down"></i>
                            </h2>
                            <div class="collapse show widget__content" id="collapseCategory">
                                <ul class="list-unstyled mb-0" id="category_list">
                                    @foreach ($categories as $getcategory)
                                        <li class="mb-2">
                                            <a class="category_search category-level-1 {{isset($category) && $category->id == $getcategory->id ? 'active' : ''}}"
                                                    href="javascript:;"
                                                    data-href="{{$getcategory->slug}}">{{$getcategory->name}}</a>
                                            
                                            @if($getcategory->subcategory->count() > 0)
                                                <ul class="list-unstyled" id="subcategory_list"
                                                    style="{{isset($category) && $category->id == $getcategory->id ? 'display:block' : ''}}">
                                                    @foreach ($getcategory->subcategory as $getsubcategory)
                                                        <li class="category-level-2">
                                                            <a class="category_search {{isset($subcategory) && $subcategory->id == $getsubcategory->id ? 'active' : ''}}"
                                                                href="javascript:;" data-href="{{$getsubcategory->slug}}">
                                                                {{$getsubcategory->name}}
                                                            </a>
                                                            @if($getsubcategory->childcategory->count() > 0)
                                                                <ul class="list-unstyled" id="childcategory_list"
                                                                    style="{{isset($subcategory) && $subcategory->id == $getsubcategory->id ? 'display:block' : ''}}">
                                                                    @foreach ($getsubcategory->childcategory as $getchildcategory)
                                                                        <li class="category-level-3">
                                                                            <a class="category_search {{isset($childcategory) && $getchildcategory->id == $getchildcategory->id ? 'active' : ''}}"
                                                                                href="javascript:;" data-href="{{$getchildcategory->slug}}">
                                                                                {{$getchildcategory->name}}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- Widget Brand Filter-->
                       

                        <!-- Promotional Items -->
                        <div class="single__widget">
                            <h2 class="widget__title" data-bs-toggle="collapse" href="#collapsePromotional" aria-expanded="true">
                                {{__('Promotional items')}} <i class="fas fa-chevron-down"></i>
                            </h2>
                            <div class="collapse show widget__content pb-0" id="collapsePromotional">
                                <div class="form-check mb-2">
                                    <input class="form-check-input quick-filter-select" type="checkbox" value="feature" id="on-sale-check" {{(request()->input('quick_filter') == 'feature') ? 'checked' : ''}}>
                                    <label class="form-check-label" for="on-sale-check">ON SALE</label>
                                </div>
                            </div>
                        </div>

                        
                        @if ($setting->is_range_search == 1)
                            <!-- Widget Price Range-->
                            <div class="single__widget price__filter">
                                <h2 class="widget__title" data-bs-toggle="collapse" href="#collapsePrice" aria-expanded="true">
                                    {{ __('Price') }} <i class="fas fa-chevron-down"></i>
                                </h2>
                                <div class="collapse show widget__content" id="collapsePrice">
                                    <div class="price-inputs-wrapper">
                                        <div class="price-input-box">
                                            <input class="min_price_input" id="FilterPriceMin"
                                                placeholder="Min." type="number"
                                                value="{{request()->input('minPrice') ? request()->input('minPrice') : ''}}">
                                        </div>
                                        <span class="text-muted">-</span>
                                        <div class="price-input-box">
                                            <input class="max_price_input" id="FilterPriceMax"
                                                placeholder="Max." type="number"
                                                value="{{request()->input('maxPrice') ? request()->input('maxPrice') : ''}}">
                                        </div>
                                        <button class="price-search-btn" id="price_filter" type="button"><i class="fas fa-search"></i></button>
                                    </div>
                                    
                                    <div class="price-radio-list mt-3">
                                        @php
                                            $currencySign = PriceHelper::setCurrencySign();
                                            $ranges = [
                                                ['min' => 0, 'max' => 30],
                                                ['min' => 30, 'max' => 40],
                                                ['min' => 40, 'max' => 80],
                                                ['min' => 80, 'max' => 150],
                                                ['min' => 150, 'max' => 350],
                                                ['min' => 350, 'max' => 2500]
                                            ];
                                            $currentMin = request()->input('minPrice');
                                            $currentMax = request()->input('maxPrice');
                                        @endphp
                                        
                                        @foreach($ranges as $range)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input price-range-radio" type="radio" name="price_range" 
                                                    id="price_{{$range['min']}}_{{$range['max']}}" 
                                                    value="{{$range['min']}}-{{$range['max']}}"
                                                    {{ ($currentMin == $range['min'] && $currentMax == $range['max']) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="price_{{$range['min']}}_{{$range['max']}}">
                                                    {{$range['min']}} {{$currencySign}} - {{$range['max']}} {{$currencySign}}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Promotions Toggle -->
                        <div class="single__widget">
                            <div class="promo-header">
                                <span>{{__('Promotions')}}</span>
                                <div class="form-check form-switch m-0 p-0">
                                    <input class="form-check-input float-end m-0 quick-filter-select" type="checkbox" id="promotionsToggle" value="new" {{(request()->input('quick_filter') == 'new') ? 'checked' : ''}}>
                                </div>
                            </div>
                        </div>

                        @if ($setting->is_attribute_search == 1)
                            @foreach ($attrubutes as $attrubute)
                                <div class="single__widget">
                                    <h2 class="widget__title" data-bs-toggle="collapse" href="#collapseAttr{{$attrubute->id}}" aria-expanded="false">
                                        {{$attrubute->name}} <i class="fas fa-chevron-down"></i>
                                    </h2>
                                    <div class="collapse widget__content" id="collapseAttr{{$attrubute->id}}">
                                        <ul class="list-unstyled mb-0 widget__form--check">
                                            @foreach ($options as $option)
                                                @if ($attrubute->keyword == $option->attribute->keyword)
                                                    <li class="form-check mb-2">
                                                        <input class="form-check-input option"
                                                                {{isset($subcategory) && $subcategory->id == $option->id ? 'checked' : ''}}
                                                                type="checkbox" value="{{$option->name}}"
                                                                id="{{$attrubute->id}}{{$option->name}}">
                                                        <label class="form-check-label" for="{{$attrubute->id}}{{$option->name}}">
                                                            {{$option->name}}
                                                        </label>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="col-xl-10 col-lg-9 shop-col-width-lg-8">
                    <div class="shop__product--wrapper">
                        <div class="shop__header glass-widget p-4 d-flex align-items-center justify-content-between mb-4 border-0 shadow-sm"
                            style="background: rgba(255,255,255,0.8); backdrop-filter: blur(10px); border-radius: 15px;">
                            <div class="product__view--mode d-flex align-items-center gap-4">
                                <div class="view-mode-buttons d-flex gap-2">
                                    <button
                                        class="btn btn-view list-view {{Session::has('view_catalog') && Session::get('view_catalog') == 'list' ? 'active' : ''}}"
                                        data-step="list" data-href="{{route('front.shop') . '?view_check=list'}}"
                                        title="{{__('List View')}}">
                                        <i class="fas fa-list"></i>
                                    </button>
                                    <button
                                        class="btn btn-view list-view {{Session::has('view_catalog') && Session::get('view_catalog') == 'grid' ? 'active' : ''}}"
                                        data-step="grid" data-href="{{route('front.shop') . '?view_check=grid'}}"
                                        title="{{__('Grid View (4x4)')}}">
                                        <i class="fas fa-th-large"></i>
                                    </button>
                                    <button
                                        class="btn btn-view list-view d-none d-md-flex {{Session::has('view_catalog') && Session::get('view_catalog') == 'grid6' ? 'active' : ''}}"
                                        data-step="grid6" data-href="{{route('front.shop') . '?view_check=grid6'}}"
                                        title="{{__('Grid View (3x3)')}}">
                                        <i class="fas fa-th"></i>
                                    </button>
                                </div>

                                <div class="product__view--mode__select d-flex align-items-center gap-2">
                                    <label class="product__view--mode__label text-muted small fw-bold text-uppercase mb-0"
                                        style="letter-spacing: 0.5px;">{{__('Sort By')}}:</label>
                                    <div class="position-relative">
                                        <select class="form-select border-0 bg-light rounded-pill " id="sorting"
                                            style="height: 40px; font-size: 13px; font-weight: 600; min-width: 180px; box-shadow: none;">
                                            <option value="">{{__('All Products')}}</option>
                                            <option value="low_to_high" {{request()->input('low_to_high') ? 'selected' : ''}}>{{__('Low - High Price')}}</option>
                                            <option value="high_to_low" {{request()->input('high_to_low') ? 'selected' : ''}}>{{__('High - Low Price')}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="product__showing--count bg-white px-3 py-2 rounded-pill shadow-sm border small font-weight-bold text-muted">
                                <span class="text-primary">{{__('Showing')}}:</span> 1 - {{$setting->view_product}}
                                {{__('items')}}
                            </div>
                        </div>
                        <div id="list_view_ajax">
                            @include('front.catalog.catalog')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End shop section -->



    <form id="search_form" class="d-none" action="{{route('front.shop')}}" method="GET">
        <input type="text" name="maxPrice" id="maxPrice"
            value="{{request()->input('maxPrice') ? request()->input('maxPrice') : ''}}">
        <input type="text" name="minPrice" id="minPrice"
            value="{{request()->input('minPrice') ? request()->input('minPrice') : ''}}">
        <input type="text" name="brand" id="brand" value="{{isset($brand) ? $brand->slug : ''}}">
        <input type="text" name="category" id="category" value="{{isset($category) ? $category->slug : ''}}">
        <input type="text" name="quick_filter" id="quick_filter" value="">
        <input type="text" name="childcategory" id="childcategory"
            value="{{isset($childcategory) ? $childcategory->slug : ''}}">
        <input type="text" name="page" id="page" value="{{isset($page) ? $page : ''}}">
        <input type="text" name="attribute" id="attribute" value="{{isset($attribute) ? $attribute : ''}}">
        <input type="text" name="option" id="option" value="{{isset($option) ? $option : ''}}">
        <input type="text" name="subcategory" id="subcategory" value="{{isset($subcategory) ? $subcategory->slug : ''}}">
        <input type="text" name="sorting" id="sorting" value="{{isset($sorting) ? $sorting : ''}}">
        <input type="text" name="view_check" id="view_check" value="{{isset($view_check) ? $view_check : ''}}">
        <button type="submit" id="search_button" class="d-none"></button>
    </form>

    <script>
        $(document).ready(function() {
            // Price range radio button handling
            $(document).on('change', '.price-range-radio', function() {
                let range = $(this).val().split('-');
                $('#FilterPriceMin').val(range[0]);
                $('#FilterPriceMax').val(range[1]);
                $('#search_form #minPrice').val(range[0]);
                $('#search_form #maxPrice').val(range[1]);
                $('#search_form').submit();
            });

            // Price search button handling
            $(document).on('click', '#price_filter', function() {
                // Clear any radio selection if manual input is used
                $('.price-range-radio').prop('checked', false);
                $('#search_form #minPrice').val($('#FilterPriceMin').val());
                $('#search_form #maxPrice').val($('#FilterPriceMax').val());
                $('#search_form').submit();
            });

            // Quick filter switches (Promotions/ON SALE)
            $(document).on('change', '.quick-filter-select', function() {
                if($(this).is(':checked')){
                    $('.quick-filter-select').prop('checked', false);
                    $(this).prop('checked', true);
                    $('#search_form #quick_filter').val($(this).val());
                } else {
                    $('#search_form #quick_filter').val('');
                }
                $('#search_form').submit();
            });

            // Intercept form submission
            $(document).on('submit', '#search_form', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');
                let formData = form.serialize();

                // Show loading state
                $('#list_view_ajax').css({'opacity': '0.4', 'transition': 'opacity 0.3s ease', 'pointer-events': 'none'});
                
                $.ajax({
                    url: url,
                    type: "GET",
                    data: formData,
                    success: function(response) {
                        $('#list_view_ajax').html(response);
                        $('#list_view_ajax').css({'opacity': '1', 'pointer-events': 'auto'});
                        
                        // Update URL using History API
                        let params = new URLSearchParams(formData);
                        let cleanUrl = buildCleanShopUrl(url, params);
                        window.history.pushState({path: cleanUrl}, '', cleanUrl);
                        
                        // Re-initialize lazy loading if exists
                        if (typeof lazy === 'function') {
                            lazy();
                        }
                    },
                    error: function() {
                        $('#list_view_ajax').css({'opacity': '1', 'pointer-events': 'auto'});
                    }
                });
            });

            function buildCleanShopUrl(base, params) {
                let cat = params.get('category');
                let brand = params.get('brand');
                
                // Remove empty parameters
                let entries = Array.from(params.entries());
                for (let [key, value] of entries) {
                    if (!value) params.delete(key);
                }

                let activeCount = Array.from(params.entries()).length;
                
                // Only build clean segments if there are NO other filters (price, sorting, page, etc)
                if (cat && !brand && activeCount === 1) return base + '/category/' + cat;
                if (brand && !cat && activeCount === 1) return base + '/brand/' + brand;
                if (cat && brand && activeCount === 2)  return base + '/category/' + cat + '/brand/' + brand;
                
                let qs = params.toString();
                return qs ? base + '?' + qs : base;
            }

            // Intercept pagination clicks
            $(document).on('click', '#item_pagination a', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                
                $('#list_view_ajax').css({'opacity': '0.4', 'transition': 'opacity 0.3s ease', 'pointer-events': 'none'});

                $.ajax({
                    url: url,
                    type: "GET",
                    success: function(response) {
                        $('#list_view_ajax').html(response);
                        $('#list_view_ajax').css({'opacity': '1', 'pointer-events': 'auto'});
                        
                        window.history.pushState({path: url}, '', url);
                        
                        if (typeof lazy === 'function') {
                            lazy();
                        }
                        
                        // Scroll up to top of products list smoothly
                        let wrapperOffset = $('.shop__product--wrapper').offset();
                        if (wrapperOffset) {
                            $('html, body').animate({
                                scrollTop: wrapperOffset.top - 50
                            }, 300);
                        }
                    },
                    error: function() {
                        $('#list_view_ajax').css({'opacity': '1', 'pointer-events': 'auto'});
                    }
                });
            });
            
            // Handle browser back/forward buttons
            $(window).on('popstate', function() {
                location.reload();
            });

            // View Mode Toggle Logic
            $(document).on('click', '.btn-view', function() {
                let $btn = $(this);
                let step = $btn.data('step');
                
                // Update UI active state 
                $('.btn-view').removeClass('active');
                $btn.addClass('active');

                // Update hidden form and submit
                $('#view_check').val(step);
                $('#search_form').submit();
            });
        });
    </script>
@endsection
