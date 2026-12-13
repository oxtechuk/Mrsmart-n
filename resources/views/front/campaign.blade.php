@extends('master.front')

@section('title')
    {{__('Campaign Product')}}
@endsection

@section('meta')
    <meta name="keywords" content="{{$setting->meta_keywords}}">
    <meta name="description" content="{{$setting->meta_description}}">
@endsection

@section('content')
    <style>
        /* Premium Campaign Styles */
        .campaign-header {
            position: relative;
            background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%);
            padding: 60px 0;
            margin-bottom: 40px;
            overflow: hidden;
        }

        .campaign-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset("assets/images/pattern.png") }}');
            /* Optional pattern */
            opacity: 0.1;
        }

        .countdown-container {
            display: inline-flex;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px 30px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .countdown-item {
            text-align: center;
            color: #fff;
            min-width: 60px;
        }

        .countdown-number {
            font-family: 'Outfit', sans-serif;
            font-size: 28px;
            font-weight: 700;
            display: block;
            line-height: 1;
            color: var(--brand-primary);
            text-shadow: 0 0 10px rgba(var(--brand-primary-rgb), 0.5);
        }

        .countdown-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.8;
        }

        /* Product Card Re-styling */
        .campaign-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #eee;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .campaign-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border-color: var(--brand-primary);
        }

        .card-thumb {
            position: relative;
            overflow: hidden;
            padding-top: 100%;
            /* 1:1 Aspect Ratio */
        }
.card-thumb .product__card--action {
    gap: 0px;
}
.product_card--action_btn i {
    font-size: 36px;
}
.product_card--action_btn {
    width: 71px !important;
    height: 71px !important;}



        .card-thumb img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .campaign-card:hover .card-thumb img {
            transform: scale(1.08);
        }

        .card-badges {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .badge-custom {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #fff;
        }

        .badge-discount {
            background: #dc3545;
        }

        .badge-stock {
            background: #6c757d;
        }

        .badge-feature {
            background: #ffc107;
            color: #000;
        }

        .card-body-custom {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-category {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .card-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #1a1a1a;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .card-title a {
            color: inherit;
            text-decoration: none;
        }

        .card-title a:hover {
            color: var(--brand-primary);
        }

        .card-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--brand-primary);
            margin-top: auto;
        }

        .card-price del {
            font-size: 14px;
            color: #aaa;
            font-weight: 400;
            margin-right: 8px;
        }

        /* Custom Card Styling - Image Match */
        .campaign-card.precision-product-card {
            border: 1px solid #d35117 !important;
            padding: 12px !important;
            border-radius: 5px !important;
            background: #fff !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .campaign-card.precision-product-card:hover {
            box-shadow: 0 8px 25px rgba(211, 81, 23, 0.15) !important;
        }

        .card-thumb.product__card--thumbnail {
            position: relative;
            overflow: hidden;
            margin-bottom: 15px;
            background: #f9f9f9;
            border-radius: 4px;
        }

        .card-thumb .product__card--action {
               position: absolute;
    left: 50%;
    -webkit-transform: translatex(-50%);
    transform: translatex(-50%);
    opacity: 0;
    visibility: visible;
    z-index: 9;
    -webkit-transition: 0.5s;
    transition: 0.5s;
    bottom: 30%;
    gap: 0.8rem;
        }

        .campaign-card:hover .card-thumb .product__card--action {
            transform: translate(-50%, -50%) !important;
            opacity: 1;
            visibility: visible;
        }

        .product__card--action__btn {
          width: 2rem;
          height: 2rem;
          line-height: 2rem;
          color: var(--foreground-sub-color);
          background: var(--body-background-color);
          border-radius: 50%;
          text-align: center;
          -webkit-transform: scale(0.5);
          transform: scale(0.5);
          -webkit-transition: 0.5s;
          transition: 0.5s;
                                    }
        

        .product__card--action__btn:hover {
            background: #d35117 !important;
            color: #fff !important;
            transform: scale(1.1);
        }

        .product__card--action__btn i {
            font-size: 16px;
        }

        .product__card--content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            text-align: right; /* RTL Alignment */
        }

        .card-title.product__card--title a {
            font-size: 17px !important;
            line-height: 1.4 !important;
            color: #222 !important;
            font-weight: 700 !important;
        }

        .card-price.product__card--price {
            margin-top: auto;
            margin-bottom: 15px;
        }

        .current__price {
            color: #d35117 !important;
            font-size: 20px !important;
        }

        .product__card--footer {
            margin-top: auto;
            border: none !important;
            padding: 0 !important;
        }

        .campaign-card .primary__btn {
            background-color: #d35117 !important;
            border: none !important;
            border-radius: 4px !important; /* Image shows very slight rounding or rect */
            color: #fff !important;
            padding: 12px !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .campaign-card .primary__btn:hover {
            background-color: #b54514 !important;
        }

        /* RTL specific tweaks */
        [dir="rtl"] .product__card--footer .primary__btn i {
            margin-left: 0;
            margin-right: 0;
            order: 2;
        }
    </style>

    <!-- Dynamic Breadcrumb -->
    <section class="breadcrumb__section breadcrumb__bg position-relative overflow-hidden"
        style="padding: 140px 0; @if($setting->breadcrumb_image_campaign) background-image: url('{{ url('/storage/images/' . $setting->breadcrumb_image_campaign) }}'); background-size: cover; background-position: center; @endif">
        <div class="container">
            <div class="row row-cols-1">
                <div class="col">
                    <div class="breadcrumb__content text-center">
                        <h1 class="text-white fw-bold mb-3" style="font-family: 'Outfit', sans-serif; font-size: 40px;">
                            {{__('Mega Offers')}}</h1>
                        <ul class="breadcrumb__content--menu d-flex justify-content-center">
                            <li class="breadcrumb__content--menu__items"><a class="text-white font-weight-medium"
                                    href="{{route('front.index')}}">{{__('Home')}}</a></li>
                            <li class="breadcrumb__content--menu__items"><span
                                    class="text-white-50">{{__('Campaign')}}</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Campaign Header & Countdown -->
    <section class="campaign-header">
        <div class="container text-center">
            <h2 class="text-white mb-4 fw-bold display-5">{{ $setting->campaign_title }}</h2>
            <div class="d-flex justify-content-center">
                <div class="countdown-container" data-date-time="{{$setting->campaign_end_date}}">
                    <div class="countdown-item">
                        <span class="countdown-number" id="days">00</span>
                        <span class="countdown-label">{{__('Days')}}</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number">:</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number" id="hours">00</span>
                        <span class="countdown-label">{{__('Hrs')}}</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number">:</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number" id="minutes">00</span>
                        <span class="countdown-label">{{__('Min')}}</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number">:</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number" id="seconds">00</span>
                        <span class="countdown-label">{{__('Sec')}}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <div class="container pb-5">
        <div class="row g-4">
            @foreach ($campaign_items as $compaign_item)
                @php $item = $compaign_item->item; @endphp
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    <div class="campaign-card precision-product-card h-100 bg-white shadow-sm border">
                        <div class="card-thumb product__card--thumbnail">
                            <div class="card-badges">
                                @if (!$item->is_stock())
                                    <span class="badge-custom badge-stock">{{__('Out of Stock')}}</span>
                                @elseif($item->is_type == 'flash_deal')
                                    <span class="badge-custom badge-discount">Flash Deal</span>
                                @elseif($item->previous_price && $item->previous_price != 0)
                                    <span class="badge-custom badge-discount">-{{PriceHelper::DiscountPercentage($item)}}</span>
                                @endif
                            </div>
                            <a href="{{route('front.product', $item->slug)}}">
                                <img src="{{url('/storage/images/' . $item->thumbnail)}}" alt="{{$item->name}}">
                            </a>

                            <!-- Quick Action Overlay -->
                            <ul class="product__card--action d-flex align-items-center justify-content-center">
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn" href="{{route('front.product', $item->slug)}}" title="{{__('View Details')}}">
                                        <i class="far fa-eye"></i>
                                    </a>
                                </li>
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn product_compare" data-target="{{route('fornt.compare.product', $item->id)}}"
                                        href="javascript:;" title="{{__('Compare')}}">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                </li>
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn wishlist_store" href="{{route('user.wishlist.store', $item->id)}}"
                                        title="{{__('Wishlist')}}">
                                        <i class="far fa-heart"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body-custom product__card--content p-3">
                            <div class="card-category">
                                <a
                                    href="{{route('front.shop') . '?category=' . $item->category->slug}}">{{$item->category->name}}</a>
                            </div>
                            <h3 class="card-title product__card--title mb-2">
                                <a href="{{route('front.product', $item->slug)}}" class="text-dark font-weight-bold">{{ Str::limit($item->name, 45) }}</a>
                            </h3>
                            <div class="mb-2">
                                {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
                            </div>
                            <div class="card-price product__card--price mb-3">
                                @if ($item->previous_price != 0)
                                    <del>{{PriceHelper::setPreviousPrice($item->previous_price)}}</del>
                                @endif
                                <span class="current__price text-dark font-weight-black h6">{{PriceHelper::grandCurrencyPrice($item)}}</span>
                            </div>

                            <div class="product__card--footer">
                                <a class="product__card--btn primary__btn w-100 py-2 rounded-0 font-weight-bold add_to_single_cart"
                                    href="javascript:;" data-target="{{ $item->id }}">
                                    <i class="fas fa-shopping-cart me-2"></i> {{ __('Add to cart') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
    </div>

    @if(count($discounted_items) > 0)
    <!-- Discounted Products Grid -->
    <div class="container pb-5 mt-5">
        
        <div class="row g-4">
            @foreach ($discounted_items as $item)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    <div class="campaign-card precision-product-card h-100 bg-white shadow-sm border">
                        <div class="card-thumb product__card--thumbnail">
                            <div class="card-badges">
                                @if (!$item->is_stock())
                                    <span class="badge-custom badge-stock">{{__('Out of Stock')}}</span>
                                @elseif($item->is_type == 'flash_deal')
                                    <span class="badge-custom badge-discount">Flash Deal</span>
                                @elseif($item->previous_price && $item->previous_price != 0)
                                    <span class="badge-custom badge-discount">-{{PriceHelper::DiscountPercentage($item)}}</span>
                                @endif
                                <span class="badge-custom badge-feature mt-1"><i class="fas fa-tag mr-1"></i>{{__('Sale')}}</span>
                            </div>
                            <a href="{{route('front.product', $item->slug)}}">
                                <img src="{{url('/storage/images/' . $item->thumbnail)}}" alt="{{$item->name}}">
                            </a>

                            <!-- Quick Action Overlay -->
                            <ul class="product__card--action d-flex align-items-center justify-content-center">
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn" href="{{route('front.product', $item->slug)}}" title="{{__('View Details')}}">
                                        <i class="far fa-eye"></i>
                                    </a>
                                </li>
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn product_compare" data-target="{{route('fornt.compare.product', $item->id)}}"
                                        href="javascript:;" title="{{__('Compare')}}">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                </li>
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn wishlist_store" href="{{route('user.wishlist.store', $item->id)}}"
                                        title="{{__('Wishlist')}}">
                                        <i class="far fa-heart"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body-custom product__card--content p-3">
                            <div class="card-category">
                                <a href="{{route('front.shop') . '?category=' . $item->category->slug}}">{{$item->category->name}}</a>
                            </div>
                            <h3 class="card-title product__card--title mb-2">
                                <a href="{{route('front.product', $item->slug)}}" class="text-dark font-weight-bold">{{ Str::limit($item->name, 45) }}</a>
                            </h3>
                            <div class="mb-2">
                                {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
                            </div>
                            <div class="card-price product__card--price mb-3">
                                @if ($item->previous_price != 0)
                                    <del>{{PriceHelper::setPreviousPrice($item->previous_price)}}</del>
                                @endif
                                <span class="current__price text-dark font-weight-black h6">{{PriceHelper::grandCurrencyPrice($item)}}</span>
                            </div>

                            <div class="product__card--footer">
                                <a class="product__card--btn primary__btn w-100 py-2 rounded-0 font-weight-bold add_to_single_cart"
                                    href="javascript:;" data-target="{{ $item->id }}">
                                    <i class="fas fa-shopping-cart me-2"></i> {{ __('Add to cart') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif



    @section('script')
        <script>
            // Custom Countdown Logic if standard one doesn't pick up the new structure
            // But maintaining data-date-time attribute for compatibility with main.js if it exists
            // Adding a simple vanilla JS countdown here to ensure it works beautifully
            document.addEventListener('DOMContentLoaded', function () {
                const countdownEl = document.querySelector('.countdown-container');
                if (countdownEl) {
                    const endDate = new Date(countdownEl.dataset.dateTime).getTime();

                    const timer = setInterval(function () {
                        const now = new Date().getTime();
                        const distance = endDate - now;

                        if (distance < 0) {
                            clearInterval(timer);
                            countdownEl.innerHTML = "<span class='text-white'>{{__('Campaign Ended')}}</span>";
                            return;
                        }

                        document.getElementById('days').innerText = Math.floor(distance / (1000 * 60 * 60 * 24)).toString().padStart(2, '0');
                        document.getElementById('hours').innerText = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
                        document.getElementById('minutes').innerText = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
                        document.getElementById('seconds').innerText = Math.floor((distance % (1000 * 60)) / 1000).toString().padStart(2, '0');
                    }, 1000);
                }
            });
        </script>
    @endsection

@endsection
