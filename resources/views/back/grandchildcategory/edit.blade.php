@extends('master.back')

@section('content')

	<div class="container-fluid">

		<!-- Page Heading -->
		<div class="card mb-4">
			<div class="card-body">
				<div class="d-sm-flex align-items-center justify-content-between">
					<h3 class="mb-0 bc-title"><b>{{ __('Edit Grand-Child Category') }}</b>
					</h3>
					<a class="btn btn-primary btn-sm" href="{{route('back.grandchildcategory.index')}}"><i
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
								<form class="admin-form" action="{{ route('back.grandchildcategory.update',$grandchildcategory->id) }}" method="POST"
									enctype="multipart/form-data">

									@csrf
                                    @method('PUT')

									@include('alerts.alerts')

									<div class="form-group">
										<label for="category_id">{{ __('Select Category') }} *</label>
										<select name="category_id" id="category_id"
											data-href="{{route('back.get.subcategory')}}" class="form-control">
											<option value="" selected disabled>{{__('Select One')}}</option>
											@foreach($categories as $cat)
												<option value="{{ $cat->id }}" {{ $grandchildcategory->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
											@endforeach
										</select>
									</div>

									<div class="form-group">
										<label for="subcategory_id">{{ __('Select Subcategory') }} *</label>
										<select name="subcategory_id" id="subcategory_id" 
                                            data-href="{{route('back.get.childcategory')}}" class="form-control">
											<option value="">{{__('Select One')}}</option>
                                            @foreach($grandchildcategory->category->subcategory as $sub)
                                                <option value="{{ $sub->id }}" {{ $grandchildcategory->subcategory_id == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                            @endforeach
										</select>
									</div>

									<div class="form-group">
										<label for="childcategory_id">{{ __('Select Child Category') }} *</label>
										<select name="childcategory_id" id="childcategory_id" 
                                            data-href="{{route('back.get.subchildcategory')}}" class="form-control">
											<option value="">{{__('Select One')}}</option>
                                            @foreach($grandchildcategory->subcategory->childcategory as $child)
                                                <option value="{{ $child->id }}" {{ $grandchildcategory->childcategory_id == $child->id ? 'selected' : '' }}>{{ $child->name }}</option>
                                            @endforeach
										</select>
									</div>

									<div class="form-group">
										<label for="subchildcategory_id">{{ __('Select Sub-Child Category') }} *</label>
										<select name="subchildcategory_id" id="subchildcategory_id" class="form-control">
											<option value="">{{__('Select One')}}</option>
                                            @foreach($grandchildcategory->childcategory->subchildcategory as $subchild)
                                                <option value="{{ $subchild->id }}" {{ $grandchildcategory->subchildcategory_id == $subchild->id ? 'selected' : '' }}>{{ $subchild->name }}</option>
                                            @endforeach
										</select>
									</div>

									<div class="form-group">
										<label for="name">{{ __('Name') }} *</label>
										<input type="text" name="name" class="form-control item-name" id="name"
											placeholder="{{ __('Enter Name') }}" value="{{ $grandchildcategory->name }}">
									</div>

									<div class="form-group">
										<label for="name_ar">{{ __('Name (Arabic)') }}</label>
										<input type="text" name="name_ar" class="form-control" id="name_ar"
											placeholder="{{ __('Enter Name in Arabic') }}" value="{{ $grandchildcategory->name_ar }}">
									</div>

									<div class="row">
										<div class="col-md-6 form-group">
											<label for="slug">{{ __('Slug (EN)') }} *</label>
											<input type="text" name="slug" class="form-control" id="slug"
												placeholder="{{ __('Enter Slug') }}" value="{{ $grandchildcategory->slug }}">
										</div>
										<div class="col-md-6 form-group">
											<label for="slug_ar">{{ __('Slug (AR)') }}</label>
											<input type="text" name="slug_ar" class="form-control" id="slug_ar" dir="rtl"
												placeholder="{{ __('Enter Slug in Arabic') }}" value="{{ $grandchildcategory->slug_ar }}">
										</div>
									</div>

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
