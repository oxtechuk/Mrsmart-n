@php
    $user = Auth::user();
@endphp

<!-- Dashboard Specific Header -->
<header class="dashboard-header bg-white border-bottom sticky-top shadow-sm py-2">
    <div class="container-fluid px-lg-5">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Left: Logo & Toggle -->
            <div class="d-flex align-items-center">
                <a href="{{ route('front.index') }}" class="me-4 d-none d-md-block">
                    <img src="{{ url('storage/images/' . $setting->logo) }}" alt="logo" style="max-height: 40px;">
                </a>
                <a href="{{ route('front.index') }}"
                    class="btn btn-outline-dark btn-sm rounded-pill d-none d-lg-flex align-items-center px-3">
                    <i class="fas fa-arrow-left me-2"></i> {{ __('Back to Store') }}
                </a>
            </div>

            <!-- Center: Dashboard Search (Optional) -->
            <div class="flex-grow-1 mx-4 d-none d-lg-block" style="max-width: 400px;">
                <form action="{{ route('front.shop') }}" method="GET">
                    <div class="input-group bg-light rounded-pill px-3 py-1 border">
                        <span class="input-group-text bg-transparent border-0"><i
                                class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-transparent border-0 shadow-none"
                            placeholder="{{ __('Search products...') }}" style="font-size: 14px;">
                    </div>
                </form>
            </div>

            <!-- Language & Currency For Dashboard -->
            <div class="header__topbar--center d-none d-xl-flex align-items-center gap-4 me-3">
                @php
                    $currencies = App\Models\Currency::get();
                    $current_curr = Session::has('currency') ? $currencies->where('id', Session::get('currency'))->first() : $currencies->where('is_default', 1)->first();
                    $is_ar = app()->getLocale() === 'ar';
                    $header_languages = [
                        ['code' => 'ar', 'label' => 'العربية', 'flag' => 'ar.png'],
                        ['code' => 'en', 'label' => 'English', 'flag' => 'en.png'],
                    ];
                    $is_aed_currency = function ($curr) {
                        if (!$curr) return false;
                        $name = strtoupper(trim((string) $curr->name));
                        $sign = strtoupper(trim((string) $curr->sign));
                        return $name === 'AED' || $sign === 'AED' || trim((string) $curr->sign) === '֏' || str_contains((string) $curr->name, 'درهم');
                    };
                @endphp

                <div class="dropdown">
                    <a class="dropdown-toggle text-dark small font-weight-bold text-decoration-none d-flex align-items-center gap-2"
                        href="#" role="button" data-bs-toggle="dropdown">
                        <img src="{{ asset('assets/flags/' . ($is_ar ? 'ar.png' : 'en.png')) }}" alt="{{ $is_ar ? 'العربية' : 'English' }}" style="width: 22px; height: 15px; object-fit: cover; border-radius: 2px;">
                        <span class="d-none d-lg-inline">{{ $is_ar ? 'العربية' : 'English' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 8px;">
                        @foreach($header_languages as $hLang)
                            <li>
                                <a class="dropdown-item py-2 d-flex align-items-center gap-2 {{ app()->getLocale() == $hLang['code'] ? 'active' : '' }}"
                                    href="{{ \App\Helpers\SlugHelper::getAlternateUrl($hLang['code'], $slug_en ?? null, $slug_ar ?? null) }}">
                                    <img src="{{ asset('assets/flags/' . $hLang['flag']) }}" alt="{{ $hLang['label'] }}" style="width: 22px; height: 15px; object-fit: cover; border-radius: 2px;">
                                    <span>{{ $hLang['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if($currencies->count() > 0 && $current_curr)
                    <div class="dropdown">
                        <a class="dropdown-toggle text-dark small font-weight-bold text-decoration-none d-flex align-items-center gap-1"
                            href="#" role="button" data-bs-toggle="dropdown">
                            @if($is_aed_currency($current_curr))
                                @include('includes.dirham_svg')
                                <span class="d-none d-lg-inline">{{ $current_curr->name }}</span>
                            @else
                                <i class="fas fa-coins me-1 text-muted" style="font-size: 16px;"></i>
                                <span class="d-none d-lg-inline">{{ $current_curr->sign !== $current_curr->name ? $current_curr->sign . ' ' . $current_curr->name : $current_curr->name }}</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 8px;">
                            @foreach($currencies as $curr)
                                <li>
                                    <a class="dropdown-item py-2 d-flex align-items-center gap-2 {{ $current_curr->id == $curr->id ? 'active' : '' }}"
                                        href="{{ route('front.currency.setup', $curr->id) }}">
                                        @if($is_aed_currency($curr))
                                            @include('includes.dirham_svg')
                                            <span>{{ $curr->name }}</span>
                                        @else
                                            <span>{{ $curr->sign !== $curr->name ? $curr->sign . ' ' . $curr->name : $curr->name }}</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Right: User Actions -->
            <div class="d-flex align-items-center gap-3">
                <!-- Notifications (Mockup) -->
                <div class="dropdown me-3">
                    <button
                        class="btn btn-light rounded-circle p-0 d-flex align-items-center justify-content-center position-relative"
                        style="width: 40px; height: 40px;">
                        <i class="far fa-bell text-dark"></i>
                        <span
                            class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                    </button>
                </div>

                <!-- User Profile Dropdown -->
                <div class="dropdown">
                    <div class="d-flex align-items-center cursor-pointer" id="userDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <div class="user-avatar-small mr-2 d-none d-sm-block">
                            <img src="{{$user->photo ? url('storage/images/' . $user->photo) : url('storage/images/placeholder.png')}}"
                                class="rounded-circle border" width="35" height="35" style="object-fit: cover;">
                        </div>
                        <div class="user-meta d-none d-md-block">
                            <p class="mb-0 small font-weight-bold text-dark">{{ $user->first_name }}</p>
                            <span class="text-muted" style="font-size: 10px;">{{ __('Customer') }}</span>
                        </div>
                        <i class="fas fa-chevron-down ms-2 text-muted" style="font-size: 10px;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-3"
                        style="border-radius: 12px; min-width: 200px;">
                        <li class="p-3 border-bottom d-md-none">
                            <div class="d-flex align-items-center">
                                <img src="{{$user->photo ? url('storage/images/' . $user->photo) : url('storage/images/placeholder.png')}}"
                                    class="rounded-circle mr-2" width="40" height="40">
                                <div>
                                    <p class="mb-0 font-weight-bold">{{ $user->first_name }}</p>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                        </li>
                        <li><a class="dropdown-item py-2" href="{{ route('user.dashboard') }}"><i
                                    class="icon-command mr-2"></i> {{ __('Dashboard') }}</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('user.profile') }}"><i
                                    class="icon-user mr-2"></i> {{ __('My Profile') }}</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('front.cart') }}"><i
                                    class="fas fa-shopping-cart mr-2"></i> {{ __('Shopping Cart') }}</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item py-2 text-danger" href="{{ route('user.logout') }}"><i
                                    class="icon-log-out mr-2"></i> {{ __('Logout') }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    .cursor-pointer {
        cursor: pointer;
    }

    .dashboard-header {
        z-index: 1030;
    }

    .user-avatar-small img {
        transition: transform 0.3s;
    }

    .cursor-pointer:hover .user-avatar-small img {
        transform: scale(1.1);
    }

    #userDropdown:focus {
        outline: none;
    }
</style>
