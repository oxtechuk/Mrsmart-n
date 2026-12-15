@extends('master.front')
@section('title')
  {{__('Cart')}}
@endsection
@section('meta')
  <meta name="keywords" content="{{$setting->meta_keywords}}">
  <meta name="description" content="{{$setting->meta_description}}">
@endsection

@section('content')
  <!-- Clean Page Header -->
  <div class="cart-page-header py-4 border-bottom" style="background: #f8f9fa;">
    <div class="container">
      <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb mb-0 bg-transparent p-0" style="font-size: 13px;">
          <li class="breadcrumb-item">
            <a href="{{ route('front.index') }}" class="text-muted text-decoration-none">
              <i class="fa-solid fa-house me-1"></i>{{ __('Home') }}
            </a>
          </li>
          <li class="breadcrumb-item active fw-semibold" style="color: var(--brand-primary);" aria-current="page">
            {{ __('Shopping Cart') }}
          </li>
        </ol>
      </nav>
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
          <h1 class="h3 fw-bold mb-1 text-dark">
            <i class="fa-solid fa-cart-shopping me-2" style="color: var(--brand-primary);"></i>{{ __('Your Cart') }}
          </h1>
          <p class="text-muted mb-0" style="font-size: 14px;">
            {{ __('Review your items and proceed to checkout when ready') }}
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Page Content -->
  <div class="container py-4 py-lg-5">
    @if(Session::has('cart') && count(Session::get('cart')) > 0)
      <div id="view_cart_load">
        @include('includes.cart')
      </div>
    @else
      <!-- Empty Cart State -->
      <div class="row justify-content-center py-4">
        <div class="col-lg-6">
          <div class="card border shadow-sm overflow-hidden" style="border-radius: 16px; border-color: #eceef2 !important;">
            <div class="card-body p-5 text-center">
              <div class="mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 110px; height: 110px; border-radius: 50%; background: rgba(var(--brand-primary-rgb), 0.08);">
                <i class="fa-solid fa-cart-shopping" style="font-size: 3rem; color: var(--brand-primary); opacity: 0.7;"></i>
              </div>
              
              <h2 class="h4 fw-bold mb-2 text-dark">
                {{__('Your Cart is Empty')}}
              </h2>
              <p class="text-muted mb-4" style="font-size: 15px; line-height: 1.6;">
                {{ __('Looks like you haven\'t added any items to your cart yet. Start shopping and discover our amazing products!') }}
              </p>
              
              <a class="btn btn-lg px-5 py-2 shadow-sm text-white fw-bold" 
                 href="{{route('front.shop')}}"
                 style="border-radius: 10px; background: var(--brand-primary); border: none;">
                <i class="fa-solid fa-bag-shopping me-2"></i>{{__('Start Shopping')}}
              </a>
            </div>
          </div>
        </div>
      </div>
    @endif
  </div>
@endsection
