<!-- Modal Cash on Transfer-->
<div class="modal fade" id="cod" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">{{ __('Transaction Cash On Delivery') }}</h6>
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <form action="{{ route('front.checkout.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="single_page_checkout" value="1">
                <input type="hidden" name="payment_method" value="Cash On Delivery" id="">
                <input type="hidden" name="state_id"
                    value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}"
                    class="state_id_setup">
                <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                <div class="card-body">
                    <p>{{ PriceHelper::GatewayText('cod') }}</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary btn-sm" type="button"
                        data-bs-dismiss="modal"><span>{{ __('Cancel') }}</span></button>
                    <button class="btn btn-primary btn-sm"
                        type="submit"><span>{{ __('Cash On Delivery') }}</span></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tamara -->
<div class="modal fade" id="tamara" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">{{ __('Transactions via Tamara') }}</h6>
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <form class="interactive-credit-card row" action="{{ route('front.tamara.submit') }}" method="POST">
                        @csrf
                        <input type="hidden" name="single_page_checkout" value="1">
                        <input type="hidden" name="payment_method" value="Tamara">
                        <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                        <input type="hidden" name="state_id"
                            value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}"
                            class="state_id_setup">
                        <p class="p-3">{{ PriceHelper::GatewayText('tamara') }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary btn-sm" type="button"
                    data-bs-dismiss="modal"><span>{{ __('Cancel') }}</span></button>
                <button class="btn btn-primary btn-sm"
                    type="submit"><span>{{ __('Chekout With Tamara') }}</span></button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tabby -->
<div class="modal fade" id="tabby" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">{{ __('Transactions via Tabby') }}</h6>
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <form class="interactive-credit-card row" action="{{ route('front.tabby.submit') }}" method="POST">
                        @csrf
                        <input type="hidden" name="single_page_checkout" value="1">
                        <input type="hidden" name="payment_method" value="Tabby">
                        <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                        <input type="hidden" name="state_id"
                            value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}"
                            class="state_id_setup">
                        <p class="p-3">{{ PriceHelper::GatewayText('tabby') }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary btn-sm" type="button"
                    data-bs-dismiss="modal"><span>{{ __('Cancel') }}</span></button>
                <button class="btn btn-primary btn-sm"
                    type="submit"><span>{{ __('Chekout With Tabby') }}</span></button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Stripe -->
<div class="modal fade" id="stripe" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">{{ __('Transactions via Stripe') }}</h6>
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <form class="interactive-credit-card row" action="{{ route('front.checkout.submit') }}" method="POST">
                        @csrf
                        <input type="hidden" name="single_page_checkout" value="1">
                        <input type="hidden" name="payment_method" value="Stripe">
                        <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                        <input type="hidden" name="state_id"
                            value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}"
                            class="state_id_setup">
                        <p class="p-3">{{ PriceHelper::GatewayText('stripe') }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary btn-sm" type="button"
                    data-bs-dismiss="modal"><span>{{ __('Cancel') }}</span></button>
                <button class="btn btn-primary btn-sm"
                    type="submit"><span>{{ __('Chekout With Stripe') }}</span></button>
            </div>
            </form>
        </div>
    </div>
</div>

@if (Route::has('front.checkout.submit'))
<!-- Modal PayPal -->
<div class="modal fade" id="paypal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="interactive-credit-card row" action="{{ route('front.checkout.submit') }}" method="POST">
            @csrf
            <input type="hidden" name="single_page_checkout" value="1">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">{{ __('Transactions via PayPal') }}</h6>
                    <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <p>{{ PriceHelper::GatewayText('paypal') }}</p>
                    </div>
                </div>
                <input type="hidden" name="payment_method" value="Paypal">
                <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                <input type="hidden" name="state_id"
                    value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}"
                    class="state_id_setup">
                <div class="modal-footer">
                    <button class="btn btn-primary btn-sm" type="button"
                        data-bs-dismiss="modal"><span>{{ __('Cancel') }}</span></button>
                    <button class="btn btn-primary btn-sm"
                        type="submit"><span>{{ __('Checkout With PayPal') }}</span></button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
