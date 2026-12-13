@if(App\Models\Notification::count() > 0)
    <div class="dropdown-header">
        <span class="text-uppercase font-weight-bold">{{ __('Notifications') }}</span>
        <a class="btn btn-link btn-sm text-primary p-0 font-weight-bold" id="clear-notf" data-href="{{ route('back.notifications.clear') }}" href="javascript:;">
            {{ __('Clear All') }}
        </a>
    </div>

    <div style="max-height: 350px; overflow-y: auto;">
        @foreach(App\Models\Notification::orderby('id','desc')->get() as $notf)
            @if($notf->user_id != null)
                <a class="dropdown-item d-flex align-items-start border-0 py-3" href="{{ route('back.user.show',$notf->user_id) }}">
                    <div class="icon-circle bg-primary-light mr-3">
                        <i class="fas fa-user-plus text-primary"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('New Registration') }}</span>
                            <span class="text-muted" style="font-size: 11px;">{{ $notf->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="mb-0 text-muted small">{{ __('A new customer has joined the platform.') }}</p>
                    </div>
                </a>
            @endif
            @if($notf->order_id != null)
                <a class="dropdown-item d-flex align-items-start border-0 py-3" href="{{ route('back.order.invoice',$notf->order_id) }}">
                    <div class="icon-circle bg-success-light mr-3">
                        <i class="fas fa-shopping-bag text-success"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('New Order Recieved') }}</span>
                            <span class="text-muted" style="font-size: 11px;">{{ $notf->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="mb-0 text-muted small">{{ __('Order #') }}{{ $notf->order_id }} {{ __('has been successfully placed.') }}</p>
                    </div>
                </a>
            @endif
        @endforeach
    </div>

    <div class="p-2 border-top bg-light">
        <a class="btn btn-block btn-sm font-weight-bold text-primary" href="{{route('back.view.notification')}}"> 
            {{__('View All Notifications')}} <i class="fas fa-arrow-right ml-1 small"></i>
        </a>
    </div>
@else
    <div class="dropdown-header bg-white">
        <span class="text-uppercase font-weight-bold text-muted">{{ __('Notifications') }}</span>
    </div>
    <div class="p-5 text-center">
        <div class="mb-3">
            <i class="fas fa-bell-slash text-muted opacity-25" style="font-size: 40px;"></i>
        </div>
        <h6 class="text-muted mb-0">{{ __('No new notifications') }}</h6>
        <p class="small text-muted mb-0">{{ __('We\'ll notify you when something happens.') }}</p>
    </div>
@endif

<style>
    .bg-primary-light { background-color: rgba(223, 80, 31, 0.1) !important; }
    .bg-success-light { background-color: rgba(34, 197, 94, 0.1) !important; }
    .dropdown-item .text-primary { color: var(--primary-color) !important; }
</style>
