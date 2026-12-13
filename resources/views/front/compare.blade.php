@extends('master.front')

@section('title')
  {{__('Compare')}}
@endsection
@section('meta')
  <meta name="keywords" content="{{$setting->meta_keywords}}">
  <meta name="description" content="{{$setting->meta_description}}">
@endsection

@section('content')
  <!-- Premium Page Title Section -->
  <div class="page-title py-5 position-relative bg-white" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-12 text-center text-lg-start">
          <h1 class="h2 mb-2 font-weight-black text-dark text-uppercase" style="letter-spacing: 1px;">
            <span class="text-primary">{{ __('Compare') }}</span> {{ __('Products') }}
          </h1>
          <ul class="breadcrumbs d-flex align-items-center justify-content-center justify-content-lg-start list-unstyled p-0 m-0 small font-weight-bold text-uppercase">
            <li><a href="{{route('front.index')}}" class="text-muted text-decoration-none transition-all hover-primary">{{__('Home')}}</a> <span class="mx-2 text-muted">/</span></li>
            <li class="text-primary">{{__('Compare')}}</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Page Content-->
  <div class="container padding-bottom-3x mb-5 mt-5">
    @if(count($items) > 0)
      <div class="table-responsive shadow-sm" style="border-radius: 20px; overflow: hidden; border: 1px solid rgba(0,0,0,0.04); background: white;">
        <table class="table mb-0 comparison-modern-table align-middle">
          
          <!-- Table Header (Images & Add to Cart) -->
          <thead class="bg-light text-center border-bottom border-light">
            <tr>
              <th class="align-middle p-4 border-end border-light bg-white text-lg-start w-25">
                <h4 class="mb-1 text-dark font-weight-black text-uppercase" style="letter-spacing: 1px;">{{ __('Product Overview') }}</h4>
                <p class="small mb-0 text-muted font-weight-bold">{{ __('Side-by-side comparison') }}</p>
              </th>
              
              @foreach ($items as $item)
                <th class="align-middle p-4 position-relative border-end border-light w-50" style="background: rgba(var(--brand-primary-rgb), 0.02);">
                  <!-- Remove Btn -->
                  <div class="position-absolute z-index-10" style="top: 15px; right: 15px;">
                      <span class="remove-item compare_remove rounded-circle d-flex align-items-center justify-content-center bg-white shadow-sm text-danger" 
                            data-href="{{route('front.compare.remove', $item->id)}}"
                            style="width: 35px; height: 35px; transition: all 0.2s; cursor: pointer;" data-toggle="tooltip" title="{{__('Remove')}}">
                          <i class="fas fa-times"></i>
                      </span>
                  </div>
                  
                  <!-- Product Image -->
                  <div class="compare-img-wrapper bg-white rounded-4 mx-auto mb-3 shadow-sm d-flex align-items-center justify-content-center p-3" style="width: 160px; height: 160px; transition: transform 0.3s;">
                      <img src="{{url('/storage/images/' . $item->thumbnail)}}" alt="Image" class="img-fluid" style="object-fit: contain; max-height: 100%;">
                  </div>
                  
                  <h6 class="mb-3 text-dark line-clamp-2 px-3" style="font-size: 1.35rem; height: auto; min-height: 3rem; line-height: 1.5;">
                      <a href="{{route('front.product', $item->slug)}}" class="text-dark font-weight-black text-decoration-none hover-primary">{{$item->name}}</a>
                  </h6>

                  @if ($item->item_type != 'affiliate')
                      <a class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm font-weight-bold add_to_single_cart text-uppercase" style="letter-spacing: 0.5px;" href="javascript:;" data-target="{{$item->id}}">
                          <i class="fas fa-shopping-cart mr-2"></i> {{__('Add to Cart')}}
                      </a>
                  @endif
                </th>
              @endforeach
            </tr>
          </thead>
          
          <!-- Table Body (Attributes) -->
          <tbody>
            <!-- Price Row -->
            <tr class="transition-hover">
              <th class="p-4 text-dark font-weight-bold bg-white text-uppercase" style="font-size: 1.05rem; letter-spacing: 0.5px;">{{__('Price')}}</th>
              @foreach ($items as $item)
                <td class="p-4 text-center border-end border-light">
                    <span class="h4 mb-0 font-weight-black text-primary">{{PriceHelper::grandCurrencyPrice($item)}}</span>
                </td>
              @endforeach
            </tr>

            <!-- Brand Row -->
            <tr class="transition-hover">
              <th class="p-4 text-dark font-weight-bold bg-white text-uppercase" style="font-size: 1.05rem; letter-spacing: 0.5px;">{{__('Brand')}}</th>
              @foreach ($items as $item)
                <td class="p-4 text-center border-end border-light text-muted font-weight-bold" style="font-size: 1.05rem;">
                    {{$item->brand->name ?? __('N/A')}}
                </td>
              @endforeach
            </tr>

            <!-- Specification Rows -->
            @if(count($items) == 2)
              @foreach ($sname as $key => $name)
                <tr class="transition-hover">
                  <th class="p-4 text-dark font-weight-bold bg-white text-uppercase" style="font-size: 1.05rem; letter-spacing: 0.5px;">{{$name}}</th>
                  
                  <!-- Item 1 Spec -->
                  <td class="p-4 text-center border-end border-light text-muted font-weight-bold" style="font-size: 1.05rem;">
                    @if($items[0]->specification_name && in_array($name, json_decode($items[0]->specification_name, true)) && isset($sdesc[0][$key]))
                        {{$sdesc[0][$key]}}
                    @else
                        -
                    @endif
                  </td>
                  
                  <!-- Item 2 Spec -->
                  <td class="p-4 text-center border-end border-light text-muted font-weight-bold" style="font-size: 1.05rem;">
                    @if($items[1]->specification_name && in_array($name, json_decode($items[1]->specification_name, true)) && isset($sdesc[1][$key]))
                        {{$sdesc[1][$key]}}
                    @else
                        -
                    @endif
                  </td>
                </tr>
              @endforeach
            @elseif(count($items) == 1)
              @foreach ($sname as $key => $name)
                <tr class="transition-hover">
                  <th class="p-4 text-dark font-weight-bold bg-white text-uppercase" style="font-size: 1.05rem; letter-spacing: 0.5px;">{{$name}}</th>
                  <td class="p-4 text-center border-end border-light text-muted font-weight-bold" style="font-size: 1.05rem;">
                    @if($items[0]->specification_name && in_array($name, json_decode($items[0]->specification_name, true)) && isset($sdesc[0][$key]))
                        {{$sdesc[0][$key]}}
                    @else
                        -
                    @endif
                  </td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    @else
      <div class="card border-0 shadow-sm py-5 text-center mt-2" style="border-radius: 20px;">
          <div class="card-body p-5">
              <div class="icon-box bg-light text-muted border rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 120px; height: 120px;">
                 <img src="{{ asset('storage/images/2h8Yicon.png') }}" alt="Newsletter Icon" style="width: 100%; height: 100%; object-fit: contain;">
              </div>
              <h3 class="font-weight-black text-dark mb-3">{{ __('Add Products to Compare') }}</h3>
              <p class="text-muted mb-4 px-md-5 mx-md-5">{{ __('You haven\'t selected any products to compare yet. Add items here to see their specs side-by-side.') }}</p>
              <a href="{{ route('front.shop') }}" class="btn btn-primary px-5 py-3 rounded-pill font-weight-bold shadow-sm text-uppercase" style="letter-spacing: 1px; transition: all 0.3s;">
                  {{ __('Start Exploring') }} <i class="fas fa-arrow-right ml-2"></i>
              </a>
          </div>
      </div>
    @endif
  </div>

  <style>
      .comparison-modern-table th, .comparison-modern-table td {
          vertical-align: middle;
      }
      
      .transition-hover {
          transition: background-color 0.2s ease;
      }
      .transition-hover:hover {
          background-color: rgba(var(--brand-primary-rgb), 0.015);
      }

      .compare_remove:hover {
          background-color: #dc3545 !important;
          color: #fff !important;
          transform: scale(1.1);
      }

      .compare-img-wrapper:hover {
          transform: scale(1.05);
      }

      .line-clamp-2 {
          display: -webkit-box;
          -webkit-line-clamp: 2;
          -webkit-box-orient: vertical;
          overflow: hidden;
      }

      .hover-primary:hover {
          color: var(--brand-primary) !important;
      }
  </style>

@endsection
