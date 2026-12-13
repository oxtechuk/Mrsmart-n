@extends('master.front')
@section('title')
    {{__('Add New Car')}}
@endsection
@section('content')

    <div class="page-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="breadcrumbs">
                        <li><a href="{{route('front.index')}}">{{__('Home')}}</a> </li>
                        <li class="separator"></li>
                        <li><a href="{{route('user.garage.index')}}">{{__('My Garage')}}</a></li>
                        <li class="separator"></li>
                        <li>{{__('Add New')}}</li>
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
                        <h4 class="card-title mb-4">{{__('Add New Car')}}</h4>
                        
                        <form action="{{ route('user.garage.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="brand_id">{{__('Make')}}</label>
                                    <select name="brand_id" id="brand_id" class="form-control" required>
                                        <option value="">{{__('Select Make')}}</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="car_model_id">{{__('Model')}}</label>
                                    <select name="car_model_id" id="car_model_id" class="form-control" disabled required>
                                        <option value="">{{__('Select Make First')}}</option>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="year_id">{{__('Year')}}</label>
                                    <select name="year_id" id="year_id" class="form-control" disabled required>
                                        <option value="">{{__('Select Model First')}}</option>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="vin">{{__('VIN (Optional)')}}</label>
                                    <input type="text" name="vin" id="vin" class="form-control" placeholder="{{__('Vehicle Identification Number')}}">
                                </div>
                                <div class="col-md-12 form-group">
                                    <label for="name">{{__('Nickname (Optional)')}}</label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="{{__('e.g. My Work Truck')}}">
                                </div>
                            </div>
                            <div class="text-right">
                                <button type="submit" class="btn btn-primary">{{__('Save Car')}}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        
        let allYears = [];

        // Fetch Years once
        $.ajax({
            url: '{{ route("front.get.car_years") }}',
            type: 'GET',
            success: function(data) {
                allYears = data;
            }
        });

        $('#brand_id').change(function() {
            let brandId = $(this).val();
            let modelSelect = $('#car_model_id');
            let yearSelect = $('#year_id');

            modelSelect.html('<option value="">{{ __("Loading...") }}</option>').prop('disabled', true);
            yearSelect.html('<option value="">{{ __("Select Model First") }}</option>').prop('disabled', true);

            if (brandId) {
                $.ajax({
                    url: '{{ route("front.get.car_models") }}',
                    type: 'GET',
                    data: { brand_id: brandId },
                    success: function(data) {
                        modelSelect.html('<option value="">{{ __("Select Model") }}</option>');
                        $.each(data, function(key, value) {
                            modelSelect.append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                        modelSelect.prop('disabled', false);
                    }
                });
            } else {
                modelSelect.html('<option value="">{{ __("Select Make First") }}</option>');
            }
        });

        $('#car_model_id').change(function() {
            let modelId = $(this).val();
            let yearSelect = $('#year_id');
            
            if (modelId) {
                 // Populate Years
                 yearSelect.html('<option value="">{{ __("Select Year") }}</option>');
                 $.each(allYears, function(key, value) {
                    yearSelect.append('<option value="' + value.id + '">' + value.name + '</option>');
                 });
                 yearSelect.prop('disabled', false);
            } else {
                 yearSelect.html('<option value="">{{ __("Select Model First") }}</option>').prop('disabled', true);
            }
        });
    });
</script>
@endsection
