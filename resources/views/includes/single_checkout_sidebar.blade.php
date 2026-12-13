<aside class="checkout__sidebar--inner widget__area" style="background: transparent; padding: 0;">
    <!-- Payment Summary Card -->
    <div class="checkout__content--step checkout__subtotal">
        <h3 class="checkout__subtotal--title mb-25" style="font-weight: 700; font-size: 1.5rem;">{{ __('Payment Summary') }}</h3>

        <div class="checkout__total">
            <table class="checkout__total--table">
                <tbody>
                    <tr class="checkout__total--items">
                        <td class="checkout__total--title text-left">{{ __('Subtotal') }} </td>
                        <td class="checkout__total--amount text-right">{{ PriceHelper::setCurrencyPrice($cart_total) }}
                        </td>
                    </tr>

                    @if ($tax != 0)
                        <tr class="checkout__total--items">
                            <td class="checkout__total--title text-left">{{ __('Tax') }} </td>
                            <td class="checkout__total--amount text-right">{{ PriceHelper::setCurrencyPrice($tax) }}</td>
                        </tr>
                    @endif

                    @if (DB::table('states')->count() > 0)
                        <tr
                            class="checkout__total--items {{ Auth::check() && Auth::user()->state_id ? '' : 'd-none' }} set__state_price_tr">
                            <td class="checkout__total--title text-left">{{ __('State Tax') }}</td>
                            <td class="checkout__total--amount text-right set__state_price">
                                {{ PriceHelper::setCurrencyPrice(Auth::check() && Auth::user()->state_id ? ($cart_total * Auth::user()->state->price) / 100 : 0) }}
                            </td>
                        </tr>
                    @endif

                    @if ($discount)
                        <tr class="checkout__total--items">
                            <td class="checkout__total--title text-left text-danger">{{ __('Discount') }} </td>
                            <td class="checkout__total--amount text-right text-danger">
                                -{{ PriceHelper::setCurrencyPrice($discount ? $discount['discount'] : 0) }}</td>
                        </tr>
                    @endif

                    @if ($shipping)
                        <tr class="checkout__total--items set__shipping_price_tr">
                            <td class="checkout__total--title text-left">{{ __('Shipping') }}</td>
                            <td class="checkout__total--amount text-right set__shipping_price">
                                {{ PriceHelper::setCurrencyPrice($shipping ? $shipping->price : 0) }}</td>
                        </tr>
                    @endif
                </tbody>
                <tfoot class="checkout__total--footer">
                    <tr class="checkout__total--footer__items">
                        <td class="checkout__total--footer__title text-left">{{ __('Total') }} </td>
                        <td class="checkout__total--footer__amount text-right grand_total_set">
                            {{ PriceHelper::setCurrencyPrice($grand_total) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Shipping Method Section -->
    @if (PriceHelper::CheckDigital() == true)
        <div class="checkout__content--step mt-30 shadow-sm p-4 bg-white rounded-3">
            <h3 class="checkout__subtotal--title">{{ __('Shipping Method') }}</h3>
            <div class="checkout__input--list mt-3">
                <label for="shipping_id_select" class="checkout__input--label">{{ __('Select Shipping') }}</label>
                <div class="checkout__input--select__field">
                    <select name="shipping_id" class="checkout__input--select" id="shipping_id_select" required>
                        <option value="" selected disabled>{{ __('Choose Shipping Method') }}</option>
                        @php $free_shipping = DB::table('shipping_services')->whereStatus(1)->whereIsCondition(1)->first(); @endphp
                        @foreach (DB::table('shipping_services')->whereStatus(1)->get() as $shipping)
                            @if ($shipping->id == 1 && isset($free_shipping) && $free_shipping->minimum_price <= $cart_total)
                                <option value="{{ $shipping->id }}" data-href="{{ route('front.shipping.setup') }}">
                                    {{ $shipping->title }} ({{ __('Free') }})</option>
                            @else
                                @if ($shipping->id != 1 && $free_shipping->minimum_price >= $cart_total)
                                    <option value="{{ $shipping->id }}" data-href="{{ route('front.shipping.setup') }}">
                                        {{ $shipping->title }} ({{ PriceHelper::setCurrencyPrice($shipping->price) }})</option>
                                @endif
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            @if (DB::table('states')->whereStatus(1)->count() > 0)
                <div class="checkout__input--list mt-20">
                    <label for="state_id_select" class="checkout__input--label">{{ __('Select State') }}</label>
                    <div class="checkout__input--select__field">
                        <select name="state_id" class="checkout__input--select" id="state_id_select" required>
                            <option value="" selected disabled>{{ __('Choose State / Province') }}</option>
                            @foreach (DB::table('states')->whereStatus(1)->get() as $state)
                                <option value="{{ $state->id }}" data-href="{{ route('front.state.setup') }}" {{ Auth::check() && Auth::user()->state_id == $state->id ? 'selected' : '' }}>
                                    {{ $state->name }}
                                    ({{ $state->type == 'fixed' ? PriceHelper::setCurrencyPrice($state->price) : $state->price . '%' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Payment Selection -->
    <div class="checkout__content--step mt-30 shadow-sm p-4 bg-white rounded-3">
        <h3 class="checkout__subtotal--title">{{ __('Payment Method') }}</h3>
        <div class="payment__selection--cards mt-20">
            @php $gateways = DB::table('payment_settings')->whereStatus(1)->get(); @endphp
            @foreach ($gateways as $gateway)
                @php
                    $isAvailable = true;
                    if (PriceHelper::CheckDigitalPaymentGateway() && $gateway->unique_keyword == 'cod')
                        $isAvailable = false;
                @endphp

                @if($isAvailable)
                    <div class="payment__card--item mb-10">
                        <input type="radio" name="payment_method_input" id="gw_{{ $gateway->unique_keyword }}"
                            value="{{ $gateway->unique_keyword }}" class="payment__radio d-none">
                        <label for="gw_{{ $gateway->unique_keyword }}"
                            class="payment__card--label d-flex align-items-center p-3 border rounded-3 cursor-pointer">
                            <div class="payment__radio--circle mr-15"></div>
                            <div class="payment__card--content d-flex align-items-center justify-content-between w-100">
                                <span class="payment__card--name fw-bold">{{ $gateway->name }}</span>
                                @if($gateway->photo)
                                    <img src="{{ url('/storage/images/' . $gateway->photo) }}"
                                        alt="{{ $gateway->name }}" style="height: 25px; object-fit: contain;">
                                @endif
                            </div>
                        </label>
                    </div>
                @endif
            @endforeach
            <input type="hidden" name="payment_gateway" class="payment_gateway" value="">
        </div>

        @if ($setting->is_privacy_trams == 1)
            <div class="form-check mt-25">
                <input class="form-check-input" type="checkbox" id="trams__condition_single">
                <label class="form-check-label" for="trams__condition_single">
                    {{ __('I agree with the') }} <a href="{{ $setting->terms_link }}" target="_blank"
                        class="text-decoration-underline" style="color: var(--secondary-color);">{{ __('Terms & Conditions') }}</a>
                </label>
            </div>
            
            <style>
                .form-check-input {
                    width: 1.3em;
                    height: 1.3em;
                    margin-top: 0.1em;
                    border: 2px solid #ddd;
                    border-radius: 6px;
                    cursor: pointer;
                    transition: all 0.2s ease-in-out;
                    float: left; /* Ensure it aligns correctly if RTL/LTR issues */
                    margin-right: 10px;
                }
                
                [dir="rtl"] .form-check-input {
                    float: right;
                    margin-right: 0;
                    margin-left: 10px;
                }

                .form-check-input:checked {
                    background-color: var(--secondary-color);
                    border-color: var(--secondary-color);
                    box-shadow: 0 0 10px rgba(var(--secondary-color-rgb), 0.3);
                }
                
                .form-check-input:focus {
                    border-color: var(--secondary-color);
                    box-shadow: 0 0 0 0.25rem rgba(var(--secondary-color-rgb), 0.25);
                }

                .form-check-label {
                    cursor: pointer;
                    font-size: 0.95rem;
                    line-height: 1.6;
                    color: #555;
                    display: block; /* Fix alignment */
                }
            </style>
        @endif

        <button id="single_checkout_payment" class="checkout__now--btn primary__btn w-100 mt-25"
            type="submit">
            {{ __('PAY NOW') }}
        </button>

        <div class="checkout__security--badge d-flex align-items-center justify-content-center mt-3">
            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#28a745"
                viewBox="0 0 16 16">
                <path
                    d="M11 1a2 2 0 0 0-2 2v4a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h5V3a3 3 0 0 1 6 0v4a.5.5 0 0 1-1 0V3a2 2 0 0 0-2-2zM3 8a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V9a1 1 0 0 0-1-1H3z" />
            </svg>
            <span class="text-muted" style="font-size: 12px;">{{ __('Secure Checkout Guaranteed') }}</span>
        </div>
    </div>
</aside>

@section('script')
    <style>
        .payment__card--label {
            transition: all 0.3s ease;
            border: 1.5px solid #eee !important;
            cursor: pointer;
        }

        .payment__radio--circle {
            width: 18px;
            height: 18px;
            border: 2px solid #ccc;
            border-radius: 50%;
            position: relative;
        }

        .payment__radio:checked+.payment__card--label {
            border-color: var(--secondary-color) !important;
            background-color: rgba(255, 106, 0, 0.03);
        }

        .payment__radio:checked+.payment__card--label .payment__radio--circle {
            border-color: var(--secondary-color);
        }

        .payment__radio:checked+.payment__card--label .payment__radio--circle::after {
            content: "";
            position: absolute;
            width: 10px;
            height: 10px;
            background: var(--secondary-color);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .payment__card--label:hover {
            background-color: #f9f9f9;
            border-color: #ddd !important;
        }

        .checkout__subtotal {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
            border: 1px solid #f0f0f0;
        }

        .checkout__now--btn {
            height: 60px;
            font-weight: 700;
            font-size: 1.1rem;
            border-radius: 12px;
        }

        .checkout__now--btn:disabled {
            background: #eee;
            cursor: not-allowed;
            border-color: #eee;
        }
    </style>

    <script>
        // Handle Gateway Selection with the new Visual Radio UI
        $(document).on("change", ".payment__radio", function () {
            $('.payment_gateway').val($(this).val());
            console.log('Payment gateway selected:', $(this).val());
            
            // Fix for transparent screen/freeze issue:
            // Force hide any loaders or overlays that might be stuck
            setTimeout(function() {
                $('#preloader').fadeOut();
                $('.loader').hide();
                if ($.magnificPopup && $.magnificPopup.instance.isOpen) {
                    $.magnificPopup.close();
                }
            }, 100);
        });

        // Handle the "Terms and Conditions" checkbox click (Logic removed - validation happens on submit now)
        // $(document).on("click", "#trams__condition_single", function () {
        //     let isChecked = $(this).is(':checked');
        //     $('.checkout__now--btn').prop('disabled', !isChecked);
        //     console.log('Terms checkbox:', isChecked);
        // });

        // Handle Shipping Selection - Update Total
        $(document).on('change', '#shipping_id_select', function () {
            var url = $('option:selected', this).attr('data-href');
            var state_id = $('#state_id_select').length ? $('#state_id_select option:selected').val() : 0;
            var shipping_id = $(this).val();
            
            if (!url) {
                console.error('Shipping setup URL not found');
                return;
            }
            
            url = url + '?state_id=' + state_id + '&shipping_id=' + shipping_id;
            console.log('Fetching shipping price from:', url);
            
            $.get(url, function (response) {
                console.log('Shipping response:', response);
                $('.set__shipping_price_tr').removeClass('d-none').show();
                $('.set__shipping_price').text(response.shipping_price);
                $('.grand_total_set').text(response.grand_total);
                $('.shipping_id_setup').val(shipping_id);
                $(".shipping_message").addClass('d-none');
            }).fail(function(xhr) {
                console.error('Shipping calculation failed:', xhr);
            });
        });

        // Handle State Selection - Update Total
        $(document).on('change', '#state_id_select', function () {
            var url = $('option:selected', this).attr('data-href');
            var state_id = $(this).val();
            var shipping_id = $('#shipping_id_select option:selected').val();
            
            if (!url) {
                console.error('State setup URL not found');
                return;
            }
            
            url = url + '?state_id=' + state_id + '&shipping_id=' + shipping_id;
            console.log('Fetching state price from:', url);
            
            $.get(url, function (response) {
                console.log('State response:', response);
                $('.set__state_price_tr').removeClass('d-none').show();
                $('.set__state_price').text(response.state_price);
                $('.grand_total_set').text(response.grand_total);
                $('.state_id_setup').val(state_id);
                $(".state_message").addClass('d-none');
            }).fail(function(xhr) {
                console.error('State calculation failed:', xhr);
            });
        });

        // Handle "Pay Now" Click - Save Address First
        $(document).on("click", "#single_checkout_payment", function (e) {
            e.preventDefault();

            // 1. Validate Form on Client Side
            let form = $("#checkoutBilling");
            if (form[0].checkValidity() === false) {
                form[0].reportValidity();
                return;
            }

            // 2. Check Payment Gateway Selection
            let keyword = $('.payment_gateway').val();
            if (!keyword) {
                alert("{{ __('Please select a payment gateway.') }}");
                return;
            }

            // 3. Check Terms Checkbox
            @if ($setting->is_privacy_trams == 1)
                if ($('#trams__condition_single').length > 0 && !$('#trams__condition_single').is(':checked')) {
                    alert("{{ __('Please agree to the terms and conditions.') }}");
                    return;
                }
            @endif

            // 4. Check Shipping Selection (if required)
            @if (PriceHelper::CheckDigital() == true)
                let shippingId = $('#shipping_id_select').val();
                if (!shippingId) {
                    alert("{{ __('Please select a shipping method.') }}");
                    $('#shipping_id_select').focus();
                    return;
                }
            @endif

            // 2. Prepare Data
            let formData = form.serialize();
            let btn = $(this);
            let originalText = btn.text();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("Processing...") }}');

            // 3. AJAX Post to Save Address
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: formData,
                headers: { 'Accept': 'application/json' },
                success: function (response) {
                    console.log("Checkout store success. Keyword:", keyword);
                    
                    // Success! Address is in Session. Open Payment Modal
                    let modalElement = document.getElementById(keyword);
                    if (!modalElement) {
                        console.warn("Modal not found for:", keyword, ". Trying lowercase.");
                        modalElement = document.getElementById(keyword.toLowerCase());
                    }

                    if (modalElement) {
                        console.log("Modal element found:", modalElement);
                        
                        // Copy all fields to modal form
                        try {
                            $(modalElement).find('input[type="hidden"].dynamic-checkout-field').remove();
                            let allinput = $("#checkoutBilling input, #checkoutBilling select, .checkout__sidebar--inner input, .checkout__sidebar--inner select");
                            allinput.each(function () {
                                if ($(this).attr('name')) {
                                    let hiddenInput = $('<input>')
                                        .addClass('dynamic-checkout-field')
                                        .attr('type', 'hidden')
                                        .attr('name', $(this).attr('name'))
                                        .val($(this).val());
                                    $(modalElement).find('form').append(hiddenInput);
                                }
                            });
                            console.log("Form fields copied to modal.");
                        } catch (e) {
                            console.error("Error copying fields:", e);
                        }

                        // Show Modal
                        try {
                            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                                console.log("Using Bootstrap 5 Modal");
                                let modal = bootstrap.Modal.getInstance(modalElement);
                                if (!modal) {
                                    modal = new bootstrap.Modal(modalElement);
                                }
                                modal.show();
                            } else {
                                console.log("Using jQuery Modal");
                                $(modalElement).modal('show');
                            }
                            console.log("Modal show called.");
                        } catch (e) {
                            console.error("Modal Show Error:", e);
                            $(modalElement).modal('show');
                        }
                    } else {
                        console.error("Error: Modal for " + keyword + " not found in DOM.");
                        alert("Error: Modal for " + keyword + " not found.");
                    }
                    btn.prop('disabled', false).text(originalText);
                },
                error: function (xhr) {
                    console.error("Checkout store error:", xhr);
                    btn.prop('disabled', false).text(originalText);
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            let input = $('[name="' + key + '"]');
                            input.addClass('is-invalid');
                            if (input.next('.invalid-feedback').length === 0) {
                                input.after('<div class="invalid-feedback">' + value[0] + '</div>');
                            } else {
                                input.next('.invalid-feedback').text(value[0]).show();
                            }
                        });
                        $('html, body').animate({ scrollTop: $(".is-invalid").first().offset().top - 100 }, 500);
                    } else {
                        alert("{{ __('Something went wrong. Please try again.') }}");
                    }
                }
            });
        });
    </script>
@endsection
