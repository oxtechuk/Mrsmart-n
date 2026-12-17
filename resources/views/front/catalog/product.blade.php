@extends('master.front')

@section('title')
    {{ $item->name }}
@endsection

@section('meta')
    <meta name="tile" content="{{ $item->title }}">
    <meta name="keywords" content="{{ $item->meta_keywords }}">
    <meta name="description" content="{{ $item->meta_description }}">

    <meta name="twitter:title" content="{{ $item->title }}">
    <meta name="twitter:image" content="{{ url('storage/images/' . $item->photo) }}">
    <meta name="twitter:description" content="{{ $item->meta_description }}">

    <meta name="og:title" content="{{ $item->title }}">
    <meta name="og:image" content="{{ url('storage/images/' . $item->photo) }}">
    <meta name="og:description" content="{{ $item->meta_description }}">
    
    <!-- Drift Zoom CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/drift-zoom/1.4.0/drift-basic.min.css" />
@endsection

@section('content')
<style>
    :root {
        --lux-primary: #c84914;
        --lux-dark: #1a1a1a;
        --lux-gray: #f8f9fa;
        --lux-border: #eee;
        --heading-font: 'Outfit', sans-serif;
        --body-font: 'Inter', sans-serif;
    }
    
    span.currency-svg-wrapper {
    font-size: 15px;
}

    .lux-breadcrumb {
        background: var(--lux-gray);
        padding: 20px 0;
        border-bottom: 1px solid var(--lux-border);
    }
    .lux-breadcrumb .breadcrumb { margin-bottom: 0; }
    .lux-breadcrumb .breadcrumb-item a { color: #888; text-decoration: none; font-size: 14px; }
    .lux-breadcrumb .breadcrumb-item.active { color: var(--lux-dark); font-weight: 600; font-size: 14px; }

    /* Gallery */
    .lux-gallery-main {
        border-radius: 12px;
        background: #fff;
        border: 1px solid var(--lux-border);
        overflow: hidden;
        position: relative;
    }
    .lux-gallery-main .swiper-slide {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 500px;
        background: #fff;
        padding: 40px;
    }
    .lux-gallery-main .swiper-slide img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }
    .lux-gallery-thumbs {
        margin-top: 15px;
    }
    .lux-gallery-thumbs .swiper-slide {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--lux-border);
        cursor: pointer;
        opacity: 0.6;
        transition: all 0.3s;
    }
    .lux-gallery-thumbs .swiper-slide-thumb-active {
        opacity: 1;
        border-color: var(--lux-primary);
    }
    .lux-gallery-thumbs .swiper-slide img {
        width: 100%;
        height: 80px;
        object-fit: contain;
        padding: 10px;
        background: #fff;
    }

    /* Product Info */
    .lux-product-details {
        position: relative;
    }
    .lux-category-tag {
        font-family: var(--heading-font);
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 11px;
        font-weight: 700;
        color: var(--lux-primary);
        display: inline-block;
        margin-bottom: 15px;
        background: rgba(255, 106, 0, 0.1);
        padding: 4px 12px;
        border-radius: 50px;
    }
    .lux-product-title {
        font-family: var(--heading-font);
        font-weight: 800;
        font-size: 2.5rem;
        color: var(--lux-dark);
        line-height: 1.2;
        margin-bottom: 15px;
    }
    .lux-price-container {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 25px;
    }
    .lux-main-price {
        font-family: var(--heading-font);
        font-size: 38px !important;
        font-weight: 800 !important;
        color: var(--lux-primary);
        line-height: 1.1;
    }
    .lux-main-price .dirham-svg-inline {
        height: 1.28em !important;
        width: 1.28em !important;
        vertical-align: -0.2em !important;
    }
    .lux-old-price {
        font-size: 24px !important;
        font-weight: 600;
        color: #8c8c8c !important;
        text-decoration: line-through !important;
        text-decoration-thickness: 2px !important;
        text-decoration-color: #8c8c8c !important;
        line-height: 1.1;
    }
    .lux-old-price .currency-svg-wrapper {
        text-decoration: line-through !important;
        text-decoration-thickness: 2px !important;
        text-decoration-color: #8c8c8c !important;
    }
    .lux-discount-badge {
        background: #dc3545;
        color: #fff;
        padding: 5px 12px;
        border-radius: 6px;
        font-weight: 800;
        font-size: 15px;
        line-height: 1.2;
        display: inline-flex;
        align-items: center;
    }
    @media (max-width: 575px) {
        .lux-main-price {
            font-size: 30px !important;
        }
        .lux-old-price {
            font-size: 20px !important;
        }
    }

    .lux-viewer-count {
        background: #fff5f5;
        color: #e03131;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 30px;
        border: 1px solid #ffc9c9;
    }

    /* Variation Box System (Amazon Style) */
    .var-group { margin-bottom: 25px; }
    .var-group-label {
        font-family: var(--heading-font);
        font-size: 14px; font-weight: 700;
        color: #111; margin-bottom: 12px;
        display: flex; align-items: center; gap: 8px;
    }
    .var-group-label .selected-name {
        font-weight: 500; font-size: 14px;
        color: #555; text-transform: none;
    }
    .var-box-wrap { display: flex; flex-wrap: wrap; gap: 10px; }

    /* Variation Box */
    .var-box {
        position: relative;
        width: 80px; min-height: 100px;
        border-radius: 8px;
        border: 1px solid #ddd;
        background: #fff;
        cursor: pointer;
        display: flex; flex-direction: column;
        transition: all .2s ease;
        overflow: hidden;
        text-align: center;
        padding: 2px;
    }
    .var-box:hover { border-color: #f08804; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .var-box.active { border-color: #f08804; border-width: 2px; box-shadow: 0 0 0 1px #f08804; }
    
    .var-img-container {
        width: 100%; height: 60px;
        display: flex; align-items: center; justify-content: center;
        background: #fdfdfd;
        border-bottom: 1px solid #f0f0f0;
    }
    .var-img-container img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .var-color-swatch { width: 30px; height: 30px; border-radius: 50%; border: 1px solid #eee; }

    .var-info { padding: 4px 2px; display: flex; flex-direction: column; gap: 2px; }
    .var-opt-name { font-size: 11px; font-weight: 600; color: #333; line-height: 1.2; }
    .var-opt-price { font-size: 10px; color: #b12704; font-weight: 700; }

    .var-box.out-of-stock { opacity: .5; cursor: not-allowed; position: relative; }
    .var-box.out-of-stock::after {
        content: ''; position: absolute; top: 50%; left: 0; width: 100%; height: 1px;
        background: #333; transform: rotate(-45deg);
    }

    /* Image fade transition */
    .lux-gallery-main .swiper-slide img { transition: opacity .2s ease; }
    .var-img-switching { opacity: 0.1 !important; }

    /* Payment Methods */
    .lux-payment-methods-wrapper { margin-bottom: 25px; }
    .lux-payment-methods-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .lux-payment-methods-title {
        font-family: var(--heading-font);
        font-size: 14px;
        font-weight: 700;
        color: var(--lux-dark);
        margin: 0;
    }
    .lux-payment-methods-nav {
        color: #999;
        font-size: 14px;
        display: flex;
        gap: 8px;
    }
    .lux-payment-methods-nav i { cursor: pointer; }
    
    .lux-payment-methods-scroll {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 5px;
        scrollbar-width: none;
    }
    .lux-payment-methods-scroll::-webkit-scrollbar { display: none; }
    
    .lux-payment-box {
        min-width: 200px;
        border-radius: 8px;
        padding: 12px;
        flex-shrink: 0;
        position: relative;
    }
    .lux-payment-box.tamara { border: 1px solid #FFD3C1; background-color: #FFF8F5; }
    .lux-payment-box.tabby { border: 1px solid #7DFFE9; background-color: #F2FFFD;}
    
    .lux-payment-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .lux-payment-box-header img { height: 16px; object-fit: contain; }
    .lux-payment-box-text { font-size: 12px; color: #555; line-height: 1.4; margin: 0; }
    .lux-payment-amount { font-weight: 700; color: #1a1a1a; }

    .zoom-pane-container {
        position: absolute;
        top: 0;
        left: 0;
        width: 400px;
        height: 400px;
        background: #fff;
        z-index: 999;
        display: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 1px solid var(--lux-border);
        border-radius: 12px;
        pointer-events: none;
    }

    /* Shipping Info */
    .lux-shipping-container {
        border: 1px solid var(--lux-border);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 25px;
        background: #fff;
    }
    .lux-shipping-title {
        color: #00b533;
        font-weight: 700;
        font-family: var(--heading-font);
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
    }
    .lux-shipping-row { font-size: 13px; color: #555; margin-bottom: 8px; display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
    .lux-shipping-label { color: #888; }
    .lux-shipping-value { font-weight: 600; color: #333; }
    .lux-local-delivery { color: #00b533; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
    
    /* Actions */
    .lux-actions-row { display: flex; gap: 15px; margin-bottom: 25px; align-items: center; }
    .lux-btn-cart {
        height: 48px;
        border-radius: 6px;
        background: var(--lux-primary) !important;
        border: none !important;
        color: #fff !important;
        font-weight: 700 !important;
        font-family: var(--heading-font) !important;
        font-size: 16px;
        flex-grow: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    .lux-btn-cart:hover { background: #e65c00 !important; }
    .lux-btn-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: 1px solid var(--lux-border);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #777;
        font-size: 20px;
        transition: all 0.3s;
        text-decoration: none;
        flex-shrink: 0;
    }
    .lux-btn-icon:hover { border-color: #333; color: #333; }

    /* Sticky Navigation */
    .sticky-product-navigation-container {
        position: sticky; top: 0; z-index: 1020;
        background: #fff; border-bottom: 1px solid var(--lux-border);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        display: flex; justify-content: center; align-items: center;
        padding: 0 20px; height: 56px; margin-bottom: 30px;
    }
    .navigation-bar-product-navigation-item {
        padding: 0 15px; height: 100%; display: flex; align-items: center;
        color: #666; font-weight: 500; font-size: 14px; cursor: pointer; position: relative;
    }
    .navigation-bar-product-navigation-item.navigation-bar-product-navigation-active-item {
        color: var(--lux-primary); font-weight: 600;
    }
    .navigation-bar-product-navigation-item.navigation-bar-product-navigation-active-item::after {
        content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 3px; background: var(--lux-primary);
    }
    
    /* Actions Row & Dropdown */
    .lux-actions-row { margin-top: 1.5rem; }
    .lux-btn-buy { background: #111 !important; color: #fff; border: none; }
    .lux-btn-buy:hover { background: #000 !important; }
    
    .dropdown-dots-btn {
        width: 52px; height: 52px; border-radius: 12px; border: 2px solid #f0f0f0;
        background: #fff; color: #666; display: flex; align-items: center; justify-content: center;
        transition: .2s; cursor: pointer;
    }
    .dropdown-dots-btn:hover { border-color: #df501f; color: #df501f; background: #fffcfb; }
    .dropdown-dots-btn::after { display: none; }
    
    .dropdown-menu .dropdown-item { transition: .2s; }
    .dropdown-menu .dropdown-item:hover { background: #f9f9f9; transform: translateX(3px); }
    .icon-circle {
        width: 36px; height: 36px; border-radius: 10px; display: flex;
        align-items: center; justify-content: center; font-size: 16px;
    }
    .bg-danger-soft { background: rgba(239, 68, 68, 0.1); }
    .bg-primary-soft { background: rgba(37, 99, 235, 0.1); }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
</style>

    <!-- Breadcrumb -->
    <div class="lux-breadcrumb">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('front.shop') }}">{{ __('Catalog') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $item->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container my-5 py-3">
        <div class="row g-5">
            <!-- Left: Gallery -->
            <div class="col-lg-6">
                <div class="swiper lux-gallery-main">
                    @if ($item->previous_price && $item->previous_price != 0)
                        <div class="product-badge bg-danger position-absolute top-0 start-0 m-3 z-3 lux-discount-badge" style="margin-left: 20px !important; margin-top: 20px !important;">
                            -{{ PriceHelper::DiscountPercentage($item) }}
                        </div>
                    @endif
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="{{ url('storage/images/' . $item->photo) }}" data-zoom="{{ url('storage/images/' . $item->photo) }}" alt="product" class="zoom-img">
                        </div>
                        @foreach ($galleries as $gallery)
                            <div class="swiper-slide">
                                <img src="{{ url('storage/images/' . $gallery->photo) }}" data-zoom="{{ url('storage/images/' . $gallery->photo) }}" alt="gallery" class="zoom-img">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="swiper lux-gallery-thumbs mt-3">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="{{ url('storage/images/' . $item->photo) }}" alt="thumb">
                        </div>
                        @foreach ($galleries as $gallery)
                            <div class="swiper-slide">
                                <img src="{{ url('storage/images/' . $gallery->photo) }}" alt="thumb">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: Info -->
            <div class="col-lg-6">
                <div class="lux-product-details">
                    <input type="hidden" id="item_id" value="{{ $item->id }}">
                    <input type="hidden" id="demo_price" value="{{ PriceHelper::setConvertPrice($item->discount_price) }}">
                    <input type="hidden" value="{{ PriceHelper::setCurrencySign() }}" id="set_currency">
                    <input type="hidden" value="{{ PriceHelper::setCurrencyValue() }}" id="set_currency_val">
                    <input type="hidden" value="{{ $setting->currency_direction }}" id="currency_direction">
                    
                    <span class="lux-category-tag">{{ $item->category->name }}</span>
                    <h1 class="lux-product-title">{{ $item->name }}</h1>
                    
                    <div class="rating-stars mb-4" style="font-size: 18px;">
                        {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
                        <a href="#reviews-section" class="text-muted small ms-2 review-link">({{ $item->reviews->count() }} {{ __('Reviews') }})</a>
                    </div>

                    <div class="lux-price-container mb-3">
                        <span id="main_price" class="lux-main-price">{!! PriceHelper::formatPriceHtml(PriceHelper::grandCurrencyPrice($item)) !!}</span>
                        @if ($item->previous_price != 0)
                            <span class="lux-old-price">{!! PriceHelper::formatPriceHtml(PriceHelper::setPreviousPrice($item->previous_price)) !!}</span>
                            @if ($item->previous_price > $item->discount_price)
                                <span class="lux-discount-badge">-{{ PriceHelper::DiscountPercentage($item) }}</span>
                            @endif
                        @endif
                    </div>
                    
                    <div class="lux-viewer-count mb-3">
                        <i class="fas fa-fire fs-5"></i>
                        <span><strong style="color: #c84914;">1.5K people</strong> {{ __('have this in cart. Hurry!') }}</span>
                    </div>

                    <!-- Variations Selection Section -->
                    <div id="variation-groups-wrapper">
                    @foreach ($attributes as $attribute)
                        @if ($attribute->options->count() > 0)
                        <div class="var-group" data-attr-id="{{ $attribute->id }}">
                            <div class="var-group-label">
                                {{ $attribute->name }}
                                <span class="selected-name" id="selected-label-{{ $attribute->id }}"></span>
                            </div>

                            <div class="var-box-wrap">
                            @foreach ($attribute->options as $option)
                                @php
                                    $isOos   = ($option->stock == 0 && $option->stock != -1);
                                    $hasColor = !empty($option->color);
                                    $hasImg   = !empty($option->image);
                                    $imgUrl   = $hasImg ? url('storage/images/variations/' . $option->image) : null;
                                    $displayPrice = PriceHelper::setCurrencyPrice($item->discount_price + $option->price);
                                @endphp
                                <div class="var-box {{ $loop->first && !$isOos ? 'active' : '' }} {{ $isOos ? 'out-of-stock' : '' }}"
                                    data-option-id="{{ $option->id }}"
                                    data-attr-id="{{ $attribute->id }}"
                                    data-name="{{ $option->name }}"
                                    data-price="{{ PriceHelper::setConvertPrice($option->price) }}"
                                    data-img="{{ $imgUrl }}">

                                    <div class="var-img-container">
                                        @if($hasImg)
                                            <img src="{{ $imgUrl }}" alt="{{ $option->name }}">
                                        @elseif($hasColor)
                                            <span class="var-color-swatch" style="background:{{ $option->color }}"></span>
                                        @else
                                            <i class="fas fa-tag text-muted"></i>
                                        @endif
                                    </div>
                                    <div class="var-info">
                                        <span class="var-opt-name">{{ $option->name }}</span>
                                        <span class="var-opt-price">{{ $displayPrice }}</span>
                                    </div>
                                </div>
                            @endforeach
                            </div>

                            {{-- Hidden Select for Cart Logic --}}
                            <select class="attribute_option d-none" data-attr-id="{{ $attribute->id }}">
                                @foreach ($attribute->options as $option)
                                    <option value="{{ $option->name }}" 
                                        data-type="{{ $attribute->id }}"
                                        data-href="{{ $option->id }}" 
                                        data-target="{{ PriceHelper::setConvertPrice($option->price) }}"
                                        {{ $loop->first ? 'selected' : '' }}>
                                        {{ $option->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                    @endforeach
                    </div>

                    <!-- Stock Info -->
                    <div class="mb-4">
                        @if ($item->is_stock())
                            <span class="text-success fw-bold"><i class="fas fa-check-circle"></i> {{ __('In Stock') }}</span>
                        @else
                            <span class="text-danger fw-bold"><i class="fas fa-times-circle"></i> {{ __('Out of Stock') }}</span>
                        @endif
                    </div>

                    <!-- Buy Actions Row -->
                    <div class="lux-actions-row d-sm-flex align-items-center justify-content-between gap-3 mb-4">
                        @if ($item->is_stock())
                            <div class="d-flex align-items-center flex-wrap gap-3 w-100">
                                <!-- Quantity Selector -->
                                <div class="lux-qty-selector d-flex align-items-center" style="background:#f8f9fa; border-radius:12px; padding:5px;">
                                    <button class="btn btn-sm subclick" style="border:none; background:transparent; font-size:18px; color:#6c757d;"><i class="fas fa-minus"></i></button>
                                    <input type="text" class="cart-amount text-center fw-bold border-0 bg-transparent" value="1" readonly style="width:40px; font-size:16px;">
                                    <button class="btn btn-sm addclick" style="border:none; background:transparent; font-size:18px; color:#6c757d;"><i class="fas fa-plus"></i></button>
                                    <input type="hidden" id="current_stock" value="{{ $item->stock }}">
                                </div>
                                <div class="flex-grow-1 d-flex gap-2">
                                    <button class="btn lux-btn-cart w-100 py-3" id="add_to_cart" style="border-radius:12px; font-weight:700;">
                                        <i class="fas fa-shopping-cart me-2"></i> <span class="d-none d-sm-inline">{{ __('Add to cart') }}</span><span class="d-inline d-sm-none">{{ __('Add') }}</span>
                                    </button>
                                    <button class="btn btn-dark lux-btn-buy w-100 py-3" id="but_to_cart" style="border-radius:12px; font-weight:700;">
                                        <i class="fas fa-bolt me-2"></i> {{ __('Buy Now') }}
                                    </button>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Three Dots Menu -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle dropdown-dots-btn" type="button" id="moreActionsMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-2" aria-labelledby="moreActionsMenu" style="border-radius:16px; min-width:200px;">
                                <li>
                                    <a class="dropdown-item p-3 d-flex align-items-center wishlist_store" href="{{route('user.wishlist.store',$item->id)}}" style="border-radius:10px;">
                                        <div class="icon-circle bg-danger-soft text-danger me-3">
                                            <i class="far fa-heart"></i>
                                        </div>
                                        <div>
                                            <span class="d-block fw-700">{{ __('Wishlist') }}</span>
                                            <small class="text-muted small">{{ __('Save for later') }}</small>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item p-3 d-flex align-items-center product_compare mt-1" href="javascript:;" data-target="{{route('fornt.compare.product',$item->id)}}" style="border-radius:10px;">
                                        <div class="icon-circle bg-primary-soft text-primary me-3">
                                            <i class="fas fa-exchange-alt"></i>
                                        </div>
                                        <div>
                                            <span class="d-block fw-700">{{ __('Compare') }}</span>
                                            <small class="text-muted small">{{ __('Compare specs') }}</small>
                                        </div>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider opacity-50"></li>
                                <li>
                                    <a class="dropdown-item p-3 d-flex align-items-center text-muted" href="javascript:window.print();" style="border-radius:10px;">
                                        <i class="fas fa-print me-3 ms-1" style="width:24px;"></i>
                                        <span class="small">{{ __('Print Product Info') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="zoom-pane-container"></div>

                    <!-- Tamara & Tabby -->
                    <div class="lux-payment-methods-wrapper">
                        <div class="lux-payment-methods-scroll">
                            <div class="lux-payment-box tamara">
                                <div class="lux-payment-box-header"><img src="https://cdn.tamara.co/assets/svg/tamara-logo-en.svg" alt="Tamara"></div>
                                <p class="lux-payment-box-text">{{ __('Split in 3 payments of') }} <br><span class="lux-payment-amount" id="tamara_price"></span></p>
                            </div>
                            <div class="lux-payment-box tabby">
                                <div class="lux-payment-box-header"><img src="https://cdn.tabby.ai/assets/logo.svg" alt="Tabby"></div>
                                <p class="lux-payment-box-text">{{ __('Split in 4 payments of') }} <br><span class="lux-payment-amount" id="tabby_price"></span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Info Box -->
                    <div class="lux-shipping-container">
                        <div class="lux-shipping-title"><i class="fas fa-box-open"></i> {{ __('Free Shipping & Delivery') }}</div>
                        <div class="lux-shipping-row">
                            <span class="lux-shipping-label">{{ __('Estimated delivery:') }}</span>
                            <span class="lux-shipping-value">{{ $item->estimated_delivery ?: __('Fast Delivery') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Navigation Bar -->
    <div class="sticky-product-navigation-container">
        <div class="navigation-bar-product-navigation-item navigation-bar-product-navigation-active-item" data-target="#description-section">
            {{ __('Description') }}
        </div>
        <div class="navigation-bar-product-navigation-item" data-target="#reviews-section">
            {{ __('Reviews') }} ({{ $item->reviews->count() }})
        </div>
        <div class="navigation-bar-product-navigation-item" data-target="#related-section">
            {{ __('Related Products') }}
        </div>
    </div>

    <div class="container my-5 pb-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 rounded-4" id="description-section">
                    <h3 class="fw-bold mb-4">{{ __('Product Description') }}</h3>
                    <div class="details-content">
                        {!! $item->details !!}
                    </div>
                </div>

                <!-- Reviews Section -->
                <div class="lux-reviews-wrapper mt-5" id="reviews-section">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="fw-bold mb-0">{{ __('Customer Reviews') }}</h3>
                        <div class="rating-summary d-flex align-items-center gap-2">
                             <div class="rating-stars" style="color: #f5b015;">
                                {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
                            </div>
                            <span class="text-muted fw-bold">({{ round($item->reviews->avg('rating'), 1) }})</span>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            @forelse ($reviews as $review)
                                <div class="lux-review-card border-0 shadow-sm p-4 mb-3 rounded-4 bg-white">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="author-avatar bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; overflow: hidden;">
                                                <img src="{{ $review->user && $review->user->photo ? url('storage/images/' . $review->user->photo) : asset('assets/front/images/user.png') }}" 
                                                     alt="user" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">{{ $review->user->first_name ?? __('Guest Customer') }}</h6>
                                                <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                        <div class="review-rating" style="color: #f5b015; font-size: 13px;">
                                            @for ($i = 0; $i < 5; $i++)
                                                <i class="fa fa-star {{ $i < $review->rating ? 'filled' : 'text-muted opacity-25' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <h6 class="fw-bold mb-2">{{ $review->subject }}</h6>
                                    <p class="text-muted mb-0 small" style="line-height: 1.6;">{{ $review->review }}</p>
                                </div>
                            @empty
                                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                                    <i class="far fa-comments fs-1 text-muted mb-3 d-block opacity-25"></i>
                                    <p class="text-muted mb-0">{{ __('No reviews yet. Be the first to share your experience!') }}</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="review-pagination mt-4">
                        {{ $reviews->links() }}
                    </div>

                    <div class="mt-5 p-4 rounded-4 bg-dark text-white shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-4">
                        <div>
                            <h4 class="fw-bold mb-1">{{ __('Used this tool?') }}</h4>
                            <p class="mb-0 text-white-50 small">{{ __('Share your thoughts and help other professionals.') }}</p>
                        </div>
                        @auth
                            <button class="btn btn-primary px-4 py-2 rounded-pill fw-bold border-0" data-bs-toggle="modal" data-bs-target="#leaveReview" style="background: var(--lux-primary);">
                                {{ __('Leave a Review') }}
                            </button>
                        @else
                            <a class="btn btn-primary px-4 py-2 rounded-pill fw-bold border-0" href="{{ route('user.login') }}" style="background: var(--lux-primary);">
                                {{ __('Login to Review') }}
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shoppers also viewed (Related Products) -->
    @if (count($related_items) > 0)
    <div class="related-section pb-5" id="related-section" style="border-top: 1px solid var(--lux-border); padding-top: 40px;">
        <div class="container">
            <div class="row mb-4 align-items-end">
                <div class="col-md-6">
                    <h2 class="lux-product-title mb-0" style="font-size: 1.8rem;">{{ __('Shoppers also viewed') }}</h2>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="swiper-nav d-inline-flex gap-2">
                        <div class="swiper-btn-prev lux-btn-icon" style="width: 40px; height: 40px; cursor: pointer;"><i class="fas fa-chevron-left"></i></div>
                        <div class="swiper-btn-next lux-btn-icon" style="width: 40px; height: 40px; cursor: pointer;"><i class="fas fa-chevron-right"></i></div>
                    </div>
                </div>
            </div>

            <div class="swiper related-swiper overflow-hidden" style="padding: 10px 0;">
                <div class="swiper-wrapper">
                    @foreach($related_items as $related)
                        <div class="swiper-slide h-auto">
                            <article class="product__card precision-product-card h-100 bg-white" style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;">
                                <div class="product__card--thumbnail" style="position: relative;">
                                    <a class="product__card--thumbnail__link display-block" href="{{ route('front.product',$related->slug) }}">
                                        <img class="product__card--thumbnail__img product__primary--img w-100" style="object-fit: cover; height: 220px;" src="{{ $related->photo ? url('storage/images/' . $related->photo) : url('/storage/images/placeholder.png') }}" alt="{{ $related->name }}">
                                    </a>
                                    @if($related->previous_price != 0 && $related->previous_price > $related->discount_price)
                                        <span class="product-badge bg-danger position-absolute top-0 start-0 m-2 text-white px-2 py-1 rounded small fw-bold" style="z-index: 2;">-{{ PriceHelper::DiscountPercentage($related) }}</span>
                                    @endif

                                    <!-- Badges Ribbon -->
                                    @php
                                        $badges = [
                                            ['icon' => 'fas fa-medal', 'text' => '#2 Most viewed', 'bg' => '#f5b015'],
                                            ['icon' => 'fas fa-clock', 'text' => 'Almost sold out', 'bg' => '#dc3545'],
                                            ['icon' => 'fas fa-box', 'text' => 'Free shipping', 'bg' => '#6c757d'],
                                            ['icon' => 'fas fa-trophy', 'text' => '#1 Most rated', 'bg' => '#f5b015'],
                                        ];
                                        $badge = $badges[$loop->index % 4];
                                    @endphp
                                    <div class="w-100 text-center text-white" style="background-color: {{ $badge['bg'] }}; font-size: 11px; font-weight: 700; padding: 6px 0; position: absolute; bottom: 0; left: 0; z-index: 5; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="{{ $badge['icon'] }} me-1"></i> {{ __($badge['text']) }}
                                    </div>
                                    <ul class="product__card--action d-flex align-items-center justify-content-center">
                                        <li class="product__card--action__list">
                                            <a class="product__card--action__btn" title="View Product"
                                                href="{{ route('front.product', $related->slug) }}">
                                                <i class="far fa-eye"></i>
                                            </a>
                                        </li>
                                        <li class="product__card--action__list">
                                            <a class="product__card--action__btn product_compare" title="Compare"
                                                href="javascript:;" data-target="{{ route('fornt.compare.product', $related->id) }}">
                                                <i class="fas fa-sync-alt"></i>
                                            </a>
                                        </li>
                                        <li class="product__card--action__list">
                                            <a class="product__card--action__btn wishlist_store" title="Wishlist"
                                                href="{{ route('user.wishlist.store', $related->id) }}">
                                                <i class="far fa-heart"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="product__card--content p-3 d-flex flex-column h-100">
                                    <ul class="rating product__card--rating d-flex mb-2" style="font-size: 12px;">
                                        {!! Helper::renderStarRating($related->reviews->avg('rating')) !!}
                                        <li class="ms-1 text-muted">({{ $related->reviews->count() }})</li>
                                    </ul>
                                    <h3 class="product__card--title text-truncate-2 mb-2" style="font-size: 14px; font-family: var(--body-font); font-weight: 600; min-height: 40px;">
                                        <a href="{{ route('front.product',$related->slug) }}" class="text-dark">{{ $related->name }}</a>
                                    </h3>
                                    <div class="product__card--price mt-auto mb-3">
                                        <span class="current__price text-primary fw-bold fs-5">{{ PriceHelper::grandCurrencyPrice($related) }}</span>
                                        @if($related->previous_price != 0 && $related->previous_price > $related->discount_price)
                                            <span class="old__price text-muted text-decoration-line-through small ms-2">{{ PriceHelper::setPreviousPrice($related->previous_price) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/drift-zoom/1.4.0/Drift.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Swipers
        const thumbsSwiper = new Swiper('.lux-gallery-thumbs', {
            spaceBetween: 10, slidesPerView: 5, watchSlidesProgress: true,
        });
        const mainSwiper = new Swiper('.lux-gallery-main', {
            spaceBetween: 10, thumbs: { swiper: thumbsSwiper }, effect: 'fade',
        });

        const baseProductImg = '{{ url("storage/images/" . $item->photo) }}';
        const mainGalleryImg = document.querySelector('.lux-gallery-main .swiper-slide:first-child img');

        function updateMainImage(url) {
            if (!mainGalleryImg || !url) return;
            mainGalleryImg.classList.add('var-img-switching');
            setTimeout(() => {
                mainGalleryImg.src = url;
                if (mainGalleryImg.dataset) {
                    mainGalleryImg.dataset.zoom = url;
                    // For some versions of Drift, we might need a manual trigger or just trust mouseenter
                }
                mainGalleryImg.classList.remove('var-img-switching');
            }, 200);
        }

        // Handle Variation Click
        document.querySelectorAll('.var-box').forEach(box => {
            box.addEventListener('click', function() {
                if (this.classList.contains('out-of-stock')) return;

                const attrId = this.dataset.attrId;
                const optId = this.dataset.optionId;
                const optName = this.dataset.name;
                const img = this.dataset.img;
                const price = parseFloat(this.dataset.price || 0);

                // Active State
                document.querySelectorAll(`.var-box[data-attr-id="${attrId}"]`).forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // Label Update
                const lbl = document.getElementById(`selected-label-${attrId}`);
                if (lbl) lbl.textContent = '— ' + optName;

                // Sync Hidden Select
                const sel = document.querySelector(`.attribute_option[data-attr-id="${attrId}"]`);
                if (sel) {
                    Array.from(sel.options).forEach(opt => {
                        if (opt.dataset.href == optId) {
                            opt.selected = true;
                        } else {
                            opt.selected = false;
                        }
                    });
                    sel.dispatchEvent(new Event('change', { bubbles: true }));
                }

                // Image Swap
                if (img) updateMainImage(img);

                // Dynamic Price Calc
                updateDynamicPrice();
            });
        });

        function updateDynamicPrice() {
            const basePrice = parseFloat(document.getElementById('demo_price').value);
            let totalExtra = 0;
            
            // Sum all active variation prices
            document.querySelectorAll('.var-box.active').forEach(box => {
                totalExtra += parseFloat(box.dataset.price || 0);
            });
            
            const finalPrice = basePrice + totalExtra;
            const sign = document.getElementById('set_currency').value;
            const direction = document.getElementById('currency_direction').value;
            let formattedPrice = '';
            
            // Basic formatting based on direction (match PriceHelper output)
            if (direction == '0') {
               formattedPrice = sign + finalPrice.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
            } else {
               formattedPrice = finalPrice.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + sign;
            }
            
            document.getElementById('main_price').textContent = formattedPrice;
        }

        // Initial trigger
        document.querySelectorAll('.var-group').forEach(group => {
            const active = group.querySelector('.var-box.active');
            if (active) active.click();
        });

        // Drift Zoom
        const zoomPane = document.querySelector('.zoom-pane-container');
        if (zoomPane && typeof Drift !== 'undefined') {
            document.querySelectorAll('.zoom-img').forEach(img => {
                new Drift(img, {
                    paneContainer: zoomPane,
                    inlinePane: 900,
                    containInline: true,
                    hoverBoundingBox: true,
                    hoverDelay: 50,
                    zoomFactor: 2,
                    onShow: () => {
                        zoomPane.style.display = 'block';
                    },
                    onHide: () => {
                        zoomPane.style.display = 'none';
                    }
                });
            });
        }

        // Price Installments update
        const mainPriceEl = document.getElementById('main_price');
        function updateInstallments() {
            if (!mainPriceEl) return;
            let priceText = mainPriceEl.innerText;
            priceText = priceText.replace(/,/g, '');
            let priceVal = parseFloat(priceText.replace(/[^0-9.]/g, ''));
            if(isNaN(priceVal)) return;

            const tabbyEl = document.getElementById('tabby_price');
            const tamaraEl = document.getElementById('tamara_price');
            if (tabbyEl) tabbyEl.innerText = (priceVal/4).toFixed(2);
            if (tamaraEl) tamaraEl.innerText = (priceVal/3).toFixed(2);
        }
        updateInstallments();
        if (mainPriceEl) {
            const observer = new MutationObserver(updateInstallments);
            observer.observe(mainPriceEl, { childList: true, characterData: true, subtree: true });
        }
        
        // Add to Cart & Buy Now events are globally delegated in myscript.js via #add_to_cart and #but_to_cart

        // Initialize Related Swiper
        if (document.querySelector('.related-swiper')) {
            new Swiper('.related-swiper', {
                slidesPerView: 1.5,
                spaceBetween: 15,
                navigation: {
                    nextEl: '.swiper-btn-next',
                    prevEl: '.swiper-btn-prev',
                },
                breakpoints: {
                    576: { slidesPerView: 2, spaceBetween: 20 },
                    992: { slidesPerView: 3, spaceBetween: 20 },
                    1200: { slidesPerView: 4, spaceBetween: 20 }
                }
            });
        }

        // --- Sticky Navigation & Scroll Logic ---
        const navItems = document.querySelectorAll('.navigation-bar-product-navigation-item');
        const sections = ['#description-section', '#reviews-section', '#related-section'];

        navItems.forEach(item => {
            item.addEventListener('click', function() {
                const target = this.getAttribute('data-target');
                const element = document.querySelector(target);
                if (element) {
                    const offset = 100; // Header height
                    const bodyRect = document.body.getBoundingClientRect().top;
                    const elementRect = element.getBoundingClientRect().top;
                    const elementPosition = elementRect - bodyRect;
                    const offsetPosition = elementPosition - offset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        const reviewLink = document.querySelector('.review-link');
        if (reviewLink) {
            reviewLink.addEventListener('click', function(e) {
                e.preventDefault();
                const element = document.querySelector('#reviews-section');
                if (element) {
                    const offset = 100;
                    const bodyRect = document.body.getBoundingClientRect().top;
                    const elementRect = element.getBoundingClientRect().top;
                    const elementPosition = elementRect - bodyRect;
                    const offsetPosition = elementPosition - offset;
                    window.scrollTo({ top: offsetPosition, behavior: 'smooth' });
                }
            });
        }

        // Active state on scroll
        window.addEventListener('scroll', function() {
            let current = '';
            sections.forEach(id => {
                const element = document.querySelector(id);
                if (element) {
                    const sectionTop = element.offsetTop;
                    if (pageYOffset >= sectionTop - 150) {
                        current = id;
                    }
                }
            });

            navItems.forEach(item => {
                item.classList.remove('navigation-bar-product-navigation-active-item');
                if (item.getAttribute('data-target') === current) {
                    item.classList.add('navigation-bar-product-navigation-active-item');
                }
            });
        });
    });
</script>

<!-- Review Modal -->
@auth
<div class="modal fade" id="leaveReview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form class="ratingForm" action="{{ route('front.review.submit') }}" method="post">
                @csrf
                <input type="hidden" name="item_id" value="{{ $item->id }}">
                <div class="modal-header border-0 pb-0">
                    <h4 class="fw-bold mb-0">{{ __('Share Your Feedback') }}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4 text-center">
                        <label class="form-label d-block mb-3 fw-bold">{{ __('How would you rate this product?') }}</label>
                        <select name="rating" class="form-select border-0 bg-light rounded-3 py-3 px-4 shadow-none">
                            <option value="5">5 {{ __('Stars') }} - {{ __('Excellent') }}</option>
                            <option value="4">4 {{ __('Stars') }} - {{ __('Very Good') }}</option>
                            <option value="3">3 {{ __('Stars') }} - {{ __('Good') }}</option>
                            <option value="2">2 {{ __('Stars') }} - {{ __('Fair') }}</option>
                            <option value="1">1 {{ __('Star') }} - {{ __('Poor') }}</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ __('Subject') }}</label>
                        <input type="text" name="subject" class="form-control border-0 bg-light rounded-3 py-3 px-4 shadow-none" placeholder="{{ __('Short summary...') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">{{ __('Review Detail') }}</label>
                        <textarea name="review" class="form-control border-0 bg-light rounded-3 py-3 px-4 shadow-none" rows="5" placeholder="{{ __('What did you like or dislike?') }}" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold border-0 shadow-sm" style="background: var(--lux-primary);">{{ __('Submit Review') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth

@endsection
