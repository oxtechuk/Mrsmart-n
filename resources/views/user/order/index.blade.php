@extends('master.front')
@section('title')
    {{__('Orders')}}
@endsection

@section('content')
    <!-- Premium Page Title Section -->
    <div class="page-title py-5 position-relative bg-white" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                     <h1 class="h2 mb-2 font-weight-black text-dark text-uppercase" style="letter-spacing: 1px;">
                        <span class="text-primary">{{ __('My') }}</span> {{ __('Orders') }}
                    </h1>
                    <ul class="breadcrumbs d-flex align-items-center list-unstyled p-0 m-0 small font-weight-bold text-uppercase">
                        <li><a href="{{ route('front.index') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Home') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li><a href="{{ route('user.dashboard') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Dashboard') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li class="text-primary">{{ __('Orders') }}</li>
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
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                    <div class="card-header bg-white border-bottom-0 pt-5 px-5 pb-0">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                             <h4 class="card-title mb-0 font-weight-black text-uppercase h5">{{ __('Order History') }}</h4>
                             <span class="badge bg-light text-primary rounded-pill px-3 py-2 font-weight-bold">{{ __('Total:') }} {{$orders->count()}}</span>
                        </div>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" style="vertical-align: middle;">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-4 px-5 border-0 font-weight-black text-uppercase small text-muted">{{__('Order ID')}}</th>
                                        <th class="py-4 border-0 font-weight-black text-uppercase small text-muted">{{__('Date')}}</th>
                                        <th class="py-4 border-0 font-weight-black text-uppercase small text-muted">{{__('Status')}}</th>
                                        <th class="py-4 border-0 font-weight-black text-uppercase small text-muted">{{__('Payment')}}</th>
                                        <th class="py-4 border-0 font-weight-black text-uppercase small text-muted">{{__('Total')}}</th>
                                        <th class="py-4 px-5 border-0 font-weight-black text-uppercase small text-muted text-end">{{__('Action')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $order)
                                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.03);">
                                        <td class="py-4 px-5">
                                            <span class="font-weight-bold text-dark">#{{$order->transaction_number}}</span>
                                        </td>
                                        <td class="py-4">
                                            <span class="text-muted small font-weight-bold">{{$order->created_at->format('M d, Y')}}</span>
                                        </td>
                                        <td class="py-4">
                                            @if($order->order_status == 'Pending')
                                                <span class="badge bg-warning-light text-warning rounded-pill px-3 py-2 text-uppercase extra-small font-weight-bold">{{$order->order_status}}</span>
                                            @elseif($order->order_status == 'In Progress')
                                                <span class="badge bg-info-light text-info rounded-pill px-3 py-2 text-uppercase extra-small font-weight-bold">{{$order->order_status}}</span>
                                            @elseif($order->order_status == 'Delivered')
                                                <span class="badge bg-success-light text-success rounded-pill px-3 py-2 text-uppercase extra-small font-weight-bold">{{$order->order_status}}</span>
                                            @elseif($order->order_status == 'Returned')
                                                <span class="badge bg-warning-light text-warning rounded-pill px-3 py-2 text-uppercase extra-small font-weight-bold">{{__('Returned')}}</span>
                                            @else
                                                <span class="badge bg-danger-light text-danger rounded-pill px-3 py-2 text-uppercase extra-small font-weight-bold">{{__('Canceled')}}</span>
                                            @endif
                                        </td>
                                        <td class="py-4">
                                            @if($order->payment_status == 'Paid')
                                                <span class="text-success font-weight-bold small"><i class="fas fa-check-circle mr-1"></i> {{$order->payment_status}}</span>
                                            @else
                                                <span class="text-danger font-weight-bold small"><i class="fas fa-times-circle mr-1"></i> {{$order->payment_status}}</span>
                                            @endif
                                        </td>
                                        <td class="py-4">
                                            <span class="font-weight-black text-dark">
                                                @if ($setting->currency_direction == 1)
                                                    {{$order->currency_sign}}{{PriceHelper::OrderTotal($order)}}
                                                @else
                                                    {{PriceHelper::OrderTotal($order)}}{{$order->currency_sign}}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="py-4 px-5 text-end">
                                            <a href="{{route('user.order.invoice',$order->id)}}" class="btn btn-outline-primary btn-sm rounded-pill px-4 font-weight-bold hover-scale shadow-sm">
                                                {{__('Details')}}
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="d-flex flex-column align-items-center justify-content-center">
                                                <div class="icon-box bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                    <i class="fas fa-shopping-basket text-muted" style="font-size: 2rem; opacity: 0.5;"></i>
                                                </div>
                                                <h5 class="font-weight-bold text-muted">{{ __('No orders found!') }}</h5>
                                                <a href="{{ route('front.shop') }}" class="btn btn-primary rounded-pill px-4 font-weight-bold mt-2 hover-scale shadow-sm">{{ __('Start Shopping') }}</a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-scale {
            transition: transform 0.2s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
        .bg-warning-light { background-color: rgba(255, 193, 7, 0.1); }
        .bg-info-light { background-color: rgba(23, 162, 184, 0.1); }
        .bg-success-light { background-color: rgba(40, 167, 69, 0.1); }
        .bg-danger-light { background-color: rgba(220, 53, 69, 0.1); }
        
        .extra-small { font-size: 10px; }
        
        .table-hover tbody tr:hover {
            background-color: rgba(var(--brand-primary-rgb), 0.02) !important;
        }

        .hover-primary:hover {
            color: var(--brand-primary) !important;
        }
    </style>
@endsection

