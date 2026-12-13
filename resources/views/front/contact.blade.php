@extends('master.front')
@section('meta')
    <meta name="keywords" content="{{$setting->meta_keywords}}">
    <meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('title')
    {{__('Contact')}}
@endsection

@section('content')
    <style>
        /* Premium Contact Styles */
        .contact-page .widget-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 16px;
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #1a1a1a;
            border-bottom: none;
        }

        .contact-page .widget-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--brand-primary);
        }

        [dir="rtl"] .contact-page .widget-title::after {
            left: auto;
            right: 0;
        }

        h3.widget-title {
            color: #d44d16;
        }

        ul.contact-info-list {
            padding-bottom: 5px;
        }
        .contact-info-card {
            color: #454544;
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            border: 1px solid #eee;
            margin-bottom: 8px;
        }

        .contact-info-card:hover {
            transform: translateY(-5px);
            border-color: var(--brand-primary);
        }

        .contact-form-box {
            background: #fff;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid #eee;
        }

        .form-control-lg {
            height: 50px;
            border-radius: 4px;
            font-size: 15px;
            border: 1px solid #e1e1e1;
            padding: 10px 20px;
        }

        .form-control-lg:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(var(--brand-primary-rgb), 0.1);
            outline: none;
        }

        .btn-primary.submit-btn {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            padding: 12px 40px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .btn-primary.submit-btn:hover {
            background: #333;
            border-color: #333;
            transform: translateY(-2px);
        }

        .social-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f5f5f5;
            color: #555;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .social-button:hover {
            background: var(--brand-primary);
            color: #fff;
        }
    </style>

    <!-- Start breadcrumb section -->
    <section class="breadcrumb__section breadcrumb__bg position-relative overflow-hidden"
        style="padding: 140px 0; @if($setting->breadcrumb_image_contact) background-image: url('{{ url('/storage/images/' . $setting->breadcrumb_image_contact) }}'); background-size: cover; background-position: center; @endif">
        <div class="container">
            <div class="row row-cols-1">
                <div class="col">
                    <div class="breadcrumb__content text-center">
                        <h1 class="breadcrumb__content--title text-white h2 font-weight-black mb-10">{{__('Contact Us')}}
                        </h1>
                        <ul class="breadcrumb__content--menu d-flex justify-content-center">
                            <li class="breadcrumb__content--menu__items"><a class="text-white font-weight-medium"
                                    href="{{route('front.index')}}">{{__('Home')}}</a></li>
                            <li class="breadcrumb__content--menu__items"><span
                                    class="text-white-50">{{__('Contact')}}</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End breadcrumb section -->

    <!-- Page Content-->
    <div class="container padding-bottom-3x py-5 contact-page">
        <div class="row">
            <div class="col-lg-4 col-md-5 order-lg-1 order-md-2">
                <!-- Widget Contacts-->
                <div class="contact-info-card reveal" data-anim="animate__fadeInLeft">
                    <h3 class="widget-title">{{__('Working Days')}}</h3>
                    <ul class="contact-info-list">
                        <li>
                            <span class="contact-info-label">{{__('Mon - Sat')}}:</span>
                            <span class="contact-info-value">{{ str_replace(['AM', 'PM', 'am', 'pm'], [__('AM'), __('PM'), __('AM'), __('PM')], $setting->friday_start) }} - {{ str_replace(['AM', 'PM', 'am', 'pm'], [__('AM'), __('PM'), __('AM'), __('PM')], $setting->friday_end) }}</span>
                        </li>
                        <li>
                            <span class="contact-info-label">{{__('Sunday')}}:</span>
                            <span class="contact-info-value">{{__('Closed')}}</span>
                        </li>
                        <li>
                            <span class="contact-info-label">{{__('Break Time')}}:</span>
                            <span class="contact-info-value">{{ str_replace(['AM', 'PM', 'am', 'pm'], [__('AM'), __('PM'), __('AM'), __('PM')], __('2:00 PM - 4:00 PM')) }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Widget Address-->
                <div class="contact-info-card reveal" data-anim="animate__fadeInLeft" data-delay="0.1s">
                    <ul class="list-icon mb-4 list-unstyled">
                        <li class="mb-3 d-flex align-items-center"> <i class="fas fa-map-marker-alt text-primary mr-3"
                                style="width: 20px;"></i> {{$setting->footer_address}}</li>
                        <li class="d-flex align-items-center"> <i class="fas fa-phone-alt text-primary mr-3"
                                style="width: 20px;"></i> <span dir="ltr">{{$setting->footer_phone}}</span></li>
                    </ul>

                    @php
                        $links = json_decode($setting->social_link, true)['links'];
                        $icons = json_decode($setting->social_link, true)['icons'];
                    @endphp

                    <div class="pt-2">
                        @foreach ($links as $link_key => $link)
                            @if($link)
                                <a class="social-button shadow-none" href="{{$link}}"
                                    data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="{{ $icons[$link_key] }}">
                                    @if(strpos($icons[$link_key], 'fa-') === false && $icons[$link_key])
                                        <img src="{{ asset('storage/images/'.$icons[$link_key]) }}" 
                                            style="width: 22px; height: 22px; object-fit: contain; vertical-align: middle;" 
                                            alt="Social Icon">
                                    @else
                                        <i class="{{ $icons[$link_key] }}"></i>
                                    @endif
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="contact-info-card p-0 overflow-hidden">
                    <div class="px-4 pt-4">
                        <h3 class="widget-title">{{__('Our Address')}}</h3>
                    </div>
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3607.7123!2d55.3049!3d25.2726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f4306e21267fd%3A0xfc383e0255754f6d!2sMR.SMART%20AUTO%20ACCESSORIES!5e0!3m2!1sen!2sae!4v1712590000000!5m2!1sen!2sae" 
                        width="100%" 
                        height="200" 
                        style="border:0; display: block;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <div class="col-lg-8 col-md-7 order-lg-2 order-md-1">
                <div class="contact-form-box reveal" data-anim="animate__fadeInRight">
                    <h2 class="h3 font-weight-bold mb-4">{{ __('Tell Us Your Message') }}</h2>
                    <form class="row mt-2" method="Post" action="{{route('front.contact.submit')}}">
                        @csrf
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="first-name" class="font-weight-bold text-dark mb-2">{{__('First Name')}}</label>
                                <input class="form-control form-control-lg" name="first_name" type="text" id="first-name"
                                    placeholder="{{__('Enter your first name')}}">
                                @error('first_name')
                                    <p class="text-danger small mt-1">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="last-name" class="font-weight-bold text-dark mb-2">{{__('Last Name')}}</label>
                                <input class="form-control form-control-lg" name="last_name" type="text" id="last-name"
                                    placeholder="{{__('Enter your last name')}}">
                                @error('last_name')
                                    <p class="text-danger small mt-1">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="contact-email" class="font-weight-bold text-dark mb-2">{{__('E-mail')}}</label>
                                <input class="form-control form-control-lg" type="email" name="email" id="contact-email"
                                    placeholder="{{__('Enter your email')}}">
                                @error('email')
                                    <p class="text-danger small mt-1">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="contact-tel" class="font-weight-bold text-dark mb-2">{{__('Phone')}}</label>
                                <input class="form-control form-control-lg" type="text" name="phone" id="contact-tel"
                                    placeholder="{{__('Enter your phone number')}}">
                                @error('phone')
                                    <p class="text-danger small mt-1">{{$message}}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label for="message-text" class="font-weight-bold text-dark mb-2">{{__('Message')}}</label>
                                <textarea class="form-control form-control-lg" rows="8" name="message" id="message-text"
                                    placeholder="{{__('Write your message here...')}}" style="height: auto;"></textarea>
                                @error('message')
                                    <p class="text-danger small mt-1">{{$message}}</p>
                                @enderror
                            </div>
                        </div>

                        <input type="text" name="honeypot" id="honeypot" value="" style="display:none;">

                        @if ($setting->recaptcha == 1)
                            <div class="col-lg-12 mb-4">
                                {!! NoCaptcha::renderJs() !!}
                                {!! NoCaptcha::display() !!}
                                @if ($errors->has('g-recaptcha-response'))
                                    @php
                                        $errmsg = $errors->first('g-recaptcha-response');
                                    @endphp
                                    <p class="text-danger mb-0">{{__("$errmsg")}}</p>
                                @endif
                            </div>
                        @endif

                        <div class="col-12 text-right">
                            <button class="btn btn-primary submit-btn" type="submit">
                                <span>{{ __('Send Message') }}</span>
                                <i class="fas fa-paper-plane ml-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
@endsection
