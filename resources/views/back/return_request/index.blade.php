@extends('master.back')

@section('content')
<!-- Start of Main Content -->
<div class="container-fluid">
	<!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Return Requests') }}</b></h3>
            </div>
        </div>
    </div>
	
	<!-- DataTales -->
	<div class="card shadow mb-4">
		<div class="card-body">
			@include('alerts.alerts')
			<div class="gd-responsive-table">
				<table class="table table-bordered table-striped" id="admin-table" width="100%" cellspacing="0">
					<thead>
						<tr>
                            <th>{{ __('User') }}</th>
							<th>{{ __('Order ID') }}</th>
							<th>{{ __('Item Name / Info') }}</th>
							<th>{{ __('Quantity') }}</th>
							<th>{{ __('Reason') }}</th>
                            <th>{{ __('Status') }}</th>
							<th>{{ __('Actions') }}</th>
						</tr>
					</thead>
					<tbody>
                        @foreach($requests as $request)
                            <tr>
                                <td>
                                    @if($request->user)
                                        {{ $request->user->first_name }} {{ $request->user->last_name }}<br>
                                        <small>{{ $request->user->email }}</small>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($request->order)
                                        <a href="{{ route('back.order.invoice', $request->order->id) }}">{{ $request->order->transaction_number }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($request->item)
                                        <b>{{ $request->item->name }}</b>
                                        @if($request->variation)
                                            <br>
                                            <small class="text-info">{{ __('Variation Details Included') }}</small>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $request->quantity }}</td>
                                <td>{{ $request->reason }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-{{ $request->status == 'Approved' ? 'success' : ($request->status == 'Rejected' ? 'danger' : 'warning') }} btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          {{ $request->status }}
                                        </button>
                                        @if($request->status == 'Pending')
                                            <div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{ route('back.return_request.status', [$request->id, 'Approved']) }}">{{ __('Approved (Add Stock)') }}</a>
                                            <a class="dropdown-item" href="{{ route('back.return_request.status', [$request->id, 'Rejected']) }}">{{ __('Rejected') }}</a>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="action-list">
                                        <a class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#confirm-delete" href="javascript:;"
                                            data-href="{{ route('back.return_request.delete', $request->id) }}">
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
<!-- End of Main Content -->

{{-- DELETE MODAL --}}
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="confirm-deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">{{ __('Confirm Delete?') }}</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
            {{ __('Are you sure you want to delete this return request?') }}
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">{{ __('Cancel') }}</button>
          <form action="" class="d-inline btn-ok" method="POST">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
          </form>
        </div>
      </div>
    </div>
</div>
{{-- DELETE MODAL ENDS --}}
@endsection
