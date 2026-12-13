@extends('master.front')
@section('title')
    {{ __('Return Product') }}
@endsection
@section('content')

    <!-- Page Title-->
    <div class="page-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="breadcrumbs">
                        <li><a href="{{ route('user.order.index') }}">{{ __('Orders') }}</a> </li>
                        <li class="separator"></li>
                        <li><a href="{{ route('user.order.invoice', $order->id) }}">{{ __('Order Invoice') }}</a></li>
                        <li class="separator"></li>
                        <li>{{ __('Return Product') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content-->
    <div class="container padding-bottom-3x mb-1">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body p-4">
                        <h4 class="mb-4">{{ __('Return Product') }}</h4>
                        
                        <div class="mb-4 p-3 bg-light rounded">
                            <h5>{{ $item['name'] }}</h5>
                            <p class="text-muted mb-1">{{ __('Order ID:') }} {{ $order->transaction_number }}</p>
                            @if(isset($item['attribute']['names']))
                                <p class="text-muted mb-0">
                                    @foreach($item['attribute']['names'] as $index => $name)
                                        {{ $name }} : {{ $item['attribute']['option_name'][$index] }}<br>
                                    @endforeach
                                </p>
                            @endif
                            <p class="mt-2 text-danger"><b>{{ __('Available Quantity to Return:') }} {{ $available_qty }}</b></p>
                        </div>
                        
                        @if(Session::has('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif

                        <form action="{{ route('user.order.return.submit') }}" method="POST">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="item_id" value="{{ $item_id }}">
                            
                            <div class="form-group row">
                                <label for="quantity" class="col-sm-3 col-form-label">{{ __('Quantity') }} *</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="{{ $available_qty }}" value="1" required>
                                </div>
                            </div>
                            
                            <div class="form-group row mt-3">
                                <label for="reason" class="col-sm-3 col-form-label">{{ __('Reason') }} *</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="reason" name="reason" rows="4" placeholder="{{ __('Please explain the reason for your return...') }}" required></textarea>
                                </div>
                            </div>
                            
                            <div class="form-group row mt-4">
                                <div class="col-sm-9 offset-sm-3">
                                    <button type="submit" class="btn btn-primary">{{ __('Submit Return Request') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
