@extends('master.front')
@section('title')
    {{__('Wishlist')}}
@endsection

@section('content')

    <!-- Premium Page Title Section -->
    <div class="page-title py-5 position-relative bg-white" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                     <h1 class="h2 mb-2 font-weight-black text-dark text-uppercase" style="letter-spacing: 1px;">
                        <span class="text-primary">{{ __('My') }}</span> {{ __('Wishlist') }}
                    </h1>
                    <ul class="breadcrumbs d-flex align-items-center list-unstyled p-0 m-0 small font-weight-bold text-uppercase">
                        <li><a href="{{ route('front.index') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Home') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li><a href="{{ route('user.dashboard') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Dashboard') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li class="text-primary">{{ __('Wishlist') }}</li>
                    </ul>
                </div>
                <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">
                    @if(count($wishlist_items) > 0)
                        <a href="{{ route('user.wishlist.delete.all') }}" class="btn btn-outline-danger rounded-pill px-4 py-2 font-weight-bold shadow-sm wishlist-btn-hover small text-uppercase" style="transition: all 0.3s;">
                            <i class="fas fa-trash-alt mr-2"></i> {{ __('Clear Wishlist') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content-->
    <div class="container padding-bottom-3x mb-5 mt-5">
        <div class="row g-5">
            @include('includes.user_sitebar')
            
            <div class="col-lg-8">
                @if(count($wishlist_items) > 0)
                    <div class="row g-4">
                        @foreach($wishlist_items as $product)
                            <div class="col-md-6 col-lg-4">
                                <div class="wishlist-card bg-white position-relative rounded-4 shadow-sm h-100 d-flex flex-column overflow-hidden" style="border: 1px solid rgba(0,0,0,0.04); transition: all 0.3s ease;">
                                    
                                    <!-- Remove Button -->
                                    <div class="position-absolute z-index-10" style="top: 15px; right: 15px;">
                                        <a href="{{ route('user.wishlist.delete', $product->id) }}" class="remove-wishlist-btn rounded-circle d-flex align-items-center justify-content-center bg-white shadow-sm text-muted" 
                                           style="width: 35px; height: 35px; transition: all 0.2s; text-decoration: none;" data-toggle="tooltip" title="{{__('Remove')}}">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>

                                    <!-- Product Image -->
                                    <div class="wishlist-img-wrapper position-relative overflow-hidden bg-light" style="padding-top: 100%;">
                                        <a href="{{ route('front.product', $product->slug) }}" class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-4">
                                            <img src="{{ $product->photo ? asset('storage/images/'.$product->photo) : asset('storage/images/placeholder.png') }}" 
                                                 alt="{{ $product->name }}" class="img-fluid wishlist-img" style="transition: transform 0.5s ease; max-height: 100%; object-fit: contain;">
                                        </a>
                                        
                                        <!-- Stock Status -->
                                        <div class="position-absolute bottom-0 start-0 m-3 d-flex gap-2">
                                            @if($product->stock == 0)
                                                <span class="badge bg-danger rounded-pill shadow-sm small font-weight-bold" style="padding: 6px 12px; font-size:10px;">{{ __('Out of Stock') }}</span>
                                            @elseif($product->stock <= 5)
                                                <span class="badge bg-warning text-dark rounded-pill shadow-sm small font-weight-bold" style="padding: 6px 12px; font-size:10px;">{{ __('Low Stock') }}</span>
                                            @else
                                                <span class="badge bg-success rounded-pill shadow-sm small font-weight-bold" style="padding: 6px 12px; font-size:10px;">{{ __('In Stock') }}</span>
                                            @endif
                                            
                                            @if($product->previous_price > $product->price)
                                                <span class="badge bg-primary rounded-pill shadow-sm small font-weight-bold" style="padding: 6px 12px; font-size:10px;">{{ __('Sale') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                                        <div class="mb-2">
                                            <a href="{{ route('front.shop.category', ['category' => $product->category->slug]) }}" class="text-muted small font-weight-bold text-uppercase text-decoration-none" style="letter-spacing: 0.5px; font-size: 11px;">
                                                {{ $product->category->name }}
                                            </a>
                                        </div>
                                        <h5 class="card-title mb-3" style="font-size: 1rem; line-height: 1.4; height: 2.8em; overflow: hidden;">
                                            <a href="{{ route('front.product', $product->slug) }}" class="text-dark font-weight-bold text-decoration-none wishlist-title">
                                                {{ $product->name }}
                                            </a>
                                        </h5>
                                        
                                        <div class="mt-auto">
                                            <div class="d-flex align-items-center mb-3 flex-wrap">
                                                <span class="font-weight-black text-primary mr-2" style="font-size: 1.15rem;">{{ PriceHelper::grandCurrencyPrice($product) }}</span>
                                                @if($product->previous_price > $product->price)
                                                    <span class="text-muted small text-decoration-line-through">{{ PriceHelper::setPreviousPrice($product->previous_price) }}</span>
                                                @endif
                                            </div>

                                            <div class="d-grid mt-3">
                                                 <a class="btn btn-outline-dark rounded-pill py-2 font-weight-bold shadow-sm wishlist-btn-hover text-uppercase" style="font-size: 12px; transition: all 0.3s;" href="{{ route('front.product', $product->slug) }}">
                                                    {{ __('View Product') }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="card border-0 shadow-sm py-5 text-center mt-2" style="border-radius: 20px;">
                        <div class="card-body p-5">
                            <div class="icon-box bg-light text-muted border rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 120px; height: 120px;">
                                <i class="far fa-heart display-4 opacity-75"></i>
                            </div>
                            <h3 class="font-weight-black text-dark mb-3">{{ __('Your Wishlist is Empty') }}</h3>
                            <p class="text-muted mb-4 px-md-5 mx-md-5">{{ __('You haven\'t added any products to your wishlist yet. Discover our collections and add your favorite items to keep track of them.') }}</p>
                            <a href="{{ route('front.shop') }}" class="btn btn-primary px-5 py-3 rounded-pill font-weight-bold shadow-sm text-uppercase" style="letter-spacing: 1px; transition: all 0.3s;">
                                {{ __('Start Shopping') }} <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <style>
        .wishlist-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.08) !important;
            border-color: rgba(var(--brand-primary-rgb), 0.2) !important;
        }

        .wishlist-card:hover .wishlist-img {
            transform: scale(1.1);
        }

        .remove-wishlist-btn:hover {
            background-color: #dc3545 !important;
            color: #fff !important;
            transform: scale(1.1);
        }

        .wishlist-title {
            transition: color 0.2s ease;
        }

        .wishlist-title:hover {
            color: var(--brand-primary) !important;
        }

        .wishlist-btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
        }
        
        .wishlist-btn-hover.btn-outline-dark:hover {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #fff;
        }
    </style>
@endsection
