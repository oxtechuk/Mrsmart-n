<aside class="sidebar mt-4 mt-lg-0">
    <!-- Order Summary Widget -->
    <div class="card border-0 shadow-xl overflow-hidden mb-4" style="border-radius: 20px; background: #fff;">
        <div class="card-header border-0 py-3 px-4" style="background: linear-gradient(135deg, var(--brand-primary) 0%, rgba(var(--brand-primary-rgb), 0.8) 100%);">
            <h5 class="card-title mb-0 text-white font-weight-black text-uppercase" style="letter-spacing: 0.5px; font-size: 1rem;">
                <i class="fas fa-receipt mr-2"></i>{{ __('Order Summary') }}
            </h5>
        </div>
        <div class="card-body p-4">
            @php
                $free_shipping = DB::table('shipping_services')->whereStatus(1)->whereIsCondition(1)->first();
            @endphp

            @if ($free_shipping && $free_shipping->minimum_price >= $cart_total)
                <div class="alert alert-info py-2 px-3 mb-3 border-0" style="background: rgba(var(--brand-primary-rgb), 0.08); border-radius: 10px;">
                    <p class="mb-0 small font-weight-bold text-primary">
                        <i class="fas fa-gift mr-2"></i>{{ __('Free Shipping After Order') }} {{ PriceHelper::setCurrencyPrice($free_shipping->minimum_price) }}
                    </p>
                </div>
            @endif

            <div class="summary-details">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted font-weight-500">{{ __('Subtotal') }}:</span>
                    <span class="font-weight-bold text-dark">{{ PriceHelper::setCurrencyPrice($cart_total) }}</span>
                </div>

                @if ($tax != 0)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted font-weight-500">{{ __('Estimated tax') }}:</span>
                        <span class="font-weight-bold text-danger">+ {{ PriceHelper::setCurrencyPrice($tax) }}</span>
                    </div>
                @endif

                @if (DB::table('states')->count() > 0)
                    <div class="d-flex justify-content-between align-items-center mb-3 {{ Auth::check() && Auth::user()->state_id ? '' : 'd-none' }} set__state_price_tr">
                        <span class="text-muted font-weight-500">{{ __('State tax') }}:</span>
                        <span class="font-weight-bold text-danger set__state_price">
                            + {{ PriceHelper::setCurrencyPrice(Auth::check() && Auth::user()->state_id ? ($cart_total * Auth::user()->state->price) / 100 : 0) }}
                        </span>
                    </div>
                @endif

                @if ($discount)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted font-weight-500">{{ __('Coupon discount') }}:</span>
                        <span class="font-weight-bold text-success">- {{ PriceHelper::setCurrencyPrice($discount ? $discount['discount'] : 0) }}</span>
                    </div>
                @endif

                @if ($shipping)
                    <div class="d-flex justify-content-between align-items-center mb-3 d-none set__shipping_price_tr">
                        <span class="text-muted font-weight-500">{{ __('Shipping') }}:</span>
                        <span class="font-weight-bold text-primary set__shipping_price">
                            {{ PriceHelper::setCurrencyPrice($shipping ? $shipping->price : 0) }}
                        </span>
                    </div>
                @endif

                <div class="total-box mt-4 p-3 rounded-xl border-0" style="background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.1) 0%, rgba(var(--brand-primary-rgb), 0.05) 100%); border-radius: 15px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h6 mb-0 font-weight-black text-uppercase">{{ __('Total') }}</span>
                        <span class="h4 mb-0 font-weight-black text-primary grand_total_set">{{ PriceHelper::setCurrencyPrice($grand_total) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Items In Cart Widget -->
    <div class="card border-0 shadow-xl overflow-hidden" style="border-radius: 20px; background: #fff;">
        <div class="card-header border-0 py-3 px-4" style="background: #f8f9fa;">
            <h5 class="card-title mb-0 font-weight-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 1rem; color: #333;">
                <i class="fas fa-shopping-bag mr-2 text-primary"></i>{{ __('Items In Cart') }} <span class="badge badge-primary badge-pill ml-1" style="font-size: 0.7rem;">{{ count($cart) }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="cart-items-list overflow-auto" style="max-height: 400px;">
                @foreach ($cart as $key => $item)
                    <div class="cart-item-row p-4 border-bottom transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor='#fff'">
                        <div class="d-flex">
                            <div class="item-thumb mr-3" style="width: 60px; height: 60px; flex-shrink: 0; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                                <a href="{{ route('front.product', $item['slug']) }}">
                                    <img src="{{ url('/storage/images/' . $item['photo']) }}" alt="{{ $item['name'] }}" class="w-100 h-100" style="object-fit: cover;">
                                </a>
                            </div>
                            <div class="item-details flex-grow-1 overflow-hidden">
                                <h6 class="mb-1 text-truncate" style="font-size: 0.9rem; font-weight: 700;">
                                    <a href="{{ route('front.product', $item['slug']) }}" class="text-dark text-decoration-none hover-primary">{{ Str::limit($item['name'], 40) }}</a>
                                </h6>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">{{ $item['qty'] }} x 
                                        @php
                                            $totalAttributePrice = 0;
                                            foreach ($item['attribute']['option_price'] as $option_price) {
                                                $totalAttributePrice += $option_price;
                                            }
                                            $price = $item['main_price'] + $totalAttributePrice;
                                        @endphp
                                        <span class="font-weight-600 text-dark">{{ PriceHelper::setCurrencyPrice($price) }}</span>
                                    </span>
                                </div>
                                
                                @if(isset($item['attribute']['option_name']) && count($item['attribute']['option_name']) > 0)
                                    <div class="item-attributes d-flex flex-wrap">
                                        @foreach ($item['attribute']['option_name'] as $optionkey => $option_name)
                                            <span class="badge badge-light mr-1 mb-1 border-0" style="font-size: 0.65rem; border-radius: 4px; padding: 3px 6px;">
                                                {{ $item['attribute']['names'][$optionkey] }}: <strong class="text-primary">{{ $option_name }}</strong>
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</aside>

<style>
.hover-primary:hover { color: var(--brand-primary) !important; }
.transition-all { transition: all 0.3s ease; }
.rounded-xl { border-radius: 15px; }
.shadow-xl { box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important; }
</style>
