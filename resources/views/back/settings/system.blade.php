@extends('master.back')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/back/js/plugin/codemirror/codemirror.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/back/js/plugin/codemirror/monokai.css') }}">
    <style>
        /* Modern Loader Animation */
        .modern-loader {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(4px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .modern-loader.active {
            display: flex;
        }

        /* Spinner Container */
        .spinner-container {
            position: relative;
            width: 100px;
            height: 100px;
            margin-bottom: 30px;
        }

        /* Main Rotating Ring */
        .spinner-ring {
            width: 100%;
            height: 100%;
            border: 4px solid rgba(0, 123, 255, 0.15);
            border-top-color: #007bff;
            border-radius: 50%;
            animation: spin 1.2s linear infinite;
            position: absolute;
            top: 0;
            left: 0;
        }

        /* Secondary Ring */
        .spinner-ring:nth-child(2) {
            width: 85%;
            height: 85%;
            border: 4px solid rgba(40, 167, 69, 0.15);
            border-right-color: #28a745;
            animation: spin 0.9s linear infinite reverse;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Third Ring */
        .spinner-ring:nth-child(3) {
            width: 70%;
            height: 70%;
            border: 4px solid rgba(255, 193, 7, 0.15);
            border-bottom-color: #ffc107;
            animation: spin 0.6s linear infinite;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Loading Text */
        .loading-text {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-top: 20px;
            letter-spacing: 2px;
        }

        .loading-dots {
            display: inline-block;
            width: 4px;
            height: 4px;
            background: #007bff;
            border-radius: 50%;
            animation: blink 1.4s infinite;
            margin-left: 5px;
        }

        .loading-dots:nth-child(2) {
            animation-delay: 0.2s;
        }

        .loading-dots:nth-child(3) {
            animation-delay: 0.4s;
        }

        /* Animations */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes spin-reverse {
            0% {
                transform: rotate(360deg);
            }
            100% {
                transform: rotate(0deg);
            }
        }

        @keyframes blink {
            0%, 20%, 50%, 80%, 100% {
                opacity: 1;
            }
            40% {
                opacity: 0.5;
            }
            60% {
                opacity: 0.3;
            }
        }

        /* Pulse Animation for Glow Effect */
        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7);
            }
            50% {
                box-shadow: 0 0 0 20px rgba(0, 123, 255, 0);
            }
        }

    </style>
@endsection


@section('content')
    <!-- Modern Loader -->
   @if($setting->is_loader == 1)
    <div class="site-loader" id="siteLoader">
        <div class="loader-content">
            <div class="spinner-wrapper">
                @if($setting->loader)
                    <img src="{{ asset('storage/images/' . $setting->loader) }}" alt="Loader" style="max-width: 150px; height: auto;">
                @else
                    <div class="spinner"></div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-sm-flex align-items-center justify-content-between">
                    <h3 class="mb-0 bc-title"><b>{{ __('Basic Information') }}</b></h3>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                @include('alerts.alerts')
            </div>
        </div>

        <div class="row">

            <div class="col-xl-12 col-lg-12 col-md-12">

                <div class="card o-hidden border-0 shadow-lg">
                    <div class="card-body ">
                        <!-- Nested Row within Card Body -->
                        <form class="admin-form" action="{{ route('back.setting.update') }}" method="POST"
                            enctype="multipart/form-data">

                            @csrf


                            <div class="row">
                                <div class="col-xl-3 col-lg-3">
                                    <div class="nav flex-column m-3 nav-pills nav-secondary" id="v-pills-tab" role="tablist"
                                        aria-orientation="vertical">
                                        <a class="nav-link active" data-toggle="pill"
                                            href="#basic">{{ __('Basic Information') }}</a>
                                        <a class="nav-link" data-toggle="pill" href="#media">{{ __('Media') }}</a>
                                        <a class="nav-link" data-toggle="pill" href="#seo">{{ __('Seo') }}</a>

                                        <a class="nav-link" data-toggle="pill" href="#custom_css"
                                            id="newcss">{{ __('Custom Css') }}</a>
                                        <a class="nav-link" data-toggle="pill"
                                            href="#google_recaptcha">{{ __('Scripts') }}</a>
                                        <a class="nav-link" data-toggle="pill"
                                            href="#shop">{{ __('Shop & Checkout Page') }}</a>
                                        <a class="nav-link" data-toggle="pill"
                                            href="#footer">{{ __('Footer & Contact Page') }}</a>
                                        <a class="nav-link" data-toggle="pill"
                                            href="#autoparts">{{ __('Auto Parts Features') }}</a>
                                        <a class="nav-link" data-toggle="pill"
                                            href="#policies">{{ __('Policies') }}</a>
                                    </div>
                                </div>
                                <div class="col-xl-9 col-lg-9">


                                    <input type="hidden" name="is_validate" value="1">

                                    <div class="">
                                        <div id="tabs">
                                            <!-- Tab panes -->
                                            <div class="tab-content">
                                                <div id="basic" class="tab-pane active"><br>
                                                    <div class="row justify-content-center">
                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label for="title">{{ __('App Name') }} *</label>
                                                                <input type="text" name="title" class="form-control"
                                                                    id="title" placeholder="{{ __('Enter Website Title') }}"
                                                                    value="{{ $setting->title }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label for="home_page_title">{{ __('Home Page Title') }}
                                                                    *</label>
                                                                <input type="text" name="home_page_title"
                                                                    class="form-control" id="home_page_title"
                                                                    placeholder="{{ __('Enter Home Page Title') }}"
                                                                    value="{{ $setting->home_page_title }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label for="primary_color">{{ __('Primary Colour Code') }}
                                                                    *</label>
                                                                <input type="text" data-jscolor="" name="primary_color"
                                                                    class="form-control" id="primary_color"
                                                                    placeholder="{{ __('Enter Website Primary Colour Code') }}"
                                                                    value="{{ $setting->primary_color }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label for="is_decimal">{{ __('Decimal Separator') }}
                                                                    *</label>
                                                                <select name="is_decimal" id="is_decimal"
                                                                    class="form-control">
                                                                    <option value="1" {{ $setting->is_decimal == 1 ? 'selected' : '' }}>
                                                                        On</option>
                                                                    <option value="0" {{ $setting->is_decimal == 0 ? 'selected' : '' }}>
                                                                        Off</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label
                                                                    for="currency_direction">{{ __('Currency Direction') }}
                                                                    *</label>
                                                                <select name="currency_direction" id="currency_direction"
                                                                    class="form-control">
                                                                    <option value="1" {{ $setting->currency_direction == 1 ? 'selected' : '' }}>
                                                                        {{ __('Left ($100.00)') }}
                                                                    </option>
                                                                    <option value="0" {{ $setting->currency_direction == 0 ? 'selected' : '' }}>
                                                                        {{ __('Right (100.00$)') }}
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label for="decimal_separator">{{ __('Decimal Separator') }}
                                                                    *</label>
                                                                <select name="decimal_separator" id="decimal_separator"
                                                                    class="form-control">
                                                                    <option value="," {{ $setting->decimal_separator == ',' ? 'selected' : '' }}>
                                                                        {{ __('Comma (,)') }}
                                                                    </option>
                                                                    <option value="." {{ $setting->decimal_separator == '.' ? 'selected' : '' }}>
                                                                        {{ __('Dot (.)') }}
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label
                                                                    for="thousand_separator">{{ __('Thousand Separator') }}
                                                                    *</label>
                                                                <select name="thousand_separator" id="thousand_separator"
                                                                    class="form-control">
                                                                    <option value="," {{ $setting->thousand_separator == ',' ? 'selected' : '' }}>
                                                                        {{ __('Comma (,)') }}
                                                                    </option>
                                                                    <option value="." {{ $setting->thousand_separator == '.' ? 'selected' : '' }}>
                                                                        {{ __('Dot (.)') }}
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>

                                                <div id="theme" class="tab-pane"><br>

                                                    <div class="row justify-content-center">

                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label for="select_theme">{{ __('Select Home Page') }}
                                                                    *</label>
                                                                <select class="form-control" name="theme" id="select_theme">
                                                                    <option value="theme1" {{ $setting->theme == 'theme1' ? 'selected' : '' }}>
                                                                        {{ __('Home 1') }}
                                                                    </option>
                                                                    <option value="theme2" {{ $setting->theme == 'theme2' ? 'selected' : '' }}>
                                                                        {{ __('Home 2') }}
                                                                    </option>
                                                                    <option value="theme3" {{ $setting->theme == 'theme3' ? 'selected' : '' }}>
                                                                        {{ __('Home 3') }}
                                                                    </option>
                                                                    <option value="theme4" {{ $setting->theme == 'theme4' ? 'selected' : '' }}>
                                                                        {{ __('Home 4') }}
                                                                    </option>

                                                                </select>
                                                            </div>
                                                            <ul
                                                                class="nav nav-pills nav-justified nav-secondary nav-pills-no-bd">
                                                                <li class="nav-item">
                                                                    <a class="nav-link {{ $setting->theme == 'theme1' ? 'active' : '' }}"
                                                                        data-toggle="pill"
                                                                        href="#theme1">{{ __('Home 1') }}</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link {{ $setting->theme == 'theme2' ? 'active' : '' }}"
                                                                        data-toggle="pill"
                                                                        href="#theme2">{{ __('Home 2') }}</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link {{ $setting->theme == 'theme3' ? 'active' : '' }}"
                                                                        data-toggle="pill"
                                                                        href="#theme3">{{ __('Home 3') }}</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link {{ $setting->theme == 'theme4' ? 'active' : '' }}"
                                                                        data-toggle="pill"
                                                                        href="#theme4">{{ __('Home 4') }}</a>
                                                                </li>
                                                            </ul>

                                                            <div class="tab-content">

                                                                <div id="theme1"
                                                                    class="container tab-pane {{ $setting->theme == 'theme1' ? 'active' : '' }}">
                                                                    <br>
                                                                    <div class="col-lg-12">
                                                                        <div class="form-group">
                                                                            <div class="col-lg-12 pb-1 text-center">
                                                                                    <img class="admin-setting-img"
                                                                                        src="{{ asset('assets/images/placeholder.png') }}"
                                                                                        alt="No Image Found">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div id="theme2"
                                                                    class="container tab-pane {{ $setting->theme == 'theme2' ? 'active' : '' }}">
                                                                    <br>
                                                                    <div class="col-lg-12">
                                                                        <div class="form-group">
                                                                            <div class="col-lg-12 pb-1 text-center">
                                                                                <img class="admin-setting-img"
                                                                                    src="{{ asset('assets/images/placeholder.png') }}"
                                                                                    alt="No Image Found">
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div id="theme3"
                                                                    class="container tab-pane {{ $setting->theme == 'theme3' ? 'active' : '' }}">
                                                                    <br>
                                                                    <div class="row justify-content-center">

                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <div class="col-lg-12 pb-1 text-center">
                                                                                    <img class="admin-setting-img"
                                                                                        src="{{ asset('assets/images/placeholder.png') }}"
                                                                                        alt="No Image Found">
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="theme4"
                                                                    class="container tab-pane {{ $setting->theme == 'theme4' ? 'active' : '' }}">
                                                                    <br>
                                                                    <div class="row justify-content-center">
                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <div class="col-lg-12 pb-1 text-center">
                                                                                    <img class="admin-setting-img"
                                                                                        src="{{ asset('assets/images/placeholder.png') }}"
                                                                                        alt="No Image Found">
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="media" class="tab-pane"><br>

                                                    <div class="row justify-content-center">

                                                        <div class="col-lg-8">

                                                            <ul
                                                                class="nav nav-pills nav-justified nav-secondary nav-pills-no-bd">
                                                                <li class="nav-item">
                                                                    <a class="nav-link active" data-toggle="pill"
                                                                        href="#logo">{{ __('Logo') }}</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" data-toggle="pill"
                                                                        href="#favicon">{{ __('Favicon') }}</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" data-toggle="pill"
                                                                        href="#loader">{{ __('Loader') }}</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" data-toggle="pill"
                                                                        href="#breadcrumb">{{ __('Breadcrumb') }}</a>
                                                                </li>
                                                            </ul>

                                                            <div class="tab-content">

                                                                <div id="logo" class="container tab-pane active"><br>
                                                                    <div class="row justify-content-center">

                                                                        <div class="col-lg-12 ">

                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="name">{{ __('Current Image') }}</label>
                                                                                <div class="col-lg-12 pb-1">
                                                                                    <img class="admin-setting-img"
                                                                                        src="{{ $setting->logo ? url('storage/images/' . $setting->logo) : url('storage/images/placeholder.png') }}"
                                                                                        alt="No Image Found">
                                                                                </div>
                                                                                <span>{{ __('Image Size Should Be 140 x 40.') }}</span>
                                                                            </div>

                                                                            <div class="form-group position-relative ">
                                                                                <label class="file">
                                                                                    <input type="file" accept="image/*"
                                                                                        class="upload-photo" name="logo"
                                                                                        id="file"
                                                                                        aria-label="File browser example">
                                                                                    <span
                                                                                        class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                                                                </label>
                                                                            </div>

                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div id="favicon" class="container tab-pane"><br>
                                                                    <div class="row justify-content-center">

                                                                        <div class="col-lg-12">

                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="name">{{ __('Current Image') }}</label>
                                                                                <div class="col-lg-12 pb-1">
                                                                                    <img class="admin-setting-img my-mw-100"
                                                                                        src="{{ $setting->favicon ? url('storage/images/' . $setting->favicon) : url('storage/images/placeholder.png') }}"
                                                                                        alt="No Image Found">
                                                                                </div>
                                                                                <span>{{ __('Image Size Should Be 16 x 16.') }}</span>
                                                                            </div>

                                                                            <div class="form-group position-relative ">
                                                                                <label class="file">
                                                                                    <input type="file" accept="image/*"
                                                                                        class="upload-photo" name="favicon"
                                                                                        id="file"
                                                                                        aria-label="File browser example">
                                                                                    <span
                                                                                        class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                                                                </label>
                                                                            </div>

                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div id="loader" class="container tab-pane"><br>
                                                                    <div class="row justify-content-center">

                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <label class="switch-primary">
                                                                                    <input type="checkbox"
                                                                                        class="switch switch-bootstrap "
                                                                                        name="is_loader" value="1" {{ $setting->is_loader == 1 ? 'checked' : '' }}>
                                                                                    <span class="switch-body"></span>
                                                                                    <span
                                                                                        class="switch-text">{{ __('Display Loader') }}</span>
                                                                                </label>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="name">{{ __('Current Image') }}</label>
                                                                                <div class="col-lg-12 pb-1">
                                                                                    <img class="admin-setting-img my-mw-100"
                                                                                        src="{{ $setting->loader ? url('storage/images/' . $setting->loader) : url('storage/images/placeholder.png') }}"
                                                                                        alt="No Image Found">
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group position-relative ">
                                                                                <label class="file">
                                                                                    <input type="file" accept="image/*"
                                                                                        class="upload-photo" name="loader"
                                                                                        id="file"
                                                                                        aria-label="File browser example">
                                                                                    <span
                                                                                        class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                                                                </label>
                                                                            </div>



                                                                        </div>
                                                                    </div>

                                                                </div>

                                                                <div id="breadcrumb" class="container tab-pane"><br>
                                                                    <div class="row justify-content-center">
                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="name">{{ __('Current Image') }}</label>
                                                                                <div class="col-lg-12 pb-1">
                                                                                    <img class="admin-setting-img my-mw-100"
                                                                                        src="{{ $setting->breadcrumb_image ? url('storage/images/' . $setting->breadcrumb_image) : url('storage/images/placeholder.png') }}"
                                                                                        alt="No Image Found">
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group position-relative ">
                                                                                <label class="file">
                                                                                    <input type="file" accept="image/*"
                                                                                        class="upload-photo"
                                                                                        name="breadcrumb_image" id="file"
                                                                                        aria-label="File browser example">
                                                                                    <span
                                                                                        class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div id="seo" class="tab-pane"><br>

                                                    <div class="row justify-content-center">

                                                        <div class="col-lg-12 ">

                                                            <div class="form-group">
                                                                <label for="name">{{ __('Meta Image') }}</label>
                                                                <div class="col-lg-12 pb-1">
                                                                    <img class="admin-setting-img"
                                                                        src="{{ $setting->meta_image ? url('storage/images/' . $setting->meta_image) : url('storage/images/placeholder.png') }}"
                                                                        alt="No Image Found">
                                                                </div>
                                                                <span>{{ __('Image Size Should Be 1200 x 627.') }}</span>
                                                            </div>

                                                            <div class="form-group position-relative ">
                                                                <label class="file">
                                                                    <input type="file" accept="image/*" class="upload-photo"
                                                                        name="meta_image" id="file"
                                                                        aria-label="File browser example">
                                                                    <span
                                                                        class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                                                </label>
                                                            </div>

                                                        </div>


                                                        <div class="col-lg-12">



                                                            <div class="form-group">
                                                                <label for="meta_keywords">{{ __('Site Meta Keywords') }}
                                                                    *</label>
                                                                <input type="text" name="meta_keywords" class="tags"
                                                                    id="meta_keywords"
                                                                    placeholder="{{ __('Site Meta Keywords') }}"
                                                                    value="{{ $setting->meta_keywords }}">
                                                            </div>

                                                            <div class="form-group">
                                                                <label
                                                                    for="meta_description">{{ __('Site Meta Description') }}
                                                                    *</label>
                                                                <textarea name="meta_description" id="meta_description"
                                                                    class="form-control" rows="5"
                                                                    placeholder="{{ __('Enter Site Meta Description') }}">{{ $setting->meta_description }}</textarea>
                                                            </div>

                                                            <div class="form-group">
                                                                <label
                                                                    for="meta_description_ar">{{ __('Site Meta Description (Arabic)') }}
                                                                    *</label>
                                                                <textarea name="meta_description_ar" id="meta_description_ar"
                                                                    class="form-control" rows="5"
                                                                    placeholder="{{ __('Enter Site Meta Description (Arabic)') }}">{{ $setting->meta_description_ar }}</textarea>
                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                                <div id="custom_css" class="tab-pane">
                                                    <div class="row justify-content-center">
                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label>{{ __('Custom Css') }} *</label>
                                                                <textarea name="custom_css" class="form-control"
                                                                    id="custom_css_area"
                                                                    placeholder="{{ __('Custom Css') }}">{{ $setting->custom_css }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="links" class="tab-pane"><br>

                                                    <div class="row justify-content-center">

                                                        <div class="col-lg-6 offset-lg-3">
                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_shop" value="1" {{ $setting->is_shop == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Shop') }}</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6 offset-lg-3">
                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_blog" value="1" {{ $setting->is_blog == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Blog') }}</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 offset-lg-3">
                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_campaign" value="1" {{ $setting->is_campaign == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Campaign') }}</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 offset-lg-3">
                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_brands" value="1" {{ $setting->is_brands == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Brand') }}</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6 offset-lg-3">
                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status" name="is_faq"
                                                                        value="1" {{ $setting->is_faq == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span class="switch-text">{{ __('Display Faq') }}</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6 offset-lg-3">
                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_contact" value="1" {{ $setting->is_contact == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Contact') }}</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>

                                                <div id="google_recaptcha" class="tab-pane"><br>
                                                    <div class="row justify-content-center">

                                                        <div class="col-lg-8">

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_google_analytics" value="1" {{ $setting->is_google_analytics == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Enable Google Analytics') }}</span>
                                                                </label>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>{{ __('Google Analytics') }} *</label>
                                                                <textarea name="google_analytics" class="form-control" id=""
                                                                    placeholder="{{ __('Google Analytics') }}">{{ $setting->google_analytics }}</textarea>
                                                            </div>

                                                            <hr>

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_google_adsense" value="1" {{ $setting->is_google_adsense == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Enable Google Adsense Code') }}</span>
                                                                </label>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>{{ __('Google Adsense Code') }} *</label>
                                                                <textarea name="google_adsense" class="form-control" id=""
                                                                    placeholder="{{ __('Google Adsense Code') }}">{{ $setting->google_adsense }}</textarea>
                                                            </div>


                                                            <hr>

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="recaptcha" value="1" {{ $setting->recaptcha == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Google Recaptcha') }}</span>
                                                                </label>
                                                            </div>
                                                            <div class="form-group">
                                                                <label
                                                                    for="google_recaptcha_site_key">{{ __('Google Rechaptcha Site Key') }}
                                                                    *</label>
                                                                <input type="text" name="google_recaptcha_site_key"
                                                                    class="form-control" id="google_recaptcha_site_key"
                                                                    placeholder="{{ __('Google Rechaptcha Site Key') }}"
                                                                    value="{{ $setting->google_recaptcha_site_key }}">
                                                            </div>
                                                            <div class="form-group">
                                                                <label
                                                                    for="google_recaptcha_secret_key">{{ __('Google Rechaptcha Secret Key') }}</label>
                                                                <input type="text" name="google_recaptcha_secret_key"
                                                                    class="form-control" id="google_recaptcha_secret_key"
                                                                    placeholder="{{ __('Google Rechaptcha Secret Key') }}"
                                                                    value="{{ $setting->google_recaptcha_secret_key }}">
                                                            </div>


                                                            <hr>



                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_facebook_pixel" value="1" {{ $setting->is_facebook_pixel == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Facebook Pixel') }}</span>
                                                                </label>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>{{ __('Facebook Pixel') }} *</label>
                                                                <textarea name="facebook_pixel" class="form-control" id=""
                                                                    placeholder="{{ __('Facebook Pixel') }}">{{ $setting->facebook_pixel }}</textarea>
                                                            </div>


                                                            <hr>

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_facebook_messenger" value="1" {{ $setting->is_facebook_messenger == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Facebook Messenger') }}</span>
                                                                </label>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>{{ __('Facebook Messenger Page Id') }} *</label>
                                                                <textarea name="facebook_messenger" class="form-control"
                                                                    id=""
                                                                    placeholder="{{ __('Facebook Messenger Page Id') }}">{{ $setting->facebook_messenger }}</textarea>
                                                            </div>


                                                            <hr>

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_disqus" value="1" {{ $setting->is_disqus == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Display Disqus') }}</span>
                                                                </label>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>{{ __('Disqus Link') }} *</label>
                                                                <textarea name="disqus" class="form-control" id=""
                                                                    placeholder="{{ __('Disqus Link') }}">{{ $setting->disqus }}</textarea>
                                                            </div>

                                                        </div>

                                                    </div>
                                                </div>

                                                <div id="shop" class="tab-pane"><br>
                                                    <div class="row justify-content-center">

                                                        <div class="col-lg-8">

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_show_category" value="1" {{ $setting->is_show_category == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Show Category On Header') }}</span>
                                                                </label>
                                                            </div>

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_attribute_search" value="1" {{ $setting->is_attribute_search == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Enable Filter By Attribute & Attribute Options') }}</span>
                                                                </label>
                                                            </div>


                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_range_search" value="1" {{ $setting->is_range_search == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Enable Filter By Price Range') }}</span>
                                                                </label>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="attribute_type">{{ __('Product Attribute') }}
                                                                    *</label>
                                                                <select name="attribute_type" class="form-control"
                                                                    id="attribute_type">
                                                                    <option value="selectbox" {{ $setting->attribute_type == 'selectbox' ? 'selected' : '' }}>
                                                                        {{ __('Select Box') }}
                                                                    </option>
                                                                    <option value="radio" {{ $setting->attribute_type == 'radio' ? 'selected' : '' }}>
                                                                        {{ __('Radio Button') }}
                                                                    </option>
                                                                </select>
                                                            </div>



                                                            <div class="form-group">
                                                                <label for="view_product">{{ __('View Product') }}
                                                                    *</label>
                                                                <input type="text" name="view_product" class="form-control"
                                                                    id="view_product" placeholder="{{ __('View Product') }}"
                                                                    value="{{ $setting->view_product }}">
                                                            </div>



                                                            <div class="form-group">
                                                                <label for="max_price">{{ __('Price Range Max') }}
                                                                    *</label>
                                                                <input type="text" name="max_price" class="form-control"
                                                                    id="max_price" placeholder="{{ __('Price Range Max') }}"
                                                                    value="{{ $setting->max_price }}">
                                                            </div>

                                                            <hr>

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_single_checkout" value="1" {{ $setting->is_single_checkout == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Enable Single Page Checkout') }}</span>
                                                                </label>
                                                            </div>

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_guest_checkout" value="1" {{ $setting->is_guest_checkout == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Enable Guest Checkout') }}</span>
                                                                </label>
                                                            </div>

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_privacy_trams" value="1" {{ $setting->is_privacy_trams == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Enable Privacy & Terms Conditions') }}</span>
                                                                </label>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="policy_link">{{ __('Privacy Policy Link') }}
                                                                    *</label>
                                                                <input type="text" name="policy_link" class="form-control"
                                                                    id="policy_link"
                                                                    placeholder="{{ __('Privacy Policy') }}"
                                                                    value="{{ $setting->policy_link }}">
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="terms_link">{{ __('Terms of Service Link') }}
                                                                    *</label>
                                                                <input type="text" name="terms_link" class="form-control"
                                                                    id="terms_link"
                                                                    placeholder="{{ __('Terms of Service') }}"
                                                                    value="{{ $setting->terms_link }}">
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <div id="footer" class="tab-pane"><br>
                                                    <div class="row justify-content-center">
                                                        <div class="col-lg-8">
                                                            <ul
                                                                class="nav nav-pills nav-justified nav-secondary nav-pills-no-bd">
                                                                <li class="nav-item">
                                                                    <a class="nav-link active" data-toggle="pill"
                                                                        href="#footer_basic">{{ __('Basic') }}</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" data-toggle="pill"
                                                                        href="#footer_link">{{ __('Social Link') }}</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" data-toggle="pill"
                                                                        href="#working_days">{{ __('Working Days') }}</a>
                                                                </li>
                                                            </ul>

                                                            <div class="tab-content">

                                                                <div id="footer_basic" class="container tab-pane active">
                                                                    <br>
                                                                    <div class="row justify-content-center">

                                                                        <div class="col-lg-12">

                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="footer_address">{{ __('Store Address') }}
                                                                                    *</label>
                                                                                <input type="text" name="footer_address"
                                                                                    class="form-control" id="footer_address"
                                                                                    placeholder="{{ __('Store Address') }}"
                                                                                    value="{{ $setting->footer_address }}">
                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="footer_phone">{{ __('Store Phone Number') }}
                                                                                    *</label>
                                                                                <input type="text" name="footer_phone"
                                                                                    class="form-control" id="footer_phone"
                                                                                    placeholder="{{ __('Store Phone Number') }}"
                                                                                    value="{{ $setting->footer_phone }}">
                                                                            </div>


                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="footer_email">{{ __('Store Email') }}
                                                                                    *</label>
                                                                                <input type="email" name="footer_email"
                                                                                    class="form-control" id="footer_email"
                                                                                    placeholder="{{ __('Store Email') }}"
                                                                                    value="{{ $setting->footer_email }}">
                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="footer_gateway_img">{{ __('Current Gateway Image') }}</label>
                                                                                <div class="col-lg-12 pb-1">
                                                                                    <img class="admin-setting-img"
                                                                                        src="{{ $setting->footer_gateway_img ? url('/storage/images/' . $setting->footer_gateway_img) : url('/storage/images/placeholder.png') }}"
                                                                                        alt="No Image Found">
                                                                                </div>
                                                                                <span>{{ __('Image Size Should Be 324 x 31.') }}</span>
                                                                            </div>

                                                                            <div class="form-group position-relative ">
                                                                                <label class="file">
                                                                                    <input type="file" accept="image/*"
                                                                                        class="upload-photo"
                                                                                        name="footer_gateway_img"
                                                                                        id="footer_gateway_img"
                                                                                        aria-label="File browser example">
                                                                                    <span
                                                                                        class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                                                                </label>
                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="copy_right">{{ __('Copyright') }}
                                                                                    *</label>
                                                                                <textarea name="copy_right" id="copy_right"
                                                                                    class="form-control" rows="3"
                                                                                    placeholder="{{ __('Copyright') }}">{{ $setting->copy_right }}</textarea>
                                                                            </div>


                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div id="footer_link" class="container tab-pane"><br>
                                                                    <div class="row justify-content-center">

                                                                        <div class="col-lg-12">
                                                                            <div id="social-section">
                                                                                <div class="text-right">
                                                                                    <button type="button"
                                                                                        class="btn btn-success add-social ml-2"
                                                                                        data-text="{{ __('Social Link') }}">
                                                                                        <i class="fa fa-plus"></i>
                                                                                    </button>
                                                                                </div>
                                                                                @php
                                                                                    $links = json_decode(
                                                                                        $setting->social_link,
                                                                                        true,
                                                                                    )['links'];
                                                                                    $icons = json_decode(
                                                                                        $setting->social_link,
                                                                                        true,
                                                                                    )['icons'];
                                                                                @endphp
                                                                                @foreach ($links as $link_key => $link)
                                                                                    <div class="d-flex">
                                                                                         <div class="mr-2">
                                                                                             <div class="form-group mb-0">
                                                                                                 <div class="social-icon-wrapper position-relative" style="width: 50px; height: 50px;">
                                                                                                     @php
                                                                                                         $icon_src = asset('assets/images/placeholder.png');
                                                                                                         if($icons[$link_key]) {
                                                                                                             if(strpos($icons[$link_key], '.') !== false) {
                                                                                                                 $icon_src = asset('storage/images/' . $icons[$link_key]);
                                                                                                             }
                                                                                                         }
                                                                                                     @endphp
                                                                                                     <img src="{{ $icon_src }}" 
                                                                                                          class="social-icon-preview img-thumbnail w-100 h-100 object-fit-contain cursor-pointer" 
                                                                                                          id="social_icon_preview_{{ $link_key }}"
                                                                                                          onclick="$(this).next().click()"
                                                                                                          title="{{ __('Click to upload icon') }}">
                                                                                                     <input type="file" name="social_icons[]" class="d-none social-icon-file" accept="image/*" onchange="previewSocialIcon(this, 'social_icon_preview_{{ $link_key }}')">
                                                                                                     <input type="hidden" name="old_social_icons[]" value="{{ $icons[$link_key] }}">
                                                                                                 </div>
                                                                                             </div>
                                                                                         </div>
                                                                                        <div class="flex-grow-1">
                                                                                            <div class="form-group">
                                                                                                <input type="text"
                                                                                                    class="form-control"
                                                                                                    name="social_links[]"
                                                                                                    placeholder="{{ __('Social Link') }}"
                                                                                                    value="{{ $link }}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flex-btn">


                                                                                            <button type="button"
                                                                                                class="btn btn-danger remove-social"
                                                                                                data-text="{{ __('Social Link') }}">
                                                                                                <i class="fa fa-minus"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div id="working_days" class="container tab-pane"><br>
                                                                    <div class="row justify-content-center">

                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="working_days_from_to">{{ __('From & Till Day') }}
                                                                                    *</label>
                                                                                <input type="text"
                                                                                    name="working_days_from_to"
                                                                                    class="form-control"
                                                                                    id="working_days_from_to"
                                                                                    placeholder="{{ __('Enter From & Till Day') }}"
                                                                                    value="{{ $setting->working_days_from_to }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <label
                                                                                    for="friday_start">{{ __('From Time') }}
                                                                                    *</label>
                                                                                <input type="text" name="friday_start"
                                                                                    class="form-control timepicker"
                                                                                    id="friday_start"
                                                                                    placeholder="{{ __('Monday-Friday from') }}"
                                                                                    value="{{ $setting->friday_start }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <label for="friday_end">{{ __('Till') }}
                                                                                    *</label>
                                                                                <input type="text" name="friday_end"
                                                                                    class="form-control timepicker"
                                                                                    id="friday_end"
                                                                                    placeholder="{{ __('Till') }}"
                                                                                    value="{{ $setting->friday_end }}">
                                                                            </div>
                                                                        </div>


                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                </div>

                                                <div id="autoparts" class="tab-pane"><br>
                                                    <div class="row justify-content-center">
                                                        <div class="col-lg-8">
                                                          

                                                           

                                                            <div class="form-group">
                                                                <label class="switch-primary">
                                                                    <input type="checkbox"
                                                                        class="switch switch-bootstrap status"
                                                                        name="is_part_request" value="1" {{ $setting->is_part_request == 1 ? 'checked' : '' }}>
                                                                    <span class="switch-body"></span>
                                                                    <span
                                                                        class="switch-text">{{ __('Enable "Request a Part" Feature') }}</span>
                                                                </label>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="policies" class="tab-pane"><br>
                                                    <div class="row justify-content-center">
                                                        <div class="col-lg-10">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="privacy_policy">{{ __('Privacy Policy') }}</label>
                                                                        <textarea name="privacy_policy" id="privacy_policy" class="form-control ck-editor-area" rows="5"
                                                                            placeholder="{{ __('Enter Privacy Policy') }}">{{ $setting->privacy_policy }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group text-right">
                                                                        <label for="privacy_policy_ar">{{ __('Privacy Policy (Arabic)') }}</label>
                                                                        <textarea name="privacy_policy_ar" id="privacy_policy_ar" class="form-control ck-editor-area" rows="5"
                                                                            dir="rtl" placeholder="{{ __('Enter Privacy Policy (Arabic)') }}">{{ $setting->privacy_policy_ar }}</textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="refund_policy">{{ __('Refund Policy') }}</label>
                                                                        <textarea name="refund_policy" id="refund_policy" class="form-control ck-editor-area" rows="5"
                                                                            placeholder="{{ __('Enter Refund Policy') }}">{{ $setting->refund_policy }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group text-right">
                                                                        <label for="refund_policy_ar">{{ __('Refund Policy (Arabic)') }}</label>
                                                                        <textarea name="refund_policy_ar" id="refund_policy_ar" class="form-control ck-editor-area" rows="5"
                                                                            dir="rtl" placeholder="{{ __('Enter Refund Policy (Arabic)') }}">{{ $setting->refund_policy_ar }}</textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="terms_conditions">{{ __('Terms and Conditions') }}</label>
                                                                        <textarea name="terms_conditions" id="terms_conditions" class="form-control ck-editor-area" rows="5"
                                                                            placeholder="{{ __('Enter Terms and Conditions') }}">{{ $setting->terms_conditions }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group text-right">
                                                                        <label for="terms_conditions_ar">{{ __('Terms and Conditions (Arabic)') }}</label>
                                                                        <textarea name="terms_conditions_ar" id="terms_conditions_ar" class="form-control ck-editor-area" rows="5"
                                                                            dir="rtl" placeholder="{{ __('Enter Terms and Conditions (Arabic)') }}">{{ $setting->terms_conditions_ar }}</textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="return_policy">{{ __('Return Policy') }}</label>
                                                                        <textarea name="return_policy" id="return_policy" class="form-control ck-editor-area" rows="5"
                                                                            placeholder="{{ __('Enter Return Policy') }}">{{ $setting->return_policy }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group text-right">
                                                                        <label for="return_policy_ar">{{ __('Return Policy (Arabic)') }}</label>
                                                                        <textarea name="return_policy_ar" id="return_policy_ar" class="form-control ck-editor-area" rows="5"
                                                                            dir="rtl" placeholder="{{ __('Enter Return Policy (Arabic)') }}">{{ $setting->return_policy_ar }}</textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group d-flex justify-content-center">
                                        <button type="submit" class="btn btn-primary ">{{ __('Submit') }}</button>
                                    </div>


                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection


@section('scripts')
    <script src="{{ asset('assets/back/js/plugin/codemirror/codemirror.js') }}"></script>
    <script src="{{ asset('assets/back/js/plugin/codemirror/css.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
    <style>
        .ck-editor__editable {
            min-height: 250px !important;
            max-height: 500px !important;
        }
        .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) {
            border-color: #e5e7eb !important;
        }
    </style>
    <script>
        $(document).ready(function () {
            // Initialize CKEditor 5
            document.querySelectorAll('.ck-editor-area').forEach((textarea) => {
                ClassicEditor
                    .create(textarea, {
                        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'insertTable', 'mediaEmbed', '|', 'undo', 'redo'],
                        language: '{{ app()->getLocale() == "ar" ? "ar" : "en" }}'
                    })
                    .then(editor => {
                        // Ensure data is synced for form submission
                        editor.model.document.on('change:data', () => {
                            textarea.value = editor.getData();
                        });
                    })
                    .catch(error => {
                        console.error(error);
                    });
            });
            var editor = CodeMirror.fromTextArea(document.getElementById("custom_css_area"), {
                mode: "text/css",
                matchBrackets: true,
                theme: "monokai"
            });

            // Show loader on form submit
            $('.admin-form').on('submit', function () {
                const loader = document.getElementById('modernLoader');
                if (loader) {
                    loader.classList.add('active');
                    // Auto hide after 30 seconds (safety timeout)
                    setTimeout(function () {
                        loader.classList.remove('active');
                    }, 30000);
                }
            });

            // Profile Image Preview
            function previewSocialIcon(input, targetId) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#' + targetId).attr('src', e.target.result);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
            window.previewSocialIcon = previewSocialIcon;

            // Remove social link row - defined here to ensure it works on this page
            $(document).off('click', '.remove-social').on('click', '.remove-social', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).closest('.d-flex').remove();
            });
        });
    </script>
@endsection
