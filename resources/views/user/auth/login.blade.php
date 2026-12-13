@extends('master.front')
@section('title')
    {{__('Login')}}
@endsection
@section('content')

    <!-- Login Form Section -->
    <div class="login__section section--padding" style="background: #f8f9fa; padding: 50px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5 col-lg-6 col-md-8">
                    <div class="login__card"
                        style="background: #fff; border-radius: 25px; padding: 50px 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.08); border: 1px solid #f0f0f0;">
                        <div class="text-center mb-40">
                            <h2 class="login__title"
                                style="font-weight: 800; font-size: 2rem; color: #111; margin-bottom: 15px;">
                                {{ __('Login') }}</h2>
                            <p class="login__desc" style="color: #666; font-size: 1rem; line-height: 1.6;">
                                {{ __('Please enter your credentials to access your account.') }}</p>
                        </div>

                        <form class="login__form" method="post" action="{{route('user.login.submit')}}">
                            @csrf
                            <div class="form-group mb-25">
                                <label class="form__label" for="login-email"
                                    style="font-weight: 600;  ; color: #444; margin-bottom: 10px; display: block;">{{__('E-mail Address')}}
                                    <span class="text-danger">*</span></label>
                                <input class="form__input @error('login_email') is-invalid @enderror" type="email"
                                    name="login_email" placeholder="{{__('e.g. john@example.com')}}" id="login-email"
                                    value="{{old('login_email')}}" required
                                    style="border: 1.5px solid #eee; border-radius: 12px; padding: 0 20px; height: 55px; width: 100%; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;">
                                @error('login_email')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-25">
                                <div class="d-flex justify-content-between align-items-center mb-10">
                                    <label class="form__label mb-0" for="login-password"
                                        style="font-weight: 600;  ; color: #444;">{{__('Password')}} <span
                                            class="text-danger">*</span></label>
                                    <a class="forgot__link" href="{{route('user.forgot')}}"
                                        style="color: var(--secondary-color);; font-weight: 600; text-decoration: none;">{{__('Forgot password?')}}</a>
                                </div>
                                <input class="form__input @error('login_password') is-invalid @enderror" type="password"
                                    name="login_password" placeholder="{{__('Enter your password')}}" id="login-password"
                                    required
                                    style="border: 1.5px solid #eee; border-radius: 12px; padding: 0 20px; height: 55px; width: 100%; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;">
                                @error('login_password')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-30">
                                <div class="d-flex align-items-center">
                                    <input class="remember__checkbox" type="checkbox" id="remember-me" checked
                                        style="width: 18px; height: 18px; cursor: pointer; margin-right: 10px;">
                                    <label class="remember__label mb-0" for="remember-me"
                                        style="cursor: pointer; color: #666;  ;">{{ __('Remember me') }}</label>
                                </div>  
                            </div>

                            <div class="form-group mb-0">
                                <button class="login__btn primary__btn w-100" type="submit"
                                    style="height: 60px; font-weight: 700; font-size: 1.1rem; border-radius: 12px; border: none; transition: all 0.3s ease;">
                                    <span>{{__('Login')}}</span>
                                </button>
                            </div>
                        </form>

                   
                        <div class="register__link text-center mt-40">
                            <div class=" "
                                style=" ; border-radius: 50px;">
                                <span style="color: #555; font-weight: 500;">{{ __("Don't have an account?") }}</span>
                                <a class="register__link--text" href="{{ route("user.register") }}"
                                    style="color: var(--secondary-color); font-weight: 700; margin-left: 5px; text-decoration: none;">{{ __('Create one') }}</a>
                            </div>
                        </div>

                        <div class="secure__badge text-center mt-30 pt-30" style="border-top: 1px solid #f0f0f0;">
                            <small style="color: #999;;"><i class="fas fa-shield-alt"
                                    style="color: #10b981; margin-right: 8px;"></i>
                                {{ __('Secure Access Control') }}</small>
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

        .social__btn:hover {
            background-color: #f9f9f9;
            border-color: #ddd;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .login__btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 106, 0, 0.3);
        }

        .forgot__link:hover {
            text-decoration: underline !important;
        }

        .register__link--text:hover {
            text-decoration: underline !important;
        }
    </style>
@endsection
