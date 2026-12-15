@extends('master.front')

@section('title')
    {{ __('Shipping') }}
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
                    <li class="text-white font-weight-bold">{{ __('Shipping') }}</li>
                </ul>
            </div>
            <h1 class="display-4 mb-2 text-white font-weight-black text-uppercase" style="letter-spacing: 2px; text-shadow: 0 4px 8px rgba(0,0,0,0.2);">
                <i class="fas fa-truck mr-3"></i>{{ __('Shipping') }}
            </h1>
            <p class="text-white mb-0 opacity-90" style="font-size: 1.15rem;">
                {{ __('Step 2: Enter your shipping information') }}
            </p>
        </div>
    </div>

    <!-- Page Content -->
    <div class="container padding-bottom-3x mb-5 checkut-page" style="margin-top: -50px;">
        <div class="row">
            <!-- Shipping Address -->
            <div class="col-xl-9 col-lg-8">
                <!-- Progress Steps -->
                <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-body p-4">
                        <div class="checkout-steps d-flex justify-content-between align-items-center flex-wrap">
                            @php
                                $steps = [
                                    ['number' => 1, 'title' => __('Billing'), 'icon' => 'fas fa-file-invoice', 'route' => 'front.checkout.billing', 'active' => false, 'completed' => true],
                                    ['number' => 2, 'title' => __('Shipping'), 'icon' => 'fas fa-truck', 'route' => 'front.checkout.shipping', 'active' => true, 'completed' => false],
                                    ['number' => 3, 'title' => __('Payment'), 'icon' => 'fas fa-credit-card', 'route' => 'front.checkout.payment', 'active' => false, 'completed' => false],
                                ];
                            @endphp
                            
                            @foreach($steps as $index => $step)
                                <div class="step-item flex-grow-1 text-center position-relative" style="z-index: {{ 10 - $index }};">
                                    <a href="{{ $step['active'] || $step['completed'] ? route($step['route']) : 'javascript:;' }}" class="text-decoration-none d-block">
                                        <div class="step-icon-wrapper mx-auto mb-2 d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px; border-radius: 50%; {{ $step['active'] || $step['completed'] ? 'background: linear-gradient(135deg, var(--brand-primary) 0%, #c84914 100%); box-shadow: 0 5px 20px rgba(var(--brand-primary-rgb), 0.4);' : 'background: #e9ecef;' }} transition: all 0.3s ease;">
                                            <i class="{{ $step['icon'] }} {{ $step['active'] || $step['completed'] ? 'text-white' : 'text-muted' }}" style="font-size: 1.5rem;"></i>
                                        </div>
                                        <h6 class="mb-0 {{ $step['active'] ? 'text-primary font-weight-bold' : 'text-muted' }}" style="font-size: 0.9rem;">
                                            {{ $step['number'] }}. {{ $step['title'] }}
                                        </h6>
                                    </a>
                                    @if($index < count($steps) - 1)
                                        <div class="step-connector position-absolute" style="top: 30px; left: 60%; width: 80%; height: 3px; background: {{ $step['completed'] ? 'linear-gradient(90deg, var(--brand-primary), #e9ecef)' : '#e9ecef' }}; z-index: -1;"></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Shipping Form Card -->
                <div class="card border-0 shadow-xl" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, var(--brand-primary) 0%, rgba(var(--brand-primary-rgb), 0.8) 100%);">
                        <h5 class="mb-0 text-white font-weight-black text-uppercase" style="letter-spacing: 1px;">
                            <i class="fas fa-shipping-fast mr-2"></i>{{ __('Shipping Address') }}
                        </h5>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form id="checkoutShipping" action="{{ route('front.checkout.shipping.store') }}" method="POST">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-600 mb-2" for="checkout-fn">{{ __('First Name') }} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg {{ $errors->has('ship_first_name') ? 'is-invalid' : '' }}" 
                                           name="ship_first_name" type="text" id="checkout-fn" 
                                           value="{{ isset($user) ? $user->first_name : '' }}"
                                           style="border-radius: 12px; border: 2px solid #e9ecef;">
                                    @error('ship_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-600 mb-2" for="checkout-ln">{{ __('Last Name') }} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg {{ $errors->has('ship_last_name') ? 'is-invalid' : '' }}" 
                                           name="ship_last_name" type="text" id="checkout-ln" 
                                           value="{{ isset($user) ? $user->last_name : '' }}"
                                           style="border-radius: 12px; border: 2px solid #e9ecef;">
                                    @error('ship_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-600 mb-2" for="checkout-email">{{ __('E-mail Address') }} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg {{ $errors->has('ship_email') ? 'is-invalid' : '' }}" 
                                           name="ship_email" type="email" id="checkout-email" 
                                           value="{{ isset($user) ? $user->email : '' }}"
                                           style="border-radius: 12px; border: 2px solid #e9ecef;">
                                    @error('ship_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-600 mb-2" for="checkout-phone">{{ __('Phone Number') }} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg {{ $errors->has('ship_phone') ? 'is-invalid' : '' }}" 
                                           name="ship_phone" type="text" id="checkout-phone"
                                           value="{{ isset($user) ? $user->phone : '' }}"
                                           style="border-radius: 12px; border: 2px solid #e9ecef;">
                                    @error('ship_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="font-weight-600 mb-2" for="checkout-address1">{{ __('Address') }} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg {{ $errors->has('ship_address1') ? 'is-invalid' : '' }}" 
                                           name="ship_address1" type="text" id="checkout-address1"
                                           value="{{ isset($user) ? $user->ship_address1 : '' }}"
                                           style="border-radius: 12px; border: 2px solid #e9ecef;">
                                    @error('ship_address1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-600 mb-2" for="checkout-zip">{{ __('Zip Code') }} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg {{ $errors->has('ship_zip') ? 'is-invalid' : '' }}" 
                                           name="ship_zip" type="text" id="checkout-zip"
                                           value="{{ isset($user) ? $user->ship_zip : '' }}"
                                           style="border-radius: 12px; border: 2px solid #e9ecef;">
                                    @error('ship_zip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-600 mb-2" for="checkout-city">{{ __('City') }} <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-lg {{ $errors->has('ship_city') ? 'is-invalid' : '' }}" 
                                           name="ship_city" id="checkout-city" 
                                           style="border-radius: 12px; border: 2px solid #e9ecef;">
                                        <option value="">{{ __('Choose city') }}</option>
                                        @php
                                            $emirates = ['Abu Dhabi', 'Dubai', 'Sharjah', 'Ajman', 'Umm Al Quwain', 'Ras Al Khaimah', 'Fujairah'];
                                        @endphp
                                        @foreach($emirates as $emirate)
                                            <option value="{{ $emirate }}" {{ (isset($user) && $user->ship_city == $emirate) || (isset($shipping_address) && $shipping_address['ship_city'] == $emirate) ? 'selected' : '' }}>{{ __($emirate) }}</option>
                                        @endforeach
                                    </select>
                                    @error('ship_city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="font-weight-600 mb-2" for="checkout-country">{{ __('Country') }}</label>
                                    <select class="form-control form-control-lg" name="ship_country" id="billing-country"
                                            style="border-radius: 12px; border: 2px solid #e9ecef;">
                                        <option selected disabled>{{ __('Choose Country') }}</option>
                                        @php
                                            $countries = \Illuminate\Support\Facades\Schema::hasTable('countries')
                                                ? DB::table('countries')->where('name', 'United Arab Emirates')->get()
                                                : collect([(object)['name' => 'United Arab Emirates']]);
                                            if ($countries->isEmpty()) {
                                                $countries = collect([(object)['name' => 'United Arab Emirates']]);
                                            }
                                        @endphp
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->name }}"
                                                    selected>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top">
                                <a class="btn btn-outline-secondary btn-lg px-4" href="{{ route('front.checkout.billing') }}"
                                   style="border-radius: 12px; border-width: 2px;">
                                    <i class="fas fa-arrow-left mr-2"></i>{{ __('Back To Billing') }}
                                </a>
                                <button class="btn btn-lg px-5" type="submit"
                                        style="border-radius: 12px; background: linear-gradient(135deg, var(--brand-primary) 0%, #c84914 100%); border: none; color: white; font-weight: 700;">
                                    {{ __('Continue') }} <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-4">
                @include('includes.checkout_sitebar', $cart)
            </div>
        </div>
    </div>

<style>
.z-index-1 {
    z-index: 1;
}
.form-control:focus {
    border-color: var(--brand-primary) !important;
    box-shadow: 0 0 0 0.2rem rgba(var(--brand-primary-rgb), 0.25) !important;
}
</style>
@endsection
