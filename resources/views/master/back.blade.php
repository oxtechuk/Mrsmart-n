<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>{{ $setting->title }}</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/images/icon.png') }}" />

    <!-- Fonts and icons -->
    <script src="{{ asset('assets/back/js/plugin/webfont/webfont.min.js') }}"></script>
    <script id="setFont" data-src="{{ asset('assets/back/css/fonts.css') }}"
        src="{{ asset('assets/back/js/plugin/webfont/setfont.js') }}"></script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/back/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/back/css/azzara.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/back/css/tagify.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/back/css/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/back/css/editor.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/back/css/bootstrap-iconpicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/back/css/magnific-popup.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/back/css/custom.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    @php
        $dash_lang = DB::table('languages')->where('type', 'Dashboard')->where('is_default', 1)->first();
    @endphp
    @if ($dash_lang && $dash_lang->rtl == 1)
        <link rel="stylesheet" href="{{ asset('assets/back/css/rtl.css') }}">
    @endif

    @yield('style')

    <!-- Custom Branding CSS - EzMart Redesign (DealPort Style) -->
    <style>
        :root {
            --primary-color: #df501f; /* Mr Smart Orange */
            --primary-hover: #c74719;
            --primary-light: rgba(223, 80, 31, 0.1); /* Light Orange for Table Headers */
            --secondary-color: #2c3e50;
            --bg-color: #f8f9fa;
            --sidebar-bg: #ffffff;
            --text-color: #4b5563;
            --border-color: #f0f0f0;
        }

        body {
            background-color: var(--bg-color) !important;
            color: var(--text-color);
            font-family: 'Inter', 'Nunito', sans-serif; /* Cleaner modern font if available */
        }

        .wrapper {
            background: var(--bg-color);
        }

        /* ---------------------------------------------------
           SIDEBAR REDESIGN (DealPort Style)
        ----------------------------------------------------- */
        .sidebar {
            background: var(--sidebar-bg) !important;
            box-shadow: none; /* DealPort adds separation via layout, we keep light border */
            border-right: 1px solid var(--border-color);
            padding-top: 20px;
        }
        
        .sidebar .sidebar-wrapper {
            padding-bottom: 80px; /* Space for profile at bottom */
        }

        .sidebar .nav {
            padding: 0 15px;
        }

        /* Section Headers */
        .sidebar .nav > .nav-section {
            padding: 20px 15px 10px;
            color: #000000;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            margin-top: 0;
        }
        
        /* Nav Items */
        .sidebar .nav > .nav-item {
            margin-bottom: 6px;
        }

        .sidebar .nav > .nav-item a {
            padding: 12px 18px !important;
            border-radius: 8px !important; /* Slightly softer corners */
            color: #4b5563 !important;
            font-weight: 500;
            background: transparent;
            display: flex;
            align-items: center;
        }

        /* Icon Styling */
        .sidebar .nav > .nav-item a i {
            color: #000000 !important;
            margin-right: 12px;
            font-size: 18px;
            width: 20px;
            text-align: center;
            transition: all 0.2s;
        }

        .sidebar .nav > .nav-item a p {
            font-size: 14px;
            margin-bottom: 0;
            font-weight: 500;
        }

        /* Hover State */
        .sidebar .nav > .nav-item a:hover {
            color: var(--primary-color) !important;
            background-color: transparent;
        }
        .sidebar .nav > .nav-item a:hover i {
            color: var(--primary-color) !important;
        }

        /* Active State - Solid Block like DealPort */
        .sidebar .nav > .nav-item.active > a {
            background-color: var(--primary-color) !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(255, 159, 67, 0.3) !important;
        }

        .sidebar .nav > .nav-item.active > a i,
        .sidebar .nav > .nav-item.active > a p {
             color: #fff !important;
        }
        
        .sidebar .nav > .nav-item.active > a:before {
            display: none !important; /* Remove Azzara default sidebar indicator */
        }

        /* Submenus */
        .sidebar .nav-collapse {
            margin-top: 0;
            padding-left: 0;
            background: #fff;
        }
        .sidebar .nav-collapse li a {
            padding: 8px 15px 8px 50px !important; /* Indent submenus */
            font-size: 13px !important;
            color: #000000 !important;
        }
        .sidebar .nav-collapse li a:hover {
             color: var(--primary-color) !important;
        }


        /* ---------------------------------------------------
           NAVBAR REDESIGN
        ----------------------------------------------------- */
        .main-header {
            background: transparent; /* Merge with body for clean look */
            box-shadow: none;
            z-index: 1001;
            margin-bottom: 20px;
        }
        
        .logo-header {
            background: #fff !important;
            border-right: 1px solid var(--border-color);
        }
        
        .navbar-header {
            background: transparent !important; /* Transparent to blend with page */
            padding-left: 30px;
            padding-top: 15px;
        }

        /* ---------------------------------------------------
           GLOBAL TABLE REDESIGN (DealPort Style)
        ----------------------------------------------------- */
        
        /* Card Container for Tables */
        .card {
            background: #fff;
            border-radius: 12px !important;
            border: 1px solid var(--border-color) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02) !important;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--border-color);
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        /* Global Table Styles */
        .table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        /* Table Head */
        .table thead th {
            background-color: var(--primary-light) !important; /* Light Orange BG */
            color: var(--secondary-color) !important;
            font-weight: 600;
            font-size: 13px;
            text-transform: capitalize; /* DealPort uses capitalized, not uppercase */
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            border-top: none !important;
            white-space: nowrap;
        }

        /* Table Body */
        .table tbody td {
            padding: 16px 24px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
            color: #374151;
            font-size: 14px;
            background: #fff;
        }

        /* Hover row */
        .table tbody tr:hover td {
            background-color: #fafafa;
        }

        /* Remove borders from last row */
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        /* Action Buttons in Table */
        .table .btn-sm {
            padding: 6px 10px;
            border-radius: 6px;
            margin: 0 2px;
        }
        .table .btn-primary { background: rgba(59, 130, 246, 0.1) !important; color: #3b82f6 !important; border:none !important; box-shadow: none !important; }
        .table .btn-danger { background: rgba(239, 68, 68, 0.1) !important; color: #ef4444 !important; border:none !important; }
        .table .btn-success { background: rgba(34, 197, 94, 0.1) !important; color: #22c55e !important; border:none !important; }

        /* Pagination Redesign */
        .pagination {
            justify-content: flex-end;
            padding: 20px 25px;
            margin-bottom: 0;
        }
        .page-item .page-link {
            border: 1px solid var(--border-color);
            border-radius: 6px;
            margin: 0 3px;
            color: #000000;
            padding: 6px 12px;
        }
        .page-item.active .page-link {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #fff;
        }

        /* ---------------------------------------------------
           COMMON ELEMENTS
        ----------------------------------------------------- */

        /* Buttons Global */
        .btn-primary {
            background: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            border-radius: 8px;
            font-weight: 500;
            box-shadow: 0 4px 6px rgba(223, 80, 31, 0.2);
            padding: 10px 20px;
        }
        .btn-primary:hover {
            background: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
            transform: translateY(-1px);
        }

        /* Inputs */
        .form-control {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 10px 15px;
            background-color: #fff;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(223, 80, 31, 0.1);
        }
        
        /* Scrollbar */
        .scrollbar-inner::-webkit-scrollbar {
            width: 5px;
        }
        .scrollbar-inner::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }
        
        /* Main Panel Background */
        .main-panel > .content {
            background: var(--bg-color) !important;
        }
        .page-inner {
            padding-top: 30px !important;
        }

        /* ---------------------------------------------------
           MODERN NOTIFICATION DROPDOWN STYLES
        ----------------------------------------------------- */
        .dropdown-list {
            padding: 0 !important;
            border: none;
            border-radius: 15px !important;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1) !important;
            min-width: 320px;
            overflow: hidden;
        }

        .dropdown-list .dropdown-header {
            background-color: #fff !important;
            border-bottom: 1px solid var(--border-color);
            padding: 15px 20px;
            color: #111827 !important;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dropdown-list .dropdown-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f9fafb;
            transition: all 0.2s;
        }

        .dropdown-list .dropdown-item:hover {
            background-color: #f8fafc !important;
        }

        .dropdown-list .icon-circle {
            height: 40px;
            width: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .pulse-badge {
            position: absolute;
            top: 5px;
            right: 0px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            font-size: 10px;
            line-height: 18px;
            background: #ef4444;
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            animation: pulse-red 2s infinite;
        }

        @keyframes pulse-red {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        #langDropdown::after { display: none; }
    </style>

    @yield('styles')

</head>

<body>
    <div class="wrapper">
        <div class="main-header ">
            
            <!-- Navbar Header -->
            <nav class="navbar navbar-header navbar-expand-lg">
                <div class="container-fluid">
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item mr-4">
                            <a class="btn btn-primary py-1 text-white text-uppercase" title="website"
                                href="{{ URL::to('https://mrsmartauto.com') }}" target="_blank">
                                <b> {{ __('View ') }} <i class="fas fa-external-link-alt ml-1" style="font-size: 10px;"></i></b>
                            </a>
                        </li>

                        @php
                            $dashboard_languages = DB::table('languages')->where('type', 'Dashboard')->get();
                            $active_dash_lang = $dashboard_languages->where('is_default', 1)->first();
                        @endphp

                        @if($dashboard_languages->count() > 1)
                        <li class="nav-item dropdown mr-4">
                            <a class="nav-link dropdown-toggle text-dark font-weight-bold d-flex align-items-center" href="#" id="langDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background: rgba(0,0,0,0.05); padding: 5px 15px; border-radius: 20px;">
                                <i class="fas fa-globe mr-2 text-primary"></i> 
                                {{ $active_dash_lang ? $active_dash_lang->language : __('Select Language') }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fadeIn" aria-labelledby="langDropdown">
                                <div class="dropdown-header text-uppercase small font-weight-bold text-muted">{{ __('Switch Dashboard Language') }}</div>
                                @foreach($dashboard_languages as $lang)
                                    <a class="dropdown-item d-flex align-items-center {{ $lang->is_default == 1 ? 'active' : '' }}" 
                                       href="{{ route('back.language.status', [$lang->id, 1]) }}">
                                        @if($lang->is_default == 1)
                                            <i class="fas fa-check-circle mr-2 text-success"></i>
                                        @else
                                            <i class="far fa-circle mr-2 text-muted"></i>
                                        @endif
                                        {{ $lang->language }}
                                    </a>
                                @endforeach
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item small text-primary font-weight-bold" href="{{ route('back.language.index') }}">
                                    <i class="fas fa-cog mr-2"></i> {{ __('Manage Languages') }}
                                </a>
                            </div>
                        </li>
                        @endif
                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle position-relative px-2" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: #000000;">
                                <i class="fas fa-bell" style="font-size: 18px;"></i>
                                <!-- Counter - Alerts -->
                                @php
                                    $notf_count = App\Models\Notification::countRegistration() + App\Models\Notification::countOrder();
                                @endphp
                                @if($notf_count > 0)
                                    <span class="pulse-badge">{{ $notf_count }}</span>
                                @endif
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow-lg border-0 animated--grow-in mt-3"
                                aria-labelledby="alertsDropdown" id="display-notf"
                                data-href="{{ route('back.notifications') }}">
                                @include('back.notification.index')
                            </div>
                        </li>

                        <li class="nav-item dropdown hidden-caret">
                            @php
                                $adminUser = Auth::guard('admin')->user();
                                $userPhoto = $adminUser->photo;
                                $hasValidPhoto = $userPhoto && file_exists(public_path('storage/images/' . $userPhoto));
                                $adminInitial = strtoupper(mb_substr($adminUser->name ?? 'A', 0, 1));
                            @endphp
                            <a class="dropdown-toggle profile-pic d-flex align-items-center" data-toggle="dropdown"
                                href="{{ route('back.dashboard') }}" aria-expanded="false">
                                <div class="avatar-sm mr-2">
                                    @if($hasValidPhoto)
                                        <img src="{{ url('storage/images/' . $userPhoto) }}"
                                            alt="{{ $adminUser->name }}" class="avatar-img rounded-circle" style="object-fit: cover;">
                                    @else
                                        <span class="avatar-title rounded-circle font-weight-bold text-white d-flex align-items-center justify-content-center"
                                              style="width: 36px; height: 36px; background: linear-gradient(135deg, #df501f 0%, #ff7849 100%); font-size: 15px;">
                                            {{ $adminInitial }}
                                        </span>
                                    @endif
                                </div>
                            </a>
                                
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <li>
                                    <div class="user-box">
                                        <div class="avatar-lg">
                                            @if($hasValidPhoto)
                                                <img src="{{ url('storage/images/' . $userPhoto) }}"
                                                    alt="image profile" class="avatar-img rounded" style="object-fit: cover;">
                                            @else
                                                <span class="avatar-title rounded font-weight-bold text-white d-flex align-items-center justify-content-center"
                                                      style="width: 100%; height: 100%; background: linear-gradient(135deg, #df501f 0%, #ff7849 100%); font-size: 22px;">
                                                    {{ $adminInitial }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="u-text">
                                            <h4>{{ Auth::guard('admin')->user()->name }}</h4>
                                            <p class="text-muted">{{ Auth::guard('admin')->user()->email }}</p><a
                                                href="{{ route('back.profile') }}"
                                                class="btn  btn-secondary btn-sm">{{ __('Update Profile') }}</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item"
                                        href="{{ route('back.profile') }}">{{ __('Update Profile') }}</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item"
                                        href="{{ route('back.password') }}">{{ __('Change Password') }}</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('back.logout') }}">{{ __('Logout') }}</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
            <!-- End Navbar -->
        </div>

        <!-- Sidebar -->
        <div class="sidebar">

            <div class="sidebar-background"></div>
            <div class="sidebar-brand d-flex align-items-center justify-content-between px-4 py-3 border-bottom" style="background: #fff; min-height: 62px;">
                <a href="{{ route('back.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                    @if(isset($setting->logo) && file_exists(public_path('storage/images/' . $setting->logo)))
                        <img src="{{ url('storage/images/' . $setting->logo) }}" alt="Logo" style="max-height: 34px; width: auto; object-fit: contain;">
                    @else
                        <span class="font-weight-bold text-dark" style="font-size: 18px;">MrSmart Admin</span>
                    @endif
                </a>
                <span class="badge badge-light text-muted" style="font-size: 10px; font-weight: 700;">ADMIN</span>
            </div>
            <div class="sidebar-wrapper scrollbar-inner">
                <div class="sidebar-content">
                    
                    @if (Auth::guard('admin')->user()->id == 1)
                        @include('master.inc.super')
                    @else
                        @include('master.inc.normal')
                    @endif
                    

                </div>
            </div>
        </div>
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="content">
                <div class="page-inner">
                    @yield('content')
                </div>
            </div>
        </div>

    </div>

    {{-- =============================================
         MOBILE BOTTOM NAVIGATION BAR
         (visible only on screens < 992px)
    ============================================== --}}
    <div class="mobile-bottom-nav d-lg-none">

        <!-- More Menu Overlay -->
        <div class="mob-nav-overlay" id="mobNavOverlay" onclick="closeMobMore()"></div>

        <!-- More Drawer -->
        <div class="mob-nav-drawer" id="mobNavDrawer">
            <div class="mob-drawer-handle"></div>
            <div class="mob-drawer-title">{{ __('Navigation') }}</div>
            <div class="mob-drawer-grid">

                <a href="{{ route('back.dashboard') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(223,80,31,0.12); color:#df501f;">
                        <i class="fas fa-tachometer-alt"></i>
                    </span>
                    <span>{{ __('Dashboard') }}</span>
                </a>

                <a href="{{ route('back.order.index') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(59,130,246,0.12); color:#3b82f6;">
                        <i class="fas fa-shopping-bag"></i>
                    </span>
                    <span>{{ __('Orders') }}</span>
                </a>

                <a href="{{ route('back.item.index') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(34,197,94,0.12); color:#22c55e;">
                        <i class="fas fa-box"></i>
                    </span>
                    <span>{{ __('Products') }}</span>
                </a>

                <a href="{{ route('back.category.index') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(245,158,11,0.12); color:#f59e0b;">
                        <i class="fas fa-tags"></i>
                    </span>
                    <span>{{ __('Categories') }}</span>
                </a>

                <a href="{{ route('back.user.index') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(168,85,247,0.12); color:#a855f7;">
                        <i class="fas fa-users"></i>
                    </span>
                    <span>{{ __('Customers') }}</span>
                </a>

                <a href="{{ route('back.transaction.index') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(20,184,166,0.12); color:#14b8a6;">
                        <i class="fas fa-credit-card"></i>
                    </span>
                    <span>{{ __('Transactions') }}</span>
                </a>

                <a href="{{ route('back.post.index') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(239,68,68,0.12); color:#ef4444;">
                        <i class="fas fa-blog"></i>
                    </span>
                    <span>{{ __('Blog') }}</span>
                </a>

                <a href="{{ route('back.setting.system') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(107,114,128,0.12); color:#6b7280;">
                        <i class="fas fa-cog"></i>
                    </span>
                    <span>{{ __('Settings') }}</span>
                </a>

                <a href="{{ route('front.index') }}" target="_blank" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(16,185,129,0.12); color:#10b981;">
                        <i class="fas fa-external-link-alt"></i>
                    </span>
                    <span>{{ __('Website') }}</span>
                </a>

                <a href="{{ route('back.logout') }}" class="mob-drawer-item">
                    <span class="mob-di-icon" style="background:rgba(239,68,68,0.12); color:#ef4444;">
                        <i class="fas fa-sign-out-alt"></i>
                    </span>
                    <span>{{ __('Logout') }}</span>
                </a>

            </div>
        </div>

        <!-- Bottom Tab Bar -->
        <nav class="mob-tab-bar">
            <a href="{{ route('back.dashboard') }}" class="mob-tab-item {{ request()->routeIs('back.dashboard') ? 'mob-tab-active' : '' }}">
                <i class="fas fa-home"></i>
                <span>{{ __('Home') }}</span>
            </a>

            <a href="{{ route('back.order.index') }}" class="mob-tab-item {{ request()->routeIs('back.order.*') ? 'mob-tab-active' : '' }}">
                <span class="mob-tab-icon-wrap">
                    <i class="fas fa-shopping-bag"></i>
                    @php $new_orders = App\Models\Order::whereOrderStatus('Pending')->count(); @endphp
                    @if($new_orders > 0)
                        <span class="mob-badge">{{ $new_orders > 9 ? '9+' : $new_orders }}</span>
                    @endif
                </span>
                <span>{{ __('Orders') }}</span>
            </a>

            <a href="{{ route('back.item.index') }}" class="mob-tab-item {{ request()->routeIs('back.item.*') ? 'mob-tab-active' : '' }}">
                <i class="fas fa-box-open"></i>
                <span>{{ __('Products') }}</span>
            </a>

            <a href="{{ route('back.setting.system') }}" class="mob-tab-item {{ request()->routeIs('back.setting.*') ? 'mob-tab-active' : '' }}">
                <i class="fas fa-sliders-h"></i>
                <span>{{ __('Settings') }}</span>
            </a>

            <button class="mob-tab-item mob-tab-more" onclick="toggleMobMore()" id="mobMoreBtn">
                <i class="fas fa-grip-horizontal"></i>
                <span>{{ __('More') }}</span>
            </button>
        </nav>
    </div>

    <style>
        /* ======= MOBILE BOTTOM NAV ======= */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 9999;
        }

        /* Overlay when drawer opens */
        .mob-nav-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(4px);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .mob-nav-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        /* --- Slide-Up Drawer --- */
        .mob-nav-drawer {
            position: fixed;
            bottom: -100%;
            left: 0;
            right: 0;
            background: #fff;
            border-radius: 24px 24px 0 0;
            z-index: 9999;
            padding: 12px 20px 30px;
            box-shadow: 0 -10px 40px rgba(0,0,0,0.15);
            transition: bottom 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            max-height: 80vh;
            overflow-y: auto;
        }
        .mob-nav-drawer.open {
            bottom: 72px; /* above tab bar */
        }
        .mob-drawer-handle {
            width: 40px;
            height: 5px;
            background: #e5e7eb;
            border-radius: 3px;
            margin: 0 auto 16px;
        }
        .mob-drawer-title {
            font-size: 16px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 16px;
            text-align: center;
        }
        .mob-drawer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }
        .mob-drawer-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            text-decoration: none !important;
            padding: 12px 6px;
            border-radius: 14px;
            transition: all 0.2s;
            background: #fafafa;
            border: 1px solid #f0f0f0;
        }
        .mob-drawer-item:hover, .mob-drawer-item:active {
            background: #f3f4f6;
            transform: scale(0.96);
            text-decoration: none !important;
        }
        .mob-di-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .mob-drawer-item span:last-child {
            font-size: 10px;
            font-weight: 700;
            color: #374151;
            text-align: center;
            line-height: 1.2;
        }

        /* --- Bottom Tab Bar --- */
        .mob-tab-bar {
            display: flex;
            align-items: stretch;
            background: #ffffff;
            border-top: 1px solid #f0f0f0;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.08);
            height: 64px;
            padding: 0 4px;
            padding-bottom: env(safe-area-inset-bottom, 0);
        }
        .mob-tab-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            text-decoration: none !important;
            color: #9ca3af;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 0.3px;
            padding: 6px 2px;
            border: none;
            background: none;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            border-radius: 12px;
        }
        .mob-tab-item i {
            font-size: 20px;
            transition: all 0.2s;
        }
        .mob-tab-item:hover {
            color: #df501f;
            text-decoration: none !important;
        }
        .mob-tab-active {
            color: #df501f !important;
        }
        .mob-tab-active i {
            transform: translateY(-2px);
        }
        .mob-tab-active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 32px;
            height: 3px;
            background: linear-gradient(135deg, #df501f, #ff7043);
            border-radius: 0 0 4px 4px;
        }

        /* Badge on orders */
        .mob-tab-icon-wrap {
            position: relative;
            display: inline-flex;
            font-size: 20px;
            line-height: 1;
        }
        .mob-badge {
            position: absolute;
            top: -6px;
            right: -8px;
            background: #ef4444;
            color: #fff;
            font-size: 9px;
            font-weight: 800;
            min-width: 18px;
            height: 18px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid #fff;
            animation: pulse-badge 2s infinite;
        }
        @keyframes pulse-badge {
            0%   { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239,68,68,0.6); }
            70%  { transform: scale(1.1);  box-shadow: 0 0 0 6px rgba(239,68,68,0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239,68,68,0); }
        }

        /* Give main panel breathing room on mobile */
        @media (max-width: 991px) {
            .main-panel > .content {
                padding-bottom: 80px !important;
            }
        }
    </style>

    <script>
        function toggleMobMore() {
            var drawer  = document.getElementById('mobNavDrawer');
            var overlay = document.getElementById('mobNavOverlay');
            var btn     = document.getElementById('mobMoreBtn');
            var isOpen  = drawer.classList.contains('open');
            if (isOpen) {
                drawer.classList.remove('open');
                overlay.classList.remove('show');
                btn.style.color = '';
            } else {
                drawer.classList.add('open');
                overlay.classList.add('show');
                btn.style.color = '#df501f';
            }
        }
        function closeMobMore() {
            var drawer  = document.getElementById('mobNavDrawer');
            var overlay = document.getElementById('mobNavOverlay');
            var btn     = document.getElementById('mobMoreBtn');
            drawer.classList.remove('open');
            overlay.classList.remove('show');
            btn.style.color = '';
        }
        // Close drawer on swipe down
        var drawer = document.getElementById('mobNavDrawer');
        var startY = 0;
        if (drawer) {
            drawer.addEventListener('touchstart', function(e){ startY = e.touches[0].clientY; }, { passive: true });
            drawer.addEventListener('touchmove', function(e){
                if (e.touches[0].clientY - startY > 60) closeMobMore();
            }, { passive: true });
        }
    </script>

    @php
        $mainbs = [];
        $mainbs['is_announcement'] = $setting->is_announcement;
        $mainbs['announcement_delay'] = $setting->announcement_delay;
        $mainbs['overlay'] = $setting->overlay;
        $mainbs = json_encode($mainbs);

    @endphp

    <script>
        var mainbs = {!! $mainbs !!};
        var summernot_upload_url = '{{ route('back.summernote.image.upload') }}';
    </script>
    <!--   Core JS Files   -->
    <script src="{{ asset('assets/back/js/core/jquery.3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/back/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/back/js/core/bootstrap.min.js') }}"></script>

    <!-- jQuery UI -->
    <script src="{{ asset('assets/back/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/back/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('assets/back/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

    <!-- Moment JS -->
    <script src="{{ asset('assets/back/js/plugin/moment/moment.min.js') }}"></script>

    <!-- Datatables -->
    <script src="{{ asset('assets/back/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/back/js/plugin/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Bootstrap Notify -->
    <script src="{{ asset('assets/back/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

    <!-- sweetalert2 -->
    <script src="{{ asset('assets/back/js/plugin/sweetalert2/sweetalert2.min.js') }}"></script>

    <!-- Menu Builder -->
    <script src="{{ asset('assets/back/js/plugin/jquery-menu-editor.js') }}"></script>

    <!-- Chartjs -->
    <script src="{{ asset('assets/back/js/plugin/chart.min.js') }}"></script>

    <!-- Editor -->
    <script src="{{ asset('assets/back/js/plugin/editor.js') }}"></script>
    <script src="{{ asset('assets/back/js/plugin/datepicker/bootstrap-datetimepicker.min.js') }}"></script>

    <!-- Tagify -->
    <script src="{{ asset('assets/back/js/tagify.js') }}"></script>

    <!-- JS Color -->
    <script src="{{ asset('assets/back/js/jscolor.js') }}"></script>

    <!-- Magnific Popup -->
    <script src="{{ asset('assets/back/js/jquery.magnific-popup.min.js') }}"></script>

    <!-- Sortable -->
    <script src="{{ asset('assets/back/js/sortable.js') }}"></script>

    <!-- Icon Picker -->
    <script src="{{ asset('assets/back/js/bootstrap-iconpicker.bundle.min.js') }}"></script>

    <!-- Azzara JS -->
    <script src="{{ asset('assets/back/js/ready.min.js') }}"></script>

    <!-- Custom JS -->

    @yield('scripts')
    <script src="{{ asset('assets/back/js/custom.js') }}?v=2"></script>

    <!-- Custom Currency Symbol Replacer -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const svgUrl = "{{ asset('assets/images/drhm.svg') }}";
            const svgHTML = '<img src="' + svgUrl + '" style="height:1em; width:auto; display:inline-block; vertical-align:-0.15em; margin: 0 0.1em;" alt="AED" />';
            
            function replaceInNodes(node) {
                if (node.nodeType === 3) {
                    if (node.nodeValue.includes('֏')) {
                        const span = document.createElement('span');
                        span.className = 'currency-svg-wrapper';
                        span.innerHTML = node.nodeValue.replace(/֏/g, svgHTML);
                        node.parentNode.replaceChild(span, node);
                    }
                } else if (node.nodeType === 1 && node.nodeName !== 'SCRIPT' && node.nodeName !== 'STYLE') {
                    const children = Array.prototype.slice.call(node.childNodes);
                    for (let i = 0; i < children.length; i++) {
                        replaceInNodes(children[i]);
                    }
                }
            }
            
            // Initial run
            replaceInNodes(document.body);
            
            // Re-run for dynamic AJax content
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        replaceInNodes(node);
                    });
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });
        });
    </script>
</body>

</html>
