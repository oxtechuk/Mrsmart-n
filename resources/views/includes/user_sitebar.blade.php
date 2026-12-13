@php
  $user = Auth::user();
@endphp
<div class="col-lg-4">
  <aside class="user-info-wrapper bg-white shadow-lg overflow-hidden mb-4" style="border-radius: 20px; transition: all 0.3s ease;">
    <!-- Profile Header with Premium Look -->
    <div class="user-info p-5 text-center position-relative" style="background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.1) 0%, rgba(255,255,255,0) 100%);">
      
      <!-- Avatar with Orange Arc Effect (Matching Categories) -->
      <div class="user-avatar-container mx-auto mb-4 position-relative" style="width: 120px; height: 120px;">
        <div class="avatar-ring"></div>
        <img id="avater_photo_view"
          src="{{$user->photo ? url('/storage/images/' . $user->photo) : url('/storage/images/placeholder.png')}}"
          alt="User" class="position-relative bg-white rounded-circle shadow-sm" 
          style="width: 100%; height: 100%; object-fit: cover; padding: 4px; z-index: 2;">
      </div>

      <div class="user-data position-relative" style="z-index: 2;">
        <h4 class="h5 font-weight-black text-uppercase mb-1 text-dark" style="letter-spacing: 0.5px;">{{$user->first_name}} {{$user->last_name}}</h4>
        <span class="d-inline-block py-1 px-3 rounded-pill bg-white shadow-sm text-muted small font-weight-bold border">
          <i class="far fa-calendar-alt text-primary mr-1"></i> {{__('Member since')}} {{$user->created_at->format('M Y')}}
        </span>
      </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="list-group list-group-flush p-3">
      <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center rounded transition-all {{ request()->is('user/dashboard') ? 'active-menu' : 'text-muted hover-dark' }}"
        href="{{route('user.dashboard')}}" style="padding: 15px 25px; font-weight: 700;">
        <i class="icon-command mr-3 {{ request()->is('user/dashboard') ? 'text-white' : 'text-primary' }}" style="font-size: 18px;"></i>
        {{__('Dashboard')}}
      </a>
      
      <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center rounded transition-all {{ request()->is('user/profile') ? 'active-menu' : 'text-muted hover-dark' }}"
        href="{{route('user.profile')}}" style="padding: 15px 25px; font-weight: 700;">
        <i class="icon-user mr-3 {{ request()->is('user/profile') ? 'text-white' : 'text-primary' }}" style="font-size: 18px;"></i>
        {{__('Profile Settings')}}
      </a>

      <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center justify-content-between rounded transition-all {{ request()->is('user/notifications*') ? 'active-menu' : 'text-muted hover-dark' }}"
        href="{{route('user.notifications')}}" style="padding: 15px 25px; font-weight: 700;">
        <span class="d-flex align-items-center"><i class="fas fa-bell mr-3 {{ request()->is('user/notifications*') ? 'text-white' : 'text-primary' }}" style="font-size: 18px;"></i> {{__('Notifications')}}</span>
      </a>

      <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center rounded transition-all {{ request()->is('user/ticket*') ? 'active-menu' : 'text-muted hover-dark' }}"
        href="{{route('user.ticket')}}" style="padding: 15px 25px; font-weight: 700;">
        <i class="icon-file-text mr-3 {{ request()->is('user/ticket*') ? 'text-white' : 'text-primary' }}" style="font-size: 18px;"></i>
        {{__('Support Tickets')}}
      </a>

      <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center justify-content-between rounded transition-all {{ request()->is('user/orders*') ? 'active-menu' : 'text-muted hover-dark' }}"
        href="{{route('user.order.index')}}" style="padding: 15px 25px; font-weight: 700;">
        <span class="d-flex align-items-center"><i class="icon-shopping-bag mr-3 {{ request()->is('user/orders*') ? 'text-white' : 'text-primary' }}" style="font-size: 18px;"></i> {{__('My Orders')}}</span>
        <span class="badge {{ request()->is('user/orders*') ? 'bg-white text-primary' : 'bg-primary text-white' }} rounded-pill shadow-sm">{{$user->orders->count()}}</span>
      </a>

      <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center rounded transition-all {{ request()->is('user/addresses') ? 'active-menu' : 'text-muted hover-dark' }}"
        href="{{route('user.address')}}" style="padding: 15px 25px; font-weight: 700;">
        <i class="icon-map-pin mr-3 {{ request()->is('user/addresses') ? 'text-white' : 'text-primary' }}" style="font-size: 18px;"></i>
        {{__('Saved Addresses')}}
      </a>

      <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center justify-content-between rounded transition-all {{ request()->is('user/wishlists') ? 'active-menu' : 'text-muted hover-dark' }}"
        href="{{route('user.wishlist.index')}}" style="padding: 15px 25px; font-weight: 700;">
        <span class="d-flex align-items-center"><i class="icon-heart mr-3 {{ request()->is('user/wishlists') ? 'text-white' : 'text-primary' }}" style="font-size: 18px;"></i> {{__('My Wishlist')}}</span>
        <span class="badge {{ request()->is('user/wishlists') ? 'bg-white text-primary' : 'bg-primary text-white' }} rounded-pill shadow-sm">{{$user->wishlists->count()}}</span>
      </a>

      @if($setting->is_garage)
        <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center rounded transition-all {{ request()->is('user/garage*') ? 'active-menu' : 'text-muted hover-dark' }}"
          href="{{route('user.garage.index')}}" style="padding: 15px 25px; font-weight: 700;">
          <i class="fas fa-car mr-3 {{ request()->is('user/garage*') ? 'text-white' : 'text-primary' }}" style="font-size: 18px;"></i>
          {{__('My Garage')}}
        </a>
      @endif

      <hr class="my-3 mx-3 opacity-10">

      <a class="list-group-item list-group-item-action border-0 mb-2 d-flex align-items-center rounded transition-all text-danger hover-danger-bg"
        data-bs-toggle="modal" data-bs-target="#deleteAccountModal" href="javascript:;" style="padding: 15px 25px; font-weight: 700;">
        <i class="icon-trash mr-3" style="font-size: 18px;"></i> {{__('Delete Account')}}
      </a>

      <a class="list-group-item list-group-item-action border-0 d-flex align-items-center rounded transition-all text-muted hover-dark"
        href="{{route('user.logout')}}" style="padding: 15px 25px; font-weight: 700;">
        <i class="icon-log-out mr-3" style="font-size: 18px;"></i> {{__('Sign Out')}}
      </a>
    </nav>
  </aside>

  <!-- Modal -->
  <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
        <div class="modal-header border-bottom-0 pt-4 px-4 bg-light">
          <h5 class="modal-title font-weight-black text-danger text-uppercase"><i class="fas fa-exclamation-triangle mr-2"></i> {{__('Remove Account')}}</h5>
          <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 bg-white">
          <p class="text-muted mb-0 font-weight-bold">
            {{__('Are you sure you want to permanently remove your account? This action cannot be undone.')}}
          </p>
        </div>
        <div class="modal-footer border-top-0 px-4 pb-4 bg-white">
          <button type="button" class="btn btn-light px-4 rounded-pill font-weight-bold" data-bs-dismiss="modal">{{__('Cancel')}}</button>
          <a href="{{route('user.account.remove')}}" class="btn btn-danger px-4 rounded-pill font-weight-bold shadow-sm">{{__('Confirm Delete')}}</a>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
    .avatar-ring {
        position: absolute;
        top: -5px; left: -5px; right: -5px; bottom: -5px;
        border-radius: 50%;
        border: 2px solid transparent;
        border-top-color: var(--brand-primary);
        border-left-color: var(--brand-primary);
        transform: rotate(-45deg);
        animation: spin-slow 10s linear infinite;
        opacity: 0.8;
    }

    @keyframes spin-slow {
        0% { transform: rotate(-45deg); }
        100% { transform: rotate(315deg); }
    }

    .active-menu {
        background-color: var(--brand-primary) !important;
        color: white !important;
        box-shadow: 0 5px 15px rgba(var(--brand-primary-rgb), 0.3);
        transform: translateX(5px);
    }

    .hover-dark:hover {
        background-color: #f8f9fa;
        color: var(--brand-primary) !important;
        transform: translateX(5px);
    }

    .hover-danger-bg:hover {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545 !important;
        transform: translateX(5px);
    }

    .transition-all {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
</style>
