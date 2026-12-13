@extends('master.front')

@section('hometitle')
    {{ $setting->home_page_title }}
@endsection

@section('content')

    @php
        // Fetch products for all dynamic sections to avoid undefined variable errors
        $recent_products = App\Models\Item::with('category')->whereStatus(1)->orderby('id', 'desc')->take(8)->get();
        $best_products = App\Models\Item::with('category')->whereStatus(1)->where('is_type', 'best')->orderby('id', 'desc')->take(8)->get();
        $top_products = App\Models\Item::with('category')->whereStatus(1)->where('is_type', 'top')->orderby('id', 'desc')->take(8)->get();
        $new_products = App\Models\Item::with('category')->whereStatus(1)->where('is_type', 'new')->orderby('id', 'desc')->take(8)->get();
        $rating_products = App\Models\Item::with('category')->whereStatus(1)->where('is_type', 'feature')->orderby('id', 'desc')->take(8)->get();
        $mega_sale_products = App\Models\Item::with('category')->where('previous_price', '>', 0)->whereStatus(1)->orderby('id', 'desc')->take(10)->get();
        $all_products = App\Models\Item::with('category')->whereStatus(1)->orderby('id', 'desc')->take(8)->get();
    @endphp

    <!-- Start hero slider section -->
    <section class="hero__slider--section">
        <div class="slider__thumbnail--style5 position-relative overflow-hidden">
            <!-- Background Slider Layer -->
            <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @php $sliders = ['img1', 'img2', 'img3', 'img4']; @endphp
                    @foreach($sliders as $key => $imgKey)
                        @if(isset($hero_banner[$imgKey]) && $hero_banner[$imgKey])
                            <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                <img class="slider__thumbnail--img__style5 w-100 hero-slider-img"
                                    src="{{ url('storage/images/' . $hero_banner[$imgKey]) }}" alt="slider-img">

                               
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Slider Navigation Buttons -->
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>



    </section>

    <style>
        .hero-slider-img {
            width: 100%;
            height: auto;
            max-height: 75vh;
            object-fit: cover;
            object-position: center;
            display: block;
        }
        @media (max-width: 991px) {
            .hero-slider-img {
                max-height: 55vh;
            }
        }
        @media (max-width: 575px) {
            .hero-slider-img {
                max-height: 45vh;
            }
        }

        /* Product Tabs Styling */
        .tab__btn--wrapper {
            display: inline-flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            background: #f4f5f7;
            padding: 6px;
            border-radius: 50px;
            border: 1px solid #e6e8ec;
            margin: 0 auto 28px;
        }
        .tab__btn--item {
            margin: 0 !important;
        }
        .tab__btn--link {
            border: none !important;
            background: transparent;
            color: #495057;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.4px;
            padding: 10px 20px;
            border-radius: 50px;
            transition: all 0.25s ease;
            cursor: pointer;
        }
        .tab__btn--link:hover {
            color: var(--brand-primary, #e31837);
            background: rgba(227, 24, 55, 0.08);
        }
        .tab__btn--link.active {
            background: var(--brand-primary, #e31837) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(227, 24, 55, 0.28);
        }
        @media (max-width: 767px) {
            .tab__btn--wrapper {
                border-radius: 16px;
                padding: 6px;
                gap: 6px;
            }
            .tab__btn--link {
                font-size: 12px;
                padding: 8px 14px;
            }
        }

        /* Custom Slider Nav Styles */
        .carousel-control-prev, .carousel-control-next {
            width: 50px !important;
            height: 50px !important;
            background: var(--brand-primary) !important;
            border-radius: 50% !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            opacity: 0;
            transition: all 0.3s ease;
            border: 2px solid #fff !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            position: absolute;
            z-index: 9999;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        h5.font-weight-black.text-dark.mb-1 {
    font-weight: 400 !important;
        }

.image-section-title::before 
{
display: none;
}




        .carousel-control-prev {
            inset-inline-start: 30px !important;
            inset-inline-end: auto !important;
        }
        .carousel-control-next {
            inset-inline-end: 30px !important;
            inset-inline-start: auto !important;
        }

        /* Flip icons for RTL logic */
        [dir="rtl"] .carousel-control-prev-icon,
        [dir="rtl"] .carousel-control-next-icon {
            transform: rotate(180deg);
        }

        .hero__slider--section:hover .carousel-control-prev,
        .hero__slider--section:hover .carousel-control-next {
            opacity: 1 !important;
        }
        
        .carousel-control-prev:hover, .carousel-control-next:hover {
            background: #fff !important;
            opacity: 1 !important;
        }
        
        .carousel-control-prev-icon, .carousel-control-next-icon {
            width: 20px;
            height: 20px;
        }
        
        .carousel-control-prev:hover .carousel-control-prev-icon,
        .carousel-control-next:hover .carousel-control-next-icon {
            filter: invert(36%) sepia(87%) saturate(1458%) hue-rotate(345deg) brightness(88%) contrast(92%);
        }
    </style>


    <!-- Main Categories Section -->
    <section class="categories-section py-5 bg-white reveal" style="border-top: 1px solid #eee;" data-anim="animate__fadeInUp">
        <div class="container">
            <div class="image-section-title mb-5 text-left">
                <h2 class="text-uppercase font-weight-black">{{ __('Shop By Category') }}</h2>
                <p class="small text-muted text-uppercase mt-2">{{ __('Browse Our Premium Collections') }}</p>
            </div>

            <div class="category-slider swiper" style="width: 100%;">
                <div class="swiper-wrapper">
                    @php
                        $all_categories = $all_categories_global ?? App\Models\Category::where('status', 1)->orderBy('id', 'desc')->get();
                    @endphp

                    @if(count($all_categories) > 0)
                        @foreach($all_categories as $cat)
                            <div class="swiper-slide h-auto">
                                <a href="{{ route('front.shop.category', $cat->slug) }}"
                                    class="text-decoration-none group d-block h-100">
                                    <div class="category-card text-center  bg-transparent border-0">
                                        <div class="category-mask-wrapper mx-auto mb-3">
                                            <div class="category-image-container ">
                                                <img src="{{ $cat->photo ? url('storage/images/' . $cat->photo) : url('/storage/images/placeholder.png') }}"
                                                    style="width: 80% !important;"                                                    alt="{{ $cat->name }}" loading="lazy">
                                            </div>
                                        </div>
                                        <h5 class="font-weight text-dark mb-1" style="font-weight:500 !important">{{ $cat->name }}</h5>
                                        <span class="text-muted small">{{ count($cat->items) }} {{ __('Items') }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @else
                        <div class="swiper-slide text-center py-5">
                            <p class="text-muted">{{ __('No categories found.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <style>
        .category-mask-wrapper {
            width: 150px;
            height: 150px;
            position: relative;
            margin: 0 auto 15px;
        }



p.text-white.h5.font-weight-light {
    font-size: 18px !important;
}



        .category-image-container {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        
     

        /* The Orange Arc Ring */
        .category-image-container::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border-radius: 50%;
            /* ADJUST WIDTH (Thickness) HERE: Change 8.5px in both places below */
            background: conic-gradient(var(--brand-primary) 135deg, transparent 0);
            -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 8.2px), #fff 0);
            mask: radial-gradient(farthest-side, transparent calc(100% - 8.2px), #fff 0);
            
            /* ADJUST START POSITION HERE */
            transform: rotate(178deg);
            
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            pointer-events: none;
            box-shadow: none; /* Shadow doesn't work well with masks, keeping it clean */
        }

        /* The Inner Circle Background */
        .category-image-container::after {
            content: '';
            position: absolute;
            top: 10px; left: 10px; right: 10px; bottom: 10px;
            background: linear-gradient(145deg, #ffffff, #f5f5f5);
            border-radius: 50%;
            z-index: -1;
            box-shadow: 
                inset 0 5px 10px rgba(255,255,255,0.8),
                0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.4s ease;
            border: 1px solid rgba(0,0,0,0.02);
        }

        .category-image-container img {
            width: 95%;
            height: 95%;
            object-fit: contain;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));
            border-radius: 0 !important; /* Ensure image is not forced to circle */
        }

        /* Hover Interactions */
        .category-card:hover .category-image-container::before {
            transform: rotate(538deg); /* Full 360 spin effect from initial 178deg */
        }

        .category-card:hover .category-image-container::after {
            transform: scale(0.95);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .category-card:hover .category-image-container img {
            /* transform: scale(1.15) translateY(-5px); */
        }

        .category-card h6 {
            font-size: 16px;
            letter-spacing: 0.5px;
            margin-top: 15px;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        .category-slider {
            padding: 30px 0;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var swiper = new Swiper(".category-slider", {
                slidesPerView: 2,
                spaceBetween: 20,
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    576: { slidesPerView: 3, spaceBetween: 20 },
                    768: { slidesPerView: 4, spaceBetween: 20 },
                    992: { slidesPerView: 5, spaceBetween: 30 },
                    1200: { slidesPerView: 6, spaceBetween: 30 }
                }
            });
        });
    </script>

    <!-- Start product section -->
    <section class="product__section section--padding bg-white reveal" data-anim="animate__fadeInUp">
        <div class="container">
            <div
                class="section__heading section__heading--flex border-bottom d-flex justify-content-between mb-30 align-items-center">
                <h2 class="section__heading--maintitle text-uppercase">{{ __('Popular Products') }} 
                </h2>
                <ul class="nav tab__btn--wrapper" role="tablist">
                    <li class="tab__btn--item" role="presentation">
                        <button class="tab__btn--link active text-uppercase" data-bs-toggle="tab" data-bs-target="#recent"
                            type="button" role="tab" aria-selected="true">{{ __('Recent') }}</button>
                    </li>
                    <li class="tab__btn--item" role="presentation">
                        <button class="tab__btn--link text-uppercase" data-bs-toggle="tab" data-bs-target="#bestseller"
                            type="button" role="tab" aria-selected="false">{{ __('Best Seller') }}</button>
                    </li>
                    <li class="tab__btn--item" role="presentation">
                        <button class="tab__btn--link text-uppercase" data-bs-toggle="tab" data-bs-target="#top"
                            type="button" role="tab" aria-selected="false">{{ __('Top') }}</button>
                    </li>
                    <li class="tab__btn--item" role="presentation">
                        <button class="tab__btn--link text-uppercase" data-bs-toggle="tab" data-bs-target="#new"
                            type="button" role="tab" aria-selected="false">{{ __('New Arrivals') }}</button>
                    </li>
                    <li class="tab__btn--item" role="presentation">
                        <button class="tab__btn--link text-uppercase" data-bs-toggle="tab" data-bs-target="#rating"
                            type="button" role="tab" aria-selected="false">{{ __('Top Rating') }}</button>
                    </li>
                </ul>
            </div>
            <div class="product__section--inner">
                <div class="tab-content" id="nav-tabContent">
                    @php
                        $product_tabs = [
                            ['id' => 'recent', 'items' => $recent_products],
                            ['id' => 'bestseller', 'items' => $best_products],
                            ['id' => 'top', 'items' => $top_products],
                            ['id' => 'new', 'items' => $new_products],
                            ['id' => 'rating', 'items' => $rating_products],
                        ];
                    @endphp
                    ,
                    @foreach($product_tabs as $tab)
                        <div id="{{ $tab['id'] }}" class="tab-pane fade @if($loop->first) show active @endif" role="tabpanel">
                            <div class="product__wrapper">
                                <div class="row mb--n30">
                                    @forelse($tab['items'] as $item)
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-6 custom-col mb-30">
                                            <article class="product__card precision-product-card">
                                                <div class="product__card--thumbnail">
                                                    <a class="product__card--thumbnail__link display-block"
                                                        href="{{ route('front.product', $item->slug) }}">
                                                        <img class="product__card--thumbnail__img product__primary--img"
                                                            src="{{ $item->photo ? url('storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}"
                                                            alt="{{ $item->name }}" loading="lazy">
                                                        <img class="product__card--thumbnail__img product__secondary--img"
                                                            src="{{ $item->photo ? url('storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}"
                                                            alt="{{ $item->name }}" loading="lazy">
                                                    </a>
                                                    @if($item->previous_price != 0)
                                                        <span
                                                            class="product__badge">-{{ PriceHelper::DiscountPercentage($item) }}</span>
                                                    @endif
                                                    <ul
                                                        class="product__card--action d-flex align-items-center justify-content-center">
                                                        <li class="product__card--action__list">
                                                            <a class="product__card--action__btn" title="View Product"
                                                                href="{{ route('front.product', $item->slug) }}">
                                                                <i class="far fa-eye"></i>
                                                            </a>
                                                        </li>
                                                        <li class="product__card--action__list">
                                                            <a class="product__card--action__btn product_compare" title="Compare"
                                                                href="javascript:;"
                                                                data-target="{{ route('fornt.compare.product', $item->id) }}">
                                                                <i class="fas fa-sync-alt"></i>
                                                            </a>
                                                        </li>
                                                        <li class="product__card--action__list">
                                                            <a class="product__card--action__btn wishlist_store" title="Wishlist"
                                                                href="{{ route('user.wishlist.store', $item->id) }}">
                                                                <i class="far fa-heart"></i>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="product__card--content">
                                                    <ul class="rating product__card--rating d-flex">
                                                        @php
                                                            $avg_rating = $item->reviews->avg('rating');
                                                        @endphp
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <li class="rating__list">
                                                                <span class="rating__icon">
                                                                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M6.08398 0.921875L4.56055 4.03906L1.11523 4.53125C0.505859 4.625 0.271484 5.375 0.716797 5.82031L3.17773 8.23438L2.5918 11.6328C2.49805 12.2422 3.1543 12.7109 3.69336 12.4297L6.76367 10.8125L9.81055 12.4297C10.3496 12.7109 11.0059 12.2422 10.9121 11.6328L10.3262 8.23438L12.7871 5.82031C13.2324 5.375 12.998 4.625 12.3887 4.53125L8.9668 4.03906L7.41992 0.921875C7.16211 0.382812 6.36523 0.359375 6.08398 0.921875Z"
                                                                            fill="{{ $i <= $avg_rating ? '#c84914' : '#ccc' }}"></path>
                                                                    </svg>
                                                                </span>
                                                            </li>
                                                        @endfor
                                                        <li>
                                                            <span class="rating__review--text">({{ $item->reviews->count() }})
                                                                {{ __('Review') }}</span>
                                                        </li>
                                                    </ul>
                                                    <h5 class="product__card--title mb-2" style="min-height: 42px; max-height: 42px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><a
                                                            href="{{ route('front.product', $item->slug) }}" style="line-height: 21px;">{{ $item->name }}</a>
                                                    </h5>
                                                    <div class="product__card--price">
                                                        <span
                                                            class="current__price text-primary">{{ PriceHelper::grandCurrencyPrice($item) }}</span>
                                                        @if($item->previous_price != 0)
                                                            <span class="old__price">
                                                                {{ PriceHelper::setPreviousPrice($item->previous_price) }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="product__card--footer">
                                                        <a class="product__card--btn primary__btn" href="javascript:;"
                                                            onclick="add_to_cart('{{ $item->id }}')">
                                                            <svg width="14" height="11" viewBox="0 0 14 11" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M13.2371 4H11.5261L8.5027 0.460938C8.29176 0.226562 7.9402 0.203125 7.70582 0.390625C7.47145 0.601562 7.44801 0.953125 7.63551 1.1875L10.0496 4H3.46364L5.8777 1.1875C6.0652 0.953125 6.04176 0.601562 5.80739 0.390625C5.57301 0.203125 5.22145 0.226562 5.01051 0.460938L1.98707 4H0.299574C0.135511 4 0.0183239 4.14062 0.0183239 4.28125V4.84375C0.0183239 5.00781 0.135511 5.125 0.299574 5.125H0.721449L1.3777 9.78906C1.44801 10.3516 1.91676 10.75 2.47926 10.75H11.0339C11.5964 10.75 12.0652 10.3516 12.1355 9.78906L12.7918 5.125H13.2371C13.3777 5.125 13.5183 5.00781 13.5183 4.84375V4.28125C13.5183 4.14062 13.3777 4 13.2371 4ZM11.0339 9.625H2.47926L1.86989 5.125H11.6433L11.0339 9.625ZM7.33082 6.4375C7.33082 6.13281 7.07301 5.875 6.76832 5.875C6.4402 5.875 6.20582 6.13281 6.20582 6.4375V8.3125C6.20582 8.64062 6.4402 8.875 6.76832 8.875C7.07301 8.875 7.33082 8.64062 7.33082 8.3125V6.4375ZM9.95582 6.4375C9.95582 6.13281 9.69801 5.875 9.39332 5.875C9.0652 5.875 8.83082 6.13281 8.83082 6.4375V8.3125C8.83082 8.64062 9.0652 8.875 9.39332 8.875C9.69801 8.875 9.95582 8.64062 9.95582 8.3125V6.4375ZM4.70582 6.4375C4.70582 6.13281 4.44801 5.875 4.14332 5.875C3.8152 5.875 3.58082 6.13281 3.58082 6.4375V8.3125C3.58082 8.64062 3.8152 8.875 4.14332 8.875C4.44801 8.875 4.70582 8.64062 4.70582 8.3125V6.4375Z"
                                                                    fill="currentColor"></path>
                                                            </svg>
                                                            {{ __('Add to cart') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                    @empty
                                        <div class="col-12 text-center py-5">
                                            <p class="text-muted">{{ __('No products found') }}</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Promo Banners -->
    <div class="promo-section py-5 section--bg bg-white reveal" data-anim="animate__zoomIn" >
        <div class="container">
            <div class="row">
                @php $promo_banners = ['1', '2', '3', '4', '5', '6', '7']; @endphp
                @foreach($promo_banners as $num)
                    @if(isset($banner_first['img' . $num]) && $banner_first['img' . $num])
                        <div class="{{ ($loop->last && $loop->count % 2 != 0) ? 'col-12' : 'col-md-6' }} mb-4 reveal" data-anim="{{ $loop->first ? 'animate__fadeInLeft' : 'animate__fadeInRight' }}">
                            <div class="promo-card position-relative overflow-hidden rounded-3 shadow-sm text-white"
                                style="background: #ffffff;">
                                <img src="{{ url('storage/images/' . $banner_first['img' . $num]) }}" alt="Promo"
                                    class="w-100 ">
                                <div class="position-absolute top-50  translate-middle-y ps-5 p-4 text-start">
                                    <h5 class="font-weight-black text-uppercase d-block mb-0" 
                                        style="font-size: 50px; line-height: 1.1; letter-spacing: -1px; color: #fff; padding-left: 3rem !important;">
                                        {{ $banner_first['subtitle' . $num] ?? '' }}
                                    </h5>
                                    <h2 class="font-weight-black text-uppercase d-block mb-4" 
                                        style="font-size: 35px; line-height: 1.1; color: #fff; font-weight: 400 !importantpadding-left: 3rem !important;;">
                                        {{ $banner_first['title' . $num] ?? '' }}
                                    </h2>
                                    @if(isset($banner_first['firsturl' . $num]) && $banner_first['firsturl' . $num])
                                        <a href="{{ $banner_first['firsturl' . $num] }}"
                                            class="btn btn-outline-light rounded-pill px-4 py-2" 
                                            style="font-size: 16px; border-width: 2px; font-weight: 600;border-radius: 5px !important;  ">
                                            {{ __('Shop Now') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    @if(isset($campaign_banner['img1']))
        <!-- Interactive Campaign Section -->
        <section class="campaign-interactive-section section--padding bg-white reveal"
            style="border-top: 1px solid #eee; border-bottom: 1px solid #eee;" data-anim="animate__fadeInUp">
            <div class="container">
                <div class="row g-4 align-items-stretch">
                    <!-- Left Column: Interactive Banner -->
                    <div class="col-lg-8">
                        <div
                            class="interactive-banner-wrapper position-relative overflow-hidden rounded shadow-sm border h-100">
                            <img src="{{ url('storage/images/' . $campaign_banner['img1']) }}" alt="Campaign Banner"
                                class="w-100 h-100" style="object-fit: cover; min-height: 400px;">

                            <!-- Hotspot Overlay -->
                            <div class="hotspot-overlay position-absolute top-0 start-0 w-100 h-100">
                                @php
                                    $hotspots = isset($campaign_banner['hotspots']) ? (is_string($campaign_banner['hotspots']) ? json_decode($campaign_banner['hotspots'], true) : $campaign_banner['hotspots']) : [];
                                @endphp
                                @foreach($hotspots as $hs)
                                    @php
                                        $hs_product = App\Models\Item::find($hs['product_id']);
                                    @endphp
                                    @if($hs_product)
                                        <div class="hotspot-point" style="left: {{ $hs['x'] }}%; top: {{ $hs['y'] }}%;"
                                            data-bs-toggle="popover" data-bs-trigger="hover" data-bs-html="true"
                                            title="{{ $hs_product->name }}"
                                            data-bs-content="<div class='hs-product-preview p-2 text-center' style='min-width: 150px;'><img src='{{ url('storage/images/' . $hs_product->photo) }}' class='img-fluid mb-2 rounded' style='max-height: 100px;'><h6 class='mb-1 small font-weight-bold'>{{ $hs_product->name }}</h6><p class='text-danger font-weight-black mb-2'>{{ PriceHelper::grandCurrencyPrice($hs_product) }}</p><a href='{{ route('front.product', $hs_product->slug) }}' class='btn btn-xs btn-primary rounded-pill px-3 shadow-sm' style='font-size: 10px;'>{{ __('View Details') }}</a></div>">
                                            <div class="hotspot-inner"></div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Best Camping Products -->
                    <div class="col-lg-4">
                        <div
                            class="sidebar-products-card h-100 border rounded shadow-sm bg-light overflow-hidden d-flex flex-column">
                            <div
                                class="sidebar-header p-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 font-weight-black text-uppercase h6">{{ __('Trending Products') }}</h5>
                                <a href="{{ route('front.shop') }}"
                                    class="small text-primary font-weight-bold text-decoration-none">{{ __('Shop More') }} <i
                                        class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                            <div class="sidebar-body p-3 overflow-auto flex-grow-1" style="max-height: 520px;">
                                @php
                                    $sidebar_ids = isset($campaign_banner['sidebar_products']) ? $campaign_banner['sidebar_products'] : [];
                                    $sidebar_products = App\Models\Item::whereIn('id', $sidebar_ids)->get();
                                @endphp
                                @forelse($sidebar_products as $p)
                                    <div
                                        class="sidebar-product-item d-flex align-items-center gap-3 mb-3 bg-white p-2 rounded shadow-sm transition-all hover-translate-x border">
                                        <div class="item-img" style="flex: 0 0 70px;">
                                            <a href="{{ route('front.product', $p->slug) }}">
                                                <img src="{{ url('storage/images/' . $p->photo) }}" alt="{{ $p->name }}"
                                                    class="img-fluid rounded"
                                                    style="width: 70px; height: 70px; object-fit: contain;">
                                            </a>
                                        </div>
                                        <div class="item-info flex-grow-1 overflow-hidden">
                                            <h6 class="mb-1 text-truncate h6 small"><a href="{{ route('front.product', $p->slug) }}"
                                                    class="text-dark font-weight-bold text-decoration-none">{{ $p->name }}</a></h6>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    class="text-danger font-weight-black small">{{ PriceHelper::grandCurrencyPrice($p) }}</span>
                                                @if($p->previous_price != 0)
                                                    <span
                                                        class="text-muted extra-small text-decoration-line-through">{{ PriceHelper::setPreviousPrice($p->previous_price) }}</span>
                                                @endif
                                            </div>
                                            <div class="rating d-flex gap-1 mt-1">
                                                @php $item_avg = $p->reviews->avg('rating'); @endphp
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $item_avg ? 'text-warning' : 'text-muted opacity-25' }}"
                                                        style="font-size: 8px;"></i>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5">
                                        <i class="fas fa-box-open text-muted mb-3" style="font-size: 3rem;"></i>
                                        <p class="text-muted">{{ __('No products selected') }}</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .hotspot-point {
                position: absolute;
                width: 25px;
                height: 25px;
                transform: translate(-50%, -50%);
                cursor: pointer;
                z-index: 5;
            }

            .hotspot-inner {
                width: 100%;
                height: 100%;
                background: rgba(255, 106, 0, 0.9);
                border: 2px solid #fff;
                border-radius: 50%;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
                animation: pulse-hotspot 2s infinite;
            }

            @keyframes pulse-hotspot {
                0% {
                    transform: scale(0.9);
                    box-shadow: 0 0 0 0 rgba(255, 106, 0, 0.7);
                }

                70% {
                    transform: scale(1.1);
                    box-shadow: 0 0 0 10px rgba(255, 106, 0, 0);
                }

                100% {
                    transform: scale(0.9);
                    box-shadow: 0 0 0 0 rgba(255, 106, 0, 0);
                }
            }

            .hover-translate-x:hover {
                transform: translateX(5px);
            }

            .extra-small {
                font-size: 10px;
            }

            .hover-scale {
                transition: transform 0.3s ease;
            }

            .hover-scale:hover {
                transform: scale(1.02);
            }

            .popover {
                border: none;
                box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
                border-radius: 12px;
                max-width: 250px;
                font-family: inherit;
            }

            .popover-header {
                background: #f8f9fa;
                border-bottom: 1px solid #eee;
                font-weight: bold;
                border-radius: 12px 12px 0 0;
            }
        </style>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                if (typeof bootstrap !== 'undefined' && bootstrap.Popover) {
                    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
                    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                        return new bootstrap.Popover(popoverTriggerEl)
                    });
                }
            });
        </script>
    @endif






    <style>
        .hover-link:hover {
            color: var(--brand-secondary) !important;
            transform: translateX(5px);
            transition: all 0.3s;
        }

        .x-small {
            font-size: 11px;
        }
    </style>

    @if(isset($custom_sections) && count($custom_sections) > 0)
        @foreach($custom_sections as $section)
            @php
                $animation = $loop->index % 2 == 0 ? 'fade-right' : 'fade-left';
                $current_lang = app()->getLocale();
                $section_title = $current_lang == 'ar' 
                    ? ($section['title_ar'] ?? ($section['title'] ?? '')) 
                    : ($section['title_en'] ?? ($section['title'] ?? ''));
            @endphp
            @if(isset($section['category_id']) && $section['category_id'])
                @php
                    $h_category = App\Models\Category::find($section['category_id']);
                    $category_products = $h_category ? $h_category->items()->with('category')->whereStatus(1)->orderby('id', 'desc')->take(8)->get() : collect();
                @endphp
                @if($h_category && $category_products->count() > 0)
                    <section class="product__section section--padding bg-white pt-0 pb-5 reveal" data-anim="animate__fadeIn{{ $loop->index % 2 == 0 ? 'Right' : 'Left' }}">
                        <!-- Full Width Banner (Optional) -->
                        @if(isset($section['banner']) && $section['banner'])
                            <div class="container-fluid px-0 mb-5">
                                <div class="row g-0">
                                    <div class="col-12">
                                        <div class="promo-card position-relative overflow-hidden" >
                                            @php
                                                $current_banner = (app()->getLocale() == 'ar' && isset($section['banner_ar']) && $section['banner_ar']) 
                                                    ? $section['banner_ar'] 
                                                    : ($section['banner'] ?? null);
                                            @endphp
                                            <img src="{{ $current_banner ? url('storage/images/' . $current_banner) : url('storage/images/placeholder.png') }}"
                                                alt="{{ $section_title ?? $h_category->name }}" class="w-100 "
                                                loading="lazy">
                                            
                                            @if(isset($section['button_link']) && $section['button_link'])
                                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                                    style="background: linear-gradient(90deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0) 60%);"></div>
                                                <div class="position-absolute top-50 start-0 translate-middle-y ps-5 ms-3">
                                                    @if($section_title)
                                                        <h2 class="text-white font-weight-black text-uppercase display-4 mb-2"
                                                            style="text-shadow: 2px 2px 10px rgba(0,0,0,0.3); letter-spacing: 1px;">
                                                            {{ $section_title }}
                                                        </h2>
                                                    @endif
                                                
                                                    <a href="{{ $section['button_link'] }}"
                                                        class="primary__btn btn  rounded-pill font-weight-bold text-uppercase shadow-lg transition-all">{{ __('Shop Now') }}</a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="container mb-4">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <h2 class="font-weight-black text-uppercase display-4" style="color: var(--brand-primary);">{{ $section_title ?? $h_category->name }}</h2>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Centered Heading and Products -->
                        <div class="container">
                            <!-- Section Heading -->
                            <div class="section__heading border-bottom mb-30 d-flex justify-content-between align-items-center">
                                <h2 class="section__heading--maintitle text-uppercase"><span>{{ __('Featured') }}</span>
                                    {{ $h_category->name }}</h2>
                                <a href="{{ route('front.shop.category', $h_category->slug) }}"
                                    class="text-primary font-weight-bold text-decoration-none hover-link" style="transition: all 0.3s;">
                                    {{ __('View All') }} <i class="fas fa-arrow-right ms-2" style="font-size: 12px;"></i>
                                </a>
                            </div>

                            <!-- Product Grid -->
                            <div class="row g-4">
                                @foreach($category_products as $item)
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                                        <article class="product__card precision-product-card h-100 bg-white">
                                            <div class="product__card--thumbnail">
                                                <a class="product__card--thumbnail__link display-block"
                                                    href="{{ route('front.product', $item->slug) }}">
                                                    <img class="product__card--thumbnail__img product__primary--img"
                                                        src="{{ $item->photo ? url('storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}"
                                                        alt="{{ $item->name }}" loading="lazy">
                                                    <img class="product__card--thumbnail__img product__secondary--img"
                                                        src="{{ $item->photo ? url('storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}"
                                                        alt="{{ $item->name }}" loading="lazy">
                                                </a>
                                                @if($item->previous_price > $item->discount_price)
                                                    <span class="product__badge">{{ PriceHelper::DiscountPercentage($item) }}</span>
                                                @endif
                                                <ul class="product__card--action d-flex align-items-center justify-content-center">
                                                    <li class="product__card--action__list">
                                                        <a class="product__card--action__btn" title="View Product"
                                                            href="{{ route('front.product', $item->slug) }}">
                                                            <i class="far fa-eye"></i>
                                                        </a>
                                                    </li>
                                                    <li class="product__card--action__list">
                                                        <a class="product__card--action__btn product_compare" title="Compare"
                                                            href="javascript:;" data-target="{{ route('fornt.compare.product', $item->id) }}">
                                                            <i class="fas fa-sync-alt"></i>
                                                        </a>
                                                    </li>
                                                    <li class="product__card--action__list">
                                                        <a class="product__card--action__btn wishlist_store" title="Wishlist"
                                                            href="{{ route('user.wishlist.store', $item->id) }}">
                                                            <i class="far fa-heart"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="product__card--content p-3">
                                                <h5 class="product__card--title mb-2" style="min-height: 42px; max-height: 42px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                                    <a href="{{ route('front.product', $item->slug) }}" class="text-dark font-weight-bold"
                                                        style="font-size: 14px; line-height: 21px;">{{ $item->name }}</a>
                                                </h5>
                                                <div class="product__card--price mb-3">
                                                    <span
                                                        class="current__price text-dark font-weight-black h6">{{ PriceHelper::grandCurrencyPrice($item) }}</span>
                                                    @if($item->previous_price > $item->discount_price)
                                                        <span
                                                            class="old__price text-muted text-decoration-line-through x-small ms-1">{{ PriceHelper::setPreviousPrice($item->previous_price) }}</span>
                                                    @endif
                                                </div>
                                                <div class="product__card--footer">
                                                    <a class="product__card--btn primary__btn w-100 py-2 rounded-0 font-weight-bold"
                                                        href="javascript:;" onclick="add_to_cart('{{ $item->id }}')">
                                                        <i class="fas fa-shopping-cart me-2"></i> {{ __('Add to cart') }}
                                                    </a>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>
                @endif
            @endif
        @endforeach
    @endif


    <!-- Start Our Products Section -->
    <section class="product__section section--padding pt-0 pb-5 bg-white reveal" data-anim="animate__fadeInUp">
        <div class="container">
            <div class="section__heading border-bottom mb-30 d-flex justify-content-between align-items-center">
                <h2 class="section__heading--maintitle text-uppercase"><span>{{ __('OUR') }}</span> {{ __('PRODUCTS') }}
                </h2>
                <a href="{{ route('front.shop') }}"
                    class="text-primary font-weight-bold text-decoration-none hover-link">
                    {{ __('View All Products') }} <i class="fas fa-arrow-right ms-2" style="font-size: 12px;"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($all_products as $item)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <article class="product__card precision-product-card h-100 bg-white">
                            <div class="product__card--thumbnail">
                                <a class="product__card--thumbnail__link display-block"
                                    href="{{ route('front.product', $item->slug) }}">
                                    <img class="product__card--thumbnail__img product__primary--img"
                                        src="{{ $item->photo ? url('storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}"
                                        alt="{{ $item->name }}">
                                    <img class="product__card--thumbnail__img product__secondary--img"
                                        src="{{ $item->photo ? url('storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}"
                                        alt="{{ $item->name }}">
                                </a>
                                @if($item->previous_price > $item->discount_price)
                                    <span class="product__badge">{{ PriceHelper::DiscountPercentage($item) }}</span>
                                @endif
                                <ul class="product__card--action d-flex align-items-center justify-content-center">
                                    <li class="product__card--action__list">
                                        <a class="product__card--action__btn" title="View Product"
                                            href="{{ route('front.product', $item->slug) }}">
                                            <i class="far fa-eye"></i>
                                        </a>
                                    </li>
                                    <li class="product__card--action__list">
                                        <a class="product__card--action__btn product_compare" title="Compare"
                                            href="javascript:;" data-target="{{ route('fornt.compare.product', $item->id) }}">
                                            <i class="fas fa-sync-alt"></i>
                                        </a>
                                    </li>
                                    <li class="product__card--action__list">
                                        <a class="product__card--action__btn wishlist_store" title="Wishlist"
                                            href="{{ route('user.wishlist.store', $item->id) }}">
                                            <i class="far fa-heart"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="product__card--content p-3">
                                <span class="text-muted small text-uppercase mb-1 d-block"
                                    style="font-size: 10px; letter-spacing: 1px;">{{ $item->category->name }}</span>
                                <h5 class="product__card--title mb-2" style="min-height: 42px; max-height: 42px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><a
                                        href="{{ route('front.product', $item->slug) }}" class="text-dark font-weight-bold"
                                        style="font-size: 14px; line-height: 21px;">{{ $item->name }}</a></h5>
                                <div class="product__card--price mb-3">
                                    <span
                                        class="current__price text-dark font-weight-black h6">{{ PriceHelper::grandCurrencyPrice($item) }}</span>
                                    @if($item->previous_price > $item->discount_price)
                                        <span
                                            class="old__price text-muted text-decoration-line-through x-small ms-1">{{ PriceHelper::setPreviousPrice($item->previous_price) }}</span>
                                    @endif
                                </div>
                                <div class="product__card--footer">
                                    <a class="product__card--btn primary__btn w-100 py-2 rounded-0 font-weight-bold"
                                        href="javascript:;" onclick="add_to_cart('{{ $item->id }}')">
                                        <i class="fas fa-shopping-cart me-2"></i> {{ __('Add to cart') }}
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('front.shop') }}"
                    class="primary__btn btn rounded-pill px-5  font-weight-black text-uppercase shadow">
                    {{ __('Browse All Catalog') }}
                </a>
            </div>
        </div>
    </section>





    <!-- Bottom Banner & Search Section -->
    <section class="product__section section--padding pt-0 pb-5 bg-white">
        <div class="container">
            <div class="row align-items-center g-0 overflow-hidden rounded shadow-sm bg-white">
                <!-- Banner Column -->
                <div class="col-lg-6 h-100 p-0 {{ app()->getLocale() == 'ar' ? 'order-lg-2' : '' }}">
                    <div class="bottom-banner h-100 position-relative" style="min-height: 400px;">
                        <img src="{{ isset($search_banner['img1']) ? url('storage/images/' . $search_banner['img1']) : url('storage/images/placeholder.png') }}"
                            alt="Search Parts" class="w-100 h-100" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25 reveal" style="transition: var(--transition);" data-anim="animate__zoomIn"></div>
                        <div class="position-absolute top-50 start-50 translate-middle text-center w-100 px-4">
                            <h3 class="text-white font-weight-black text-uppercase mb-3 display-6"
                                style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">{{ $search_banner['title'] ?? __('Find The Right Parts') }}</h3>
                            <p class="text-white h5 font-weight-light" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
                                {{ $search_banner['subtitle'] ?? __('Select your vehicle category to get started') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Search Column -->
                <div class="col-lg-6 p-5 {{ app()->getLocale() == 'ar' ? 'order-lg-1' : '' }}">
                    <div class="section__heading mb-4 text-center {{ app()->getLocale() == 'ar' ? 'text-lg-end' : 'text-lg-start' }}">
                        <h2 class="section__heading--maintitle text-uppercase mb-2">{{ __('Search by') }}
                            <span>{{ __('Category') }}</span>
                        </h2>
                        <p class="section__heading--desc text-muted">{{ __('Filter results by hierarchy.') }}</p>
                    </div>

                    <div class="search__filter--inner style5 category-search-form p-5 bg-transparent shadow-none">
                        <form class="search__filter--form__style2 d-block" action="{{ route('front.shop') }}"
                            method="GET">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="search__filter--select select w-100">
                                        <select name="category"
                                            class="search__filter--select__field category-select w-100 border bg-light">
                                            <option value="">{{ __('Category') }}</option>
                                            @foreach(App\Models\Category::whereStatus(1)->get() as $cat)
                                                <option value="{{ $cat->slug }}" data-id="{{ $cat->id }}">{{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="search__filter--select select w-100">
                                        <select name="subcategory"
                                            class="search__filter--select__field subcategory-select w-100 border bg-light">
                                            <option value="">{{ __('Sub Category') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="search__filter--select select w-100">
                                        <select name="childcategory"
                                            class="search__filter--select__field childcategory-select w-100 border bg-light">
                                            <option value="">{{ __('Child Category') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="search__filter--select select w-100">
                                        <select name="subchildcategory"
                                            class="search__filter--select__field subchildcategory-select w-100 border bg-light">
                                            <option value="">{{ __('Sub Child') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button class="search__filter--btn primary__btn w-100 rounded"
                                        type="submit">{{ __('Search Now') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </section>






    {{-- <div class="container">--}}
        {{-- <div class="image-section-title">--}}
            {{-- <h2 class="text-uppercase">{{ __('Latest News') }}</h2>--}}
            {{-- <p class="small text-muted text-uppercase mb-0">Automotive Insights & Updates</p>--}}
            {{-- </div>--}}
        {{-- --}}
        {{-- <div class="row">--}}
            {{-- @if(isset($posts) && count($posts) > 0)--}}
            {{-- @foreach($posts->take(3) as $post)--}}
            {{-- <div class="col-lg-4 col-md-6 mb-4">--}}
                {{-- <div class="card h-100 border-0 shadow-sm rounded-0 overflow-hidden">--}}
                    {{-- <div class="row g-0 h-100">--}}
                        {{-- <div class="col-4 position-relative">--}}
                            {{-- <img
                                src="{{ $post->photo ? url('storage/images/' . $post->photo) : url('/storage/images/placeholder.png') }}"
                                class="img-fluid h-100 w-100" style="object-fit: cover;" alt="{{ $post->title }}">--}}
                            {{-- </div>--}}
                        {{-- <div class="col-8">--}}
                            {{-- <div class="card-body py-3 pe-3 ps-2">--}}
                                {{-- <span class="badge bg-light text-muted mb-2 rounded-0">{{ $post->category->name
                                    }}</span>--}}
                                {{-- <h6 class="font-weight-bold mb-2">--}}
                                    {{-- <a href="{{ route('front.blog.details',$post->slug) }}"
                                        class="text-dark text-decoration-none text-truncate-2">{{ $post->title
                                        }}</a>--}}
                                    {{-- </h6>--}}
                                {{-- <p class="small text-muted mb-2 text-truncate">{{ strip_tags($post->details) }}</p>
                                --}}
                                {{-- <a href="{{ route('front.blog.details',$post->slug) }}"
                                    class="small text-primary font-weight-bold">Read More &rarr;</a>--}}
                                {{-- </div>--}}
                            {{-- </div>--}}
                        {{-- </div>--}}
                    {{-- </div>--}}
                {{-- </div>--}}
            {{-- @endforeach--}}
            {{-- @else--}}
            {{-- <div class="col-12 text-center">--}}
                {{-- <p class="text-muted">No blog posts available.</p>--}}
                {{-- </div>--}}
            {{-- @endif--}}
            {{-- </div>--}}
        {{-- </div>--}}
    {{--</div>--}}


@endsection
    
