@extends('master.back')

@section('styles')
    <link rel="stylesheet" href="{{asset('assets/back/css/select2.css')}}">
    <link rel="stylesheet" href="{{asset('assets/back/css/datepicker.css')}}">
    <style>
        .campaign-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .campaign-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .bc-title b {
            font-weight: 800;
            color: #2c3e50;
            letter-spacing: 0.5px;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding: 0.6rem 1rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1);
        }
        .btn-primary {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            box-shadow: 0 4px 6px rgba(78, 115, 223, 0.2);
        }
        .table img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .table thead th {
            background-color: #f8f9fc;
            border-top: none;
            text-transform: uppercase;
            font-size: 0.8rem;
            color: #858796;
            font-weight: 700;
        }
        .badge-status {
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .dropdown-toggle::after {
            margin-left: 0.5em;
        }
        /* Unified Input Group Styling */
        .input-group {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
            transition: all 0.2s;
        }
        .input-group .input-group-text {
            background-color: #fdfdfd;
            border: none;
            color: #4e73df;
            padding-left: 15px;
        }
        .input-group .form-control {
            border: none !important;
            box-shadow: none !important;
            padding-left: 10px;
        }
        .input-group:focus-within {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1);
        }
    </style>
@endsection

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="card campaign-card shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b><i class="fas fa-bullhorn text-primary mr-2"></i> {{ __('Campaign Offer') }}</b></h3>
            </div>
        </div>
    </div>

    <!-- Campaign Settings -->
    <div class="card campaign-card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 font-weight-bold text-primary">{{ __('General Settings') }}</h5>
        </div>
        <div class="card-body">
            @include('alerts.alerts')
            <form action="{{route('back.setting.update')}}" method="POST">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark">{{ __('Campaign Title') }} <span class="text-danger">*</span></label>
                            <input type="text" required class="form-control" name="campaign_title" value="{{$setting->campaign_title}}" placeholder="{{__('Campaign Section Title')}}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark">{{ __('Campaign Expiration Date') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                <input type="text" required class="form-control" name="campaign_end_date" value="{{$setting->campaign_end_date}}" placeholder="{{__('Enter Date')}}" id="datepicker">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark">{{ __('Status') }} <span class="text-danger">*</span></label>
                            <select name="campaign_status" class="form-control" id="campaign_status">
                                <option value="1" {{$setting->campaign_status == 1 ? 'selected' : ''}} >{{ __('Publish') }}</option>
                                <option value="2" {{$setting->campaign_status == 2 ? 'selected' : ''}}>{{ __('Unpublish') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12 pt-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> {{__('Save Settings')}}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Product Management -->
    <div class="card campaign-card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between">
            <h5 class="mb-0 font-weight-bold text-primary">{{__('Manage Campaign Products')}}</h5>
        </div>
        <div class="card-body border-bottom bg-light">
            <form action="{{route('back.campaign.store')}}" method="POST" class="row align-items-end">
                @csrf
                <div class="col-md-8">
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">{{__('Select Product to Add')}}</label>
                        <select id="basic" name="item_id" class="form-control select2">
                            <option value="" disabled selected>{{__('Type or select a product...')}}</option>
                            @foreach ($datas as $item)
                                <option value="{{$item->id}}">{{$item->name}}</option>
                            @endforeach
                        </select>
                        @error('item_id')
                            <p class="text-danger small mt-1 mb-0">{{$message}}</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success btn-block rounded-pill py-2 font-weight-bold">
                        <i class="fas fa-plus-circle mr-1"></i> {{__('Add To Campaign')}}
                    </button>
                </div>
            </form>
        </div>
       
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="admin-table" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>{{ __('Product') }}</th>
                            <th width="35%">{{ __('Name') }}</th>
                            <th>{{ __('Current Price') }}</th>
                            <th>{{ __('Campaign Status') }}</th>
                            <th>{{ __('Homepage Visibility') }}</th>
                            <th class="text-center">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($items->count() > 0)
                          @foreach ($items as $data)
                              <tr>
                                  <td>
                                      @if($data->item)
                                        <img src="{{url('/storage/images/'.$data->item->photo)}}" alt="{{$data->item->name}}">
                                      @else
                                        <img src="{{url('/storage/images/placeholder.png')}}" alt="Placeholder">
                                      @endif
                                  </td>
                                  <td>
                                      <div class="font-weight-bold text-dark">{{$data->item ? $data->item->name : __('N/A')}}</div>
                                      <small class="text-muted">ID: #{{$data->id}}</small>
                                  </td>
                                  <td>
                                      <span class="text-primary font-weight-bold">{{ PriceHelper::adminCurrencyPrice($data->item ? $data->item->discount_price : 0) }}</span>
                                  </td>
                                  <td>
                                    <div class="dropdown">
                                        <button class="btn btn-{{ $data->status == 1 ? 'success' : 'danger' }} btn-sm rounded-pill dropdown-toggle px-3" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          {{ $data->status == 1 ? __('Published') : __('Unpublished') }}
                                        </button>
                                        <div class="dropdown-menu shadow border-0 animated--fade-in">
                                          <a class="dropdown-item" href="{{ route('back.campaign.status',[$data->id,1,'status']) }}"><i class="fas fa-check text-success mr-2"></i>{{ __('Publish') }}</a>
                                          <a class="dropdown-item" href="{{ route('back.campaign.status',[$data->id,0,'status']) }}"><i class="fas fa-times text-danger mr-2"></i>{{ __('Unpublish') }}</a>
                                        </div>
                                      </div>
                                </td>
                                  <td>
                                    <div class="dropdown">
                                        <button class="btn btn-{{ $data->is_feature == 1 ? 'info' : 'secondary' }} btn-sm rounded-pill dropdown-toggle px-3" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          {{ $data->is_feature == 1 ? __('Visible') : __('Hidden') }}
                                        </button>
                                        <div class="dropdown-menu shadow border-0 animated--fade-in">
                                          <a class="dropdown-item" href="{{ route('back.campaign.status',[$data->id,1,'is_feature']) }}"><i class="fas fa-eye text-info mr-2"></i>{{ __('Make Visible') }}</a>
                                          <a class="dropdown-item" href="{{ route('back.campaign.status',[$data->id,0,'is_feature']) }}"><i class="fas fa-eye-slash text-muted mr-2"></i>{{ __('Hide Now') }}</a>
                                        </div>
                                      </div>
                                </td>
                                  <td class="text-center">
                                    <a class="btn btn-outline-danger btn-sm rounded-circle" data-toggle="modal"
                                        data-target="#confirm-delete" href="javascript:;"
                                        data-href="{{ route('back.campaign.destroy',$data->id) }}" title="{{ __('Remove') }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                  </td>
                              </tr>
                          @endforeach
                        @else
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-box-open fa-3x mb-3"></i>
                                    <p class="h5">{{ __('No products added to this campaign yet.') }}</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content border-0 shadow">
        <div class="modal-header bg-danger text-white border-0">
          <h5 class="modal-title font-weight-bold"><i class="fas fa-exclamation-triangle mr-2"></i>{{ __('Confirm Removal') }}</h5>
          <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body text-center p-4">
            <p class="h5 mb-3">{{ __('Are you sure you want to remove this product from the campaign?') }}</p>
            <p class="text-muted small">{{ __('This action will only remove the product from the campaign list, not from the store.') }}</p>
        </div>
        <div class="modal-footer border-0 justify-content-center pb-4">
            <button type="button" class="btn btn-light px-4 rounded-pill" data-dismiss="modal">{{ __('Cancel') }}</button>
            <form action="" class="d-inline btn-ok" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger px-4 rounded-pill font-weight-bold">{{ __('Remove Product') }}</button>
            </form>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('scripts')
    <script type="" src="{{asset('assets/back/js/select2.js')}}"></script>
    <script>
        $('#basic').select2({
            theme: "bootstrap",
            placeholder: "{{__('Search for products...')}}"
        });
    </script>
@endsection
