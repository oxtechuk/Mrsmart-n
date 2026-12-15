@extends('master.front')

@section('title')
    {{ __('Billing & Checkout') }}
@endsection

@section('content')


<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #c84914 0%, #ee0979 100%);
        --glass-bg: rgba(255, 255, 255, 0.95);
        --premium-shadow: 0 20px 40px rgba(0,0,0,0.1);
        --transition-base: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    body {
        font-family: 'Outfit', sans-serif !important;
        background: #f4f7f6;
    }

    /* Premium Header Matching Homepage */
    .premium-header {
        background: #1a1a1a;
        padding: 80px 0 120px;
        position: relative;
        overflow: hidden;
        text-align: center;
    }

    .premium-header::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ff6a00" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        opacity: 0.2;
    }

    .header-content {
        position: relative;
        z-index: 2;
        animation: fadeInUp 0.8s ease-out;
    }

    .header-content h1 {
        font-weight: 800;
        letter-spacing: -1px;
        text-transform: uppercase;
        color: white;
        margin-bottom: 10px;
    }

    /* Floating Shapes Animation */
    .shape {
        position: absolute;
        border-radius: 50%;
        filter: blur(40px);
        z-index: 1;
        opacity: 0.4;
    }
    .shape-1 { width: 200px; height: 200px; background: #c84914; top: -50px; left: -50px; animation: float 10s infinite alternate; }
    .shape-2 { width: 150px; height: 150px; background: #ee0979; bottom: -30px; right: -30px; animation: float 12s infinite alternate-reverse; }

    /* Main Container */
    .main-wrap {
        margin-top: -80px;
        position: relative;
        z-index: 5;
        padding-bottom: 100px;
    }

    .glass-card {
        background: var(--glass-bg);
        border-radius: 24px;
        border: 1px solid rgba(255,255,255,0.4);
        box-shadow: var(--premium-shadow);
        backdrop-filter: blur(10px);
        overflow: hidden;
        transition: var(--transition-base);
        animation: fadeInUp 0.8s ease-out both;
    }

    .card-title-premium {
        background: #f8f9fa;
        padding: 25px 35px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .card-title-premium h5 {
        margin: 0;
        font-weight: 800;
        color: #222;
        text-transform: uppercase;
        font-size: 1rem;
        letter-spacing: 1px;
    }

    /* Input Styling */
    .input-group-premium {
        margin-bottom: 25px;
        position: relative;
    }

    .input-group-premium label {
        display: block;
        font-weight: 600;
        color: #444;
        margin-bottom: 10px;
        font-size: 0.9rem;
    }

    .input-field-wrap {
        position: relative;
    }

    .input-field-wrap input, .input-field-wrap select {
        width: 100%;
        height: 55px;
        padding: 10px 20px 10px 50px;
        border: 2px solid #f0f0f0;
        border-radius: 12px;
        font-weight: 500;
        transition: var(--transition-base);
    }

    .input-field-wrap i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #c84914;
        font-size: 1.1rem;
    }

    .input-field-wrap input:focus {
        border-color: #c84914;
        outline: none;
        box-shadow: 0 5px 15px rgba(255,106,0,0.1);
    }

    /* Payment Option Card */
    .payment-card-premium {
        border: 2px solid #f0f0f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: var(--transition-base);
        background: white;
    }

    .payment-card-premium:hover {
        border-color: #c84914;
        transform: scale(1.02);
    }

    .payment-card-premium.active {
        border-color: #c84914;
        background: #fff9f5;
        box-shadow: 0 10px 20px rgba(255,106,0,0.05);
    }

    .payment-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .payment-logo-wrap {
        width: 60px;
        display: flex;
        justify-content: center;
    }

    .payment-logo-wrap img {
        max-width: 100%;
        max-height: 30px;
        object-fit: contain;
    }

    /* Order Summary Item */
    .summary-item {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 15px 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .summary-img {
        width: 70px;
        height: 70px;
        border-radius: 14px;
        object-fit: cover;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    /* Place Order Button */
    .btn-place-order {
        background: var(--primary-gradient);
        color: white;
        width: 100%;
        padding: 22px;
        border-radius: 18px;
        border: none;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 1.1rem;
        box-shadow: 0 15px 30px rgba(255,106,0,0.3);
        transition: var(--transition-base);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .btn-place-order:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,106,0,0.4);
        color: white;
    }

    .btn-place-order:active { transform: translateY(0); }

    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes float {
        0% { transform: translate(0, 0); }
        100% { transform: translate(20px, 20px); }
    }

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }

    .card-title-premium div span {
        font-family: 'Outfit', sans-serif;
        font-size: 1.2rem;
    }

    /* Vertical line fix */
    .glass-card {
        position: relative;
    }

</style>

<div class="premium-header">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="container header-content">
        <h1 class="display-4 text-white"><b>{{ __('Secure Checkout') }}</b></h1>
        <p class="text-white-50 lead">{{ __('One simple step to complete your luxury purchase.') }}</p>
    </div>
</div>

@php
    $billing = Session::get('billing_address') ?? [];
@endphp

<div class="container main-wrap">
    <div class="row">
        <!-- Left: Billing Form -->
        <div class="col-lg-7">
            <div class="glass-card mb-4">
                <div class="card-title-premium">
                    <div style="width: 40px; height: 40px; background: #c84914; border-radius: 10px; display: flex; align-items: center; justify-content: center; position: relative; z-index: 2;">
                        <span class="text-white font-weight-bold">1</span>
                    </div>
                    <h5>{{ __('Step 1: Delivery Information') }}</h5>
                </div>
                <div class="p-4 p-md-5" style="border-left: 2px dashed #eee; margin-left: 55px; padding-left: 30px !important;">
                    <form id="checkoutBilling" action="{{ route('front.checkout.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="single_page_checkout" value="1">
                        <input type="hidden" name="shipping_id" id="hidden_shipping_id" value="{{ DB::table('shipping_services')->whereStatus(1)->first()->id ?? '' }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group-premium">
                                    <label>{{ __('First Name') }} *</label>
                                    <div class="input-field-wrap">
                                        <i class="fas fa-user"></i>
                                        <input type="text" name="bill_first_name" value="{{ $user->first_name ?? ($billing['bill_first_name'] ?? '') }}" required placeholder="e.g. John" autocomplete="given-name">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group-premium">
                                    <label>{{ __('Last Name') }} *</label>
                                    <div class="input-field-wrap">
                                        <i class="fas fa-user"></i>
                                        <input type="text" name="bill_last_name" value="{{ $user->last_name ?? ($billing['bill_last_name'] ?? '') }}" required placeholder="e.g. Doe" autocomplete="family-name">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group-premium">
                                    <label>{{ __('Email Address') }} *</label>
                                    <div class="input-field-wrap">
                                        <i class="fas fa-envelope"></i>
                                        <input type="email" name="bill_email" value="{{ $user->email ?? ($billing['bill_email'] ?? '') }}" required placeholder="john@example.com" autocomplete="email">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group-premium">
                                    <label>{{ __('Phone Number') }} *</label>
                                    <div class="input-field-wrap">
                                        <i class="fas fa-phone"></i>
                                        <input type="text" name="bill_phone" value="{{ $user->phone ?? ($billing['bill_phone'] ?? '') }}" required placeholder="+971 00 000 0000" autocomplete="tel">
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (PriceHelper::CheckDigital())
                            <div class="input-group-premium">
                                <label>{{ __('Street Address') }} *</label>
                                <div class="input-field-wrap">
                                    <i class="fas fa-home"></i>
                                    <input type="text" name="bill_address1" value="{{ $user->bill_address1 ?? ($billing['bill_address1'] ?? '') }}" required placeholder="Street name and house number" autocomplete="address-line1">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group-premium">
                                    <label>{{ __('City') }} *</label>
                                    <div class="input-field-wrap">
                                        <i class="fas fa-city"></i>
                                        <select class="form-control" name="bill_city" required style="padding-left: 50px;">
                                            <option value="">{{ __('Choose city') }}</option>
                                            @php
                                                $emirates = ['Abu Dhabi', 'Dubai', 'Sharjah', 'Ajman', 'Umm Al Quwain', 'Ras Al Khaimah', 'Fujairah'];
                                            @endphp
                                            @foreach($emirates as $emirate)
                                                <option value="{{ $emirate }}" {{ (isset($user) && $user->bill_city == $emirate) || (isset($billing['bill_city']) && $billing['bill_city'] == $emirate) ? 'selected' : '' }}>{{ __($emirate) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group-premium">
                                        <label>{{ __('Postcode / ZIP') }} *</label>
                                        <div class="input-field-wrap">
                                            <i class="fas fa-mail-bulk"></i>
                                            <input type="text" name="bill_zip" value="{{ $user->bill_zip ?? ($billing['bill_zip'] ?? '') }}" required placeholder="12345" autocomplete="postal-code">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="input-group-premium">
                                <label>{{ __('Country') }} *</label>
                                <div class="input-field-wrap">
                                    <i class="fas fa-globe" style="z-index: 5;"></i>
                                    @php
                                        $selected_country = $user->bill_country ?? ($billing['bill_country'] ?? '');
                                    @endphp
                                    <select name="bill_country" required style="padding-left: 50px;" autocomplete="country-name">
                                        @php
                                            $countries = \Illuminate\Support\Facades\Schema::hasTable('countries')
                                                ? DB::table('countries')->where('name', 'United Arab Emirates')->get()
                                                : collect([(object)['name' => 'United Arab Emirates']]);
                                            if ($countries->isEmpty()) {
                                                $countries = collect([(object)['name' => 'United Arab Emirates']]);
                                            }
                                        @endphp
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->name }}" selected>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="input-group-premium mt-4">
                                <label>{{ __('Shipping Method') }} *</label>
                                <div class="payment-methods-grid">
                                    @php
                                        $shipping_methods = DB::table('shipping_services')->whereStatus(1)->get();
                                    @endphp
                                    @foreach ($shipping_methods as $shipping)
                                        <div class="shipping-method-card {{ $loop->first ? 'active' : '' }}" onclick="selectShipping(this, 'shipping_{{ $shipping->id }}', '{{ $shipping->id }}')">
                                            <div class="shipping-info">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="shipping_{{ $shipping->id }}" name="shipping_id" value="{{ $shipping->id }}" class="custom-control-input shipping-radio" data-price="{{ $shipping->price }}" {{ $loop->first ? 'checked' : '' }}>
                                                    <label class="custom-control-label h6 mb-0" for="shipping_{{ $shipping->id }}">{{ $shipping->title }}</label>
                                                </div>
                                            </div>
                                            <div class="font-weight-bold text-primary">
                                                {{ PriceHelper::setCurrencyPrice($shipping->price) }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <input type="hidden" name="shipping_id" value="0">
                        @endif

                        <div class="custom-control custom-checkbox mt-4 p-3 rounded" style="background: rgba(255,106,0,0.05); border-left: 4px solid #c84914;">
                            <input class="custom-control-input" type="checkbox" id="same_address" name="same_ship_address" {{ Session::has('shipping_address') ? 'checked' : '' }}>
                            <label class="custom-control-label h6 mb-0 ml-2" for="same_address" style="cursor: pointer;">{{ __('Ship to billing address?') }}</label>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right: Summary & Payment -->
        <div class="col-lg-5">
            <div class="glass-card delay-1 mb-4">
                <div class="card-title-premium">
                    <div style="width: 40px; height: 40px; background: #ee0979; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-shopping-bag text-white"></i>
                    </div>
                    <h5>{{ __('Your Selection') }}</h5>
                </div>
                <div class="p-4">
                    @foreach ($cart as $item)
                    <div class="summary-item">
                        <img src="{{ asset('storage/images/' . $item['photo']) }}" alt="{{ $item['name'] }}" class="summary-img" onerror="this.onerror=null;this.src='{{ asset('storage/images/placeholder.png') }}'">
                        <div class="flex-grow-1">
                            <h6 class="mb-1 font-weight-bold" style="font-size: 0.95rem;">{{ Str::limit($item['name'], 45) }}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge badge-pill badge-light text-muted">× {{ $item['qty'] }}</span>
                                <span class="font-weight-bold text-primary">{{ PriceHelper::setCurrencyPrice($item['main_price'] * $item['qty']) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="mt-4 pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ __('Subtotal') }}</span>
                            <span class="font-weight-600">{{ PriceHelper::setCurrencyPrice($cart_total) }}</span>
                        </div>
                        @if ($tax > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ __('Calculated Tax') }}</span>
                            <span class="text-danger font-weight-600">+ {{ PriceHelper::setCurrencyPrice($tax) }}</span>
                        </div>
                        @endif
                        @if ($discount)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ __('Discount Applied') }}</span>
                            <span class="text-success font-weight-600">- {{ PriceHelper::setCurrencyPrice($discount['discount']) }}</span>
                        </div>
                        @endif

                        <div class="mt-4 p-4 rounded-xl d-flex justify-content-between align-items-center" style="background: #1a1a1a; color: white; border-radius: 20px;">
                            <h5 class="mb-0 font-weight-bold">{{ __('Total') }}</h5>
                            <h4 class="mb-0 font-weight-bold text-primary grand_total_set" data-total="{{ $grand_total }}">
                                {{ PriceHelper::setCurrencyPrice($grand_total) }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card delay-2">
                <div class="card-title-premium" style="background: #222;">
                    <div style="width: 40px; height: 40px; background: #warning; border-radius: 10px; display: flex; align-items: center; justify-content: center; position: relative; z-index: 2; background: #ffc107;">
                        <span class="text-dark font-weight-bold">2</span>
                    </div>
                    <h5 class="text-white">{{ __('Step 2: Payment Method') }}</h5>
                </div>
                <div class="p-4">
                    @php
                        $gateways = [
                            ['id' => 'cod', 'name' => __('Cash On Delivery'), 'route' => route('front.checkout.submit'), 'method' => 'Cash On Delivery', 'logo' => 'https://cdn-icons-png.flaticon.com/512/2331/2331941.png'],
                            ['id' => 'stripe', 'name' => __('Credit Card / Stripe'), 'route' => route('front.checkout.submit'), 'method' => 'Stripe', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg'],
                            ['id' => 'tabby', 'name' => __('Tabby - Pay Later'), 'route' => route('front.tabby.submit'), 'method' => 'Tabby', 'logo' => 'https://cdn.tabby.ai/assets/logos/tabby-badge.svg'],
                            ['id' => 'tamara', 'name' => __('Tamara - Split Pay'), 'route' => route('front.tamara.submit'), 'method' => 'Tamara', 'logo' => 'https://cdn.tamara.co/assets/svg/tamara-logo-badge-en.svg'],
                        ];
                    @endphp

                    <div class="payment-methods-grid">
                        @foreach ($gateways as $gateway)
                            @php $paymentSetting = App\Models\PaymentSetting::whereUniqueKeyword($gateway['id'])->first(); @endphp
                            @if ($paymentSetting && $paymentSetting->status == 1)
                                <div class="payment-card-premium" onclick="selectPayment(this, 'payment_{{ $gateway['id'] }}')">
                                    <div class="payment-info">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="payment_{{ $gateway['id'] }}" name="payment_method" value="{{ $gateway['method'] }}" class="custom-control-input payment-radio" data-route="{{ $gateway['route'] }}">
                                            <span class="custom-control-label h6 mb-0">{{ $gateway['name'] }}</span>
                                        </div>
                                    </div>
                                    <div class="payment-logo-wrap">
                                        <img src="{{ $gateway['logo'] }}" alt="{{ $gateway['name'] }}" onerror="this.onerror=null;this.src='{{ asset('storage/images/' . $paymentSetting->photo) }}'">
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if ($setting->is_privacy_trams == 1)
                    <div class="custom-control custom-checkbox my-4">
                        <input class="custom-control-input" type="checkbox" id="trams__condition">
                        <label class="custom-control-label small" for="trams__condition">
                            {{ __('I accept the') }} <a href="{{ $setting->terms_link }}">{{ __('Terms & Conditions') }}</a> {{ __('and confirm my order.') }}
                        </label>
                    </div>
                    @endif

                    <button id="placeOrderBtn" class="btn-place-order">
                        {{ __('Confirm Order') }} <i class="fas fa-chevron-right ml-2" style="font-size: 0.9rem;"></i>
                    </button>
                    
                    <div class="d-flex align-items-center justify-content-center mt-4 gap-3 opacity-50">
                        <i class="fas fa-lock text-success"></i>
                        <span class="small font-weight-bold">SECURE SSL CHECKOUT</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('includes.checkout_modal')

<form id="paymentForm" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="payment_method">
    <input type="hidden" name="single_page_checkout" value="1">
</form>

<script>
    function selectShipping(element, radioId, shippingId) {
        document.getElementById(radioId).click();
        document.querySelectorAll('.shipping-method-card').forEach(c => c.classList.remove('active'));
        element.classList.add('active');
        document.getElementById('hidden_shipping_id').value = shippingId;
        updateGrandTotal();
    }

    function updateGrandTotal() {
        var grandTotalEl = document.querySelector('.grand_total_set');
        if (!grandTotalEl) return;

        var baseTotal = parseFloat(grandTotalEl.getAttribute('data-total')) || 0;
        var selectedShipping = document.querySelector('.shipping-radio:checked');
        var shippingPrice = selectedShipping ? parseFloat(selectedShipping.getAttribute('data-price')) || 0 : 0;

        var currencyRate = parseFloat('{{ PriceHelper::setCurrencyValue() }}') || 1;
        var currencySign = '{{ PriceHelper::setCurrencySign() }}';
        var currencyDir = {{ $setting->currency_direction ?? 1 }};
        var newTotal = (baseTotal + shippingPrice) * currencyRate;
        var formatted = newTotal.toFixed(2);

        grandTotalEl.innerText = currencyDir == 1 ? currencySign + formatted : formatted + currencySign;
    }

    function selectPayment(element, radioId) {
        document.getElementById(radioId).click();
        document.querySelectorAll('.payment-card-premium').forEach(c => c.classList.remove('active'));
        element.classList.add('active');
    }

    $(document).ready(function() {
        // Initialize the grand total with the default selected shipping method
        updateGrandTotal();

        $('#placeOrderBtn').click(function(e) {
            e.preventDefault();
            let selectedPayment = $('.payment-radio:checked');
            if(selectedPayment.length == 0) {
                Swal.fire({ icon: 'warning', title: 'Payment Method', text: 'Please select how you want to pay.' });
                return;
            }

            let billingForm = $('#checkoutBilling');
            if(!billingForm[0].checkValidity()) {
                billingForm[0].reportValidity();
                return;
            }

            $(this).prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin mr-2"></i> {{ __("Securing Order...") }}');

            // Save Address then Submit Payment
            $.ajax({
                url: billingForm.attr('action'),
                method: 'POST',
                data: billingForm.serialize(),
                success: function() {
                    // Update modal IDs first
                    let shippingId = $('#hidden_shipping_id').val();
                    $('.shipping_id_setup').val(shippingId);
                    
                    // Identify target modal
                    let modalId = selectedPayment.attr('id').replace('payment_', '');
                    let $modal = $(`#${modalId}`);
                    let $modalForm = $modal.find('form');
                    
                    // Copy all fields from billing form to the modal form
                    $('#checkoutBilling input, #checkoutBilling select').each(function() {
                        let name = $(this).attr('name');
                        if (name && name !== '_token' && name !== 'shipping_id') {
                            // Remove existing hidden field with same name in modal if exists to avoid duplicates
                            $modalForm.find(`input[name="${name}"]`).remove();
                            // Append new hidden field
                            $('<input>').attr({
                                type: 'hidden',
                                name: name,
                                value: $(this).val()
                            }).appendTo($modalForm);
                        }
                    });
                    
                    // Show modal
                    $modal.modal('show');
                    
                    // Reset button state
                    $('#placeOrderBtn').prop('disabled', false).html('{{ __("Confirm Order") }} <i class="fas fa-chevron-right ml-2"></i>');
                },
                error: function(xhr) {
                    $('#placeOrderBtn').prop('disabled', false).html('{{ __("Confirm Order") }} <i class="fas fa-chevron-right ml-2"></i>');
                    if(xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = "";
                        $.each(errors, function(key, value) {
                            errorMsg += value[0] + "\n";
                        });
                        Swal.fire({ icon: 'error', title: 'Validation Error', text: errorMsg });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please check your information.' });
                    }
                }
            });
        });

        @if(Session::has('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ Session::get('error') }}",
            });
        @endif
        
        @if(Session::has('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ Session::get('success') }}",
            });
        @endif
    });
</script>
@endsection
