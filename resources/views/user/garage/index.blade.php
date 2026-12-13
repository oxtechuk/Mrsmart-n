@extends('master.front')
@section('title')
    {{__('My Garage')}}
@endsection
@section('content')

    <div class="page-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="breadcrumbs">
                        <li><a href="{{route('front.index')}}">{{__('Home')}}</a> </li>
                        <li class="separator"></li>
                        <li>{{__('My Garage')}} </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container padding-bottom-3x mb-1">
        <div class="row">
            @include('includes.user_sitebar')
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">{{__('My Garage')}}</h4>
                            <a href="{{ route('user.garage.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> {{__('Add New Car')}}
                            </a>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>{{__('Vehicle')}}</th>
                                        <th>{{__('Year')}}</th>
                                        <th>{{__('VIN')}}</th>
                                        <th>{{__('Status')}}</th>
                                        <th>{{__('Actions')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cars as $car)
                                        <tr>
                                            <td>
                                                <strong>{{ $car->name ?? ($car->carModel->brand->name . ' ' . $car->carModel->name) }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $car->carModel->brand->name }} {{ $car->carModel->name }}</small>
                                            </td>
                                            <td>{{ $car->year->name ?? 'Any' }}</td>
                                            <td>{{ $car->vin ?? '-' }}</td>
                                            <td>
                                                @if($car->is_default)
                                                    <span class="badge badge-success">{{__('Primary')}}</span>
                                                @else
                                                    <a href="{{ route('user.garage.default', $car->id) }}" class="btn btn-outline-secondary btn-sm">{{__('Set Primary')}}</a>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('user.garage.delete', $car->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('{{__('Are you sure?')}}')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">{{__('No cars in your garage.')}}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
