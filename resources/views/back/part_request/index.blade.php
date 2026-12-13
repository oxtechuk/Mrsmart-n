@extends('master.back')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Part Requests') }}</b></h3>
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
							<th>{{ __('User / Contact') }}</th>
							<th>{{ __('Category') }}</th>
							<th>{{ __('Part Info') }}</th>
							<th>{{ __('Image') }}</th>
							<th>{{ __('Status') }}</th>
							<th>{{ __('Actions') }}</th>
						</tr>
					</thead>

					<tbody>
                        @foreach($datas as $data)
						<tr>
                            <td>{{ $data->created_at->format('d M Y') }}</td>
                            <td>
                                {{ $data->name }}<br>
                                <small>{{ $data->phone }}</small><br>
                                <small>{{ $data->email }}</small>
                            </td>
                             <td>
                                <b>{{ $data->category->name ?? 'N/A' }}</b>
                                @if($data->brand_id)
                                <br>
                                <small>{{ $data->brand->name ?? '' }} - {{ $data->carModel->name ?? '' }} ({{ $data->year->name ?? '' }})</small>
                                @endif
                                @if($data->vin)
                                <br>
                                <small>{{ __('VIN') }}: {{ $data->vin }}</small>
                                @endif
                            </td>
                            <td>
                                <b>{{ $data->part_name }}</b> (Qty: {{ $data->quantity }})<br>
                                <p>{{ Str::limit($data->description, 50) }}</p>
                            </td>
                            <td>
                                @if($data->image)
                                    <img src="{{ asset('assets/images/requests/'.$data->image) }}" alt="Image" width="60">
                                @else
                                    {{ __('No Image') }}
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-{{ $data->status == 0 ? 'warning' : ($data->status == 1 ? 'success' : 'danger') }} btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                      {{ $data->status == 0 ? __('Pending') : ($data->status == 1 ? __('Processed') : __('Rejected')) }}
                                    </button>
                                    <div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
                                      <a class="dropdown-item" href="{{ route('back.part_request.status', [$data->id, 0]) }}">{{ __('Pending') }}</a>
                                      <a class="dropdown-item" href="{{ route('back.part_request.status', [$data->id, 1]) }}">{{ __('Processed') }}</a>
                                      <a class="dropdown-item" href="{{ route('back.part_request.status', [$data->id, 2]) }}">{{ __('Rejected') }}</a>
                                    </div>
                                  </div>
                            </td>
                            <td>
                                <a class="btn btn-danger btn-sm " data-toggle="modal"
                                    data-target="#confirm-delete" href="javascript:;"
                                    data-href="{{ route('back.part_request.delete', $data->id) }}">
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
