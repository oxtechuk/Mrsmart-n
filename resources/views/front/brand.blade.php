@extends('master.front')
@section('meta')
    <meta name="keywords" content="{{$setting->meta_keywords}}">
    <meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('title')
    {{__('Brands')}}
@endsection

@section('content')

    <style>
        /* Premium Page Styles */
        .brand-page-header {
            position: relative;
            padding: 50px 0;
            background-color: #f8f9fa;
        }

        /* Search Widget Styles */
        .brand-search-widget {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            margin-top: -60px;
            /* Overlap effect */
            position: relative;
            z-index: 10;
            border: 1px solid #eee;
        }

        .search-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1a1a1a;
        }

        .form-select-lg,
        .form-control-lg {
            height: 50px;
            font-size: 15px;
            border-radius: 8px;
            border: 1px solid #e1e1e1;
        }

        .form-select-lg:focus,
        .form-control-lg:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(var(--brand-primary-rgb), 0.1);
        }

        /* Carousel Styles */
        .hero-brand-carousel .swiper-slide {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 120px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid #f0f0f0;
            transition: all 0.3s;
        }

        .hero-brand-carousel .swiper-slide:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border-color: var(--brand-primary);
        }

        .hero-brand-carousel img {
            max-height: 80px;
            max-width: 100%;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: all 0.3s;
        }

        .hero-brand-carousel .swiper-slide:hover img {
            filter: grayscale(0%);
            opacity: 1;
        }

        /* Grid Styles */
        .brand-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .brand-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-color: var(--brand-primary);
        }

        .brand-card img {
            max-height: 70px;
            transition: all 0.3s;
        }

        .brand-card:hover img {
            transform: scale(1.1);
        }

        .brand-name {
            margin-top: 15px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s;
            text-transform: uppercase;
        }

        .brand-card:hover .brand-name {
            opacity: 1;
            transform: translateY(0);
        }

        .section-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 28px;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--brand-primary);
            border-radius: 2px;
        }

        /* Loading overlay for AJAX */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.7);
            z-index: 5;
            display: none;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
    </style>

    <!-- 1. Breadcrumb Section (Dynamic) -->
    <section class="breadcrumb__section breadcrumb__bg position-relative overflow-hidden"
        style="padding: 140px 0; @if($setting->breadcrumb_image_brand) background-image: url('{{ url('/storage/images/' . $setting->breadcrumb_image_brand) }}'); background-size: cover; background-position: center; @endif">
        <div class="container">
            <div class="row row-cols-1">
                <div class="col">
                    <div class="breadcrumb__content text-center">
                        <h1 class="text-white fw-bold mb-3" style="font-family: 'Outfit', sans-serif; font-size: 40px;">
                            {{__('Our Brands')}}</h1>
                        <ul class="breadcrumb__content--menu d-flex justify-content-center">
                            <li class="breadcrumb__content--menu__items"><a class="text-white font-weight-medium"
                                    href="{{route('front.index')}}">{{__('Home')}}</a></li>
                            <li class="breadcrumb__content--menu__items"><span class="text-white-50">{{__('Brands')}}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Featured/Top Scrollable Carousel -->
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h3 class="section-title text-center">{{ __('Featured Partners') }}</h3>
                <p class="text-muted">{{ __('Browse through our trusted manufacturers') }}</p>
            </div>
        </div>

        <div class="swiper-container hero-brand-carousel overflow-hidden">
            <div class="swiper-wrapper">
                @foreach ($brands as $brand)
                    <div class="swiper-slide">
                        <a href="{{ route('front.shop') . '?brand_id=' . $brand->id }}" class="d-block w-100 text-center">
                            <img src="{{ url('/storage/images/' . $brand->photo) }}" alt="{{ $brand->name }}"
                                title="{{ $brand->name }}">
                        </a>
                    </div>
                @endforeach
            </div>
            <!-- Add Pagination/Navigation if needed, but usually brands just autoplay -->
        </div>
    </div>

    <!-- 3. Advanced Search Widget -->
    <div class="container mt-5 mb-5">
        <div class="brand-search-widget">
            <h4 class="search-title text-center">{{ __('Find the Right Parts') }}</h4>
            <form action="{{ route('front.shop') }}" method="GET" class="position-relative">
                <div class="row g-3">
                    <!-- Keyword Search -->
                    <div class="col-lg-3 col-md-6">
                        <input type="text" name="search" class="form-control form-control-lg"
                            placeholder="{{ __('Search by Name, Part Number...') }}">
                    </div>

                    <!-- Make (Brand) Select -->
                    <div class="col-lg-3 col-md-6">
                        <select name="brand_id" id="brand_select" class="form-select form-select-lg">
                            <option value="">{{ __('Select Make') }}</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Model Select (AJAX) -->
                    <div class="col-lg-2 col-md-6 position-relative">
                        <div class="loading-overlay" id="model_loading">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        </div>
                        <select name="car_model_id" id="model_select" class="form-select form-select-lg" disabled>
                            <option value="">{{ __('Select Model') }}</option>
                        </select>
                    </div>

                    <!-- Year Select -->
                    <div class="col-lg-2 col-md-6">
                        <select name="year_id" id="year_select" class="form-select form-select-lg">
                            <option value="">{{ __('Year') }}</option>
                            @foreach(App\Models\Year::orderBy('name', 'desc')->get() as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-lg-2 col-md-12">
                        <button type="submit" class="btn btn-primary btn-lg w-100 h-100 fw-bold shadow-sm"
                            style="background: var(--brand-primary); border:none;">
                            {{ __('Search') }} <i class="fas fa-search ms-2"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. All Brands Grid -->
    <div class="container padding-bottom-3x mb-5">
        <div class="row">
            <div class="col-12 mb-4">
                <h3 class="section-title">{{ __('All Brands') }}</h3>
            </div>
        </div>
        <div class="row g-4">
            @foreach ($brands as $brand)
                <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                    <a class="d-block h-100 text-decoration-none"
                        href="{{ route('front.shop') . '?brand_id=' . $brand->id }}">
                        <div class="brand-card">
                            <img src="{{ url('/storage/images/' . $brand->photo) }}" alt="{{ $brand->name }}">
                            <div class="brand-name">{{ $brand->name }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Initialize Swiper
            const swiper = new Swiper('.hero-brand-carousel', {
                slidesPerView: 2,
                spaceBetween: 15,
                loop: true,
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 3,
                        spaceBetween: 20,
                    },
                    768: {
                        slidesPerView: 4,
                        spaceBetween: 30,
                    },
                    1024: {
                        slidesPerView: 6,
                        spaceBetween: 30,
                    },
                }
            });

            // 2. AJAX for Model Dropdown
            const brandSelect = document.getElementById('brand_select');
            const modelSelect = document.getElementById('model_select');
            const modelLoading = document.getElementById('model_loading');

            if (brandSelect) {
                brandSelect.addEventListener('change', function () {
                    const brandId = this.value;

                    // Reset
                    modelSelect.innerHTML = '<option value="">{{ __("Select Model") }}</option>';
                    modelSelect.disabled = true;

                    if (brandId) {
                        modelSelect.disabled = false;
                        modelLoading.style.display = 'flex'; // Show spinner

                        fetch(`{{ route('front.get.car_models') }}?brand_id=${brandId}`)
                            .then(response => response.json())
                            .then(data => {
                                modelLoading.style.display = 'none'; // Hide spinner
                                data.forEach(model => {
                                    const option = document.createElement('option');
                                    option.value = model.id;
                                    option.textContent = model.name;
                                    modelSelect.appendChild(option);
                                });
                            })
                            .catch(error => {
                                console.error('Error fetching models:', error);
                                modelLoading.style.display = 'none';
                            });
                    }
                });
            }
        });
    </script>

@endsection
