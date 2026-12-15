{{-- 
    @php
    use App\Helpers\PriceHelper;
    @endphp
--}}
@extends('master.front')
@section('title')
    {{ __('Payment') }}
@endsection
@section('content')
    <!-- Premium Page Title with Gradient -->
    <div class="page-title position-relative overflow-hidden py-5" style="background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.95) 0%, rgba(var(--brand-secondary-rgb), 0.95) 100%); min-height: 250px;">
        <!-- Decorative Background -->
        <div class="position-absolute w-100 h-100" style="top: 0; left: 0; opacity: 0.1; background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.4"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        
        <!-- Floating Shapes -->
        <div class="position-absolute" style="top: 20%; left: 10%; width: 80px; height: 80px; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);"></div>
        <div class="position-absolute" style="top: 60%; right: 15%; width: 120px; height: 120px; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);"></div>
        
        <div class="container position-relative z-index-1">
            <div class="breadcrumbs-wrapper mb-3">
                <ul class="breadcrumbs d-flex align-items-center list-unstyled p-0 m-0">
                    <li>
                        <a href="{{ route('front.index') }}" class="text-white text-decoration-none opacity-75" style="transition: opacity 0.3s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.75'">
                            <i class="fas fa-home mr-2"></i>{{ __('Home') }}
                        </a>
                        <span class="mx-3 text-white opacity-50">/</span>
                    </li>
                    <li class="text-white font-weight-bold">{{ __('Checkout') }}</li>
                </ul>
            </div>
            <h1 class="display-4 mb-2 text-white font-weight-black text-uppercase" style="letter-spacing: 2px; text-shadow: 0 4px 8px rgba(0,0,0,0.2);">
                <i class="fas fa-credit-card mr-3"></i>{{ __('Checkout') }}
            </h1>
            <p class="text-white mb-0 opacity-90" style="font-size: 1.15rem;">
                {{ __('Review your order and complete payment') }}
            </p>
        </div>
    </div>

    <!-- Page Content -->
    <div class="container padding-bottom-3x mb-5" style="margin-top: -50px;">
        <div class="row">
            <!-- Main Content -->
            <div class="col-xl-9 col-lg-8">
                <!-- Progress Steps with Premium Design -->
                <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-body p-4">
                        <div class="checkout-steps d-flex justify-content-between align-items-center flex-wrap">
                            @php
                                $steps = [
                                    ['number' => 1, 'title' => __('Invoice'), 'icon' => 'fas fa-user', 'route' => 'front.checkout.billing', 'active' => false],
                                    ['number' => 2, 'title' => __('Shipping'), 'icon' => 'fas fa-truck', 'route' => 'front.checkout.shipping', 'active' => false],
                                    ['number' => 3, 'title' => __('Payment'), 'icon' => 'fas fa-credit-card', 'route' => 'front.checkout.payment', 'active' => true],
                                ];
                            @endphp
                            
                            @foreach($steps as $index => $step)
                                <div class="step-item flex-grow-1 text-center position-relative" style="z-index: {{ 10 - $index }};">
                                    <a href="{{ route($step['route']) }}" class="text-decoration-none d-block">
                                        <div class="step-icon-wrapper mx-auto mb-2 d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px; border-radius: 50%; {{ $step['active'] ? 'background: linear-gradient(135deg, var(--brand-primary) 0%, #c84914 100%); box-shadow: 0 5px 20px rgba(var(--brand-primary-rgb), 0.4);' : 'background: #e9ecef;' }} transition: all 0.3s ease;">
                                            <i class="{{ $step['icon'] }} {{ $step['active'] ? 'text-white' : 'text-muted' }}" style="font-size: 1.5rem;"></i>
                                        </div>
                                        <h6 class="mb-0 {{ $step['active'] ? 'text-primary font-weight-bold' : 'text-muted' }}" style="font-size: 0.9rem;">
                                            {{ $step['number'] }}. {{ $step['title'] }}
                                        </h6>
                                    </a>
                                    @if($index < count($steps) - 1)
                                        <div class="step-connector position-absolute" style="top: 30px; left: 60%; width: 80%; height: 3px; background: {{ $step['active'] ? 'linear-gradient(90deg, var(--brand-primary), #e9ecef)' : '#e9ecef' }}; z-index: -1;"></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Review Card -->
                <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px;">
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.08) 0%, rgba(var(--brand-primary-rgb), 0.03) 100%);">
                        <h5 class="mb-0 font-weight-black text-uppercase" style="letter-spacing: 1px;">
                            <i class="fas fa-clipboard-list text-primary mr-2"></i>{{ __('Review Your Order') }}
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $ship = Session::get('shipping_address');
                            $bill = Session::get('billing_address');
                        @endphp
                        
                        <div class="row">
                            <!-- Invoice Address -->
                            <div class="col-md-6 mb-4">
                                <div class="address-card p-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; border-left: 4px solid var(--brand-primary);">
                                    <h6 class="font-weight-bold mb-3 text-uppercase" style="color: var(--brand-primary); letter-spacing: 0.5px;">
                                        <i class="fas fa-file-invoice mr-2"></i>{{ __('Invoice Address') }}
                                    </h6>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2">
                                            <i class="fas fa-user text-primary mr-2"></i>
                                            <strong>{{ $ship['ship_first_name'] }} {{ $ship['ship_last_name'] }}</strong>
                                        </li>
                                        @if (PriceHelper::CheckDigital())
                                            <li class="mb-2">
                                                <i class="fas fa-map-marker-alt text-primary mr-2"></i>
                                                {{ $ship['ship_address1'] }} {{ @$ship['ship_address2'] }}
                                            </li>
                                        @endif
                                        <li class="mb-2">
                                            <i class="fas fa-phone text-primary mr-2"></i>
                                            {{ $ship['ship_phone'] }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Shipping Address -->
                            <div class="col-md-6 mb-4">
                                <div class="address-card p-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; border-left: 4px solid #28a745;">
                                    <h6 class="font-weight-bold mb-3 text-uppercase" style="color: #28a745; letter-spacing: 0.5px;">
                                        <i class="fas fa-shipping-fast mr-2"></i>{{ __('Shipping Address') }}
                                    </h6>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2">
                                            <i class="fas fa-user text-success mr-2"></i>
                                            <strong>{{ $bill['bill_first_name'] }} {{ $bill['bill_last_name'] }}</strong>
                                        </li>
                                        @if (PriceHelper::CheckDigital())
                                            <li class="mb-2">
                                                <i class="fas fa-map-marker-alt text-success mr-2"></i>
                                                {{ $ship['ship_address1'] }} {{ @$ship['ship_address2'] }}
                                            </li>
                                        @endif
                                        <li class="mb-2">
                                            <i class="fas fa-phone text-success mr-2"></i>
                                            {{ $bill['bill_phone'] }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        @if (PriceHelper::CheckDigital() == true)
                            <!-- Shipping Options -->
                            <div class="mt-4">
                                <h6 class="font-weight-black mb-3 text-uppercase" style="letter-spacing: 1px;">
                                    <i class="fas fa-truck text-primary mr-2"></i>{{ __('Shipping Options') }}
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        @php
                                            $shipping_services = \Illuminate\Support\Facades\Schema::hasTable('shipping_services')
                                                ? DB::table('shipping_services')->whereStatus(1)->get()
                                                : collect();
                                        @endphp
                                        
                                        <label class="text-muted small font-weight-bold text-uppercase mb-2 d-block" style="letter-spacing: 0.5px;">
                                            <i class="fas fa-shipping-fast me-1"></i>{{ __('Shipping Method') }}
                                        </label>
                                        <select name="shipping_id" class="form-select form-control w-100" id="shipping_id_select" required 
                                                style="border-radius: 12px; border: 2px solid #e9ecef; font-weight: 600; min-height: 48px; padding: 10px 14px; font-size: 14px;">
                                            <option value="" selected disabled>{{ __('Select Shipping Method') }}</option>
                                            @foreach ($shipping_services as $shipping)
                                                @if (isset($shipping->is_condition) && $shipping->is_condition == 1)
                                                    @if ($shipping->minimum_price <= $cart_total)
                                                        <option value="{{ $shipping->id }}" data-href="{{ route('front.shipping.setup') }}">
                                                            {{ $shipping->title }} ({{ $shipping->price > 0 ? PriceHelper::setCurrencyPrice($shipping->price) : __('Free') }})
                                                        </option>
                                                    @endif
                                                @else
                                                    <option value="{{ $shipping->id }}" data-href="{{ route('front.shipping.setup') }}">
                                                        {{ $shipping->title }} ({{ $shipping->price > 0 ? PriceHelper::setCurrencyPrice($shipping->price) : __('Free') }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <small class="text-primary shipping_message mt-2 d-block">
                                            <i class="fas fa-info-circle me-1"></i>{{ __('Please select shipping method') }}
                                        </small>
                                        @error('shipping_id')
                                            <p class="text-danger shipping_message mt-2"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        @if (\Illuminate\Support\Facades\Schema::hasTable('states') && DB::table('states')->whereStatus(1)->count() > 0)
                                            <label class="text-muted small font-weight-bold text-uppercase mb-2 d-block" style="letter-spacing: 0.5px;">
                                                <i class="fas fa-map-marked-alt me-1"></i>{{ __('Shipping State') }}
                                            </label>
                                            <select name="state_id" class="form-select form-control w-100" id="state_id_select" required
                                                    style="border-radius: 12px; border: 2px solid #e9ecef; font-weight: 600; min-height: 48px; padding: 10px 14px; font-size: 14px;">
                                                <option value="" selected disabled>{{ __('Select Shipping State') }}</option>
                                                @foreach (DB::table('states')->whereStatus(1)->get() as $state)
                                                    <option value="{{ $state->id }}" data-href="{{ route('front.state.setup') }}"
                                                            {{ Auth::check() && Auth::user()->state_id == $state->id ? 'selected' : '' }}>
                                                        {{ $state->name }}
                                                        @if ($state->type == 'fixed')
                                                            ({{ PriceHelper::setCurrencyPrice($state->price) }})
                                                        @else
                                                            ({{ $state->price }}%)
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-primary state_message mt-2 d-block">
                                                <i class="fas fa-info-circle me-1"></i>{{ __('Please select shipping state') }}
                                            </small>
                                            @error('state_id')
                                                <p class="text-danger state_message mt-2"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</p>
                                            @enderror
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payment Methods Card -->
                <div class="card border-0 shadow-xl" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, var(--brand-primary) 0%, rgba(var(--brand-primary-rgb), 0.8) 100%);">
                        <h5 class="mb-0 text-white font-weight-black text-uppercase" style="letter-spacing: 1px;">
                            <i class="fas fa-wallet mr-2"></i>{{ __('Select Payment Method') }}
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $gateways = DB::table('payment_settings')->whereStatus(1)->get();
                        @endphp
                        
                        <div class="row">
                            @foreach ($gateways as $gateway)
                                @php
                                    $shouldShow = PriceHelper::CheckDigitalPaymentGateway() 
                                        ? $gateway->unique_keyword != 'cod' && $gateway->unique_keyword != 'paypal'
                                        : $gateway->unique_keyword != 'paypal';
                                @endphp
                                
                                @if($shouldShow)
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        <a href="#" class="payment-method-card text-decoration-none d-block h-100" 
                                           data-bs-toggle="modal" data-bs-target="#{{ $gateway->unique_keyword }}"
                                           style="transition: all 0.3s ease;">
                                            <div class="card border-0 shadow-sm h-100" 
                                                 style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;"
                                                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.15)'"
                                                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.1)'">
                                                <!-- Payment Gateway Image -->
                                                <div class="payment-image-wrapper p-4 text-center" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 150px; display: flex; align-items: center; justify-content: center;">
                                                    @php
                                                        $hasGatewayPhoto = !empty($gateway->photo) && file_exists(public_path('storage/images/' . $gateway->photo));
                                                        $gatewayIcon = match($gateway->unique_keyword) {
                                                            'cod' => 'fas fa-money-bill-wave',
                                                            'bank' => 'fas fa-university',
                                                            'stripe' => 'fab fa-cc-stripe',
                                                            'paypal' => 'fab fa-paypal',
                                                            'tabby', 'tamara' => 'fas fa-calendar-check',
                                                            default => 'fas fa-credit-card',
                                                        };
                                                    @endphp
                                                    @if($hasGatewayPhoto)
                                                        <img src="{{ url('/storage/images/' . $gateway->photo) }}"
                                                             alt="{{ $gateway->name }}"
                                                             title="{{ $gateway->name }}"
                                                             class="img-fluid"
                                                             style="max-height: 80px; max-width: 100%; object-fit: contain;">
                                                    @else
                                                        <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm"
                                                             style="width: 76px; height: 76px; background: #fff; color: var(--brand-primary);">
                                                            <i class="{{ $gatewayIcon }}" style="font-size: 32px;"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <!-- Payment Gateway Name -->
                                                <div class="card-body text-center p-3" style="background: white;">
                                                    <h6 class="mb-0 font-weight-bold" style="color: #333;">{{ $gateway->name }}</h6>
                                                    <p class="text-muted small mb-0 mt-1">
                                                        <i class="fas fa-shield-alt text-success mr-1"></i>{{ __('Secure Payment') }}
                                                    </p>
                                                </div>
                                                <!-- Hover Accent Bar -->
                                                <div class="accent-bar" style="height: 4px; background: linear-gradient(90deg, var(--brand-primary) 0%, #c84914 100%); transform: scaleX(0); transition: transform 0.3s ease;"></div>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        
                        <!-- Secure Payment Badge -->
                        <div class="text-center mt-4 pt-4 border-top">
                            <div class="d-inline-flex align-items-center px-4 py-2" style="background: rgba(40, 167, 69, 0.1); border-radius: 50px;">
                                <i class="fas fa-lock text-success mr-2" style="font-size: 1.2rem;"></i>
                                <span class="text-success font-weight-bold">{{ __('256-bit SSL Encrypted Payment') }}</span>
                            </div>
                            <p class="text-muted small mt-3 mb-0">{{ __('Your payment information is secure and encrypted') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-4">
                @include('includes.checkout_sitebar', $cart)
            </div>
        </div>
    </div>

    @include('includes.checkout_modal')

@section('script')
<script>
    $(document).ready(function() {
        // Function to sync hidden inputs
        function syncHiddenInputs() {
            var shipping_id = $('#shipping_id_select').val();
            var state_id = $('#state_id_select').val();
            
            if(shipping_id) {
                $('.shipping_id_setup').val(shipping_id);
            }
            if(state_id) {
                $('.state_id_setup').val(state_id);
            }
        }

        // Run on load
        syncHiddenInputs();

        // Run on change
        $('#shipping_id_select, #state_id_select').on('change', function() {
            syncHiddenInputs();
        });
        
        // Payment card hover effects
        $('.payment-method-card').hover(
            function() {
                $(this).find('.accent-bar').css('transform', 'scaleX(1)');
            },
            function() {
                $(this).find('.accent-bar').css('transform', 'scaleX(0)');
            }
        );
    });
</script>
@endsection

<style>
.z-index-1 {
    z-index: 1;
}
.payment-method-card:hover .card {
    border-color: var(--brand-primary) !important;
}
</style>
@endsection
