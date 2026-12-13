@extends('master.front')
@section('title')
  {{__('Register')}}
@endsection
@section('content')

  <!-- Registration Form Section -->
  <div class="register__section section--padding" style="background: #f8f9fa; padding: 100px 0;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-8">
          <div class="register__card"
            style="background: #fff; border-radius: 25px; padding: 50px 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.08); border: 1px solid #f0f0f0;">
            <div class="text-center mb-40">
              <h2 class="register__title" style="font-weight: 800; font-size: 2rem; color: #111; margin-bottom: 15px;">
                {{ __('Join Us Today') }}</h2>
              <p class="register__desc" style="color: #666; font-size: 1rem; line-height: 1.6;">
                {{ __('Sign up for a faster checkout experience and track your orders easily.') }}</p>
            </div>

            <form class="row register__form" action="{{route('user.register.submit')}}" method="POST">
              @csrf
              <div class="col-sm-6">
                <div class="form-group mb-25">
                  <label class="form__label" for="reg-fn"
                    style="font-weight: 600;  ; color: #444; margin-bottom: 10px; display: block;">{{__('First Name')}}
                    <span class="text-danger">*</span></label>
                  <input class="form__input @error('first_name') is-invalid @enderror" type="text" name="first_name"
                    placeholder="{{__('e.g. John')}}" id="reg-fn" value="{{old('first_name')}}" required
                    style="border: 1.5px solid #eee; border-radius: 12px; padding: 0 20px; height: 55px; width: 100%; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;">
                  @error('first_name')
                    <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-25">
                  <label class="form__label" for="reg-ln"
                    style="font-weight: 600;  ; color: #444; margin-bottom: 10px; display: block;">{{__('Last Name')}}
                    <span class="text-danger">*</span></label>
                  <input class="form__input @error('last_name') is-invalid @enderror" type="text" name="last_name"
                    placeholder="{{__('e.g. Doe')}}" id="reg-ln" value="{{old('last_name')}}" required
                    style="border: 1.5px solid #eee; border-radius: 12px; padding: 0 20px; height: 55px; width: 100%; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;">
                  @error('last_name')
                    <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-25">
                  <label class="form__label" for="reg-email"
                    style="font-weight: 600;  ; color: #444; margin-bottom: 10px; display: block;">{{__('E-mail Address')}}
                    <span class="text-danger">*</span></label>
                  <input class="form__input @error('email') is-invalid @enderror" type="email" name="email"
                    placeholder="{{__('e.g. john@example.com')}}" id="reg-email" value="{{old('email')}}" required
                    style="border: 1.5px solid #eee; border-radius: 12px; padding: 0 20px; height: 55px; width: 100%; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;">
                  @error('email')
                    <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-25">
                  <label class="form__label" for="reg-phone"
                    style="font-weight: 600;  ; color: #444; margin-bottom: 10px; display: block;">{{__('Phone Number')}}
                    <span class="text-danger">*</span></label>
                  <input class="form__input @error('phone') is-invalid @enderror" name="phone" type="text"
                    placeholder="{{__('e.g. +1 555 123 4567')}}" id="reg-phone" value="{{old('phone')}}" required
                    style="border: 1.5px solid #eee; border-radius: 12px; padding: 0 20px; height: 55px; width: 100%; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;">
                  @error('phone')
                    <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group mb-25">
                  <label class="form__label" for="reg-pass"
                    style="font-weight: 600;  ; color: #444; margin-bottom: 10px; display: block;">{{__('Password')}}
                    <span class="text-danger">*</span></label>
                  <input class="form__input @error('password') is-invalid @enderror" type="password" name="password"
                    placeholder="{{__('Enter a strong password')}}" id="reg-pass" required
                    style="border: 1.5px solid #eee; border-radius: 12px; padding: 0 20px; height: 55px; width: 100%; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;">
                  @error('password')
                    <div class="invalid-feedback">{{$message}}</div>
                  @enderror
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-25">
                  <label class="form__label" for="reg-pass-confirm"
                    style="font-weight: 600;  ; color: #444; margin-bottom: 10px; display: block;">{{__('Confirm Password')}}
                    <span class="text-danger">*</span></label>
                  <input class="form__input" type="password" name="password_confirmation"
                    placeholder="{{__('Re-enter your password')}}" id="reg-pass-confirm" required
                    style="border: 1.5px solid #eee; border-radius: 12px; padding: 0 20px; height: 55px; width: 100%; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;">
                </div>
              </div>

              <input type="text" name="honeypot" id="honeypot" value="" style="display:none;">

              @if ($setting->recaptcha == 1)
                <div class="col-lg-12 mb-30">
                  <div class="recap-container d-flex justify-content-center">
                    {!! NoCaptcha::renderJs() !!}
                    {!! NoCaptcha::display() !!}
                  </div>
                  @if ($errors->has('g-recaptcha-response'))
                    <p class="text-danger text-center mt-2 small font-weight-bold">
                      {{__($errors->first('g-recaptcha-response'))}}
                    </p>
                  @endif
                </div>
              @endif

              <div class="col-12 text-center mt-10">
                <button class="register__btn primary__btn px-5" type="submit"
                  style="height: 60px; font-weight: 700; font-size: 1.1rem; border-radius: 12px; border: none; min-width: 250px; transition: all 0.3s ease;">
                  <span>{{__('Register Now')}}</span>
                </button>
              </div>

              <div class="col-lg-12 mt-40 text-center">
                <div class="login__link--box p-3 d-inline-block px-4"
                  style="  border-radius: 50px;">
                  <span style="color: #555; font-weight: 500;">{{ __("Already have an account?") }}</span>
                  <a class="login__link--text" href="{{ route("user.login") }}"
                    style="color: var(--secondary-color); font-weight: 700; margin-left: 5px; text-decoration: none;">{{ __('Login here') }}</a>
                </div>
              </div>
            </form>

            <div class="secure__badge text-center mt-30 pt-30" style="border-top: 1px solid #f0f0f0;">
              <small style="color: #999; font-size: 0.9rem;"><i class="fas fa-lock"
                  style="color: #10b981; margin-right: 8px;"></i>
                {{ __('Your data is secured with industry-standard encryption.') }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('script')
  <style>
    .form__input:focus {
      border-color: var(--secondary-color) !important;
      box-shadow: 0 0 15px rgba(255, 106, 0, 0.1);
      outline: none;
    }

    .register__btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(255, 106, 0, 0.3);
    }

    .login__link--text:hover {
      text-decoration: underline !important;
    }
  </style>
@endsection
