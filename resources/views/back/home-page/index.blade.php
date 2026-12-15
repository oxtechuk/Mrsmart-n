@extends('master.back')
@section('styles')
    <link rel="stylesheet" href="{{asset('assets/back/css/select2.css')}}">
@endsection
@section('content')

    <!-- Start of Main Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-sm-flex align-items-center justify-content-between">
                    <h3 class="mb-0 bc-title"><b>{{ __('Home Page Customization') }}</b></h3>
                    <a href="{{ route('back.clear.homepage.cache') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                        <i class="fas fa-broom mr-2"></i> {{ __('Clear Homepage Cache') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Create Table Btn --}}

        <!-- DataTales -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-5 col-md-3">
                        <div class="nav flex-column nav-pills nav-secondary" id="v-pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <a class="nav-link active" id="v-pills-t9-tab" data-toggle="pill" href="#v-pills-t9" role="tab"
                                aria-controls="v-pills-t9" aria-selected="true">{{ __('Hero Section') }}</a>
                            <a class="nav-link" id="v-pills-t1-tab" data-toggle="pill" href="#v-pills-t1" role="tab"
                                aria-controls="v-pills-t1" aria-selected="false">{{ __('Promo Banners (3 Grid)') }}</a>
                            <a class="nav-link" id="v-pills-t10-tab" data-toggle="pill" href="#v-pills-t10" role="tab"
                                aria-controls="v-pills-t10" aria-selected="false">{{ __('Campaign Banner') }}</a>
                            <a class="nav-link" id="v-pills-custom-tab" data-toggle="pill" href="#v-pills-custom" role="tab"
                                aria-controls="v-pills-custom" aria-selected="false">{{ __('Custom Sections') }}</a>
                            <a class="nav-link" id="v-pills-breadcrumb-tab" data-toggle="pill" href="#v-pills-breadcrumb" role="tab"
                                aria-controls="v-pills-breadcrumb" aria-selected="false">{{ __('Breadcrumb Image') }}</a>
                            <a class="nav-link" id="v-pills-top-header-tab" data-toggle="pill" href="#v-pills-top-header" role="tab"
                                aria-controls="v-pills-top-header" aria-selected="false">{{ __('Top Header') }}</a>
                            <a class="nav-link" id="v-pills-popup-tab" data-toggle="pill" href="#v-pills-popup" role="tab"
                                aria-controls="v-pills-popup" aria-selected="false">{{ __('Popup') }}</a>
                            <a class="nav-link" id="v-pills-search-tab" data-toggle="pill" href="#v-pills-search" role="tab"
                                aria-controls="v-pills-search" aria-selected="false">{{ __('Search Banner') }}</a>
                            <a class="nav-link" href="{{ route('back.setting.system') }}#loader_tab" >{{ __('Loader Settings') }}</a>
                        </div>
                    </div>
                    <div class="col-7 col-md-9">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-t9" role="tabpanel"
                                aria-labelledby="v-pills-t9-tab">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-lg-12">
                                        <div class="btn-group w-100" role="group" aria-label="Language Switcher">
                                            <button type="button" class="btn btn-secondary active language-btn"
                                                data-lang="en" data-section="hero">{{ __('English') }}</button>
                                            <button type="button" class="btn btn-outline-secondary language-btn"
                                                data-lang="ar" data-section="hero">{{ __('Arabic') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <form class="admin-form" action="{{route('back.hero.banner.update')}}" method="POST"
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="language" value="en" class="language-input">
                                    @include('alerts.alerts')
                                    @csrf
                                    <div class="language-section en-section active">
                                        <!-- BANNER 1 (English) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 1 (English)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name">{{ __('Image 1') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($hero_banner['img1']) ? asset('storage/images/' . $hero_banner['img1']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($hero_banner['img1']))
                                                    <a href="{{ route('back.homePage.image.delete', ['hero', 'img1', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img1"
                                                    id="file" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                             <label for="title1">{{ __('Title 1') }}</label>
                                            <input type="text" name="title1" class="form-control" id="title1"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($hero_banner['title1']) ? $hero_banner['title1'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle1">{{ __('Subtitle 1') }} </label>
                                            <input type="text" name="subtitle1" class="form-control" id="subtitle1"
                                                placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($hero_banner['subtitle1']) ? $hero_banner['subtitle1'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="url1">{{ __('URL 1') }} *</label>
                                            <input type="text" name="url1" class="form-control" id="url1"
                                                placeholder="{{ __('Enter Url') }}"
                                                value="{{isset($hero_banner['url1']) ? $hero_banner['url1'] : ''}}">
                                        </div>

                                        <hr>

                                        <!-- BANNER 2 (English) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 2 (English)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name">{{ __('Image 2') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($hero_banner['img2']) ? asset('storage/images/' . $hero_banner['img2']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($hero_banner['img2']))
                                                    <a href="{{ route('back.homePage.image.delete', ['hero', 'img2', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img2"
                                                    id="file" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title2">{{ __('Title 2') }} *</label>
                                            <input type="text" name="title2" class="form-control" id="title2"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($hero_banner['title2']) ? $hero_banner['title2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle2">{{ __('Subtitle 2') }} </label>
                                            <input type="text" name="subtitle2" class="form-control" id="subtitle2"
                                                placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($hero_banner['subtitle2']) ? $hero_banner['subtitle2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="url2">{{ __('URL 2') }} *</label>
                                            <input type="text" name="url2" class="form-control" id="url2"
                                                placeholder="{{ __('Enter Url') }}"
                                                value="{{isset($hero_banner['url2']) ? $hero_banner['url2'] : ''}}">
                                        </div>

                                        <hr>

                                        <!-- BANNER 3 (English) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 3 (English)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name">{{ __('Image 3') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($hero_banner['img3']) ? asset('storage/images/' . $hero_banner['img3']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($hero_banner['img3']))
                                                    <a href="{{ route('back.homePage.image.delete', ['hero', 'img3', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img3"
                                                    id="file" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title3">{{ __('Title 3') }} *</label>
                                            <input type="text" name="title3" class="form-control" id="title3"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($hero_banner['title3']) ? $hero_banner['title3'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle3">{{ __('Subtitle 3') }} </label>
                                            <input type="text" name="subtitle3" class="form-control" id="subtitle3"
                                                placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($hero_banner['subtitle3']) ? $hero_banner['subtitle3'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="url3">{{ __('URL 3') }} *</label>
                                            <input type="text" name="url3" class="form-control" id="url3"
                                                placeholder="{{ __('Enter Url') }}"
                                                value="{{isset($hero_banner['url3']) ? $hero_banner['url3'] : ''}}">
                                        </div>
                                    </div>

                                    <div class="language-section ar-section d-none">
                                        <!-- BANNER 1 (Arabic) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 1 (Arabic)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name_ar">{{ __('Image 1') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($hero_banner_ar['img1']) ? asset('storage/images/' . $hero_banner_ar['img1']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($hero_banner_ar['img1']))
                                                    <a href="{{ route('back.homePage.image.delete', ['hero', 'img1', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img1"
                                                    id="file_ar" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                             <label for="title1_ar">{{ __('Title 1') }}</label>
                                            <input type="text" name="title1" class="form-control" id="title1_ar" dir="rtl"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($hero_banner_ar['title1']) ? $hero_banner_ar['title1'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle1_ar">{{ __('Subtitle 1') }} </label>
                                            <input type="text" name="subtitle1" class="form-control" id="subtitle1_ar"
                                                dir="rtl" placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($hero_banner_ar['subtitle1']) ? $hero_banner_ar['subtitle1'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="url1_ar">{{ __('URL 1') }} *</label>
                                            <input type="text" name="url1" class="form-control" id="url1_ar"
                                                placeholder="{{ __('Enter Url') }}"
                                                value="{{isset($hero_banner_ar['url1']) ? $hero_banner_ar['url1'] : ''}}">
                                        </div>

                                        <hr>

                                        <!-- BANNER 2 (Arabic) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 2 (Arabic)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name_ar2">{{ __('Image 2') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($hero_banner_ar['img2']) ? asset('storage/images/' . $hero_banner_ar['img2']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($hero_banner_ar['img2']))
                                                    <a href="{{ route('back.homePage.image.delete', ['hero', 'img2', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img2"
                                                    id="file_ar2" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title2_ar">{{ __('Title 2') }} *</label>
                                            <input type="text" name="title2" class="form-control" id="title2_ar" dir="rtl"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($hero_banner_ar['title2']) ? $hero_banner_ar['title2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle2_ar">{{ __('Subtitle 2') }} </label>
                                            <input type="text" name="subtitle2" class="form-control" id="subtitle2_ar"
                                                dir="rtl" placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($hero_banner_ar['subtitle2']) ? $hero_banner_ar['subtitle2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="url2_ar">{{ __('URL 2') }} *</label>
                                            <input type="text" name="url2" class="form-control" id="url2_ar"
                                                placeholder="{{ __('Enter Url') }}"
                                                value="{{isset($hero_banner_ar['url2']) ? $hero_banner_ar['url2'] : ''}}">
                                        </div>

                                        <hr>

                                        <!-- BANNER 3 (Arabic) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 3 (Arabic)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name_ar3">{{ __('Image 3') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($hero_banner_ar['img3']) ? asset('storage/images/' . $hero_banner_ar['img3']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($hero_banner_ar['img3']))
                                                    <a href="{{ route('back.homePage.image.delete', ['hero', 'img3', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img3"
                                                    id="file_ar3" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title3_ar">{{ __('Title 3') }} *</label>
                                            <input type="text" name="title3" class="form-control" id="title3_ar" dir="rtl"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($hero_banner_ar['title3']) ? $hero_banner_ar['title3'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle3_ar">{{ __('Subtitle 3') }} </label>
                                            <input type="text" name="subtitle3" class="form-control" id="subtitle3_ar"
                                                dir="rtl" placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($hero_banner_ar['subtitle3']) ? $hero_banner_ar['subtitle3'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="url3_ar">{{ __('URL 3') }} *</label>
                                            <input type="text" name="url3" class="form-control" id="url3_ar"
                                                placeholder="{{ __('Enter Url') }}"
                                                value="{{isset($hero_banner_ar['url3']) ? $hero_banner_ar['url3'] : ''}}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-secondary ">{{ __('Submit') }}</button>
                                    </div>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="v-pills-t1" role="tabpanel" aria-labelledby="v-pills-t1-tab">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-lg-12">
                                        <div class="btn-group w-100" role="group" aria-label="Language Switcher">
                                            <button type="button" class="btn btn-secondary active language-btn"
                                                data-lang="en" data-section="first">{{ __('English') }}</button>
                                            <button type="button" class="btn btn-outline-secondary language-btn"
                                                data-lang="ar" data-section="first">{{ __('Arabic') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <form class="admin-form" action="{{route('back.first.banner.update')}}" method="POST"
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="language" value="en" class="language-input">
                                    @csrf
                                    <div class="language-section en-section active">
                                        <!-- BANNER 1 (English) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 1 (English)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name">{{ __('Image 1') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{ isset($first_banner['img1']) ? asset('storage/images/' . $first_banner['img1']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($first_banner['img1']))
                                                    <a href="{{ route('back.homePage.image.delete', ['first_banner', 'img1', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img1"
                                                    id="file" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title1">{{ __('Title') }} *</label>
                                            <input type="text" name="title1" class="form-control" id="title1"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($first_banner['title1']) ? $first_banner['title1'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle1">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle1" class="form-control" id="subtitle1"
                                                placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($first_banner['subtitle1']) ? $first_banner['subtitle1'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="url">{{ __('URL 1') }} *</label>
                                            <input type="text" name="firsturl1" class="form-control" id="firsturl1"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{isset($first_banner['firsturl1']) ? $first_banner['firsturl1'] : ''}}">
                                        </div>

                                        <hr>

                                        <!-- BANNER 2 (English) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 2 (English)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name">{{ __('Image 2') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{ isset($first_banner['img2']) ? asset('storage/images/' . $first_banner['img2']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($first_banner['img2']))
                                                    <a href="{{ route('back.homePage.image.delete', ['first_banner', 'img2', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img2"
                                                    id="file" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title2">{{ __('Title') }} *</label>
                                            <input type="text" name="title2" class="form-control" id="title2"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($first_banner['title2']) ? $first_banner['title2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle2">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle2" class="form-control" id="subtitle2"
                                                placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($first_banner['subtitle2']) ? $first_banner['subtitle2'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="firsturl2">{{ __('URL 2') }} *</label>
                                            <input type="text" name="firsturl2" class="form-control" id="firsturl2"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{isset($first_banner['firsturl2']) ? $first_banner['firsturl2'] : ''}}">
                                        </div>

                                        <hr>

                                        <!-- BANNER 3 (English) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 3 (English)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name">{{ __('Image 3') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{ isset($first_banner['img3']) ? asset('storage/images/' . $first_banner['img3']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($first_banner['img3']))
                                                    <a href="{{ route('back.homePage.image.delete', ['first_banner', 'img3', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img3"
                                                    id="file" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title3">{{ __('Title') }} *</label>
                                            <input type="text" name="title3" class="form-control" id="title3"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($first_banner['title3']) ? $first_banner['title3'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle3">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle3" class="form-control" id="subtitle3"
                                                placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($first_banner['subtitle3']) ? $first_banner['subtitle3'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="firsturl3">{{ __('URL 3') }} *</label>
                                            <input type="text" name="firsturl3" class="form-control" id="firsturl3"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{isset($first_banner['firsturl3']) ? $first_banner['firsturl3'] : ''}}">
                                        </div>
                                    </div>

                                    <div class="language-section ar-section d-none">
                                        <!-- BANNER 1 (Arabic) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 1 (Arabic)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name_ar">{{ __('Image 1') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{ isset($first_banner_ar['img1']) ? asset('storage/images/' . $first_banner_ar['img1']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($first_banner_ar['img1']))
                                                    <a href="{{ route('back.homePage.image.delete', ['first_banner', 'img1', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img1"
                                                    id="file_ar" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title1_ar">{{ __('Title') }} *</label>
                                            <input type="text" name="title1" class="form-control" id="title1_ar" dir="rtl"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($first_banner_ar['title1']) ? $first_banner_ar['title1'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle1_ar">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle1" class="form-control" id="subtitle1_ar"
                                                dir="rtl" placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($first_banner_ar['subtitle1']) ? $first_banner_ar['subtitle1'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="firsturl1_ar">{{ __('URL 1') }} *</label>
                                            <input type="text" name="firsturl1" class="form-control" id="firsturl1_ar"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{isset($first_banner_ar['firsturl1']) ? $first_banner_ar['firsturl1'] : ''}}">
                                        </div>

                                        <hr>

                                        <!-- BANNER 2 (Arabic) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 2 (Arabic)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name2_ar">{{ __('Image 2') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{ isset($first_banner_ar['img2']) ? asset('storage/images/' . $first_banner_ar['img2']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($first_banner_ar['img2']))
                                                    <a href="{{ route('back.homePage.image.delete', ['first_banner', 'img2', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img2"
                                                    id="file2_ar" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title2_ar">{{ __('Title') }} *</label>
                                            <input type="text" name="title2" class="form-control" id="title2_ar" dir="rtl"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($first_banner_ar['title2']) ? $first_banner_ar['title2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle2_ar">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle2" class="form-control" id="subtitle2_ar"
                                                dir="rtl" placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($first_banner_ar['subtitle2']) ? $first_banner_ar['subtitle2'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="firsturl2_ar">{{ __('URL 2') }} *</label>
                                            <input type="text" name="firsturl2" class="form-control" id="firsturl2_ar"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{isset($first_banner_ar['firsturl2']) ? $first_banner_ar['firsturl2'] : ''}}">
                                        </div>

                                        <hr>

                                        <!-- BANNER 3 (Arabic) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 3 (Arabic)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name3_ar">{{ __('Image 3') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{ isset($first_banner_ar['img3']) ? asset('storage/images/' . $first_banner_ar['img3']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($first_banner_ar['img3']))
                                                    <a href="{{ route('back.homePage.image.delete', ['first_banner', 'img3', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img3"
                                                    id="file3_ar" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title3_ar">{{ __('Title') }} *</label>
                                            <input type="text" name="title3" class="form-control" id="title3_ar" dir="rtl"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($first_banner_ar['title3']) ? $first_banner_ar['title3'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle3_ar">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle3" class="form-control" id="subtitle3_ar"
                                                dir="rtl" placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($first_banner_ar['subtitle3']) ? $first_banner_ar['subtitle3'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="firsturl3_ar">{{ __('URL 3') }} *</label>
                                            <input type="text" name="firsturl3" class="form-control" id="firsturl3_ar"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{isset($first_banner_ar['firsturl3']) ? $first_banner_ar['firsturl3'] : ''}}">
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-secondary ">{{ __('Submit') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="v-pills-t6" role="tabpanel" aria-labelledby="v-pills-t6-tab">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-lg-12">
                                        <div class="btn-group w-100" role="group" aria-label="Language Switcher">
                                            <button type="button" class="btn btn-secondary active language-btn"
                                                data-lang="en" data-section="third">{{ __('English') }}</button>
                                            <button type="button" class="btn btn-outline-secondary language-btn"
                                                data-lang="ar" data-section="third">{{ __('Arabic') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <form class="admin-form" action="{{route('back.third.banner.update')}}" method="post"
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="language" value="en" class="language-input">
                                    @csrf
                                    <div class="language-section en-section active">
                                        <!-- BANNER 1 (English) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 1 (English)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name">{{ __('Image 1') }} *</label>
                                            <br>
                                            <img class="admin-img"
                                                src="{{ isset($third_banner['img1']) ? url('/storage/images/' . $third_banner['img1']) : asset('storage/images/placeholder.png') }}"
                                                alt="No Image Found">
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img1"
                                                    id="file" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <label for="title1">{{ __('Title') }} *</label>
                                            <input type="text" name="title1" class="form-control" id="title1"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($third_banner['title1']) ? $third_banner['title1'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle1">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle1" class="form-control" id="subtitle1"
                                                placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($third_banner['subtitle1']) ? $third_banner['subtitle1'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="url">{{ __('URL 1') }} *</label>
                                            <input type="text" name="url1" class="form-control" id="url1"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{ isset($third_banner['url1']) ? $third_banner['url1'] : '' }}">
                                        </div>
                                        <hr>

                                        <!-- BANNER 2 (English) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 2 (English)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name">{{ __('Image 2') }} *</label>
                                            <br>
                                            <img class="admin-img"
                                                src="{{ isset($third_banner['img2']) ? url('/storage/images/' . $third_banner['img2']) : asset('storage/images/placeholder.png') }}"
                                                alt="No Image Found">
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img2"
                                                    id="file" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title2">{{ __('Title') }} *</label>
                                            <input type="text" name="title2" class="form-control" id="title2"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($third_banner['title2']) ? $third_banner['title2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle2">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle2" class="form-control" id="subtitle2"
                                                placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($third_banner['subtitle2']) ? $third_banner['subtitle2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="url">{{ __('URL 2') }} *</label>
                                            <input type="text" name="url2" class="form-control" id="url2"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{ isset($third_banner['url2']) ? $third_banner['url2'] : '' }}">
                                        </div>
                                    </div>

                                    <div class="language-section ar-section d-none">
                                        <!-- BANNER 1 (Arabic) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 1 (Arabic)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name_ar">{{ __('Image 1') }} *</label>
                                            <br>
                                            <img class="admin-img"
                                                src="{{ isset($third_banner_ar['img1']) ? url('/storage/images/' . $third_banner_ar['img1']) : asset('storage/images/placeholder.png') }}"
                                                alt="No Image Found">
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img1"
                                                    id="file_ar" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <label for="title1_ar">{{ __('Title') }} *</label>
                                            <input type="text" name="title1" class="form-control" id="title1_ar" dir="rtl"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($third_banner_ar['title1']) ? $third_banner_ar['title1'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle1_ar">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle1" class="form-control" id="subtitle1_ar"
                                                dir="rtl" placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($third_banner_ar['subtitle1']) ? $third_banner_ar['subtitle1'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="url1_ar">{{ __('URL 1') }} *</label>
                                            <input type="text" name="url1" class="form-control" id="url1_ar"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{isset($third_banner_ar['url1']) ? $third_banner_ar['url1'] : ''}}">
                                        </div>
                                        <hr>

                                        <!-- BANNER 2 (Arabic) -->
                                        <h5 class="mb-3"><b>{{ __('Banner 2 (Arabic)') }}</b></h5>
                                        <div class="form-group">
                                            <label for="name2_ar">{{ __('Image 2') }} *</label>
                                            <br>
                                            <img class="admin-img"
                                                src="{{ isset($third_banner_ar['img2']) ? url('/storage/images/' . $third_banner_ar['img2']) : asset('storage/images/placeholder.png') }}"
                                                alt="No Image Found">
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1600 * 596.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img2"
                                                    id="file2_ar" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label for="title2_ar">{{ __('Title') }} *</label>
                                            <input type="text" name="title2" class="form-control" id="title2_ar" dir="rtl"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{isset($third_banner_ar['title2']) ? $third_banner_ar['title2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="subtitle2_ar">{{ __('Subtitle') }} *</label>
                                            <input type="text" name="subtitle2" class="form-control" id="subtitle2_ar"
                                                dir="rtl" placeholder="{{ __('Enter Subtitle') }}"
                                                value="{{isset($third_banner_ar['subtitle2']) ? $third_banner_ar['subtitle2'] : ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="url2_ar">{{ __('URL 2') }} *</label>
                                            <input type="text" name="url2" class="form-control" id="url2_ar"
                                                placeholder="{{ __('Enter Banner Url') }}"
                                                value="{{isset($third_banner_ar['url2']) ? $third_banner_ar['url2'] : ''}}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-secondary ">{{ __('Submit') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="v-pills-t10" role="tabpanel" aria-labelledby="v-pills-t10-tab">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-lg-12">
                                        <div class="btn-group w-100" role="group" aria-label="Language Switcher">
                                            <button type="button" class="btn btn-secondary active language-btn"
                                                data-lang="en" data-section="campaign">{{ __('English') }}</button>
                                            <button type="button" class="btn btn-outline-secondary language-btn"
                                                data-lang="ar" data-section="campaign">{{ __('Arabic') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <form class="admin-form" action="{{route('back.campaign.banner.update')}}" method="POST"
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="language" value="en" class="language-input">
                                    @csrf
                                    <div class="language-section en-section active">
                                        <div class="form-group">
                                            <label for="name">{{ __('Image') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{ isset($campaign_banner['img1']) ? asset('storage/images/' . $campaign_banner['img1']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($campaign_banner['img1']))
                                                    <a href="{{ route('back.homePage.image.delete', ['campaign', 'img1', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1920 x 530.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img1"
                                                    id="campaign-file-input" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="language-section ar-section d-none">
                                        <div class="form-group">
                                            <label for="name_ar">{{ __('Image (Arabic)') }} *</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{ isset($campaign_banner_ar['img1']) ? asset('storage/images/' . $campaign_banner_ar['img1']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($campaign_banner_ar['img1']))
                                                    <a href="{{ route('back.homePage.image.delete', ['campaign', 'img1', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1920 x 530.') }}</span>
                                        </div>
                                        <div class="form-group position-relative">
                                            <label class="file">
                                                <input type="file" accept="image/*" class="upload-photo" name="img1"
                                                    id="campaign-file-input-ar" aria-label="File browser example">
                                                <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <h6>{{ __('Hotspots List') }}</h6>
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0" id="campaign-hotspots-table">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>X (%)</th>
                                                            <th>Y (%)</th>
                                                            <th>{{ __('Product') }}</th>
                                                            <th>{{ __('Action') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- JS will populate this -->
                                                    </tbody>
                                                </table>
                                            </div>
                                            <input type="hidden" name="hotspots" id="campaign_hotspots_input"
                                                value="{{ isset($campaign_banner['hotspots']) ? (is_array($campaign_banner['hotspots']) ? json_encode($campaign_banner['hotspots']) : $campaign_banner['hotspots']) : '[]' }}">
                                        </div>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="col-md-12 text-center" style="text-align: center !important;">
                                            <hr>
                                            <h5>{{ __('Interactive Hotspots') }}</h5>
                                            <div class="alert alert-info py-2 mx-auto" style="max-width: 800px;">
                                                {{ __('Click on the image below to add hotspots (points). Each point can be linked to a product.') }}
                                            </div>
                                            
                                            <div id="campaign-hotspot-container" 
                                                class="position-relative border bg-white overflow-hidden shadow-sm mx-auto" 
                                                style="cursor: crosshair; display: inline-block; width: fit-content; max-width: 100%; line-height: 0; padding: 0; position: relative !important;">
                                                
                                                <img id="campaign-hotspot-preview"
                                                    src="{{ isset($campaign_banner['img1']) ? asset('storage/images/' . $campaign_banner['img1']) : asset('storage/images/placeholder.png') }}"
                                                    class="img-fluid" 
                                                    onload="if(window.renderCampaignHotspots) window.renderCampaignHotspots();"
                                                    style="max-height: 500px; display: block; width: auto; height: auto; margin: 0 auto;">
                                                
                                                <div id="campaign-hotspot-overlay"
                                                    class="position-absolute top-0 left-0 w-100 h-100" 
                                                    style="pointer-events: all; z-index: 50; background: transparent; transition: background 0.2s; position: absolute !important; top: 0; left: 0;"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="form-group">
                                        <label
                                            for="sidebar_products">{{ __('Trending Products Sidebar (Select up to 8)') }}</label>
                                        <select name="sidebar_products[]" id="sidebar_products" class="form-control select2"
                                            multiple>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ isset($campaign_banner['sidebar_products']) && in_array($product->id, $campaign_banner['sidebar_products']) ? 'selected' : '' }}>
                                                    {{ $product->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mt-4 text-right">
                                        <button type="submit" class="btn btn-secondary ">{{ __('Submit') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="v-pills-custom" role="tabpanel"
                                aria-labelledby="v-pills-custom-tab">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-lg-12">
                                        <div class="btn-group w-100" role="group" aria-label="Language Switcher">
                                            <button type="button" class="btn btn-secondary active language-btn"
                                                data-lang="en" data-section="custom">{{ __('English') }}</button>
                                            <button type="button" class="btn btn-outline-secondary language-btn"
                                                data-lang="ar" data-section="custom">{{ __('Arabic') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <form class="admin-form" action="{{route('back.custom_sections.update')}}" method="POST"
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="language" value="en" class="language-input">
                                    @csrf

                                    <div class="language-section en-section active">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="card mb-4">
                                                <div class="card-header bg-light">
                                                    <h5 class="mb-0"><b>{{ __('Section') }} {{ $i }} ({{ __('English') }})</b></h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label for="banner{{$i}}">{{ __('Banner Image') }}</label>
                                                        <br>
                                                        @php $current_banner = isset($custom_sections[$i - 1]['banner']) ? $custom_sections[$i - 1]['banner'] : null; @endphp
                                                        <div class="position-relative d-inline-block">
                                                            <img class="admin-img mb-2"
                                                                src="{{ $current_banner ? asset('storage/images/' . $current_banner) : asset('storage/images/placeholder.png') }}"
                                                                alt="No Image Found">
                                                            @if(!empty($current_banner))
                                                                <a href="{{ route('back.homePage.image.delete', ['custom_section', ($i - 1) . '_banner', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                            @endif
                                                        </div>
                                                        <br>
                                                        <span class="mt-1">{{ __('Image Size Should Be 1920 x 530.') }}</span>
                                                        <br>
                                                        <input type="file" name="banner{{$i}}" class="form-control-file"
                                                            id="banner{{$i}}" accept="image/*">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="title_en{{$i}}">{{ __('Section Title (English)') }}</label>
                                                        <input type="text" name="title_en{{$i}}" class="form-control" id="title_en{{$i}}"
                                                            placeholder="{{ __('Enter Title in English') }}"
                                                            value="{{ isset($custom_sections[$i - 1]['title_en']) ? $custom_sections[$i - 1]['title_en'] : '' }}">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="category_id{{$i}}">{{ __('Select Category') }}</label>
                                                        <select name="category_id{{$i}}" id="category_id{{$i}}"
                                                            class="form-control">
                                                            <option value="">{{ __('Select Category') }}</option>
                                                            @foreach(DB::table('categories')->whereStatus(1)->get() as $cat)
                                                                <option value="{{ $cat->id }}" {{ isset($custom_sections[$i - 1]['category_id']) && $custom_sections[$i - 1]['category_id'] == $cat->id ? 'selected' : '' }}>
                                                                    {{ $cat->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="button_link{{$i}}">{{ __('Button Link') }}</label>
                                                        <input type="text" name="button_link{{$i}}" class="form-control" id="button_link{{$i}}"
                                                            placeholder="{{ __('Enter Button Link') }}"
                                                            value="{{ isset($custom_sections[$i - 1]['button_link']) ? $custom_sections[$i - 1]['button_link'] : '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>

                                    <div class="language-section ar-section d-none">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="card mb-4">
                                                <div class="card-header bg-light">
                                                    <h5 class="mb-0"><b>{{ __('Section') }} {{ $i }} ({{ __('Arabic') }})</b></h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label for="banner_ar{{$i}}">{{ __('Banner Image (Arabic)') }}</label>
                                                        <br>
                                                        @php $current_banner_ar = isset($custom_sections[$i - 1]['banner_ar']) ? $custom_sections[$i - 1]['banner_ar'] : (isset($custom_sections[$i - 1]['banner']) ? $custom_sections[$i - 1]['banner'] : null); @endphp
                                                        <div class="position-relative d-inline-block">
                                                            <img class="admin-img mb-2"
                                                                src="{{ $current_banner_ar ? asset('storage/images/' . $current_banner_ar) : asset('storage/images/placeholder.png') }}"
                                                                alt="No Image Found">
                                                            @if(!empty($custom_sections[$i - 1]['banner_ar']))
                                                                <a href="{{ route('back.homePage.image.delete', ['custom_section', ($i - 1) . '_banner_ar', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                            @endif
                                                        </div>
                                                        <br>
                                                        <span class="mt-1">{{ __('Image Size Should Be 1920 x 530.') }}</span>
                                                        <br>
                                                        <input type="file" name="banner_ar{{$i}}" class="form-control-file"
                                                            id="banner_ar{{$i}}" accept="image/*">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="title_ar{{$i}}">{{ __('Section Title (Arabic)') }}</label>
                                                        <input type="text" name="title_ar{{$i}}" class="form-control" id="title_ar{{$i}}"
                                                            dir="rtl" placeholder="{{ __('أدخل العنوان بالعربية') }}"
                                                            value="{{ isset($custom_sections[$i - 1]['title_ar']) ? $custom_sections[$i - 1]['title_ar'] : '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>

                                    <div class="form-group text-center mt-4">
                                        <button type="submit"
                                            class="btn btn-secondary btn-lg">{{ __('Save Changes') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="v-pills-breadcrumb" role="tabpanel" aria-labelledby="v-pills-breadcrumb-tab">
                                <form class="admin-form" action="{{route('back.breadcrumb.image.update')}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <h5 class="mb-3"><b>{{ __('Breadcrumb Images for Pages') }}</b></h5>
                                    
                                    <!-- Home Page -->
                                    <div class="form-group">
                                        <label for="breadcrumb_image_home">{{ __('Home Page Image') }}</label>
                                        <br>
                                        <div class="position-relative d-inline-block">
                                            <img class="admin-img"
                                                src="{{ $setting->breadcrumb_image_home ? asset('storage/images/' . $setting->breadcrumb_image_home) : asset('storage/images/placeholder.png') }}"
                                                alt="Home Breadcrumb">
                                            @if(!empty($setting->breadcrumb_image_home))
                                                <a href="{{ route('back.homePage.image.delete', ['breadcrumb', 'breadcrumb_image_home']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                            @endif
                                        </div>
                                        <br>
                                        <span class="mt-1">{{ __('Image Size Should Be 1920 x 400.') }}</span>
                                    </div>
                                    <div class="form-group position-relative">
                                        <label class="file">
                                            <input type="file" accept="image/*" class="upload-photo" name="breadcrumb_image_home" aria-label="File browser example">
                                            <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                        </label>
                                    </div>
                                    
                                    <!-- Catalog Page -->
                                    <div class="form-group">
                                        <label for="breadcrumb_image_catalog">{{ __('Catalog Page Image') }}</label>
                                        <br>
                                        <div class="position-relative d-inline-block">
                                            <img class="admin-img"
                                                src="{{ $setting->breadcrumb_image_catalog ? asset('storage/images/' . $setting->breadcrumb_image_catalog) : asset('storage/images/placeholder.png') }}"
                                                alt="Catalog Breadcrumb">
                                            @if(!empty($setting->breadcrumb_image_catalog))
                                                <a href="{{ route('back.homePage.image.delete', ['breadcrumb', 'breadcrumb_image_catalog']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                            @endif
                                        </div>
                                        <br>
                                        <span class="mt-1">{{ __('Image Size Should Be 1920 x 400.') }}</span>
                                    </div>
                                    <div class="form-group position-relative">
                                        <label class="file">
                                            <input type="file" accept="image/*" class="upload-photo" name="breadcrumb_image_catalog" aria-label="File browser example">
                                            <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                        </label>
                                    </div>
                                    
                                    <!-- Brand Page -->
                                    <div class="form-group">
                                        <label for="breadcrumb_image_brand">{{ __('Brand Page Image') }}</label>
                                        <br>
                                        <div class="position-relative d-inline-block">
                                            <img class="admin-img"
                                                src="{{ $setting->breadcrumb_image_brand ? asset('storage/images/' . $setting->breadcrumb_image_brand) : asset('storage/images/placeholder.png') }}"
                                                alt="Brand Breadcrumb">
                                            @if(!empty($setting->breadcrumb_image_brand))
                                                <a href="{{ route('back.homePage.image.delete', ['breadcrumb', 'breadcrumb_image_brand']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                            @endif
                                        </div>
                                        <br>
                                        <span class="mt-1">{{ __('Image Size Should Be 1920 x 400.') }}</span>
                                    </div>
                                    <div class="form-group position-relative">
                                        <label class="file">
                                            <input type="file" accept="image/*" class="upload-photo" name="breadcrumb_image_brand" aria-label="File browser example">
                                            <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                        </label>
                                    </div>
                                    
                                    <!-- Contact Page -->
                                    <div class="form-group">
                                        <label for="breadcrumb_image_contact">{{ __('Contact Page Image') }}</label>
                                        <br>
                                        <div class="position-relative d-inline-block">
                                            <img class="admin-img"
                                                src="{{ $setting->breadcrumb_image_contact ? asset('storage/images/' . $setting->breadcrumb_image_contact) : asset('storage/images/placeholder.png') }}"
                                                alt="Contact Breadcrumb">
                                            @if(!empty($setting->breadcrumb_image_contact))
                                                <a href="{{ route('back.homePage.image.delete', ['breadcrumb', 'breadcrumb_image_contact']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                            @endif
                                        </div>
                                        <br>
                                        <span class="mt-1">{{ __('Image Size Should Be 1920 x 400.') }}</span>
                                    </div>
                                    <div class="form-group position-relative">
                                        <label class="file">
                                            <input type="file" accept="image/*" class="upload-photo" name="breadcrumb_image_contact" aria-label="File browser example">
                                            <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                        </label>
                                    </div>
                                    
                                    <!-- Campaign Page -->
                                    <div class="form-group">
                                        <label for="breadcrumb_image_campaign">{{ __('Campaign Page Image') }}</label>
                                        <br>
                                        <div class="position-relative d-inline-block">
                                            <img class="admin-img"
                                                src="{{ $setting->breadcrumb_image_campaign ? asset('storage/images/' . $setting->breadcrumb_image_campaign) : asset('storage/images/placeholder.png') }}"
                                                alt="Campaign Breadcrumb">
                                            @if(!empty($setting->breadcrumb_image_campaign))
                                                <a href="{{ route('back.homePage.image.delete', ['breadcrumb', 'breadcrumb_image_campaign']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                            @endif
                                        </div>
                                        <br>
                                        <span class="mt-1">{{ __('Image Size Should Be 1920 x 400.') }}</span>
                                    </div>
                                    <div class="form-group position-relative">
                                        <label class="file">
                                            <input type="file" accept="image/*" class="upload-photo" name="breadcrumb_image_campaign" aria-label="File browser example">
                                            <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                        </label>
                                    </div>
                                    
                                    <!-- Request Part Page -->
                                    <div class="form-group">
                                        <label for="breadcrumb_image_request_part">{{ __('Request Part Page Image') }}</label>
                                        <br>
                                        <div class="position-relative d-inline-block">
                                            <img class="admin-img"
                                                src="{{ $setting->breadcrumb_image_request_part ? asset('storage/images/' . $setting->breadcrumb_image_request_part) : asset('storage/images/placeholder.png') }}"
                                                alt="Request Part Breadcrumb">
                                            @if(!empty($setting->breadcrumb_image_request_part))
                                                <a href="{{ route('back.homePage.image.delete', ['breadcrumb', 'breadcrumb_image_request_part']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                            @endif
                                        </div>
                                        <br>
                                        <span class="mt-1">{{ __('Image Size Should Be 1920 x 400.') }}</span>
                                    </div>
                                    <div class="form-group position-relative">
                                        <label class="file">
                                            <input type="file" accept="image/*" class="upload-photo" name="breadcrumb_image_request_part" aria-label="File browser example">
                                            <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                        </label>
                                    </div>
                                    
                                    <hr>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-secondary">{{ __('Submit') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="v-pills-top-header" role="tabpanel" aria-labelledby="v-pills-top-header-tab">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-lg-12">
                                        <div class="btn-group w-100" role="group" aria-label="Language Switcher">
                                            <button type="button" class="btn btn-secondary active language-btn"
                                                data-lang="en" data-section="top_header">{{ __('English') }}</button>
                                            <button type="button" class="btn btn-outline-secondary language-btn"
                                                data-lang="ar" data-section="top_header">{{ __('Arabic') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <form class="admin-form" action="{{route('back.top_header.update')}}" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="language" value="en" class="language-input">
                                    @csrf
                                    <div class="language-section en-section active">
                                        <h5 class="mb-3"><b>{{ __('Top Header (English)') }}</b></h5>
                                        
                                        @for($i=1; $i<=3; $i++)
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <h6><b>{{ __('Part') }} {{ $i }}</b></h6>
                                                <div class="form-group">
                                                    <label for="top_header_text{{ $i }}">{{ __('Text') }}</label>
                                                    <input type="text" name="text{{ $i }}" class="form-control" id="top_header_text{{ $i }}"
                                                        placeholder="{{ __('Enter text') }}"
                                                        value="{{isset($top_header['text' . $i]) ? $top_header['text' . $i] : ''}}">
                                                </div>
                                                <div class="form-group">
                                                    <label>{{ __('Banner Image') }}</label>
                                                    <br>
                                                    <div class="position-relative d-inline-block">
                                                        <img class="admin-img"
                                                            src="{{isset($top_header['banner' . $i]) ? asset('storage/images/' . $top_header['banner' . $i]) : asset('storage/images/placeholder.png') }}"
                                                            alt="No Image Found">
                                                        @if(isset($top_header['banner' . $i]))
                                                        <a href="{{ route('back.top_header.banner.delete', [$i, 'en']) }}" 
                                                           class="btn btn-danger btn-sm p-1 px-2 position-absolute" 
                                                           style="top: 5px; right: 5px;"
                                                           onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                        @endif
                                                    </div>
                                                    <input type="file" name="banner{{ $i }}" class="form-control-file mt-2" accept="image/*">
                                                </div>
                                            </div>
                                        </div>
                                        @endfor
                                    </div>

                                    <div class="language-section ar-section d-none">
                                        <h5 class="mb-3"><b>{{ __('Top Header (Arabic)') }}</b></h5>
                                        
                                        @for($i=1; $i<=3; $i++)
                                        <div class="card mb-3">
                                            <div class="card-body text-right">
                                                <h6><b>{{ __('Part') }} {{ $i }}</b></h6>
                                                <div class="form-group">
                                                    <label for="top_header_text_ar{{ $i }}">{{ __('Text') }}</label>
                                                    <input type="text" name="text{{ $i }}" class="form-control" id="top_header_text_ar{{ $i }}"
                                                        dir="rtl" placeholder="{{ __('Enter text') }}"
                                                        value="{{isset($top_header_ar['text' . $i]) ? $top_header_ar['text' . $i] : ''}}">
                                                </div>
                                                <div class="form-group">
                                                    <label>{{ __('Banner Image') }}</label>
                                                    <br>
                                                    <div class="position-relative d-inline-block">
                                                        <img class="admin-img"
                                                            src="{{isset($top_header_ar['banner' . $i]) ? asset('storage/images/' . $top_header_ar['banner' . $i]) : asset('storage/images/placeholder.png') }}"
                                                            alt="No Image Found">
                                                        @if(isset($top_header_ar['banner' . $i]))
                                                        <a href="{{ route('back.top_header.banner.delete', [$i, 'ar']) }}" 
                                                           class="btn btn-danger btn-sm p-1 px-2 position-absolute" 
                                                           style="top: 5px; right: 5px;"
                                                           onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                        @endif
                                                    </div>
                                                    <input type="file" name="banner{{ $i }}" class="form-control-file mt-2" accept="image/*">
                                                </div>
                                            </div>
                                        </div>
                                        @endfor
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-secondary">{{ __('Submit') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="v-pills-popup" role="tabpanel" aria-labelledby="v-pills-popup-tab">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-lg-12">
                                        <div class="btn-group w-100" role="group" aria-label="Language Switcher">
                                            <button type="button" class="btn btn-secondary active language-btn"
                                                data-lang="en" data-section="popup">{{ __('English') }}</button>
                                            <button type="button" class="btn btn-outline-secondary language-btn"
                                                data-lang="ar" data-section="popup">{{ __('Arabic') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <form class="admin-form" action="{{route('back.popup.update')}}" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="language" value="en" class="language-input">
                                    @csrf
                                    <div class="language-section en-section active">
                                        <h5 class="mb-3"><b>{{ __('Popup Settings (English)') }}</b></h5>
                                        
                                        <div class="form-group">
                                            <label for="popup_status">{{ __('Status') }}</label>
                                            <select name="status" id="popup_status" class="form-control">
                                                <option value="1" {{isset($popup['status']) && $popup['status'] == 1 ? 'selected' : ''}}>{{ __('Enable') }}</option>
                                                <option value="0" {{isset($popup['status']) && $popup['status'] == 0 ? 'selected' : ''}}>{{ __('Disable') }}</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="popup_image">{{ __('Image') }}</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($popup['image']) ? asset('storage/images/' . $popup['image']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($popup['image']))
                                                    <a href="{{ route('back.homePage.image.delete', ['popup', 'image', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <input type="file" name="image" class="form-control-file mt-2" id="popup_image" accept="image/*">
                                        </div>

                                        <div class="form-group">
                                            <label for="popup_title">{{ __('Title') }}</label>
                                            <input type="text" name="title" class="form-control" id="popup_title"
                                                placeholder="{{ __('Enter title') }}"
                                                value="{{isset($popup['title']) ? $popup['title'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="popup_details">{{ __('Details') }}</label>
                                            <textarea name="details" class="form-control" id="popup_details" rows="4" 
                                                placeholder="{{ __('Enter details') }}">{{isset($popup['details']) ? $popup['details'] : ''}}</textarea>
                                        </div>
                                    </div>

                                    <div class="language-section ar-section d-none">
                                        <h5 class="mb-3"><b>{{ __('Popup Settings (Arabic)') }}</b></h5>

                                        <div class="form-group">
                                            <label for="popup_status_ar">{{ __('Status') }}</label>
                                            <select name="status" id="popup_status_ar" class="form-control">
                                                <option value="1" {{isset($popup_ar['status']) && $popup_ar['status'] == 1 ? 'selected' : ''}}>{{ __('Enable') }}</option>
                                                <option value="0" {{isset($popup_ar['status']) && $popup_ar['status'] == 0 ? 'selected' : ''}}>{{ __('Disable') }}</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="popup_image_ar">{{ __('Image') }}</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($popup_ar['image']) ? asset('storage/images/' . $popup_ar['image']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($popup_ar['image']))
                                                    <a href="{{ route('back.homePage.image.delete', ['popup', 'image', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <input type="file" name="image" class="form-control-file mt-2" id="popup_image_ar" accept="image/*">
                                        </div>

                                        <div class="form-group">
                                            <label for="popup_title_ar">{{ __('Title') }}</label>
                                            <input type="text" name="title" class="form-control" id="popup_title_ar"
                                                dir="rtl" placeholder="{{ __('Enter title') }}"
                                                value="{{isset($popup_ar['title']) ? $popup_ar['title'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="popup_details_ar">{{ __('Details') }}</label>
                                            <textarea name="details" class="form-control" id="popup_details_ar" rows="4" 
                                                dir="rtl" placeholder="{{ __('Enter details') }}">{{isset($popup_ar['details']) ? $popup_ar['details'] : ''}}</textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-secondary">{{ __('Submit') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="v-pills-search" role="tabpanel" aria-labelledby="v-pills-search-tab">
                                <div class="row justify-content-center mb-3">
                                    <div class="col-lg-12">
                                        <div class="btn-group w-100" role="group" aria-label="Language Switcher">
                                            <button type="button" class="btn btn-secondary active language-btn"
                                                data-lang="en" data-section="search">{{ __('English') }}</button>
                                            <button type="button" class="btn btn-outline-secondary language-btn"
                                                data-lang="ar" data-section="search">{{ __('Arabic') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <form class="admin-form" action="{{route('back.search.banner.update')}}" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="language" value="en" class="language-input">
                                    @csrf
                                    <div class="language-section en-section active">
                                        <h5 class="mb-3"><b>{{ __('Search Banner (English)') }}</b></h5>
                                        
                                        <div class="form-group">
                                            <label for="search_image">{{ __('Image') }}</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($search_banner['img1']) ? asset('storage/images/' . $search_banner['img1']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($search_banner['img1']))
                                                    <a href="{{ route('back.homePage.image.delete', ['search', 'img1', 'en']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1920 x 530.') }}</span>
                                            <br>
                                            <input type="file" name="img1" class="form-control-file mt-2" id="search_image" accept="image/*">
                                        </div>

                                        <div class="form-group">
                                            <label for="search_title">{{ __('Title') }}</label>
                                            <input type="text" name="title" class="form-control" id="search_title"
                                                placeholder="{{ __('Enter title') }}"
                                                value="{{isset($search_banner['title']) ? $search_banner['title'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="search_subtitle">{{ __('Subtitle') }}</label>
                                            <input type="text" name="subtitle" class="form-control" id="search_subtitle"
                                                placeholder="{{ __('Enter subtitle') }}"
                                                value="{{isset($search_banner['subtitle']) ? $search_banner['subtitle'] : ''}}">
                                        </div>
                                    </div>

                                    <div class="language-section ar-section d-none">
                                        <h5 class="mb-3"><b>{{ __('Search Banner (Arabic)') }}</b></h5>

                                        <div class="form-group">
                                            <label for="search_image_ar">{{ __('Image') }}</label>
                                            <br>
                                            <div class="position-relative d-inline-block">
                                                <img class="admin-img"
                                                    src="{{isset($search_banner_ar['img1']) ? asset('storage/images/' . $search_banner_ar['img1']) : asset('storage/images/placeholder.png') }}"
                                                    alt="No Image Found">
                                                @if(!empty($search_banner_ar['img1']))
                                                    <a href="{{ route('back.homePage.image.delete', ['search', 'img1', 'ar']) }}" class="btn btn-danger btn-sm p-1 px-2 position-absolute" style="top: 5px; right: 5px;" onclick="return confirm('{{ __('Are you sure you want to delete this image?') }}')"><i class="fas fa-times"></i></a>
                                                @endif
                                            </div>
                                            <br>
                                            <span class="mt-1">{{ __('Image Size Should Be 1920 x 530.') }}</span>
                                            <br>
                                            <input type="file" name="img1" class="form-control-file mt-2" id="search_image_ar" accept="image/*">
                                        </div>

                                        <div class="form-group">
                                            <label for="search_title_ar">{{ __('Title') }}</label>
                                            <input type="text" name="title" class="form-control" id="search_title_ar"
                                                dir="rtl" placeholder="{{ __('أدخل العنوان') }}"
                                                value="{{isset($search_banner_ar['title']) ? $search_banner_ar['title'] : ''}}">
                                        </div>

                                        <div class="form-group">
                                            <label for="search_subtitle_ar">{{ __('Subtitle') }}</label>
                                            <input type="text" name="subtitle" class="form-control" id="search_subtitle_ar"
                                                dir="rtl" placeholder="{{ __('أدخل التوجيه') }}"
                                                value="{{isset($search_banner_ar['subtitle']) ? $search_banner_ar['subtitle'] : ''}}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-secondary">{{ __('Submit') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <!-- End of Main Content -->



@endsection

    @section('scripts')
        <script type="" src="{{asset('assets/back/js/select2.js')}}"></script>
        <script>
            $('#basic').select2({
                theme: "bootstrap"
            });

            // Hotspot Management
            let campaign_hotspots = @json(isset($campaign_banner['hotspots']) ? (is_string($campaign_banner['hotspots']) ? json_decode($campaign_banner['hotspots'], true) : $campaign_banner['hotspots']) : []);
            if (typeof campaign_hotspots === 'string') campaign_hotspots = JSON.parse(campaign_hotspots);

            function renderCampaignHotspots() {
                const $overlay = $('#campaign-hotspot-overlay');
                const $tableBody = $('#campaign-hotspots-table tbody');
                
                $overlay.empty();
                $tableBody.empty();

                campaign_hotspots.forEach((hs, index) => {
                    // Render point on image
                    $overlay.append(`
                        <div class="hotspot-marker" style="position: absolute; left: ${hs.x}%; top: ${hs.y}%; width: 22px; height: 22px; background: #c84914; border-radius: 50%; transform: translate(-50%, -50%); border: 2px solid white; box-shadow: 0 0 8px rgba(0,0,0,0.4); z-index: 100; pointer-events: none; display: flex; align-items: center; justify-content: center;">
                            <span style="color: white; font-size: 10px; font-weight: 800; font-family: sans-serif;">${index + 1}</span>
                        </div>
                    `);

                    // Render table row
                    let options = '<option value="">Select Product</option>';
                    @foreach($products as $product)
                        options += `<option value="{{ $product->id }}" ${hs.product_id == {{ $product->id }} ? 'selected' : ''}>{{ addslashes($product->name) }}</option>`;
                    @endforeach

                    $tableBody.append(`
                        <tr>
                            <td class="text-center font-weight-bold">${index + 1}</td>
                            <td>${parseFloat(hs.x).toFixed(2)}%</td>
                            <td>${parseFloat(hs.y).toFixed(2)}%</td>
                            <td>
                                <select class="form-control hs-product-select hs-select2" data-index="${index}">
                                    ${options}
                                </select>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-hs" data-index="${index}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                });

                $('#campaign_hotspots_input').val(JSON.stringify(campaign_hotspots));
                $('.hs-select2').select2({ theme: "bootstrap" });
            }

            $('#campaign-hotspot-overlay').on('click', function (e) {
                if (e.target !== this) return;

                const rect = this.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;

                const x_safe = Math.max(0, Math.min(100, x));
                const y_safe = Math.max(0, Math.min(100, y));

                campaign_hotspots.push({ x: x_safe, y: y_safe, product_id: '' });
                renderCampaignHotspots();
            });

            $(document).on('change', '.hs-product-select', function () {
                const index = $(this).data('index');
                campaign_hotspots[index].product_id = $(this).val();
                $('#campaign_hotspots_input').val(JSON.stringify(campaign_hotspots));
            });

            $(document).on('click', '.remove-hs', function () {
                const index = $(this).data('index');
                campaign_hotspots.splice(index, 1);
                renderCampaignHotspots();
            });

            // Force exposing function to window for the onload trigger
            window.renderCampaignHotspots = renderCampaignHotspots;
            renderCampaignHotspots();

            // Preview image update for campaign banner
            $(document).on('change', '#campaign-file-input, #campaign-file-input-ar', function (e) {
                let reader = new FileReader();
                let $preview = $('#campaign-hotspot-preview');
                reader.onload = function (e) {
                    $preview.attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            });

            // Handle language buttons for hotspots too
            $(document).on('click', '.language-btn', function () {
                var lang = $(this).data('lang');
                var section = $(this).data('section');
                var parent = $(this).closest('.tab-pane');

                parent.find('.language-btn').removeClass('btn-secondary active').addClass('btn-outline-secondary');
                $(this).removeClass('btn-outline-secondary').addClass('btn-secondary active');

                parent.find('.language-section').addClass('d-none').removeClass('active');
                parent.find('.' + lang + '-section').removeClass('d-none').addClass('active');

                // Disable/Enable inputs to avoid conflict if names are identical
                parent.find('.language-section:not(.active) input').prop('disabled', true);
                parent.find('.language-section.active input').prop('disabled', false);

                parent.find('.language-input').val(lang);
            });

            // Initialize disabled states for d-none sections
            $('.language-section.d-none input').prop('disabled', true);

        </script>
    @endsection
