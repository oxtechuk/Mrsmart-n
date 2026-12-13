@php
    $cart = Session::has('cart') ? Session::get('cart') : [];
    $total = 0;
    $option_price = 0;
    $cartTotal = 0;
@endphp

<div class="row" id="cart_view_load" data-target="{{ route('cart.get.load') }}">
    <!-- Main Cart Content -->
    <div class="col-xl-8 col-lg-8 mb-4">
        <!-- Premium Animated Header Card -->
        <div class="cart-header-banner position-relative overflow-hidden mb-4" style="border-radius: 20px; background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.95) 0%, rgba(var(--brand-secondary-rgb), 0.95) 100%); padding: 2.5rem; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <!-- Decorative Background Elements -->
            <div class="position-absolute" style="top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%); border-radius: 50%;"></div>
            <div class="position-absolute" style="bottom: -30px; left: -30px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); border-radius: 50%;"></div>
            
            <div class="position-relative z-index-1">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div>
                        <h2 class="text-white mb-2 font-weight-black text-uppercase" style="letter-spacing: 1px;">
                            <i class="fas fa-shopping-bag mr-3"></i>{{ __('Shopping Cart') }}
                        </h2>
                        <p class="text-white opacity-90 mb-0" style="font-size: 1.05rem;">
                            {{ count($cart) }} {{ count($cart) === 1 ? __('Item') : __('Items') }} {{ __('in your cart') }}
                        </p>
                    </div>
                    <div>
                        <a class="btn btn-light text-danger px-4 py-2 shadow-sm hover-scale" href="{{ route('front.cart.clear') }}" 
                           style="border-radius: 12px; font-weight: 600;">
                            <i class="fas fa-trash-alt mr-2"></i> {{ __('Clear All') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart Items Card -->
        <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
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
                    
                    <!-- Product Item with Hover Effect -->
                    <div class="cart-item-card position-relative p-4 border-bottom transition-all" 
                         style="transition: all 0.3s ease;"
                         onmouseover="this.style.backgroundColor='#f8f9fa'"
                         onmouseout="this.style.backgroundColor='transparent'">
                        
                        <div class="row align-items-center">
                            <!-- Product Image & Info -->
                            <div class="col-lg-5 col-md-6 mb-3 mb-lg-0">
                                <div class="d-flex align-items-center">
                                    <!-- Product Thumbnail with Overlay Effect -->
                                    <div class="product-thumb position-relative mr-3" 
                                         style="width: 100px; height: 100px; flex-shrink: 0; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                        <a href="{{ route('front.product', $item['slug']) }}" class="d-block h-100">
                                            <img src="{{ url('/storage/images/' . $item['photo']) }}" 
                                                 alt="{{ $item['name'] }}"
                                                 class="w-100 h-100"
                                                 style="object-fit: cover; transition: transform 0.3s ease;"
                                                 onmouseover="this.style.transform='scale(1.1)'"
                                                 onmouseout="this.style.transform='scale(1)'">
                                            <!-- Gradient Overlay on Hover -->
                                            <div class="position-absolute w-100 h-100" style="top: 0; left: 0; background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.3)); opacity: 0; transition: opacity 0.3s ease;"
                                                 onmouseover="this.style.opacity='1'"
                                                 onmouseout="this.style.opacity='0'"></div>
                                        </a>
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="product-info flex-grow-1">
                                        <h6 class="mb-2" style="font-size: 1.05rem; font-weight: 700; line-height: 1.4;">
                                            <a href="{{ route('front.product', $item['slug']) }}" 
                                               class="text-dark text-decoration-none hover-primary">
                                                {{ Str::limit($item['name'], 45) }}
                                            </a>
                                        </h6>
                                        
                                        <!-- Attributes -->
                                        @if(isset($item['attribute']['option_name']) && count($item['attribute']['option_name']) > 0)
                                            <div class="attributes mb-2">
                                                @foreach ($item['attribute']['option_name'] as $optionkey => $option_name)
                                                    <span class="badge badge-light mr-1 mb-1" style="font-size: 0.75rem; padding: 0.35rem 0.65rem; border-radius: 6px;">
                                                        {{ $item['attribute']['names'][$optionkey] }}: <strong class="text-primary">{{ $option_name }}</strong>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                        
                                        <!-- Remove Button -->
                                        <a class="remove-from-cart text-danger d-inline-flex align-items-center" 
                                           href="{{ route('front.cart.destroy', $key) }}" 
                                           style="font-size: 0.85rem; font-weight: 600; transition: all 0.3s ease;"
                                           onmouseover="this.style.opacity='0.7'"
                                           onmouseout="this.style.opacity='1'">
                                            <i class="fas fa-times-circle mr-1"></i> {{ __('Remove') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quantity Controls -->
                            <div class="col-lg-3 col-md-3 col-6 mb-3 mb-lg-0 text-center">
                                <p class="text-muted small mb-2 text-uppercase" style="font-weight: 600; letter-spacing: 0.5px;">{{ __('Quantity') }}</p>
                                @if ($item['item_type'] == 'normal')
                                    <div class="quantity-controls d-inline-flex align-items-center justify-content-center" 
                                         style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 50px; padding: 0.4rem 0.8rem; border: 2px solid #dee2e6; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
                                        <button class="decreaseQtycart cartsubclick btn btn-link text-dark p-0 d-flex align-items-center justify-content-center" 
                                                data-id="{{ $key }}" 
                                                data-target="{{ PriceHelper::GetItemId($key) }}"
                                                style="width: 30px; height: 30px; border-radius: 50%; transition: all 0.3s ease;"
                                                onmouseover="this.style.backgroundColor='var(--brand-primary)'; this.style.color='white'"
                                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='currentColor'">
                                            <i class="fas fa-minus" style="font-size: 0.7rem;"></i>
                                        </button>
                                        <input type="text" disabled 
                                               class="qtyValue cartcart-amount bg-transparent border-0 text-center font-weight-bold mx-2" 
                                               value="{{ $item['qty'] }}" 
                                               style="width: 35px; font-size: 1.1rem; color: var(--brand-primary);">
                                        <button class="increaseQtycart cartaddclick btn btn-link text-dark p-0 d-flex align-items-center justify-content-center" 
                                                data-id="{{ $key }}" 
                                                data-target="{{ PriceHelper::GetItemId($key) }}"
                                                data-item="{{ isset($item['options_id']) ? implode(',', $item['options_id']) : '' }}"
                                                style="width: 30px; height: 30px; border-radius: 50%; transition: all 0.3s ease;"
                                                onmouseover="this.style.backgroundColor='var(--brand-primary)'; this.style.color='white'"
                                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='currentColor'">
                                            <i class="fas fa-plus" style="font-size: 0.7rem;"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="badge badge-info px-3 py-2" style="font-size: 0.85rem; border-radius: 10px;">
                                        <i class="fas fa-download mr-1"></i> {{ __('Digital') }}
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Unit Price -->
                            <div class="col-lg-2 col-md-3 col-6 mb-3 mb-lg-0 text-center">
                                <p class="text-muted small mb-2 text-uppercase" style="font-weight: 600; letter-spacing: 0.5px;">{{ __('Price') }}</p>
                                <p class="mb-0 font-weight-bold" style="font-size: 1.1rem; color: #333;">
                                    {{ PriceHelper::setCurrencyPrice($unitPrice) }}
                                </p>
                            </div>
                            
                            <!-- Subtotal -->
                            <div class="col-lg-2 col-12 text-lg-right text-center">
                                <p class="text-muted small mb-2 text-uppercase d-none d-lg-block" style="font-weight: 600; letter-spacing: 0.5px;">{{ __('Total') }}</p>
                                <p class="mb-0 font-weight-black text-primary" style="font-size: 1.3rem;">
                                    {{ PriceHelper::setCurrencyPrice($itemSubtotal) }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <!-- Continue Shopping Button -->
                <div class="p-4 bg-light">
                    <a class="btn btn-outline-primary px-5 py-3 shadow-sm hover-scale" 
                       href="{{ route('front.shop') }}"
                       style="border-radius: 12px; font-weight: 700; border-width: 2px; transition: all 0.3s ease;">
                        <i class="fas fa-arrow-left mr-2"></i> {{ __('Continue Shopping') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Summary -->
    <div class="col-xl-4 col-lg-4">
        <div class="sticky-top" style="top: 2rem; z-index: 10;">
            <!-- Coupon Card with Gradient -->
            <div class="card border-0 shadow-lg mb-4 overflow-hidden" style="border-radius: 20px;">
                <div class="card-header border-0 p-0" style="background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.1) 0%, rgba(var(--brand-secondary-rgb), 0.05) 100%); height: 8px;"></div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box d-flex align-items-center justify-content-center mr-3" 
                             style="width: 50px; height: 50px; border-radius: 15px; background: linear-gradient(135deg, var(--brand-primary) 0%, #c84914 100%); box-shadow: 0 5px 15px rgba(var(--brand-primary-rgb), 0.3);">
                            <i class="fas fa-tag text-white" style="font-size: 1.3rem;"></i>
                        </div>
                        <div>
                            <h5 class="font-weight-black mb-0">{{ __('Coupon Code') }}</h5>
                            <p class="text-muted small mb-0">{{ __('Save more with coupons') }}</p>
                        </div>
                    </div>
                    
                    <form class="coupon-form" method="post" id="coupon_form" action="{{ route('front.promo.submit') }}">
                        @csrf
                        <div class="input-group" style="border-radius: 12px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
                            <input class="form-control bg-light border-0" 
                                   name="code" 
                                   type="text"
                                   placeholder="{{ __('Enter coupon code') }}" 
                                   required 
                                   style="height: 50px; font-weight: 600;">
                            <div class="input-group-append">
                                <button class="btn btn-primary px-4" 
                                        type="submit"
                                        style="font-weight: 700; letter-spacing: 0.5px;">
                                    {{ __('Apply') }}
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    @if(Session::has('coupon'))
                        <div class="mt-3 p-3 d-flex justify-content-between align-items-center" 
                             style="background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(40, 167, 69, 0.05) 100%); border-radius: 12px; border-left: 4px solid #28a745;">
                            <div>
                                <span class="text-success font-weight-bold d-block">{{ Session::get('coupon')['code']['title'] }}</span>
                                <span class="text-success small"><i class="fas fa-check-circle mr-1"></i>{{ __('Coupon Applied') }}</span>
                            </div>
                            <a class="btn btn-link btn-sm text-danger p-0" 
                               href="{{ route('front.promo.destroy') }}"
                               title="Remove Coupon">
                                <i class="fas fa-times-circle" style="font-size: 1.3rem;"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Total Summary Card with Premium Design -->
            <div class="card border-0 shadow-xl overflow-hidden" style="border-radius: 20px; background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);">
                <!-- Decorative Top Bar -->
                <div class="position-relative" style="background: linear-gradient(135deg, var(--brand-primary) 0%, rgba(var(--brand-primary-rgb), 0.8) 100%); padding: 1.5rem;">
                    <div class="position-absolute" style="top: -30px; right: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%); border-radius: 50%;"></div>
                    <h4 class="text-white mb-0 font-weight-black text-uppercase position-relative z-index-1" style="letter-spacing: 1px;">
                        <i class="fas fa-receipt mr-2"></i>{{ __('Order Summary') }}
                    </h4>
                </div>
                
                <div class="card-body p-4">
                    <!-- Subtotal -->
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <span class="text-muted" style="font-size: 1rem; font-weight: 600;">{{ __('Subtotal') }}</span>
                        <span class="font-weight-bold" style="font-size: 1.1rem;">{{ PriceHelper::setCurrencyPrice($cartTotal) }}</span>
                    </div>

                    <!-- Discount -->
                    @if(Session::has('coupon'))
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <span class="text-muted" style="font-size: 1rem; font-weight: 600;">
                                <i class="fas fa-tag text-success mr-2"></i>{{ __('Discount') }}
                            </span>
                            <span class="font-weight-bold text-success" style="font-size: 1.1rem;">
                                - {{ PriceHelper::setCurrencyPrice(Session::get('coupon')['discount']) }}
                            </span>
                        </div>
                    @endif

                    <!-- Grand Total -->
                    <div class="d-flex justify-content-between align-items-center mb-4 p-3" 
                         style="background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.08) 0%, rgba(var(--brand-primary-rgb), 0.03) 100%); border-radius: 12px;">
                        <span class="h5 font-weight-black mb-0 text-uppercase" style="letter-spacing: 0.5px;">{{ __('Grand Total') }}</span>
                        <span class="h4 font-weight-black mb-0 text-primary">{{ PriceHelper::setCurrencyPrice($cartTotal - (Session::has('coupon') ? Session::get('coupon')['discount'] : 0)) }}</span>
                    </div>

                    <!-- Checkout Button -->
                    <a class="btn btn-primary btn-block btn-lg shadow-lg position-relative overflow-hidden" 
                       href="{{ route('front.checkout.billing') }}"
                       style="border-radius: 15px; height: 60px; display: flex; align-items: center; justify-content: center; font-weight: 900; letter-spacing: 1px; background: linear-gradient(135deg, var(--brand-primary) 0%, #c84914 100%); border: none; transition: all 0.3s ease;"
                       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 15px 30px rgba(var(--brand-primary-rgb), 0.4)'"
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(var(--brand-primary-rgb), 0.3)'">
                        <span class="position-relative z-index-1 text-uppercase">
                            {{ __('Proceed to Checkout') }} <i class="fas fa-arrow-right ml-2"></i>
                        </span>
                        <!-- Shine Effect -->
                        <div class="position-absolute w-100 h-100" style="top: 0; left: -100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); transition: left 0.5s ease;"
                             onmouseover="this.style.left='100%'"
                             onmouseout="this.style.left='-100%'"></div>
                    </a>

                    <!-- Security Badges -->
                    <div class="mt-4 text-center">
                        <div class="d-flex align-items-center justify-content-center mb-3">
                            <div class="secure-badge d-flex align-items-center px-3 py-2" 
                                 style="background: rgba(40, 167, 69, 0.1); border-radius: 50px;">
                                <i class="fas fa-shield-alt text-success mr-2" style="font-size: 1.2rem;"></i>
                                <span class="text-success font-weight-bold small">{{ __('Secure Checkout') }}</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center align-items-center mb-3">
                            <img src="https://img.icons8.com/color/48/000000/visa.png" width="35" class="mx-1" alt="Visa">
                            <img src="https://img.icons8.com/color/48/000000/mastercard.png" width="35" class="mx-1" alt="Mastercard">
                            <img src="https://img.icons8.com/color/48/000000/paypal.png" width="35" class="mx-1" alt="PayPal">
                            <img src="https://img.icons8.com/color/48/000000/amex.png" width="35" class="mx-1" alt="Amex">
                        </div>
                        <div class="text-center">
                            <a href="{{ route('front.page', 'return-policy') }}" class="text-muted small text-decoration-none hover-primary">
                                <i class="fas fa-sync-alt mr-1"></i> {{ __('Return and Exchange Policy') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-scale {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}
.hover-primary:hover {
    color: var(--brand-primary) !important;
}
.z-index-1 {
    z-index: 1;
}
</style>
