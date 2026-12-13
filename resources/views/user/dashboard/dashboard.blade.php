@extends('master.front')
@section('title')
    {{__('User Dashboard')}}
@endsection

@section('styleplugins')
<style>
    #dashboard-pattern-bg {
        background: url(/assets/images/pattern-1.svg) no-repeat center right;
        opacity: 0.1;
        mix-blend-mode: overlay;
    }
</style>
@endsection

@section('content')

    <!-- Premium Page Title Section -->
    <div class="page-title py-5 position-relative bg-white" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                     <h1 class="h2 mb-2 font-weight-black text-dark text-uppercase" style="letter-spacing: 1px;">
                        <span class="text-primary">{{ __('My') }}</span> {{ __('Dashboard') }}
                    </h1>
                    <ul class="breadcrumbs d-flex align-items-center list-unstyled p-0 m-0 small font-weight-bold text-uppercase">
                        <li><a href="{{ route('front.index') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Home') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li class="text-primary">{{ __('Dashboard') }}</li>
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
                <!-- Welcome Banner -->
                <div class="card border-0 shadow-lg mb-4 overflow-hidden position-relative" style="border-radius: 20px; background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.9) 0%, rgba(var(--brand-secondary-rgb), 0.9) 100%);">
                    <!-- Abstract Background Pattern -->
                    <div id="dashboard-pattern-bg" class="position-absolute top-0 end-0 h-100 w-50"></div>
                    <div class="position-absolute bottom-0 start-0" style="width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%); border-radius: 50%; transform: translate(-30%, 30%);"></div>
                    
                    <div class="card-body p-5 text-white position-relative z-index-1">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="font-weight-black mb-2 text-uppercase display-6">{{ __('Welcome back,') }} {{ Auth::user()->first_name }}!</h3>
                                <p class="opacity-90 mb-4 font-weight-bold" style="font-size: 1.1rem;">{{ __('Here is a quick overview of your account activity.') }}</p>
                                <a href="{{ route('front.shop') }}" class="btn btn-light text-primary px-5 py-2 shadow-sm rounded-pill font-weight-black text-uppercase hover-scale">
                                    {{ __('Explore Shop') }} <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                            <div class="col-md-4 d-none d-md-block text-right">
                                <i class="fas fa-chart-line text-white" style="font-size: 8rem; opacity: 0.2; transform: rotate(-15deg);"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Stat Card: All Orders -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm transition-hover h-100" style="border-radius: 20px; overflow: hidden;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="icon-box bg-primary-light text-primary mr-3 d-flex align-items-center justify-content-center shadow-sm" 
                                     style="width: 70px; height: 70px; border-radius: 50%; font-size: 1.8rem; background-color: rgba(var(--brand-primary-rgb), 0.1);">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div class="pl-2">
                                    <h2 class="mb-0 font-weight-black text-dark">{{$allorders}}</h2>
                                    <p class="text-muted small mb-0 font-weight-bold text-uppercase letter-spacing-1">{{__('Total Orders')}}</p>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 py-2 px-4 text-center">
                                <a href="{{ route('user.order.index') }}" class="btn-link text-primary font-weight-bold small text-uppercase text-decoration-none">
                                    {{ __('View All') }} <i class="fas fa-chevron-right ml-1 extra-small"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Stat Card: Completed Orders -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm transition-hover h-100" style="border-radius: 20px; overflow: hidden;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="icon-box text-success mr-3 d-flex align-items-center justify-content-center shadow-sm" 
                                     style="width: 70px; height: 70px; border-radius: 50%; font-size: 1.8rem; background-color: rgba(40, 167, 69, 0.1);">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="pl-2">
                                    <h2 class="mb-0 font-weight-black text-dark">{{$delivered}}</h2>
                                    <p class="text-muted small mb-0 font-weight-bold text-uppercase letter-spacing-1">{{__('Delivered')}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stat Card: Processing -->
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm transition-hover h-100" style="border-radius: 20px; overflow: hidden;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="icon-box text-info mr-3 d-flex align-items-center justify-content-center shadow-sm" 
                                     style="width: 70px; height: 70px; border-radius: 50%; font-size: 1.8rem; background-color: rgba(23, 162, 184, 0.1);">
                                    <i class="fas fa-sync fa-spin-hover"></i>
                                </div>
                                <div class="pl-2">
                                    <h2 class="mb-0 font-weight-black text-dark">{{$progress}}</h2>
                                    <p class="text-muted small mb-0 font-weight-bold text-uppercase letter-spacing-1">{{__('In Progress')}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stat Card: Pending -->
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm transition-hover h-100" style="border-radius: 20px; overflow: hidden;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="icon-box text-warning mr-3 d-flex align-items-center justify-content-center shadow-sm" 
                                     style="width: 70px; height: 70px; border-radius: 50%; font-size: 1.8rem; background-color: rgba(255, 193, 7, 0.1);">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="pl-2">
                                    <h2 class="mb-0 font-weight-black text-dark">{{$pending}}</h2>
                                    <p class="text-muted small mb-0 font-weight-bold text-uppercase letter-spacing-1">{{__('Pending')}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stat Card: Canceled -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm transition-hover h-100" style="border-radius: 20px; overflow: hidden;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="icon-box text-danger mr-3 d-flex align-items-center justify-content-center shadow-sm" 
                                     style="width: 70px; height: 70px; border-radius: 50%; font-size: 1.8rem; background-color: rgba(220, 53, 69, 0.1);">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                                <div class="pl-2">
                                    <h2 class="mb-0 font-weight-black text-dark">{{$canceled}}</h2>
                                    <p class="text-muted small mb-0 font-weight-bold text-uppercase letter-spacing-1">{{__('Canceled')}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stat Card: Returned -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm transition-hover h-100" style="border-radius: 20px; overflow: hidden;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="icon-box text-warning mr-3 d-flex align-items-center justify-content-center shadow-sm" 
                                     style="width: 70px; height: 70px; border-radius: 50%; font-size: 1.8rem; background-color: rgba(255, 193, 7, 0.1);">
                                    <i class="fas fa-undo"></i>
                                </div>
                                <div class="pl-2">
                                    <h2 class="mb-0 font-weight-black text-dark">{{$returned}}</h2>
                                    <p class="text-muted small mb-0 font-weight-bold text-uppercase letter-spacing-1">{{__('Returned')}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders with Actions -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h4 class="card-title mb-0 font-weight-black text-uppercase h5">{{ __('Recent Orders') }}</h4>
                                    <a href="{{ route('user.order.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4 font-weight-bold">{{ __('View All') }}</a>
                                </div>
                            </div>
                            <div class="card-body p-0 mt-3">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="py-3 px-4 border-0 small text-uppercase font-weight-black text-muted">{{ __('Order ID') }}</th>
                                                <th class="py-3 border-0 small text-uppercase font-weight-black text-muted">{{ __('Status') }}</th>
                                                <th class="py-3 px-4 border-0 small text-uppercase font-weight-black text-muted text-end">{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($recent_orders as $order)
                                            <tr>
                                                <td class="py-3 px-4 align-middle font-weight-bold">#{{ $order->transaction_number }}</td>
                                                <td class="py-3 align-middle">
                                                    @if($order->order_status == 'Pending')
                                                        <span class="badge bg-warning-light text-warning rounded-pill px-3 py-1 extra-small font-weight-bold">{{ $order->order_status }}</span>
                                                    @elseif($order->order_status == 'Delivered')
                                                        <span class="badge bg-success-light text-success rounded-pill px-3 py-1 extra-small font-weight-bold">{{ $order->order_status }}</span>
                                                    @elseif($order->order_status == 'Canceled')
                                                        <span class="badge bg-danger-light text-danger rounded-pill px-3 py-1 extra-small font-weight-bold">{{ __('Canceled') }}</span>
                                                    @else
                                                        <span class="badge bg-info-light text-info rounded-pill px-3 py-1 extra-small font-weight-bold">{{ $order->order_status }}</span>
                                                    @endif
                                                </td>
                                                <td class="py-3 px-4 text-end align-middle">
                                                    <div class="btn-group">
                                                        <a href="{{ route('user.order.invoice', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 mr-1">{{ __('Details') }}</a>
                                                        @if($order->order_status == 'Pending')
                                                            <a href="{{ route('user.order.cancel', $order->id) }}" onclick="return confirm('{{ __('Are you sure you want to cancel?') }}')" class="btn btn-sm btn-outline-danger rounded-pill px-3">{{ __('Cancel') }}</a>
                                                        @endif
                                                        @if($order->order_status == 'Delivered')
                                                            <a href="{{ route('user.order.invoice', $order->id) }}#items" class="btn btn-sm btn-outline-warning rounded-pill px-3">{{ __('Return') }}</a>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
        
        .transition-hover {
            transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s ease;
        }
        .transition-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
        
        .icon-box i {
            transition: transform 0.3s ease;
        }
        .transition-hover:hover .icon-box i {
            transform: scale(1.1);
        }
        
        .letter-spacing-1 {
            letter-spacing: 1px;
        }

        .hover-primary:hover {
            color: var(--brand-primary) !important;
        }
    </style>
@endsection
