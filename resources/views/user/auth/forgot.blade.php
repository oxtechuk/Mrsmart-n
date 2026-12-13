@extends('master.front')
@section('title')
  {{__('Password Reset')}}
@endsection
@section('content')

  <!-- Page Title-->
  <div class="page-title bg-light py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h1 class="mb-3 text-dark font-weight-bold">{{ __('Password Recovery') }}</h1>
          <ul class="breadcrumbs d-flex align-items-center justify-content-center list-unstyled p-0 m-0">
            <li><a href="{{ route('front.index') }}" class="text-muted text-decoration-none">{{ __('Home') }}</a> <span
                class="mx-2 text-muted">/</span></li>
            <li class="text-primary font-weight-bold">{{ __('Forgot Password') }}</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Page Content-->
  <div class="container padding-bottom-3x mb-5 mt-5">
    <div class="row justify-content-center">
      <div class="col-xl-5 col-lg-6 col-md-8">
        <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-5">
              <h2 class="font-weight-bold text-dark">{{ __('Forgot Password?') }}</h2>
              <p class="text-muted">
                {{ __('No worries! Enter your email and we\'ll send you instructions to reset your password.') }}</p>
            </div>

            <form class="gest-form" method="POST" action="{{route('user.forgot.submit')}}">
              @csrf
              <div class="form-group mb-4">
                <label class="font-weight-bold text-dark mb-2" for="email-for-pass">{{__('E-mail Address')}} <span
                    class="text-danger">*</span></label>
                <input class="form-control form-control-lg @error('email') is-invalid @enderror" type="email" name="email"
                  placeholder="{{__('Enter your registered email')}}" id="email-for-pass" required
                  style="border-radius: 12px; height: 50px;">
                @error('email')
                  <div class="invalid-feedback">{{$message}}</div>
                @enderror
                <p class="text-muted small mt-2">{{__('Use the email address you used during registration.')}}</p>
              </div>

              <div class="form-group mt-5">
                <button class="btn btn-primary btn-lg btn-block shadow-sm mb-3" type="submit"
                  style="border-radius: 12px; height: 55px; font-weight: 700;">
                  <span>{{__('Send Reset Link')}}</span>
                </button>
                <div class="text-center">
                  <a href="{{route('user.login')}}" class="text-primary font-weight-bold text-decoration-none small">
                    <i class="fas fa-arrow-left mr-1"></i> {{__('Back to Login')}}
                  </a>
                </div>
              </div>
            </form>
          </div>
          <div class="card-footer bg-white border-0 pb-4 text-center">
            <small class="text-muted"><i class="fas fa-lock text-success mr-2"></i>
              {{ __('Email verification required for security.') }}</small>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
