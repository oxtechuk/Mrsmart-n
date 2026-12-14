<ul class="nav">

    <li class="nav-item {{ request()->routeIs('back.dashboard') ? 'active' : '' }}">
        <a href="{{ route('back.dashboard') }}">
            <i class="fas fa-th-large"></i>
            <p>{{ __('Dashboard') }}</p>
        </a>
    </li>

    <!-- Analytics -->
    <li class="nav-item {{ request()->is('admin/orders*') || request()->routeIs('back.transaction.index') ? 'active' : '' }}">
        <a href="{{ route('back.order.index') }}">
            <i class="fas fa-chart-line"></i>
            <p>{{ __('Analytics') }}</p>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('back.return_request.index') ? 'active' : '' }}">
        <a href="{{ route('back.return_request.index') }}">
            <i class="fas fa-undo"></i>
            <p>{{ __('Return Requests') }}</p>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('back.part_request.index') ? 'active' : '' }}">
        <a href="{{ route('back.part_request.index') }}">
            <i class="fas fa-tools"></i>
            <p>{{ __('Part Requests') }}</p>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('back.contact_message.index') ? 'active' : '' }}">
        <a href="{{ route('back.contact_message.index') }}">
            <i class="fas fa-envelope"></i>
            <p>{{ __('Contact Messages') }}</p>
        </a>
    </li>

    <!-- Insights / Updates -->
    <li class="nav-item">
        <a href="{{ route('back.transaction.index') }}">
            <i class="fas fa-lightbulb"></i>
            <p>{{ __('Insights') }}</p>
        </a>
    </li>

    <!-- Updates -->
    <li class="nav-item">
        <a href="{{ route('back.notification.index') }}">
            <i class="far fa-clock"></i>
            <p>{{ __('Updates') }}</p>
        </a>
    </li>

    <!-- Customers -->
    <li class="nav-item {{ request()->routeIs('back.user.index') ? 'active' : '' }}">
        <a href="{{ route('back.user.index') }}">
            <i class="fas fa-users"></i>
            <p>{{ __('Customers') }}</p>
        </a>
    </li>

    <!-- Products Section -->
    <li class="nav-section">
        <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">{{ __('Products') }}</h4>
    </li>

    <li class="nav-item {{ request()->routeIs('back.item.*') ? 'active' : '' }}">
        <a href="{{ route('back.item.index') }}">
            <i class="fas fa-store"></i>
            <p>{{ __('Store') }}</p>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('back.item.create.simple') ? 'active' : '' }}">
        <a href="{{ route('back.item.create.simple') }}">
            <i class="fas fa-plus-square"></i>
            <p>{{ __('Simple Product') }}</p>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('back.item.create.variation') ? 'active' : '' }}">
        <a href="{{ route('back.item.create.variation') }}">
            <i class="fas fa-layer-group"></i>
            <p>{{ __('Variation Product') }}</p>
        </a>
    </li>


    <li class="nav-item">
        <a href="{{ route('back.code.index') }}">
            <i class="fas fa-tag"></i>
            <p>{{ __('Discounts') }}</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('back.campaign.index') }}">
            <i class="fas fa-link"></i>
            <p>{{ __('Integration') }}</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('back.review.index') }}">
            <i class="fas fa-comment-dots"></i>
            <p>{{ __('Feedback') }}</p>
        </a>
    </li>

    <!-- General Section -->
    <li class="nav-section">
        <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">{{ __('General') }}</h4>
    </li>

    <li class="nav-item {{ request()->routeIs('back.homePage') ? 'active' : '' }}">
        <a href="{{ route('back.homePage') }}">
            <i class="fas fa-images"></i>
            <p>{{ __('Home Page') }}</p>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('back.slider.*') ? 'active' : '' }}">
        <a href="{{ route('back.slider.index') }}">
            <i class="fas fa-sliders-h"></i>
            <p>{{ __('Sliders') }}</p>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('back.setting.*') ? 'active' : '' }}">
        <a href="{{ route('back.setting.system') }}">
            <i class="fas fa-cog"></i>
            <p>{{ __('Settings') }}</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('back.ticket.index') }}">
            <i class="fas fa-question-circle"></i>
            <p>{{ __('Help Desk') }}</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('back.logout') }}">
            <i class="fas fa-sign-out-alt"></i>
            <p>{{ __('Log out') }}</p>
        </a>
    </li>

</ul>
