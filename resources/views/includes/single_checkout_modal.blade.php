@php
    $modalGateways = [
        ['id' => 'cod', 'name' => __('Cash On Delivery'), 'route' => route('front.checkout.submit'), 'method' => 'Cash On Delivery', 'body' => PriceHelper::GatewayText('cod'), 'btn' => __('Complete Order')],
        ['id' => 'mollie', 'name' => __('Mollie'), 'route' => route('front.checkout.submit'), 'method' => 'Mollie', 'body' => PriceHelper::GatewayText('mollie'), 'btn' => __('Pay with Mollie')],
        ['id' => 'stripe', 'name' => __('Stripe'), 'route' => route('front.checkout.submit'), 'method' => 'Stripe', 'body' => PriceHelper::GatewayText('stripe'), 'btn' => __('Pay with Stripe')],
        ['id' => 'paypal', 'name' => __('PayPal'), 'route' => route('front.checkout.submit'), 'method' => 'Paypal', 'body' => PriceHelper::GatewayText('paypal'), 'btn' => __('Pay with PayPal')],
        ['id' => 'paytabs', 'name' => __('Paytabs'), 'route' => route('front.paytab.submit'), 'method' => 'Paytabs', 'body' => PriceHelper::GatewayText('paytabs'), 'btn' => __('Pay with Paytabs')],
        ['id' => 'tabby', 'name' => __('Tabby'), 'route' => route('front.tabby.submit'), 'method' => 'Tabby', 'body' => PriceHelper::GatewayText('tabby'), 'btn' => __('Pay with Tabby')],
        ['id' => 'tamara', 'name' => __('Tamara'), 'route' => route('front.tamara.submit'), 'method' => 'Tamara', 'body' => PriceHelper::GatewayText('tamara'), 'btn' => __('Pay with Tamara')],
        ['id' => 'razorpay', 'name' => __('Razorpay'), 'route' => route('front.razorpay.submit'), 'method' => 'Rezorpay', 'body' => PriceHelper::GatewayText('razorpay'), 'btn' => __('Pay with Razorpay')],
        ['id' => 'flutterwave', 'name' => __('Flutterwave'), 'route' => route('front.flutterwave.submit'), 'method' => 'Flutterwave', 'body' => PriceHelper::GatewayText('flutterwave'), 'btn' => __('Pay with Flutterwave')],
        ['id' => 'paytm', 'name' => __('Paytm'), 'route' => route('front.paytm.submit'), 'method' => 'Paytm', 'body' => PriceHelper::GatewayText('paytm'), 'btn' => __('Pay with Paytm')],
        ['id' => 'sslcommerz', 'name' => __('SSLCommerz'), 'route' => route('front.sslcommerz.submit'), 'method' => 'SSLCommerz', 'body' => PriceHelper::GatewayText('sslcommerz'), 'btn' => __('Pay with SSLCommerz')],
    ];
@endphp

@foreach($modalGateways as $gateway)
    <div class="modal fade premium-modal" id="{{ $gateway['id'] }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="modal-title fw-bold" style="font-size: 1.25rem;">{{ $gateway['name'] }}</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ $gateway['route'] }}" method="POST">
                    @csrf
                    <input type="hidden" name="payment_method" value="{{ $gateway['method'] }}">
                    <input type="hidden" name="state_id"
                        value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}"
                        class="state_id_setup">
                    <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">

                    <div class="modal-body p-4">
                        <div class="gateway-description p-3 rounded-3 mb-0"
                            style="background: rgba(var(--secondary-color-rgb), 0.05); color: #555; line-height: 1.6;">
                            {!! $gateway['body'] !!}
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0 gap-2">
                        <button type="button" class="btn btn-light fw-bold py-3 px-4 flex-grow-1"
                            style="border-radius: 12px;" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary fw-bold py-3 px-4 flex-grow-1"
                            style="border-radius: 12px; border-color: var(--secondary-color); background: var(--secondary-color);">{{ $gateway['btn'] }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- Modal Authorize (Full Form) -->
<div class="modal fade premium-modal" id="authorize" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold" style="font-size: 1.25rem;">{{ __('Authorize.Net') }}</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('front.authorize.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="Authorize.Net">
                <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                <input type="hidden" name="state_id"
                    value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}"
                    class="state_id_setup">

                <div class="modal-body p-4 pb-0">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label small fw-bold text-uppercase"
                                for="auth_card">{{ __('Card Number') }}</label>
                            <input class="form-control py-3" type="text" name="card" id="auth_card"
                                placeholder="0000 0000 0000 0000" required
                                style="border-radius: 10px; border: 1.5px solid #eee;">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold text-uppercase"
                                for="auth_month">{{ __('Exp. Month') }}</label>
                            <input class="form-control py-3" type="text" name="month" id="auth_month" placeholder="MM"
                                required style="border-radius: 10px; border: 1.5px solid #eee;">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold text-uppercase"
                                for="auth_year">{{ __('Exp. Year') }}</label>
                            <input class="form-control py-3" type="text" name="year" id="auth_year" placeholder="YY"
                                required style="border-radius: 10px; border: 1.5px solid #eee;">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label small fw-bold text-uppercase"
                                for="auth_cvv">{{ __('CVV') }}</label>
                            <input class="form-control py-3" type="text" name="cvc" id="auth_cvv" placeholder="123"
                                required style="border-radius: 10px; border: 1.5px solid #eee;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-2 gap-2">
                    <button type="button" class="btn btn-light fw-bold py-3 px-4 flex-grow-1"
                        style="border-radius: 12px;" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary fw-bold py-3 px-4 flex-grow-1"
                        style="border-radius: 12px; border-color: var(--secondary-color); background: var(--secondary-color);">{{ __('Pay Now') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bank (With Txn ID) -->
<div class="modal fade premium-modal" id="bank" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold" style="font-size: 1.25rem;">{{ __('Bank Transfer') }}</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('front.checkout.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="Bank">
                <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                <input type="hidden" name="state_id"
                    value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}"
                    class="state_id_setup">

                <div class="modal-body p-4">
                    <div class="gateway-description p-3 rounded-3 mb-4" style="background: #f8f9fa;">
                        {!! PriceHelper::GatewayText('bank') !!}
                    </div>
                    <div class="col-12 mb-0">
                        <label class="form-label small fw-bold text-uppercase"
                            for="transaction">{{ __('Transaction Number') }}</label>
                        <input class="form-control py-3" name="txn_id" id="transaction"
                            placeholder="{{ __('Enter Your Transaction ID') }}" required
                            style="border-radius: 10px; border: 1.5px solid #eee;">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 gap-2">
                    <button type="button" class="btn btn-light fw-bold py-3 px-4 flex-grow-1"
                        style="border-radius: 12px;" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary fw-bold py-3 px-4 flex-grow-1"
                        style="border-radius: 12px; border-color: var(--secondary-color); background: var(--secondary-color);">{{ __('Complete Order') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

</style>

<style>
    /* Force Modal on Top of everything */
    .premium-modal {
        z-index: 99999 !important;
    }
    
    .modal-backdrop {
        z-index: 99990 !important;
        opacity: 0.5 !important;
    }

    /* Ensure modal content is visible */
    .premium-modal .modal-content {
        opacity: 1 !important;
        visibility: visible !important;
        transform: none !important;
    }

    .premium-modal .btn-close {
        position: absolute;
        top: 25px;
        right: 25px;
        z-index: 10;
        padding: 10px;
    }

    .premium-modal .form-control:focus {
        border-color: var(--secondary-color) !important;
        box-shadow: 0 0 10px rgba(255, 106, 0, 0.1) !important;
    }
</style>

<!-- Modal Paystack -->
<div class="modal fade premium-modal" id="paystack" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px;">
           <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold" style="font-size: 1.25rem;">{{ __('Paystack') }}</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('front.checkout.submit') }}" method="POST" id="paystack_form">
                @csrf
                <input type="hidden" name="ref_id" id="ref_id" value="">
                <input type="hidden" name="payment_method" value="Paystack">
                <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                <input type="hidden" name="state_id" value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}" class="state_id_setup">
                
                <div class="modal-body p-4">
                    <div class="gateway-description p-3 rounded-3 mb-0" style="background: rgba(var(--secondary-color-rgb), 0.05); color: #555; line-height: 1.6;">
                        {{ PriceHelper::GatewayText('paystack') }}
                    </div>
                </div>
                
                <div class="modal-footer border-0 p-4 pt-0 gap-2">
                     <button type="button" class="btn btn-light fw-bold py-3 px-4 flex-grow-1" style="border-radius: 12px;" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                     <button type="submit" class="btn btn-primary fw-bold py-3 px-4 flex-grow-1 final-btn" id="final-btn" style="border-radius: 12px; border-color: var(--secondary-color); background: var(--secondary-color);">{{ __('Pay with Paystack') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@php
    $paystackData = App\Models\PaymentSetting::whereUniqueKeyword('paystack')->first();
    $paystackConfig = $paystackData ? $paystackData->convertJsonData() : [];
 @endphp
 @if($paystackData)
 <script src="https://js.paystack.co/v1/inline.js"></script>
 <script>
     $(document).on('submit', '#paystack_form', function (e) {
         e.preventDefault();
         var total = $(".grand_total_set").text();
         var currencyString = total;
         var cleanedString = currencyString.replace(/[^0-9.-]+/g, '');
         total = parseFloat(cleanedString).toFixed(2);
         if(isNaN(total)) {
             // Fallback if regex fails, maybe simple text
             total = parseFloat(currencyString).toFixed(2);
         }
         
         let email = $('#checkout_email_billing').val(); 
         
         var handler = PaystackPop.setup({
             key: '{{ $paystackConfig['key'] ?? '' }}',
             email: email,
             amount: total * 100,
             currency: '{{ PriceHelper::setCurrencyName() }}',
             ref: '' + Math.floor((Math.random() * 1000000000) + 1),
             callback: function (response) {
                 $('#ref_id').val(response.reference);
                 $('#paystack_form').removeAttr('id');
                 $('.final-btn').click();
             },
             onClose: function () {
                 // window.location.reload();
             }
         });
         handler.openIframe();
         return false;
     });
 </script>
 @endif

@php
    $mpData = App\Models\PaymentSetting::where('unique_keyword', 'mercadopago')->first();
    $mpConfig = $mpData ? $mpData->convertJsonData() : [];
 @endphp

@if ($mpData && $mpData->status == 1)
    {{-- MERCADOPAGO --}}
    <div class="modal fade premium-modal" id="mercadopago" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px;">
                 <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="modal-title fw-bold" style="font-size: 1.25rem;">{{ __('Mercadopago') }}</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form class="interactive-credit-card row" id="mercadopagofrom" action="{{ route('front.mercadopago.submit') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="gateway-description p-3 rounded-3 mb-4" style="background: rgba(var(--secondary-color-rgb), 0.05); color: #555;">
                            {{ PriceHelper::GatewayText('mercadopago') }}
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <div id="cardNumber"></div>
                            </div>
                            <div class="col-12">
                                <div id="securityCode"> </div>
                            </div>
                            <div class="col-12">
                                <div id="expirationDate"></div>
                            </div>
                            <div class="col-12">
                                <input class="form-control py-3" type="text" id="cardholderName" data-checkout="cardholderName" placeholder="{{ __('Card Holder Name') }}" required style="border-radius: 10px; border: 1.5px solid #eee;" />
                            </div>
                            <div class="col-12">
                                <input class="form-control py-3" type="text" id="docNumber" data-checkout="docNumber" placeholder="{{ __('Document Number') }}" required style="border-radius: 10px; border: 1.5px solid #eee;" />
                            </div>
                            <div class="col-12">
                                <label for="docType" class="form-label small fw-bold text-uppercase">{{ __('Document type') }}</label>
                                <select id="docType" class="form-select py-3" name="docType" data-checkout="docType" style="border-radius: 10px; border: 1.5px solid #eee;"></select>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="payment_method" value="Mercadopago">
                    <input type="hidden" name="shipping_id" value="" class="shipping_id_setup">
                    <input type="hidden" name="state_id" value="{{ auth()->check() && auth()->user()->state_id ? auth()->user()->state_id : '' }}" class="state_id_setup">
                    
                    <div class="modal-footer border-0 p-4 pt-0 gap-2">
                        <button type="button" class="btn btn-light fw-bold py-3 px-4 flex-grow-1" style="border-radius: 12px;" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary fw-bold py-3 px-4 flex-grow-1" style="border-radius: 12px; border-color: var(--secondary-color); background: var(--secondary-color);">{{ __('Pay with Mercadopago') }}</button>
                    </div>
                    
                    <input type="hidden" id="installments" value="1" />
                    <input type="hidden" name="amount" id="transactionAmount" />
                    <input type="hidden" name="description" />
                    <input type="hidden" name="paymentMethodId" />
                </form>
            </div>
        </div>
        
        <script src="https://sdk.mercadopago.com/js/v2"></script>
        <script>
            const mp = new MercadoPago("{{ $mpConfig['public_key'] ?? '' }}");

            const cardNumberElement = mp.fields.create('cardNumber', {
                placeholder: "Card Number"
            }).mount('cardNumber');

            const expirationDateElement = mp.fields.create('expirationDate', {
                placeholder: "MM/YY",
            }).mount('expirationDate');

            const securityCodeElement = mp.fields.create('securityCode', {
                placeholder: "Security Code"
            }).mount('securityCode');


            (async function getIdentificationTypes() {
                try {
                    const identificationTypes = await mp.getIdentificationTypes();
                    const identificationTypeElement = document.getElementById('docType');
                    createSelectOptions(identificationTypeElement, identificationTypes);
                } catch (e) {
                    return console.error('Error getting identificationTypes: ', e);
                }
            })();

            function createSelectOptions(elem, options, labelsAndKeys = { label: "name", value: "id" }) {
                const { label, value } = labelsAndKeys;
                const tempOptions = document.createDocumentFragment();
                options.forEach(option => {
                    const optValue = option[value];
                    const optLabel = option[label];
                    const opt = document.createElement('option');
                    opt.value = optValue;
                    opt.textContent = optLabel;
                    tempOptions.appendChild(opt);
                });
                elem.appendChild(tempOptions);
            }
            cardNumberElement.on('binChange', getPaymentMethods);
            async function getPaymentMethods(data) {
                const { bin } = data;
                const { results } = await mp.getPaymentMethods({ bin });
                return results[0];
            }

            async function getIssuers(paymentMethodId, bin) {
                const issuers = await mp.getIssuers({ paymentMethodId, bin });
                return issuers;
            };

            async function getInstallments(paymentMethodId, bin) {
                const installments = await mp.getInstallments({
                    amount: document.getElementById('transactionAmount').value,
                    bin,
                    paymentTypeId: 'credit_card'
                });
            };

            async function createCardToken() {
                const token = await mp.fields.createCardToken({
                    cardholderName,
                    identificationType,
                    identificationNumber,
                });
            }
            let doSubmit = false;
            document.getElementById('mercadopagofrom').addEventListener('submit', getCardToken);

            async function getCardToken(event) {
                event.preventDefault();
                if (!doSubmit) {
                    let $form = document.getElementById('mercadopagofrom');
                    const token = await mp.fields.createCardToken({
                        cardholderName: document.getElementById('cardholderName').value,
                        identificationType: document.getElementById('docType').value,
                        identificationNumber: document.getElementById('docNumber').value,
                    })
                    setCardTokenAndPay(token.id)
                }
            };

            function setCardTokenAndPay(token) {
                let form = document.getElementById('mercadopagofrom');
                let card = document.createElement('input');
                card.setAttribute('name', 'token');
                card.setAttribute('type', 'hidden');
                card.setAttribute('value', token);
                form.appendChild(card);
                doSubmit = true;
                form.submit();
            };
        </script>
    </div>
@endif
