@extends('master.back-login')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

        body.login {
            background: #fff !important;
            font-family: 'Outfit', sans-serif !important;
            height: 100vh;
            overflow: hidden;
        }

        .login-split-container {
            height: 100vh;
            width: 100vw;
            display: flex;
            flex-wrap: wrap;
        }

        .login-image-side {
            flex: 1;
            background: url('{{ url("storage/images/OM_1769472678VK3OIqYt.jpg") }}') no-repeat center center;
            background-size: cover;
            position: relative;
            display: none;
        }

        .login-image-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            /* Dark overlay */
        }

        .login-form-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: #fff;
            max-width: 100%;
        }

        @media (min-width: 992px) {
            .login-image-side {
                display: block;
            }

            .login-form-side {
                max-width: 50%;
            }
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 15px;
            background: #fff;
        }

        .brand-logo {
            width: 150px;
            margin-bottom: 30px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .login-title {
            font-weight: 700;
            color: #323338;
            margin-bottom: 10px;
            text-align: center;
            font-size: 28px;
        }

        .login-subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 30px;
            text-align: center;
            display: block;
        }

        .form-group-custom {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group-custom label {
            position: absolute;
            top: -10px;
            left: 15px;
            background: #fff;
            padding: 0 5px;
            font-size: 13px;
            color: #d44d16;
            /* Brand Primary */
            font-weight: 500;
        }

        .form-control-custom {
            height: 55px;
            border: 2px solid #eee;
            border-radius: 10px;
            padding-left: 20px;
            font-size: 15px;
            width: 100%;
            transition: all 0.3s;
        }

        .form-control-custom:focus {
            border-color: #d44d16;
            box-shadow: 0 0 0 4px rgba(212, 77, 22, 0.1);
            outline: none;
        }

        .btn-login-custom {
            background: #d44d16;
            color: #fff;
            height: 55px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            letter-spacing: 0.5px;
            width: 50%;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            align-self: center;
            text-align: center !important;
        }

        .btn-login-custom:hover {
            background: #b83d0f;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 77, 22, 0.3);
        }

        .forgot-link {
            color: #888;
            font-size: 14px;
            text-decoration: none;
            transition: color 0.3s;
        }

        .forgot-link:hover {
            color: #d44d16;
        }
    </style>

    <div class="login-split-container">
        <!-- Left Side Image -->
        <div class="login-image-side"></div>

        <!-- Right Side Form -->
        <div class="login-form-side">
            <div class="login-card">
                @if(file_exists('storage/images/' . $setting->logo))
                    <img src="{{ asset('storage/images/' . $setting->logo) }}" alt="Logo" class="brand-logo">
                @else
                    <h2 class="text-center mb-4 text-primary font-weight-bold">{{ $setting->title }}</h2>
                @endif

                <h3 class="login-title">{{ __('Welcome Back!') }}</h3>
                <span class="login-subtitle">{{ __('Please sign in to access your dashboard') }}</span>

                <form action="{{ route('back.login.submit') }}" method="POST">
                    @csrf

                    @include('alerts.alerts')

                    <div class="form-group-custom">
                        <label for="username">{{ __('Email Address') }}</label>
                        <input id="username" name="login_email" type="email" class="form-control-custom"
                            value="{{ old('login_email') }}" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group-custom">
                        <label for="password">{{ __('Password') }}</label>
                        <input id="password" name="login_password" type="password" class="form-control-custom"
                            placeholder="Enter your password" required>
                    </div>

                    <div class="d-flex justify-content-end mb-4">
                        <a href="{{ route('back.forgot') }}" class="forgot-link">{{ __('Forgot Password?') }}</a>
                    </div>

                    <button type="submit" class="btn-login-custom">{{ __('Sign In') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
