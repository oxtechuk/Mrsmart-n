@extends('master.front')
@section('title')
    {{__('Address')}}
@endsection
@section('content')

    <!-- Premium Page Title Section -->
    <div class="page-title py-5 position-relative bg-white" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                     <h1 class="h2 mb-2 font-weight-black text-dark text-uppercase" style="letter-spacing: 1px;">
                        <span class="text-primary">{{ __('My') }}</span> {{ __('Addresses') }}
                    </h1>
                    <ul class="breadcrumbs d-flex align-items-center list-unstyled p-0 m-0 small font-weight-bold text-uppercase">
                        <li><a href="{{ route('front.index') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Home') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li><a href="{{ route('user.dashboard') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Dashboard') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li class="text-primary">{{ __('Addresses') }}</li>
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
                
                <!-- Billing Address Card -->
                <div class="card border-0 shadow-lg mb-5 overflow-hidden" style="border-radius: 20px;">
                    <div class="card-header bg-white border-bottom-0 pt-5 px-5 pb-0">
                         <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="icon-box bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px;">
                                <i class="fas fa-file-invoice-dollar" style="font-size: 1.2rem;"></i>
                            </div>
                            <h4 class="card-title mb-0 font-weight-black text-uppercase h5">{{ __('Billing Address') }}</h4>
                        </div>
                    </div>
                    <div class="card-body px-5 pb-5 pt-0">
                        <form id="billingForm" class="row g-4" action="{{route('user.billing.submit')}}" method="POST">
                            @csrf
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="billing-address1" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Address 1')}} *</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" type="text" name="bill_address1" id="billing-address1" value="{{$user->bill_address1}}" placeholder="{{__('Street Address')}}">
                                    @error('bill_address1')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="billing-address2" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Address 2')}}</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" type="text" name="bill_address2" value="{{$user->bill_address2}}" id="billing-address2" placeholder="{{__('Apartment, suite, etc.')}}">
                                    @error('bill_address2')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="billing-zip" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Zip Code')}}</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" type="text" name="bill_zip" id="billing-zip" value="{{$user->bill_zip}}" placeholder="{{__('Zip Code')}}">
                                    @error('bill_zip')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="billing-city" class="form-label font-weight-bold text-muted small text-uppercase">{{__('City')}} *</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" type="text" name="bill_city" id="billing-city" value="{{$user->bill_city}}" placeholder="{{__('City')}}">
                                    @error('bill_city')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="billing-company" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Company')}}</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" type="text" name="bill_company" id="billing-company" value="{{$user->bill_company}}" placeholder="{{__('Company Name')}}">
                                    @error('bill_company')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="billing-country" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Country')}}</label>
                                    <select class="form-control form-control-lg rounded-pill shadow-sm border-light" name="bill_country" id="billing-country">
                                        <option selected disabled>{{__('Choose Country')}}</option>
                                        @php
                                            $countriesList = \Illuminate\Support\Facades\Schema::hasTable('countries')
                                                ? DB::table('countries')->get()
                                                : collect([(object)['name' => 'United Arab Emirates']]);
                                            if ($countriesList->isEmpty()) {
                                                $countriesList = collect([(object)['name' => 'United Arab Emirates']]);
                                            }
                                        @endphp
                                        @foreach ($countriesList as $country)
                                            <option value="{{$country->name}}" {{$user->bill_country == $country->name ? 'selected' :''}} >{{$country->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('bill_country')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button class="btn btn-primary rounded-pill px-5 py-3 font-weight-bold shadow-sm hover-scale text-uppercase" type="submit">
                                    {{__('Update Billing Address')}}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Shipping Address Card -->
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                    <div class="card-header bg-white border-bottom-0 pt-5 px-5 pb-0">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="icon-box bg-info-light text-info rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px;">
                                <i class="fas fa-shipping-fast" style="font-size: 1.2rem;"></i>
                            </div>
                             <h4 class="card-title mb-0 font-weight-black text-uppercase h5">{{__('Shipping Address')}}</h4>
                        </div>
                    </div>
                    <div class="card-body px-5 pb-5 pt-0">
                        <form id="shippingForm" class="row g-4" action="{{route('user.shipping.submit')}}" method="POST">
                            @csrf
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="shipping-address1" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Address 1')}} *</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" name="ship_address1" value="{{$user->ship_address1}}" type="text" id="shipping-address1" placeholder="{{__('Street Address')}}">
                                    @error('ship_address1')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="shipping-address2" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Address 2')}}</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" value="{{$user->ship_address2}}" name="ship_address2" type="text" id="shipping-address2" placeholder="{{__('Apartment, suite, etc.')}}">
                                    @error('ship_address2')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="shipping-zip" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Zip Code')}}</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" type="text" value="{{$user->ship_zip}}" name="ship_zip" id="shipping-zip" placeholder="{{__('Zip Code')}}">
                                    @error('ship_zip')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="shippingcity" class="form-label font-weight-bold text-muted small text-uppercase">{{__('City')}} *</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" type="text" name="ship_city" id="shippingcity" value="{{$user->ship_city}}" placeholder="{{__('City')}}">
                                    @error('ship_city')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="shipping-company" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Company')}}</label>
                                    <input class="form-control form-control-lg rounded-pill shadow-sm border-light" type="text" name="ship_company" id="shipping-company" value="{{$user->ship_company}}" placeholder="{{__('Company Name')}}">
                                    @error('ship_company')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            @if (DB::table('states')->count() > 0)
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="state_id" class="form-label font-weight-bold text-muted small text-uppercase">{{__('State')}} <small class="text-primary">({{__('include tax')}})</small></label>
                                        <select class="form-control form-control-lg rounded-pill shadow-sm border-light" name="state_id" id="state_id">
                                            <option value="" selected disabled>{{__('Select Shipping State')}}</option>
                                            @foreach (DB::table('states')->whereStatus(1)->get() as $state)
                                                <option value="{{$state->id}}" {{$user->state_id == $state->id ? 'selected' :''}} >{{$state->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('state_id')
                                            <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            @php
                                $hasStates = \Illuminate\Support\Facades\Schema::hasTable('states') && DB::table('states')->count() > 0;
                            @endphp
                            <div class="{{ $hasStates ? 'col-md-12' : 'col-md-6'}} ">
                                <div class="form-group mb-0">
                                    <label for="shipping-country" class="form-label font-weight-bold text-muted small text-uppercase">{{__('Country')}}</label>
                                    <select class="form-control form-control-lg rounded-pill shadow-sm border-light" name="ship_country" id="shipping-country">
                                        <option selected disabled>{{__('Choose Country')}}</option>
                                        @foreach ($countriesList as $country)
                                            <option value="{{$country->name}}" {{$user->ship_country == $country->name ? 'selected' :''}} >{{$country->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('ship_country')
                                        <p class="text-danger small mt-1 pl-3 font-weight-bold">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 text-end">
                                <button class="btn btn-primary rounded-pill px-5 py-3 font-weight-bold shadow-sm hover-scale text-uppercase" type="submit">
                                    {{__('Update Shipping Address')}}
                                </button>
                            </div>
                        </form>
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
            transform: scale(1.02);
        }
        
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(var(--brand-primary-rgb), 0.15);
            border-color: rgba(var(--brand-primary-rgb), 0.5);
        }

        .bg-primary-light { background-color: rgba(var(--brand-primary-rgb), 0.1); }
        .bg-info-light { background-color: rgba(23, 162, 184, 0.1); }
        
        .gap-3 { gap: 1rem; }
        
        .hover-primary:hover {
            color: var(--brand-primary) !important;
        }
    </style>
@endsection
