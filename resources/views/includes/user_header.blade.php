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
                    $languages = App\Models\Language::where('type', 'Website')->get();
                    $currencies = App\Models\Currency::get();
                @endphp

                @if($languages->count() > 0)
                    <div class="dropdown">
                        <a class="dropdown-toggle text-dark small font-weight-bold text-decoration-none d-flex align-items-center"
                            href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-globe me-1 text-muted" style="font-size: 16px;"></i>
                            <span
                                class="d-none d-lg-inline">{{ Session::has('language') ? App\Models\Language::find(Session::get('language'))->language : App\Models\Language::where('is_default', 1)->first()->language }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 8px;">
                            @foreach($languages as $lang)
                                <li><a class="dropdown-item py-2"
                                        href="{{ route('front.language.setup', $lang->id) }}">{{ $lang->language }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($currencies->count() > 0)
                    <div class="dropdown">
                        <a class="dropdown-toggle text-dark small font-weight-bold text-decoration-none d-flex align-items-center"
                            href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-coins me-1 text-muted" style="font-size: 16px;"></i>
                            <span
                                class="d-none d-lg-inline">{{ Session::has('currency') ? App\Models\Currency::find(Session::get('currency'))->sign : App\Models\Currency::where('is_default', 1)->first()->sign }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 8px;">
                            @foreach($currencies as $curr)
                                <li><a class="dropdown-item py-2"
                                        href="{{ route('front.currency.setup', $curr->id) }}">{{ $curr->sign }}
                                        {{ $curr->name }}</a></li>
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
