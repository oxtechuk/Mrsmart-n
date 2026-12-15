@php
    $cart = Session::has('cart') ? Session::get('cart') : [];
    $total = 0;
    $option_price = 0;
    $cartTotal = 0;
@endphp

<div class="row g-4" id="cart_view_load" data-target="{{ route('cart.get.load') }}">
    <!-- Main Cart Content -->
    <div class="col-xl-8 col-lg-8">
        <div class="card border shadow-sm overflow-hidden" style="border-radius: 14px; border-color: #eceef2 !important;">
            <!-- Card Header -->
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-bag-shopping fs-5" style="color: var(--brand-primary);"></i>
                    <h2 class="h5 fw-bold mb-0 text-dark">{{ __('Shopping Cart') }}</h2>
                    <span class="badge rounded-pill ms-1" style="background: rgba(var(--brand-primary-rgb), 0.12); color: var(--brand-primary); font-size: 12px;">
                        {{ count($cart) }} {{ count($cart) === 1 ? __('Item') : __('Items') }}
                    </span>
                </div>
                <a class="btn btn-sm btn-outline-danger px-3 py-1" href="{{ route('front.cart.clear') }}" style="border-radius: 8px; font-weight: 600;">
                    <i class="fa-solid fa-trash-can me-1"></i>{{ __('Clear All') }}
                </a>
            </div>

            <!-- Cart Items -->
            <div class="card-body p-0">
                @foreach ($cart as $key => $item)
                    @php
                        $totalAttributePrice = 0;
                        if (isset($item['attribute']['option_price'])) {
                            foreach ($item['attribute']['option_price'] as $o_price) {
                                $totalAttributePrice += $o_price;
                            }
                        }
                        $unitPrice = $item['main_price'] + $totalAttributePrice;
                        $itemSubtotal = $unitPrice * $item['qty'];
                        $cartTotal += $itemSubtotal;
                    @endphp

                    <div class="cart-item-card p-3 p-md-4 border-bottom">
                        <div class="row align-items-center g-3">
                            <!-- Product Image & Info -->
                            <div class="col-lg-5 col-md-12">
                                <div class="d-flex align-items-center gap-3">
                                    <a href="{{ route('front.product', $item['slug']) }}" class="d-block flex-shrink-0 border rounded-3 overflow-hidden bg-light" style="width: 84px; height: 84px;">
                                        <img src="{{ url('/storage/images/' . $item['photo']) }}"
                                             alt="{{ $item['name'] }}"
                                             class="w-100 h-100"
                                             style="object-fit: contain; padding: 4px;">
                                    </a>

                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="mb-1 fw-bold" style="font-size: 15px; line-height: 1.4;">
                                            <a href="{{ route('front.product', $item['slug']) }}" class="text-dark text-decoration-none hover-brand">
                                                {{ Str::limit($item['name'], 55) }}
                                            </a>
                                        </h6>

                                        @if(isset($item['attribute']['option_name']) && count($item['attribute']['option_name']) > 0)
                                            <div class="d-flex flex-wrap gap-1 mb-2">
                                                @foreach ($item['attribute']['option_name'] as $optionkey => $option_name)
                                                    <span class="badge bg-light text-dark border fw-normal" style="font-size: 11px;">
                                                        {{ $item['attribute']['names'][$optionkey] }}: <strong>{{ $option_name }}</strong>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <a class="remove-from-cart text-danger text-decoration-none d-inline-flex align-items-center gap-1 mt-1"
                                           href="{{ route('front.cart.destroy', $key) }}"
                                           style="font-size: 13px; font-weight: 600;">
                                            <i class="fa-solid fa-xmark"></i>
                                            <span>{{ __('Remove') }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity Controls -->
                            <div class="col-lg-3 col-4 text-center">
                                <div class="text-muted text-uppercase mb-1" style="font-size: 11px; font-weight: 600;">{{ __('Quantity') }}</div>
                                @if ($item['item_type'] == 'normal')
                                    <div class="quantity-controls d-inline-flex align-items-center justify-content-center bg-light border rounded-pill px-2 py-1">
                                        <button type="button"
                                                class="decreaseQtycart cartsubclick btn btn-sm btn-link text-dark p-0 d-flex align-items-center justify-content-center text-decoration-none"
                                                data-id="{{ $key }}"
                                                data-target="{{ PriceHelper::GetItemId($key) }}"
                                                style="width: 28px; height: 28px; border-radius: 50%;">
                                            <i class="fa-solid fa-minus" style="font-size: 11px;"></i>
                                        </button>
                                        <input type="text" disabled
                                               class="qtyValue cartcart-amount bg-transparent border-0 text-center fw-bold mx-1"
                                               value="{{ $item['qty'] }}"
                                               style="width: 32px; font-size: 14px; color: var(--brand-primary);">
                                        <button type="button"
                                                class="increaseQtycart cartaddclick btn btn-sm btn-link text-dark p-0 d-flex align-items-center justify-content-center text-decoration-none"
                                                data-id="{{ $key }}"
                                                data-target="{{ PriceHelper::GetItemId($key) }}"
                                                data-item="{{ isset($item['options_id']) ? implode(',', $item['options_id']) : '' }}"
                                                style="width: 28px; height: 28px; border-radius: 50%;">
                                            <i class="fa-solid fa-plus" style="font-size: 11px;"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="badge bg-info text-white px-2 py-1" style="font-size: 12px;">
                                        <i class="fa-solid fa-download me-1"></i>{{ __('Digital') }}
                                    </span>
                                @endif
                            </div>

                            <!-- Unit Price -->
                            <div class="col-lg-2 col-4 text-center">
                                <div class="text-muted text-uppercase mb-1" style="font-size: 11px; font-weight: 600;">{{ __('Price') }}</div>
                                <div class="fw-semibold text-dark text-nowrap" style="font-size: 14px;">
                                    {{ PriceHelper::setCurrencyPrice($unitPrice) }}
                                </div>
                            </div>

                            <!-- Subtotal -->
                            <div class="col-lg-2 col-4 text-end">
                                <div class="text-muted text-uppercase mb-1" style="font-size: 11px; font-weight: 600;">{{ __('Total') }}</div>
                                <div class="fw-bold text-nowrap" style="font-size: 16px; color: var(--brand-primary);">
                                    {{ PriceHelper::setCurrencyPrice($itemSubtotal) }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Continue Shopping Footer -->
                <div class="p-3 p-md-4 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a class="btn px-4 py-2 fw-semibold continue-shopping-btn"
                       href="{{ route('front.shop') }}"
                       style="border-radius: 10px; border: 1.5px solid var(--brand-primary); color: var(--brand-primary); background: #fff;">
                        <i class="fa-solid fa-arrow-left me-2"></i>{{ __('Continue Shopping') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Summary -->
    <div class="col-xl-4 col-lg-4">
        <div class="sticky-top" style="top: 110px; z-index: 10;">
            <!-- Coupon Card -->
            <div class="card border shadow-sm mb-3 overflow-hidden" style="border-radius: 14px; border-color: #eceef2 !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 42px; height: 42px; border-radius: 10px; background: rgba(var(--brand-primary-rgb), 0.12); color: var(--brand-primary);">
                            <i class="fa-solid fa-tag fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0" style="font-size: 15px;">{{ __('Coupon Code') }}</h5>
                            <p class="text-muted mb-0" style="font-size: 12px;">{{ __('Save more with coupons') }}</p>
                        </div>
                    </div>

                    <form class="coupon-form" method="post" id="coupon_form" action="{{ route('front.promo.submit') }}">
                        @csrf
                        <div class="input-group">
                            <input class="form-control bg-light border"
                                   name="code"
                                   type="text"
                                   placeholder="{{ __('Enter coupon code') }}"
                                   required
                                   style="height: 42px; font-size: 14px; border-radius: 8px 0 0 8px;">
                            <button class="btn text-white px-4 fw-semibold"
                                    type="submit"
                                    style="background: var(--brand-primary); border-radius: 0 8px 8px 0; font-size: 14px;">
                                {{ __('Apply') }}
                            </button>
                        </div>
                    </form>

                    @if(Session::has('coupon'))
                        <div class="mt-3 p-2 px-3 d-flex justify-content-between align-items-center"
                             style="background: rgba(40, 167, 69, 0.08); border-radius: 10px; border-inline-start: 3px solid #28a745;">
                            <div>
                                <span class="text-success fw-bold d-block" style="font-size: 13px;">{{ Session::get('coupon')['code']['title'] }}</span>
                                <span class="text-success" style="font-size: 12px;"><i class="fa-solid fa-circle-check me-1"></i>{{ __('Coupon Applied') }}</span>
                            </div>
                            <a class="btn btn-link btn-sm text-danger p-0"
                               href="{{ route('front.promo.destroy') }}"
                               title="{{ __('Remove Coupon') }}">
                                <i class="fa-solid fa-circle-xmark fs-5"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Summary Card -->
            <div class="card border shadow-sm overflow-hidden" style="border-radius: 14px; border-color: #eceef2 !important;">
                <div class="card-header py-3 px-4 border-0" style="background: var(--brand-primary);">
                    <h4 class="text-white mb-0 h6 fw-bold text-uppercase d-flex align-items-center gap-2" style="letter-spacing: 0.5px;">
                        <i class="fa-solid fa-receipt"></i>
                        <span>{{ __('Order Summary') }}</span>
                    </h4>
                </div>

                <div class="card-body p-4 bg-white">
                    <!-- Subtotal -->
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <span class="text-muted fw-semibold" style="font-size: 14px;">{{ __('Subtotal') }}</span>
                        <span class="fw-bold text-dark text-nowrap" style="font-size: 15px;">{{ PriceHelper::setCurrencyPrice($cartTotal) }}</span>
                    </div>

                    <!-- Discount -->
                    @if(Session::has('coupon'))
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <span class="text-muted fw-semibold" style="font-size: 14px;">
                                <i class="fa-solid fa-tag text-success me-1"></i>{{ __('Discount') }}
                            </span>
                            <span class="fw-bold text-success text-nowrap" style="font-size: 15px;">
                                - {{ PriceHelper::setCurrencyPrice(Session::get('coupon')['discount']) }}
                            </span>
                        </div>
                    @endif

                    <!-- Grand Total -->
                    <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-3"
                         style="background: rgba(var(--brand-primary-rgb), 0.06);">
                        <span class="fw-bold text-dark text-uppercase" style="font-size: 14px;">{{ __('Grand Total') }}</span>
                        <span class="h5 fw-bold mb-0 text-nowrap" style="color: var(--brand-primary);">
                            {{ PriceHelper::setCurrencyPrice($cartTotal - (Session::has('coupon') ? Session::get('coupon')['discount'] : 0)) }}
                        </span>
                    </div>

                    <!-- Checkout Button -->
                    <a class="btn w-100 text-white fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 py-3"
                       href="{{ route('front.checkout.billing') }}"
                       style="border-radius: 10px; background: var(--brand-primary); font-size: 15px; letter-spacing: 0.4px;">
                        <span class="text-uppercase">{{ __('Proceed to Checkout') }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <!-- Security Badges -->
                    <div class="mt-4 pt-3 border-top text-center">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-3 rounded-pill" style="background: rgba(40, 167, 69, 0.1);">
                            <i class="fa-solid fa-shield-halved text-success"></i>
                            <span class="text-success fw-semibold" style="font-size: 12px;">{{ __('Secure Checkout') }}</span>
                        </div>
                        <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
                            <img src="https://img.icons8.com/color/48/000000/visa.png" width="32" alt="Visa">
                            <img src="https://img.icons8.com/color/48/000000/mastercard.png" width="32" alt="Mastercard">
                            <img src="https://img.icons8.com/color/48/000000/paypal.png" width="32" alt="PayPal">
                            <img src="https://img.icons8.com/color/48/000000/amex.png" width="32" alt="Amex">
                        </div>
                        <a href="{{ route('front.page', 'return-policy') }}" class="text-muted text-decoration-none hover-brand" style="font-size: 12px;">
                            <i class="fa-solid fa-rotate me-1"></i>{{ __('Return and Exchange Policy') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-brand:hover {
    color: var(--brand-primary) !important;
}
.continue-shopping-btn:hover {
    background: var(--brand-primary) !important;
    color: #fff !important;
}
.cart-item-card:hover {
    background-color: #fafbfc;
}
</style>
