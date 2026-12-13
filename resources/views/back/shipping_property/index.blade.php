@extends('master.back')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Shipping & Delivery Info Management') }}</b></h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            @include('alerts.alerts')
        </div>
    </div>

    <div class="card o-hidden border-0 shadow-lg">
        <div class="card-body ">
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="pills-partners-tab" data-toggle="pill" href="#pills-partners" role="tab" aria-controls="pills-partners" aria-selected="true">{{ __('Delivery Partners') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pills-intervals-tab" data-toggle="pill" href="#pills-intervals" role="tab" aria-controls="pills-intervals" aria-selected="false">{{ __('Estimated Delivery Intervals') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pills-policies-tab" data-toggle="pill" href="#pills-policies" role="tab" aria-controls="pills-policies" aria-selected="false">{{ __('Return Policies') }}</a>
                        </li>
                    </ul>
                    <div class="tab-content mt-4" id="pills-tabContent">
                        
                        <!-- Delivery Partners Tab -->
                        <div class="tab-pane fade show active" id="pills-partners" role="tabpanel" aria-labelledby="pills-partners-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>{{ __('Manage Delivery Partners') }}</h5>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addPartnerModal"><i class="fas fa-plus"></i> {{ __('Add Partner') }}</button>
                            </div>
                            <div class="gd-responsive-table">
                                <table class="table table-bordered table-striped" width="100%">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Logo') }}</th>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($delivery_partners as $partner)
                                        <tr>
                                            <td>
                                                <img src="{{ $partner->logo ? url('/storage/images/'.$partner->logo) : url('/storage/images/placeholder.png') }}" alt="Logo" style="max-height: 40px;">
                                            </td>
                                            <td>{{ $partner->name }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-{{ $partner->status == 1 ? 'success' : 'danger' }} btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                                        {{ $partner->status == 1 ? __('Enabled') : __('Disabled') }}
                                                    </button>
                                                    <div class="dropdown-menu animated--fade-in">
                                                        <a class="dropdown-item" href="{{ route('back.shipping_property.status',['delivery_partner',$partner->id,1]) }}">{{ __('Enable') }}</a>
                                                        <a class="dropdown-item" href="{{ route('back.shipping_property.status',['delivery_partner',$partner->id,0]) }}">{{ __('Disable') }}</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-list">
                                                    <button class="btn btn-secondary btn-sm edit-partner" data-id="{{ $partner->id }}" data-name="{{ $partner->name }}" data-logo="{{ $partner->logo ? url('/storage/images/'.$partner->logo) : '' }}" data-toggle="modal" data-target="#editPartnerModal">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <a class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirm-delete" href="javascript:;" data-href="{{ route('back.delivery_partner.delete',$partner->id) }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Estimated Delivery Intervals Tab -->
                        <div class="tab-pane fade" id="pills-intervals" role="tabpanel" aria-labelledby="pills-intervals-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>{{ __('Manage Delivery Intervals') }}</h5>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addIntervalModal"><i class="fas fa-plus"></i> {{ __('Add Interval') }}</button>
                            </div>
                            <div class="gd-responsive-table">
                                <table class="table table-bordered table-striped" width="100%">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Duration') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($estimated_deliveries as $interval)
                                        <tr>
                                            <td>{{ $interval->duration }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-{{ $interval->status == 1 ? 'success' : 'danger' }} btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                                        {{ $interval->status == 1 ? __('Enabled') : __('Disabled') }}
                                                    </button>
                                                    <div class="dropdown-menu animated--fade-in">
                                                        <a class="dropdown-item" href="{{ route('back.shipping_property.status',['estimated_delivery',$interval->id,1]) }}">{{ __('Enable') }}</a>
                                                        <a class="dropdown-item" href="{{ route('back.shipping_property.status',['estimated_delivery',$interval->id,0]) }}">{{ __('Disable') }}</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-list">
                                                    <button class="btn btn-secondary btn-sm edit-interval" data-id="{{ $interval->id }}" data-duration="{{ $interval->duration }}" data-toggle="modal" data-target="#editIntervalModal">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <a class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirm-delete" href="javascript:;" data-href="{{ route('back.estimated_delivery.delete',$interval->id) }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Return Policies Tab -->
                        <div class="tab-pane fade" id="pills-policies" role="tabpanel" aria-labelledby="pills-policies-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>{{ __('Manage Return Policies') }}</h5>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addPolicyModal"><i class="fas fa-plus"></i> {{ __('Add Policy') }}</button>
                            </div>
                            <div class="gd-responsive-table">
                                <table class="table table-bordered table-striped" width="100%">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Title') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($return_policies as $policy)
                                        <tr>
                                            <td>{{ $policy->title }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-{{ $policy->status == 1 ? 'success' : 'danger' }} btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                                        {{ $policy->status == 1 ? __('Enabled') : __('Disabled') }}
                                                    </button>
                                                    <div class="dropdown-menu animated--fade-in">
                                                        <a class="dropdown-item" href="{{ route('back.shipping_property.status',['return_policy',$policy->id,1]) }}">{{ __('Enable') }}</a>
                                                        <a class="dropdown-item" href="{{ route('back.shipping_property.status',['return_policy',$policy->id,0]) }}">{{ __('Disable') }}</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-list">
                                                    <button class="btn btn-secondary btn-sm edit-policy" data-id="{{ $policy->id }}" data-title="{{ $policy->title }}" data-details="{{ $policy->details }}" data-toggle="modal" data-target="#editPolicyModal">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <a class="btn btn-danger btn-sm" data-toggle="modal" data-target="#confirm-delete" href="javascript:;" data-href="{{ route('back.return_policy.delete',$policy->id) }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODALS --}}

<!-- Add Partner Modal -->
<div class="modal fade" id="addPartnerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form class="modal-content" action="{{ route('back.delivery_partner.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Add Delivery Partner') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="name">{{ __('Name') }} *</label>
                    <input type="text" name="name" class="form-control" required placeholder="{{ __('Enter Partner Name') }}">
                </div>
                <div class="form-group">
                    <label for="logo">{{ __('Logo') }}</label>
                    <input type="file" name="logo" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Partner Modal -->
<div class="modal fade" id="editPartnerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="editPartnerForm" class="modal-content" action="" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Edit Delivery Partner') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_partner_name">{{ __('Name') }} *</label>
                    <input type="text" name="name" id="edit_partner_name" class="form-control" required placeholder="{{ __('Enter Partner Name') }}">
                </div>
                <div class="form-group">
                    <label>{{ __('Current Logo') }}</label>
                    <div class="mb-2"><img id="edit_partner_logo_img" src="" style="max-height: 50px;"></div>
                    <label for="logo">{{ __('Upload New Logo') }}</label>
                    <input type="file" name="logo" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Interval Modal -->
<div class="modal fade" id="addIntervalModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form class="modal-content" action="{{ route('back.estimated_delivery.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Add Estimated Delivery Interval') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="duration">{{ __('Duration (e.g. 2-5 days)') }} *</label>
                    <input type="text" name="duration" class="form-control" required placeholder="{{ __('e.g. 2 days - 5 days') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Interval Modal -->
<div class="modal fade" id="editIntervalModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="editIntervalForm" class="modal-content" action="" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Edit Estimated Delivery Interval') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_interval_duration">{{ __('Duration') }} *</label>
                    <input type="text" name="duration" id="edit_interval_duration" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Policy Modal -->
<div class="modal fade" id="addPolicyModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form class="modal-content" action="{{ route('back.return_policy.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Add Return Policy') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="title">{{ __('Title') }} *</label>
                    <input type="text" name="title" class="form-control" required placeholder="{{ __('Return Policy Title') }}">
                </div>
                <div class="form-group">
                    <label for="details">{{ __('Details') }}</label>
                    <textarea name="details" class="form-control" rows="4" placeholder="{{ __('Details about the policy') }}"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Policy Modal -->
<div class="modal fade" id="editPolicyModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="editPolicyForm" class="modal-content" action="" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Edit Return Policy') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_policy_title">{{ __('Title') }} *</label>
                    <input type="text" name="title" id="edit_policy_title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="edit_policy_details">{{ __('Details') }}</label>
                    <textarea name="details" id="edit_policy_details" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="confirm-deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">{{ __('Confirm Delete?') }}</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
        </div>
        <div class="modal-body">
            {{ __('Are you sure you want to delete this property?') }}
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
            <form action="" class="d-inline btn-ok" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
            </form>
        </div>
      </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Edit Partner
        $('.edit-partner').on('click', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let logo = $(this).data('logo');
            let action = "{{ route('back.delivery_partner.update', ':id') }}";
            action = action.replace(':id', id);
            $('#editPartnerForm').attr('action', action);
            $('#edit_partner_name').val(name);
            $('#edit_partner_logo_img').attr('src', logo ? logo : "{{ url('/storage/images/placeholder.png') }}");
        });

        // Edit Interval
        $('.edit-interval').on('click', function() {
            let id = $(this).data('id');
            let duration = $(this).data('duration');
            let action = "{{ route('back.estimated_delivery.update', ':id') }}";
            action = action.replace(':id', id);
            $('#editIntervalForm').attr('action', action);
            $('#edit_interval_duration').val(duration);
        });

        // Edit Policy
        $('.edit-policy').on('click', function() {
            let id = $(this).data('id');
            let title = $(this).data('title');
            let details = $(this).data('details');
            let action = "{{ route('back.return_policy.update', ':id') }}";
            action = action.replace(':id', id);
            $('#editPolicyForm').attr('action', action);
            $('#edit_policy_title').val(title);
            $('#edit_policy_details').val(details);
        });

        // Delete Modal Confirmation
        $('#confirm-delete').on('show.bs.modal', function(e) {
            $(this).find('.btn-ok').attr('action', $(e.relatedTarget).data('href'));
        });
    });
</script>
@endsection
