@extends('master.front')
@section('title')
  {{__('Cart')}}
@endsection
@section('meta')
  <meta name="keywords" content="{{$setting->meta_keywords}}">
  <meta name="description" content="{{$setting->meta_description}}">
@endsection

@section('content')
  <!-- Premium Page Title Section with Gradient -->
  <div class="page-title position-relative overflow-hidden py-5" style="background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.95) 0%, rgba(var(--brand-secondary-rgb), 0.95) 100%); min-height: 250px;">
    <!-- Decorative Background Pattern -->
    <div class="position-absolute w-100 h-100" style="top: 0; left: 0; opacity: 0.1; background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.4"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <!-- Floating Shapes -->
    <div class="position-absolute" style="top: 20%; left: 10%; width: 80px; height: 80px; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);"></div>
    <div class="position-absolute" style="top: 60%; right: 15%; width: 120px; height: 120px; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);"></div>
    
    <div class="container position-relative z-index-1">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="breadcrumbs-wrapper mb-3">
            <ul class="breadcrumbs d-flex align-items-center list-unstyled p-0 m-0">
              <li>
                <a href="{{ route('front.index') }}" class="text-white text-decoration-none opacity-75" style="transition: opacity 0.3s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.75'">
                  <i class="fas fa-home mr-2"></i>{{ __('Home') }}
                </a>
                <span class="mx-3 text-white opacity-50">/</span>
              </li>
              <li class="text-white font-weight-bold">{{ __('Shopping Cart') }}</li>
            </ul>
          </div>
          <h1 class="display-4 mb-3 text-white font-weight-black text-uppercase" style="letter-spacing: 2px; text-shadow: 0 4px 8px rgba(0,0,0,0.2);">
            <i class="fas fa-shopping-cart mr-3"></i>{{ __('Your Cart') }}
          </h1>
          <p class="text-white mb-0 opacity-90" style="font-size: 1.15rem; max-width: 600px;">
            {{ __('Review your items and proceed to checkout when ready') }}
          </p>
        </div>
        <div class="col-lg-4 text-lg-right d-none d-lg-block">
         
        </div>
      </div>
    </div>
  </div>

  <!-- Page Content -->
  <div class="container padding-bottom-3x mb-5" style="margin-top: -50px;">
    @if(Session::has('cart') && count(Session::get('cart')) > 0)
      <div id="view_cart_load">
        @include('includes.cart')
      </div>
    @else
      <!-- Empty Cart State with Premium Design -->
      <div class="row justify-content-center">
        <div class="col-lg-6">
          <div class="card border-0 shadow-xl overflow-hidden" style="border-radius: 25px; background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);">
            <div class="card-body p-5 text-center">
              <!-- Animated Empty Cart Icon -->
              <div class="empty-cart-icon mb-4 position-relative" style="animation: float 3s ease-in-out infinite;">
                <div class="icon-background position-relative mx-auto" style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.1) 0%, rgba(var(--brand-secondary-rgb), 0.05) 100%); display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-shopping-cart text-muted" style="font-size: 4rem; opacity: 0.4;"></i>
                  <!-- Floating Elements -->
                  <div class="position-absolute" style="top: 10px; right: 10px; width: 30px; height: 30px; border-radius: 50%; background: rgba(var(--brand-primary-rgb), 0.2); animation: pulse 2s ease-in-out infinite;"></div>
                  <div class="position-absolute" style="bottom: 20px; left: 20px; width: 20px; height: 20px; border-radius: 50%; background: rgba(var(--brand-secondary-rgb), 0.2); animation: pulse 2s ease-in-out infinite 0.5s;"></div>
                </div>
              </div>
              
              <h2 class="font-weight-black mb-3 text-uppercase" style="letter-spacing: 1px; color: #333;">
                {{__('Your Cart is Empty')}}
              </h2>
              <p class="text-muted mb-4" style="font-size: 1.05rem; line-height: 1.6;">
                {{ __('Looks like you haven\'t added any items to your cart yet. Start shopping and discover our amazing products!') }}
              </p>
              
              <!-- CTA Button with Gradient -->
              <a class="btn btn-lg px-5 py-3 shadow-lg position-relative overflow-hidden" 
                 href="{{route('front.shop')}}"
                 style="border-radius: 50px; font-weight: 900; letter-spacing: 1px; background: linear-gradient(135deg, var(--brand-primary) 0%, #c84914 100%); border: none; color: white; transition: all 0.3s ease;"
                 onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 35px rgba(var(--brand-primary-rgb), 0.4)'"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(var(--brand-primary-rgb), 0.3)'">
                <i class="fas fa-shopping-bag mr-2"></i> {{__('Start Shopping')}}
              </a>
              
              <!-- Popular Categories -->
              <div class="mt-5 pt-4 border-top">
                <p class="text-muted small mb-3 text-uppercase font-weight-bold" style="letter-spacing: 1px;">{{ __('Popular Categories') }}</p>
                <div class="d-flex flex-wrap justify-content-center">
                  <a href="{{route('front.shop')}}" class="badge badge-light m-1 px-3 py-2 text-decoration-none" style="font-size: 0.85rem; border-radius: 20px; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='var(--brand-primary)'; this.style.color='white'" onmouseout="this.style.backgroundColor=''; this.style.color=''">
                    <i class="fas fa-tag mr-1"></i> {{ __('All Products') }}
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif
  </div>
  
  <style>
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
  }
  @keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 0.8; }
  }
  .z-index-1 {
    z-index: 1;
  }
  </style>
@endsection
