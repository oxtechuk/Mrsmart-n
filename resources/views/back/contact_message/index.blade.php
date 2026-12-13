@extends('master.back')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Contact Messages') }}</b></h3>
            </div>
        </div>
    </div>

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-body">
			@include('alerts.alerts')
			<div class="table-responsive">
				<table class="table table-bordered" id="admin-table" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>{{ __('Date') }}</th>
							<th>{{ __('Sender') }}</th>
							<th>{{ __('Message') }}</th>
							<th>{{ __('Status') }}</th>
							<th>{{ __('Actions') }}</th>
						</tr>
					</thead>

					<tbody>
                        @foreach($datas as $data)
						<tr>
                            <td>{{ $data->created_at->format('d M Y, h:i a') }}</td>
                            <td>
                                <b>{{ $data->name }}</b><br>
                                <small>{{ $data->phone }}</small><br>
                                <small>{{ $data->email }}</small>
                            </td>
                            <td>
                                <p>{{ $data->message }}</p>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-{{ $data->status == 0 ? 'warning' : 'success' }} btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                      {{ $data->status == 0 ? __('Unread') : __('Read') }}
                                    </button>
                                    <div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
                                      <a class="dropdown-item" href="{{ route('back.contact_message.status', [$data->id, 0]) }}">{{ __('Unread') }}</a>
                                      <a class="dropdown-item" href="{{ route('back.contact_message.status', [$data->id, 1]) }}">{{ __('Read') }}</a>
                                    </div>
                                  </div>
                            </td>
                            <td>
                                <a class="btn btn-danger btn-sm " data-toggle="modal"
                                    data-target="#confirm-delete" href="javascript:;"
                                    data-href="{{ route('back.contact_message.delete', $data->id) }}">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
						</tr>
                        @endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

@include('back.inc.delete_modal')

@endsection
