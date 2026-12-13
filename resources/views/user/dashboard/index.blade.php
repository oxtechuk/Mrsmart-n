@extends('master.front')
@section('title')
    {{__('Profile Settings')}}
@endsection
@section('content')

    <!-- Premium Page Title Section -->
    <div class="page-title py-5 position-relative bg-white" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                     <h1 class="h2 mb-2 font-weight-black text-dark text-uppercase" style="letter-spacing: 1px;">
                        <span class="text-primary">{{ __('Profile') }}</span> {{ __('Settings') }}
                    </h1>
                    <ul class="breadcrumbs d-flex align-items-center list-unstyled p-0 m-0 small font-weight-bold text-uppercase">
                        <li><a href="{{ route('front.index') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Home') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li><a href="{{ route('user.dashboard') }}" class="text-muted text-decoration-none transition-all hover-primary">{{ __('Dashboard') }}</a> <span class="mx-2 text-muted">/</span></li>
                        <li class="text-primary">{{ __('Profile') }}</li>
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
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                    <div class="card-header bg-white border-bottom-0 pt-5 px-5 pb-0">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                             <h4 class="card-title mb-0 font-weight-black text-uppercase h5">{{ __('Edit Profile') }}</h4>
                             <span class="badge bg-light text-primary rounded-pill px-3 py-2 font-weight-bold">{{ __('ID:') }} {{$user->id}}</span>
                        </div>
                        <p class="text-muted small mb-0 font-weight-bold">{{ __('Update your personal information and account settings.') }}</p>
                    </div>
                    
                    <div class="card-body p-5">
                        <form class="row gest-form" action="{{route('user.profile.update')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Premium Avatar Upload -->
                            <div class="col-12 mb-5">
                                <div class="p-4 rounded-3 text-center position-relative overflow-hidden" 
                                     style="background: #f8f9fa; border: 2px dashed #e0e0e0; transition: all 0.3s ease;">
                                    
                                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-center gap-4">
                                        <div class="position-relative">
                                            <div class="avatar-preview shadow-sm rounded-circle overflow-hidden bg-white p-1" style="width: 100px; height: 100px;">
                                                <img src="{{$user->photo ? url('/storage/images/'.$user->photo) : url('/storage/images/placeholder.png')}}" 
                                                     class="w-100 h-100 rounded-circle object-fit-cover">
                                            </div>
                                        </div>
                                        
                                        <div class="text-center text-md-start">
                                            <label for="avater" class="btn btn-primary rounded-pill px-4 font-weight-bold shadow-sm mb-2 hover-scale">
                                                <i class="fas fa-cloud-upload-alt mr-2"></i> {{__('Change Photo')}}
                                            </label>
                                            <input class="d-none" type="file" name="photo" id="avater">
                                            <p class="text-muted extra-small mb-0 font-weight-bold mt-1 text-uppercase">{{ __('Max 2MB • JPG, PNG') }}</p>
                                        </div>
                                    </div>
                                    @error('photo')
                                        <p class="text-danger small mt-2 mb-0 font-weight-bold"><i class="fas fa-exclamation-circle mr-1"></i> {{$message}}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark mb-2 small text-uppercase" for="account-fn">{{__('First Name')}} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg border-0 bg-light shadow-none @error('first_name') is-invalid @enderror" 
                                        name="first_name" type="text" id="account-fn" value="{{$user->first_name}}" 
                                        required style="border-radius: 12px; height: 55px; font-weight: 600;">
                                    @error('first_name')
                                        <div class="invalid-feedback font-weight-bold">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark mb-2 small text-uppercase" for="account-ln">{{__('Last Name')}} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg border-0 bg-light shadow-none @error('last_name') is-invalid @enderror" 
                                        type="text" name="last_name" id="account-ln" value="{{$user->last_name}}" 
                                        required style="border-radius: 12px; height: 55px; font-weight: 600;">
                                    @error('last_name')
                                        <div class="invalid-feedback font-weight-bold">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark mb-2 small text-uppercase" for="account-email">{{__('E-mail Address')}} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg border-0 bg-light shadow-none @error('email') is-invalid @enderror" 
                                        name="email" type="email" id="account-email" value="{{$user->email}}" 
                                        required style="border-radius: 12px; height: 55px; font-weight: 600;">
                                    @error('email')
                                        <div class="invalid-feedback font-weight-bold">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark mb-2 small text-uppercase" for="account-phone">{{__('Phone Number')}} <span class="text-danger">*</span></label>
                                    <input class="form-control form-control-lg border-0 bg-light shadow-none @error('phone') is-invalid @enderror" 
                                        name="phone" type="text" id="account-phone" value="{{$user->phone}}" 
                                        required style="border-radius: 12px; height: 55px; font-weight: 600;">
                                    @error('phone')
                                        <div class="invalid-feedback font-weight-bold">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12 mb-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark mb-2 small text-uppercase" for="account-pass">{{__('Change Password')}}</label>
                                    <div class="position-relative">
                                        <input class="form-control form-control-lg border-0 bg-light shadow-none @error('password') is-invalid @enderror" 
                                            name="password" type="password" id="account-pass" placeholder="{{__('Leave blank to keep current password')}}" 
                                            style="border-radius: 12px; height: 55px; font-weight: 600;">
                                        <i class="fas fa-lock position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback font-weight-bold">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center bg-light p-4 rounded-3 gap-3">
                                    <div class="custom-control custom-checkbox ml-2 w-100">
                                        <input class="custom-control-input" name="newsletter" type="checkbox" id="subscribe_me" {{$check_newsletter ? 'checked' : ''}}>
                                        <label class="custom-control-label text-dark font-weight-bold small text-uppercase" for="subscribe_me">{{__('Subscribe to our newsletter')}}</label>
                                    </div>
                                    <button class="btn btn-primary btn-lg px-5 shadow-lg rounded-pill font-weight-black text-uppercase w-100 w-md-auto transition-all hover-scale" type="submit">
                                        {{__('Save Changes')}}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        .hover-scale:hover {
            transform: scale(1.02);
        }
        
        .hover-primary:hover {
            color: var(--brand-primary) !important;
        }

        .object-fit-cover {
            object-fit: cover;
        }

        /* Custom Form Focus */
        .form-control:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 4px rgba(var(--brand-primary-rgb), 0.1) !important;
            border: 1px solid rgba(var(--brand-primary-rgb), 0.2) !important;
        }
    </style>
@endsection
