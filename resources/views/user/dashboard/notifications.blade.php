@extends('master.front')
@section('title')
    {{__('Notifications')}}
@endsection

@section('content')

    <!-- Premium Page Title Section -->
    <div class="page-title py-5 position-relative bg-white" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                     <h1 class="h2 mb-2 font-weight-black text-dark text-uppercase" style="letter-spacing: 1px;">
                        <span class="text-primary">{{ __('My') }}</span> {{ __('Notifications') }}
                    </h1>
                    <ul class="breadcrumbs d-flex align-items-center list-unstyled p-0 m-0 small font-weight-bold text-uppercase">
                        <li><a href="{{ route('front.index') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Home') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li class="text-primary">{{ __('Notifications') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content-->
    <div class="container padding-bottom-3x mb-5 mt-5">
        <div class="row g-5">
            @include('includes.user_sitebar')
            
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header bg-white border-bottom-0 py-4 px-5">
                        <h4 class="mb-0 font-weight-black text-dark"><i class="fas fa-bell text-primary mr-2"></i> {{ __('Notification Center') }}</h4>
                        <p class="text-muted small mb-0 mt-1">{{ __('Stay updated with your wishlist alerts, price drops, and low stock warnings.') }}</p>
                    </div>
                    
                    <div class="card-body p-0">
                        @if(isset($notifications) && count($notifications) > 0)
                            <div class="list-group list-group-flush">
                                @foreach($notifications as $notif)
                                <a href="{{ $notif['link'] }}" class="list-group-item list-group-item-action p-4 border-bottom notification-item" style="transition: all 0.2s;">
                                    <div class="d-flex align-items-start">
                                        <div class="icon-circle mr-4 flex-shrink-0 bg-light d-flex align-items-center justify-content-center rounded-circle" style="width: 50px; height: 50px;">
                                            <i class="{{ $notif['icon'] }}" style="font-size: 1.5rem;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                                <h6 class="mb-0 font-weight-bold text-dark">{{ $notif['title'] }}</h6>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($notif['time'])->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-0 text-muted small">{{ $notif['message'] }}</p>
                                        </div>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="mb-4 text-muted opacity-50">
                                    <i class="fas fa-bell-slash" style="font-size: 4rem;"></i>
                                </div>
                                <h5 class="text-muted">{{ __('No new notifications') }}</h5>
                                <p class="small text-muted mb-0">{{ __('When you add items to your wishlist, we will notify you about price drops and stock levels here.') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .notification-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
    </style>
@endsection
