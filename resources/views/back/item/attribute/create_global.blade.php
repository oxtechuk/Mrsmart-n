@extends('master.back')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/back/css/select2.css') }}">
@endsection

@section('content')

	<div class="container-fluid">

		<!-- Attribute Heading -->
		<div class="card mb-4">
			<div class="card-body">
				<div class="d-sm-flex align-items-center justify-content-between">
					<h3 class="mb-0 bc-title"><b>{{ __('Create Attribute') }}</b> </h3>
					<a class="btn btn-primary btn-sm" href="{{ route('back.item.index') }}"><i
							class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
				</div>
			</div>
		</div>

		<!-- Form -->
		<div class="row">

			<div class="col-xl-12 col-lg-12 col-md-12">

				<div class="card o-hidden border-0 shadow-lg">
					<div class="card-body ">
						<!-- Nested Row within Card Body -->
						<div class="row justify-content-center">
							<div class="col-lg-12">
								<form class="admin-form" action="{{ route('back.attribute.store.global') }}"
									method="POST" enctype="multipart/form-data">

									@csrf

									@include('alerts.alerts')

									<div class="form-group">
										<label for="item_id">{{ __('Select Product') }} *</label>
										<select name="item_id" id="item_id" class="form-control select2">
											<option value="" selected disabled>{{ __('Select Product') }}</option>
											@foreach($items as $item)
												<option value="{{ $item->id }}">{{ $item->name }}</option>
											@endforeach
										</select>
									</div>

									<div class="form-group">
										<label for="attr_name">{{ __('Name') }} *</label>
										<input type="text" name="name" class="form-control" id="attr_name"
											placeholder="{{ __('Enter Name') }}" value="{{ old('name') }}">
									</div>

									<div class="form-group">
										<label for="attr_name_ar">{{ __('Name (Arabic)') }}</label>
										<input type="text" name="name_ar" class="form-control" id="attr_name_ar"
											placeholder="{{ __('Enter Name in Arabic') }}" value="{{ old('name_ar') }}">
									</div>

									<input type="hidden" id="attr_keyword" name="keyword" value="{{ old('keyword') }}">

									<div class="form-group">
										<button type="submit" class="btn btn-secondary ">{{ __('Submit') }}</button>
									</div>

									<div>
								</form>

							</div>
						</div>
					</div>
				</div>

			</div>

		</div>

	</div>

@endsection

@section('scripts')
<script src="{{ asset('assets/back/js/select2.js') }}"></script>
<script>
    $(document).ready(function() {
        if ($('.select2').length > 0) {
            $('.select2').select2();
        }
    });
</script>
@endsection
