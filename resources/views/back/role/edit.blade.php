@extends('master.back')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Role Edit') }}</b> </h3>
                <a class="btn btn-primary btn-sm" href="{{route('back.role.index')}}"><i class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
            </div>
        </div>
    </div>

	<!-- Form -->
	<div class="row">
		<div class="col-xl-12 col-lg-12 col-md-12">
			<div class="card o-hidden border-0 shadow-lg">
				<div class="card-body">
					<div class="row justify-content-center">
						<div class="col-lg-10">
							<div class="p-5">
								<form class="admin-form" action="{{ route('back.role.update',$role->id) }}" method="POST" enctype="multipart/form-data">
									@method('PUT')
                                    @csrf
                                    @include('alerts.alerts')

                                    @php
                                        if($role->section != 'null'){
                                            $section = json_decode($role->section, true) ?? [];
                                        }else{
                                            $section = [];
                                        }
                                    @endphp

									<div class="form-group mb-4">
										<label for="name">{{ __('Name') }} *</label>
										<input type="text" name="name" class="form-control" id="name"
											placeholder="{{ __('Enter Role Name') }}" value="{{$role->name}}" >
									</div>

                                    @php
                                        $sections = [
                                            'Products' => [
                                                'icon' => 'fas fa-box',
                                                'color' => 'primary',
                                                'perms' => [
                                                    'Manage Categories' => 'Manage Categories',
                                                    'Manage Products' => 'Manage Products',
                                                    'View Products' => 'View Products',
                                                    'View Promotions' => 'View Promotions',
                                                    'Manage Stock' => 'Manage Stock',
                                                ]
                                            ],
                                            'Orders' => [
                                                'icon' => 'fas fa-shopping-cart',
                                                'color' => 'success',
                                                'perms' => [
                                                    'Manage Orders' => 'Manage Orders',
                                                    'View Orders' => 'View Orders (No Finance)',
                                                    'Update Order Status' => 'Update Order Status',
                                                ]
                                            ],
                                            'Finance & Payments' => [
                                                'icon' => 'fas fa-dollar-sign',
                                                'color' => 'warning',
                                                'perms' => [
                                                    'Transactions' => 'Transactions',
                                                    'View Financial Reports' => 'View Financial Reports',
                                                    'Manage Prices' => 'Manage Prices & Discounts',
                                                    'Ecommerce' => 'Ecommerce Settings',
                                                    'Manage Payments' => 'Manage Payments & Invoices',
                                                    'View Basic Sales' => 'View Basic Sales Performance',
                                                ]
                                            ],
                                            'Customer & Support' => [
                                                'icon' => 'fas fa-headset',
                                                'color' => 'info',
                                                'perms' => [
                                                    'Customer List' => 'Customer List',
                                                    'Export Customer Data' => 'Export Customer Data',
                                                    'Manages Tickets' => 'Manages Tickets',
                                                    'Subscribers List' => 'Subscribers List',
                                                    'Customer Care' => 'Customer Care (Contact & Parts Messages)',
                                                ]
                                            ],
                                            'Content Management' => [
                                                'icon' => 'fas fa-file-alt',
                                                'color' => 'secondary',
                                                'perms' => [
                                                    'Manage Faqs Contents' => 'Manage Faqs Contents',
                                                    'Manage Blogs' => 'Manage Blogs',
                                                    'Manages Pages' => 'Manages Pages',
                                                ]
                                            ],
                                            'System & Administration' => [
                                                'icon' => 'fas fa-cog',
                                                'color' => 'danger',
                                                'perms' => [
                                                    'Manage Site' => 'Manage Site Settings',
                                                    'Manage System User' => 'Manage System User',
                                                    'System Backup' => 'System Backup',
                                                ]
                                            ],
                                        ];
                                    @endphp

                                    @foreach($sections as $title => $data)
                                    <div class="card mb-3 border-left-{{ $data['color'] }} shadow-sm">
                                        <div class="card-header bg-light py-2">
                                            <h6 class="m-0 font-weight-bold text-{{ $data['color'] }}">
                                                <i class="{{ $data['icon'] }} mr-2"></i>{{ __($title) }}
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach($data['perms'] as $key => $label)
                                                <div class="col-md-4 col-sm-6 mb-2">
                                                    <div class="custom-control custom-checkbox d-flex align-items-center">
                                                        <input type="checkbox" name="section[]" value="{{ $key }}" 
                                                            class="custom-control-input" id="perm_{{ Str::slug($key, '_') }}"
                                                            {{ in_array($key, $section) ? 'checked' : '' }}>
                                                        <label class="custom-control-label font-weight-normal text-dark ml-2" 
                                                            for="perm_{{ Str::slug($key, '_') }}" style="cursor:pointer; line-height: 1.2;">
                                                            {{ __($label) }}
                                                        </label>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

									<div class="form-group">
										<button type="submit" class="btn btn-secondary">{{ __('Submit') }}</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

@endsection
