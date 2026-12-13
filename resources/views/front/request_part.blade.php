@extends('master.front')

@section('title')
    {{__('Request a Part')}}
@endsection

@section('content')

<style>
    /* Premium Request Page Styles */
    .request-hero-text {
        font-family: 'Outfit', sans-serif;
    }
    .feature-list-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(var(--brand-primary-rgb), 0.1);
        color: var(--brand-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 18px;
    }
    .request-form-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        padding: 40px;
        border: 1px solid #f0f0f0;
    }
    .form-control-lg, .form-select-lg {
        font-size: 15px;
        border-radius: 8px;
        border: 1px solid #e1e1e1;
        padding: 12px 15px;
    }
    .form-control-lg:focus, .form-select-lg:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 4px rgba(var(--brand-primary-rgb), 0.1);
    }
    
    /* File Upload Styling */
    .file-upload-wrapper {
        position: relative;
        width: 100%;
        height: 120px;
        border: 2px dashed #e1e1e1;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        background: #fdfdfd;
        cursor: pointer;
    }
    .h5.fw-bold.mb-1 {
    font-size: 17px;
}
.lead {
    font-size: 1.9rem;}
    .p.text-muted.mb-0.small {
    font-size: 1.6rem;
}
    
    
    .file-upload-wrapper:hover {
        border-color: var(--brand-primary);
        background: #fff;
    }
    .file-upload-icon {
        font-size: 32px;
        color: #aaa;
        margin-bottom: 10px;
    }
    .file-upload-text {
        font-size: 14px;
        color: #777;
    }
    .file-upload-input {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        opacity: 0;
        cursor: pointer;
    }
</style>

    <!-- Dynamic Breadcrumb -->
    <section class="breadcrumb__section breadcrumb__bg position-relative overflow-hidden" 
             style="padding: 140px 0; @if($setting->breadcrumb_image_request_part) background-image: url('{{ url('/storage/images/' . $setting->breadcrumb_image_request_part) }}'); background-size: cover; background-position: center; @endif">
        <div class="container">
            <div class="row row-cols-1">
                <div class="col">
                    <div class="breadcrumb__content text-center">
                        <h1 class="text-white fw-bold mb-3" style="font-family: 'Outfit', sans-serif; font-size: 40px;">{{__('Request a Part')}}</h1>
                        <ul class="breadcrumb__content--menu d-flex justify-content-center">
                            <li class="breadcrumb__content--menu__items"><a class="text-white font-weight-medium" href="{{route('front.index')}}">{{__('Home')}}</a></li>
                            <li class="breadcrumb__content--menu__items"><span class="text-white-50">{{__('Request Part')}}</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-5 bg-light">
        <div class="container py-lg-4">
            <div class="row g-5">
                
                <!-- Left Side: Info -->
                <div class="col-lg-5 reveal" data-anim="animate__fadeInLeft">
                    <div class="pe-lg-4">
                        <span class="text-danger fw-bold text-uppercase letter-spacing-1 mb-2 d-block">{{ __('Special Order Service') }}</span>
                        <h2 class="display-6 fw-bold mb-4 request-hero-text">{{ __('Can\'t find what you need?') }}</h2>
                        <p class="text-muted mb-5 lead">{{ __('Don\'t worry! Our extensive network allows us to source specific parts for your vehicle. Just fill out the form.') }}</p>

                        <div class="feature-item d-flex align-items-center mb-4">
                            <div class="feature-list-icon"><i class="fas fa-search"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1" style="font-size: 20px !important ">{{ __('We Search For You') }}</h5>
                                <p class="text-muted mb-0 small" style="font-size: 17px">{{ __('Our team checks availability with all suppliers.') }}</p>
                            </div>
                        </div>
                        <div class="feature-item d-flex align-items-center mb-4">
                            <div class="feature-list-icon"><i class="fas fa-check-circle"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1" style="font-size: 20px !important">{{ __('Compatibility Check') }}</h5>
                                <p class="text-muted mb-0 small"  style="font-size: 17px">{{ __('Experts verify the part fits your VIN.') }}</p>
                            </div>
                        </div>
                         <div class="feature-item d-flex align-items-center mb-4">
                            <div class="feature-list-icon" style="font-size: 17px"><i class="fas fa-bolt"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1" style="font-size: 20px" !important>{{ __('Fast Response') }}</h5>
                                <p class="text-muted mb-0 small" style="font-size: 17px">{{ __('Get a quote within 24-48 hours.') }}</p>
                            </div>
                        </div>

                        <!-- Optional illustrative image if needed -->
                    </div>
                </div>

                <!-- Right Side: Form -->
                <div class="col-lg-7 reveal" data-anim="animate__fadeInRight">
                    <div class="request-form-card">
                        @include('alerts.alerts')
                        @include('alerts.alerts')
                        <form action="{{ route('front.request_part.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <h4 class="mb-4 fw-bold">{{ __('Your Request Details') }}</h4>

                            <!-- User Details -->
                            <div class="row g-3 mb-4">
                                @if(!Auth::check())
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase">{{__('Name')}}</label>
                                    <input type="text" name="name" class="form-control form-control-lg" placeholder="{{__('Enter your name')}}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase">{{__('Email')}}</label>
                                    <input type="email" name="email" class="form-control form-control-lg" placeholder="{{__('Enter your email')}}">
                                </div>
                                @endif
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase">{{__('Phone')}} <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control form-control-lg" placeholder="{{__('Phone Number')}}" required value="{{ Auth::check() ? Auth::user()->phone : '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase">{{__('City')}}</label>
                                    <input type="text" name="city" class="form-control form-control-lg" placeholder="{{__('City')}}" value="{{ Auth::check() ? Auth::user()->bill_city : '' }}">
                                </div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <!-- Selection Details -->
                            <h5 class="mb-3 fw-bold">{{ __('Request Classification') }}</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-uppercase">{{__('Main Category')}} <span class="text-danger">*</span></label>
                                    <select name="category_id" id="category_id" class="form-select form-select-lg" required>
                                        <option value="">{{__('Select Category')}}</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <!-- Part Details -->
                            <h5 class="mb-3 fw-bold">{{ __('Part Details') }}</h5>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-uppercase">{{__('Part Name / Description')}} <span class="text-danger">*</span></label>
                                    <input type="text" name="part_name" class="form-control form-control-lg" placeholder="{{__('e.g. Front Brake Pads for 2018 Camry')}}" required>
                                </div>
                                <div class="col-md-6">
                                     <label class="form-label fw-bold small text-uppercase">{{__('Quantity')}}</label>
                                     <input type="number" name="quantity" class="form-control form-control-lg" value="1" min="1" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-uppercase">{{__('Additional Details')}}</label>
                                    <textarea name="description" class="form-control form-control-lg" rows="3" placeholder="{{__('Any specific requirements, color, side (left/right)...')}}"></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-uppercase">{{__('Attach Photo (Optional)')}}</label>
                                    <div class="file-upload-wrapper" onclick="document.getElementById('image_upload').click()">
                                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                                        <div class="file-upload-text" id="file_text">{{ __('Click or Drag to Upload Image') }}</div>
                                        <input type="file" name="image" id="image_upload" class="file-upload-input" accept="image/*" onchange="document.getElementById('file_text').innerText = this.files[0].name">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold text-uppercase shadow-lg hover-scale" style="background: var(--brand-primary); border: none;  font-size: 15px;">
                                    {{__('Submit Request')}}
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Scripts moved or removed as vehicle selection is now category-based
    });
</script>
<style>
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: scale(1.02); }
</style>
@endsection
