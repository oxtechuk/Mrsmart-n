@extends('master.back')

@section('content')

    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-sm-flex align-items-center justify-content-between">
                    <h3 class="mb-0 bc-title"><b>{{ __('Update Product') }}</b> </h3>
                    <a class="btn btn-primary   btn-sm" href="{{route('back.item.index')}}"><i
                            class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-12">
                @include('alerts.alerts')
            </div>
        </div>
        <!-- Nested Row within Card Body -->

        <form class="admin-form" action="{{ route('back.item.update', ['item' => $item->id]) }}" method="POST"
            enctype="multipart/form-data">

            @csrf

            @method('PUT')
            <div class="row">

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }} *</label>
                                <input type="text" name="name" class="form-control item-name" id="name"
                                    placeholder="{{ __('Enter Name') }}" value="{{ $item->name }}">
                            </div>
                            <div class="form-group">
                                <label for="name_ar">{{ __('Name (Arabic)') }}</label>
                                <input type="text" name="name_ar" class="form-control" id="name_ar"
                                    placeholder="{{ __('Enter Name in Arabic') }}" value="{{ $item->name_ar }}">
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="slug">{{ __('Slug (EN)') }} *</label>
                                    <input type="text" name="slug" class="form-control" id="slug"
                                        placeholder="{{ __('Enter Slug') }}" value="{{ $item->slug }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="slug_ar">{{ __('Slug (AR)') }}</label>
                                    <input type="text" name="slug_ar" class="form-control" id="slug_ar" dir="rtl"
                                        placeholder="{{ __('Enter Slug in Arabic') }}" value="{{ $item->slug_ar }}">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group pb-0  mb-0">
                                <label class="d-block">{{ __('Featured Image') }} *</label>
                            </div>
                            <div class="form-group pb-0 pt-0 mt-0 mb-0">
                                <img class="admin-img lg"
                                    src="{{ $item->photo ? url('/storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}">
                            </div>
                            <div class="form-group position-relative ">
                                <label class="file">
                                    <input type="file" accept="image/*" class="upload-photo" name="photo" id="file"
                                        aria-label="File browser example">
                                    <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                </label>
                                <br>
                                <span
                                    class="mt-1 text-info">{{ __('Image Size Should Be 800 x 800. or square size') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group pb-0  mb-0">
                                <label>{{ __('Gallery Images') }} </label>
                            </div>
                            <div class="form-group pb-0 pt-0 mt-0 mb-0">
                                <div id="gallery-images">
                                    <div class="d-block gallery_image_view">

                                        @forelse($item->galleries as $gallery)
                                            <div class="single-g-item d-inline-block m-2">
                                                <span data-toggle="modal" data-target="#confirm-delete" href="javascript:;"
                                                    data-href="{{ route('back.item.gallery.delete', $gallery->id) }}"
                                                    class="remove-gallery-img">
                                                    <i class="fas fa-trash"></i>
                                                </span>
                                                <a class="popup-link"
                                                    href="{{ $gallery->photo ? url('/storage/images/' . $gallery->photo) : url('/storage/images/placeholder.png') }}">
                                                    <img class="admin-gallery-img"
                                                        src="{{ $gallery->photo ? url('/storage/images/' . $gallery->photo) : url('/storage/images/placeholder.png') }}"
                                                        alt="No Image Found">
                                                </a>
                                            </div>
                                        @empty
                                            <h6><b>{{ __('No Images Added') }}</b></h6>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            <div class="form-group position-relative ">
                                <label class="file">
                                    <input type="file" accept="image/*" name="galleries[]" id="gallery_file"
                                        aria-label="File browser example" accept="image/*" multiple>
                                    <span class="file-custom text-left">{{ __('Upload Image...') }}</span>
                                </label>
                                <br>
                                <span
                                    class="mt-1 text-info">{{ __('Image Size Should Be 800 x 800. or square size') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="sort_details">{{ __('Short Description (EN)') }} *</label>
                                <textarea name="sort_details" id="sort_details" class="form-control"
                                    placeholder="{{ __('Short Description') }}">{{$item->sort_details}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="sort_details_ar">{{ __('Short Description (AR)') }}</label>
                                <textarea name="sort_details_ar" id="sort_details_ar" class="form-control" dir="rtl"
                                    placeholder="وصف قصير بالعربي">{{$item->sort_details_ar}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="details">{{ __('Description (EN)') }} *</label>
                                <textarea name="details" id="details" class="form-control text-editor" rows="6"
                                    placeholder="{{ __('Enter Description') }}">{{$item->details}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="details_ar">{{ __('Description (AR)') }}</label>
                                <textarea name="details_ar" id="details_ar" class="form-control text-editor" rows="6" dir="rtl"
                                    placeholder="الوصف بالعربي">{{$item->details_ar}}</textarea>
                            </div>
                        </div>
                    </div>

  <div class="form-group mt-3">
                                        <label class="switch-primary">
                                            <input type="checkbox" class="switch switch-bootstrap status" name="has_variations"
                                                id="has_variations" value="1" {{ $item->attributes->count() > 0 ? 'checked' : '' }}>
                                            <span class="switch-body"></span>
                                            <span class="switch-text">{{ __('Product Has Variations') }}</span>
                                        </label>
                                        <p class="text-muted small mt-1 {{ $item->attributes->count() > 0 ? '' : 'd-none' }}"
                                            id="variation_note">{{ __('Stock, Price, Colors and Images will be managed in the section below.') }}
                                        </p>
                                    </div>

                                    {{-- ======= NEW EXCELLENT ATTRIBUTES & VARIATIONS SECTION ======= --}}
                                    @php
                                        $hasAttrs = $item->attributes->count() > 0;
                                        $itemOptionNames = $item->attributes->flatMap->options->pluck('name')->toArray();
                                    @endphp
                                    <div class="mt-4" id="attributes-variations-card" style="{{ $hasAttrs ? '' : 'display: none;' }}">
                                        <div class="card shadow-sm border-primary">
                                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h5 class="mb-0 text-primary font-weight-bold"><i class="fas fa-layer-group mr-2"></i>{{ __('Variation Manager') }}</h5>
                                                    <p class="mb-0 text-muted small">{{ __('Manage product options like Size, Color, etc. with individual image, price & stock.') }}</p>
                                                </div>
                                                <button type="button" id="add-attr-group-btn" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-plus mr-1"></i> {{ __('Add Custom Group') }}
                                                </button>
                                            </div>
                                            
                                            <div class="card-body bg-light p-0">
                                                {{-- Variation Picker (Checkboxes) --}}
                                                @if(count($all_attributes) > 0)
                                                <div class="variation-picker p-4 border-bottom bg-white overflow-auto" style="max-height: 300px;">
                                                    <h6 class="font-weight-bold mb-3 d-flex align-items-center">
                                                        <i class="fas fa-check-square mr-2 text-success"></i> {{ __('Quick Selection') }}
                                                    </h6>
                                                    <div class="row">
                                                        @foreach($all_attributes as $name => $groups)
                                                            @php 
                                                                $firstGroup = $groups->first();
                                                                $uniqueOptions = $groups->flatMap->options->unique('name');
                                                            @endphp
                                                            <div class="col-md-6 mb-3">
                                                                <div class="attribute-selection-card border rounded p-3 h-100 bg-light-soft">
                                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                                        <span class="font-weight-bold text-dark">{{ $name }} @if($firstGroup->name_ar) <small class="text-muted">({{ $firstGroup->name_ar }})</small> @endif</span>
                                                                        <div class="custom-control custom-checkbox">
                                                                            <input type="checkbox" class="custom-control-input select-all-attr" id="all-{{ Str::slug($name) }}" data-target-class="opt-{{ Str::slug($name) }}">
                                                                            <label class="custom-control-label small" for="all-{{ Str::slug($name) }}">{{ __('All') }}</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="d-flex flex-wrap">
                                                                        @foreach($uniqueOptions as $opt)
                                                                            <div class="custom-control custom-checkbox mr-3 mb-2">
                                                                                <input type="checkbox" class="custom-control-input variation-checkbox opt-{{ Str::slug($name) }}" 
                                                                                    {{ in_array($opt->name, $itemOptionNames) ? 'checked' : '' }}
                                                                                    id="opt-{{ Str::slug($name) }}-{{ $loop->parent->index }}-{{ $loop->index }}" 
                                                                                    data-group-name="{{ $name }}" 
                                                                                    data-group-name-ar="{{ $firstGroup->name_ar }}"
                                                                                    data-opt-name="{{ $opt->name }}" 
                                                                                    data-opt-name-ar="{{ $opt->name_ar }}"
                                                                                    data-color="{{ $opt->color }}">
                                                                                <label class="custom-control-label small" for="opt-{{ Str::slug($name) }}-{{ $loop->parent->index }}-{{ $loop->index }}">
                                                                                    {{ $opt->name }} @if($opt->name_ar) <span class="text-muted">({{ $opt->name_ar }})</span> @endif
                                                                                </label>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                @endif

                                                {{-- Active Variation List --}}
                                                <div class="active-variations-container p-4">
                                                    <h6 class="font-weight-bold mb-3 d-flex align-items-center">
                                                        <i class="fas fa-list-ul mr-2 text-primary"></i> {{ __('Active Variation Groups') }}
                                                    </h6>
                                                    
                                                    <div id="attr-groups-container">
                                                        @foreach($item->attributes as $gIdx => $attribute)
                                                            <div class="attr-group-item border rounded mb-4 bg-white shadow-sm overflow-hidden" id="attr-group-{{ $gIdx }}" data-group-name="{{ $attribute->name }}">
                                                                <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                                                                    <div class="row flex-grow-1 mr-3">
                                                                        <div class="col-md-6">
                                                                            <input type="text" name="attributes[{{ $gIdx }}][group_name]" class="form-control form-control-sm font-weight-bold" value="{{ $attribute->name }}" placeholder="Group Name">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <input type="text" name="attributes[{{ $gIdx }}][group_name_ar]" class="form-control form-control-sm" value="{{ $attribute->name_ar }}" placeholder="Group Name Ar">
                                                                        </div>
                                                                    </div>
                                                                    <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-group" data-id="{{ $gIdx }}" data-linked-picker="{{ $attribute->name }}">
                                                                        <i class="fas fa-trash-alt"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="options-container p-3">
                                                                    <div class="option-header-labels row no-gutters mb-1 px-2 text-muted small font-weight-bold">
                                                                        <div class="col-md-2">{{ __('Name') }}</div>
                                                                        <div class="col-md-2">{{ __('Name (AR)') }}</div>
                                                                        <div class="col-md-2">{{ __('Extra Price') }}</div>
                                                                        <div class="col-md-2">{{ __('Stock') }}</div>
                                                                        <div class="col-md-1 text-center">{{ __('Color') }}</div>
                                                                        <div class="col-md-2 text-center">{{ __('Image') }}</div>
                                                                        <div class="col-md-1"></div>
                                                                    </div>
                                                                    <div class="option-list">
                                                                        @foreach($attribute->options as $oIdx => $option)
                                                                            <div class="option-row-item row no-gutters mb-2 align-items-center bg-light p-2 rounded border-dashed" 
                                                                                id="option-{{ $gIdx }}-{{ $oIdx }}" data-opt-name="{{ $option->name }}" style="border: 1px dashed #cbd5e0;">
                                                                                <div class="col-md-2 pr-2">
                                                                                    <input type="text" name="attributes[{{ $gIdx }}][options][{{ $oIdx }}][name]" class="form-control form-control-sm border-0 bg-transparent font-weight-bold" value="{{ $option->name }}" required>
                                                                                </div>
                                                                                <div class="col-md-2 pr-2">
                                                                                    <input type="text" name="attributes[{{ $gIdx }}][options][{{ $oIdx }}][name_ar]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $option->name_ar }}" placeholder="Arabic">
                                                                                </div>
                                                                                <div class="col-md-2 pr-2">
                                                                                    <div class="input-group input-group-sm">
                                                                                        <div class="input-group-prepend"><span class="input-group-text bg-white border-0 text-muted">+</span></div>
                                                                                        <input type="number" name="attributes[{{ $gIdx }}][options][{{ $oIdx }}][price]" class="form-control border-0 bg-white" value="{{ round($option->price * $curr->value, 2) }}" step="0.01">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-2 pr-2">
                                                                                    <input type="number" name="attributes[{{ $gIdx }}][options][{{ $oIdx }}][stock]" class="form-control form-control-sm border-0 bg-white" value="{{ $option->stock }}" placeholder="Qty">
                                                                                </div>
                                                                                <div class="col-md-1 text-center">
                                                                                    <div class="d-inline-block position-relative">
                                                                                        <div class="color-preview-circle border shadow-sm" style="width:24px; height:24px; border-radius:50%; background-color: {{ $option->color ?: '#ffffff' }}; cursor:pointer;" onclick="$(this).next().click()"></div>
                                                                                        <input type="color" name="attributes[{{ $gIdx }}][options][{{ $oIdx }}][color]" value="{{ $option->color ?: '#ffffff' }}" class="position-absolute" style="opacity:0; width:0; height:0" onchange="$(this).prev().css('background-color', this.value)">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-2 text-center">
                                                                                    <label class="mb-0 cursor-pointer variation-img-label" title="{{ __('Upload Image') }}">
                                                                                        <img src="{{ $option->image ? asset('storage/images/variations/'.$option->image) : asset('storage/images/placeholder.png') }}" 
                                                                                             class="rounded border shadow-sm var-img-preview" style="width:40px; height:40px; object-fit:cover;">
                                                                                        <input type="file" name="opt_img_{{ $gIdx }}_{{ $oIdx }}" class="d-none var-img-input" accept="image/*" onchange="previewVarImg(this)">
                                                                                        @if($option->image)
                                                                                            <input type="hidden" name="attributes[{{ $gIdx }}][options][{{ $oIdx }}][image]" value="{{ $option->image }}">
                                                                                        @endif
                                                                                    </label>
                                                                                </div>
                                                                                <div class="col-md-1 text-right">
                                                                                    <button type="button" class="btn btn-link text-danger p-0 remove-option" data-group="{{ $gIdx }}" data-option="{{ $oIdx }}" data-linked-picker="{{ $option->name }}">
                                                                                        <i class="fas fa-times-circle"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                    <button type="button" class="btn btn-link btn-sm text-primary p-0 add-option-btn" data-group="{{ $gIdx }}">
                                                                        <i class="fas fa-plus-circle mr-1"></i> {{ __('Add Custom Option') }}
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @endforeach

                                                        <div class="text-center text-muted py-5 {{ $hasAttrs ? 'd-none' : '' }}" id="attr-empty-state">
                                                            <div class="mb-3">
                                                                <i class="fas fa-cubes fa-3x opacity-20"></i>
                                                            </div>
                                                            <h5>{{ __('No Variations Selected') }}</h5>
                                                            <p class="mb-0">{{ __('Use the Quick Selection above or click "Add Custom Group" to begin.') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>








                    <div class="card">
                        <div class="card-body">
                            <div class="form-group mb-4 pb-2 border-bottom">
                                <h5 class="mb-2"><strong><i class="fas fa-star text-warning"></i> {{ __('Trendyol Custom Layout Features') }}</strong></h5>
                                <p class="text-muted small mb-3">{{ __('Add special layout highlights like delivery info, attributes and shop info.') }}</p>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="estimated_delivery">{{ __('Estimated Delivery') }}</label>
                                        <input type="text" name="estimated_delivery" class="form-control" id="estimated_delivery"
                                            placeholder="{{ __('e.g. 2 days - 5 days') }}" value="{{ $item->estimated_delivery }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="shipped_from">{{ __('Shipped From') }}</label>
                                        <input type="text" name="shipped_from" class="form-control" id="shipped_from"
                                            placeholder="{{ __('e.g. United Arab Emirates') }}" value="{{ $item->shipped_from }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="sold_by_store">{{ __('Sold By Store Name') }}</label>
                                        <input type="text" name="sold_by_store" class="form-control" id="sold_by_store"
                                            placeholder="{{ __('e.g. Trendyol Official') }}" value="{{ $item->sold_by_store }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="custom_return_policy">{{ __('Return Policy Notice') }}</label>
                                        <input type="text" name="custom_return_policy" id="custom_return_policy" class="form-control"
                                            placeholder="{{ __('e.g. Return unavailable') }}" value="{{ $item->custom_return_policy }}">
                                    </div>
                                </div>

                                <div class="form-group border p-3 rounded bg-light">
                                    <label class="font-weight-bold">{{ __('Delivery Partners') }}</label>
                                    <p class="text-muted small mb-2">{{ __('Add comma separated names or use the fields below.') }}</p>
                                    <div class="row">
                                        @php
                                            $partners = is_array($item->delivery_partners) ? $item->delivery_partners : json_decode($item->delivery_partners, true);
                                        @endphp
                                        <div class="col-md-4">
                                            <input type="text" name="delivery_partners[]" class="form-control" placeholder="{{ __('Partner 1 (e.g. Aramex)') }}" value="{{ $partners[0] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="delivery_partners[]" class="form-control" placeholder="{{ __('Partner 2 (e.g. DHL)') }}" value="{{ $partners[1] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="delivery_partners[]" class="form-control" placeholder="{{ __('Partner 3') }}" value="{{ $partners[2] ?? '' }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group border p-3 rounded bg-light">
                                    <label class="font-weight-bold">{{ __('Highlighted Features (Gray Boxes)') }}</label>
                                    <p class="text-muted small mb-2">{{ __('These appear below shipping info. Keep them short like "Ingredients: Citrus".') }}</p>
                                    <div id="highlighted-features-section">
                                        @php
                                            $features = is_array($item->highlighted_features) ? $item->highlighted_features : json_decode($item->highlighted_features, true);
                                        @endphp
                                        @if($features && count($features) > 0)
                                            @foreach($features as $feature)
                                            <div class="d-flex mb-2">
                                                <div class="flex-grow-1 mr-2">
                                                    <input type="text" class="form-control" name="highlight_labels[]" placeholder="{{ __('Feature Label (e.g. Ingredients)') }}" value="{{ $feature['label'] ?? '' }}">
                                                </div>
                                                <div class="flex-grow-1 mr-2">
                                                    <input type="text" class="form-control" name="highlight_values[]" placeholder="{{ __('Feature Value (e.g. Citrus)') }}" value="{{ $feature['value'] ?? '' }}">
                                                </div>
                                                <div class="flex-btn">
                                                    <button type="button" class="btn btn-danger remove-highlight-feature"><i class="fa fa-minus"></i></button>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                        <div class="d-flex mb-2">
                                            <div class="flex-grow-1 mr-2">
                                                <input type="text" class="form-control" name="highlight_labels[]" placeholder="{{ __('Feature Label (e.g. Ingredients)') }}">
                                            </div>
                                            <div class="flex-grow-1 mr-2">
                                                <input type="text" class="form-control" name="highlight_values[]" placeholder="{{ __('Feature Value (e.g. Citrus)') }}">
                                            </div>
                                            <div class="flex-btn">
                                                <button type="button" class="btn btn-success add-highlight-feature"><i class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="tags">{{ __('Product Tags') }}
                                </label>
                                <input type="text" name="tags" class="tags" id="tags" placeholder="{{ __('Tags') }}"
                                    value="{{$item->tags}}">
                            </div>
                            <div class="form-group">
                                <label class="switch-primary">
                                    <input type="checkbox" class="switch switch-bootstrap status radio-check"
                                        name="is_specification" value="1" {{$item->is_specification == 1 ? 'checked' : ''}}>
                                    <span class="switch-body"></span>
                                    <span class="switch-text">{{ __('Specifications') }}</span>
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="switch-primary">
                                    <input type="checkbox" class="switch switch-bootstrap status" name="is_campaign"
                                        value="1" {{$is_campaign == 1 ? 'checked' : ''}}>
                                    <span class="switch-body"></span>
                                    <span class="switch-text">{{ __('Add to Campaign') }}</span>
                                </label>
                            </div>

                            <div id="specifications-section" class="{{ $item->is_specification == 0 ? 'd-none' : '' }}">
                                @if(!empty($specification_name))
                                    @foreach(array_combine($specification_name, $specification_description) as $name => $description)
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="specification_name[]"
                                                        placeholder="{{ __('Specification Name') }}" value="{{$name}}">
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="specification_description[]"
                                                        placeholder="{{ __('Specification description') }}"
                                                        value="{{$description}}">
                                                </div>
                                            </div>
                                            <div class="flex-btn">
                                                @if($loop->first)
                                                    <button type="button" class="btn btn-success add-specification"
                                                        data-text="{{ __('Specification Name') }}"
                                                        data-text1="{{ __('Specification Description') }}"> <i class="fa fa-plus"></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-danger remove-spcification"
                                                        data-text="{{ __('Specification Name') }}"
                                                        data-text1="{{ __('Specification Description') }}"> <i class="fa fa-minus"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>

                                    @endforeach
                                @else
                                    <div class="d-flex">
                                        <div class="flex-grow-1">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="specification_name[]"
                                                    placeholder="{{ __('Specification Name') }}" value="">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="specification_description[]"
                                                    placeholder="{{ __('Specification description') }}" value="">
                                            </div>
                                        </div>
                                        <div class="flex-btn">
                                            <button type="button" class="btn btn-success add-specification"
                                                data-text="{{ __('Specification Name') }}"
                                                data-text1="{{ __('Specification Description') }}"> <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>


                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="meta_keywords">{{ __('Meta Keywords') }}
                                </label>
                                <input type="text" name="meta_keywords" class="tags" id="meta_keywords"
                                    placeholder="{{ __('Enter Meta Keywords') }}" value="{{ $item->meta_keywords }}">
                            </div>
                            <div class="form-group">
                                <label for="meta_description">{{ __('Meta Description') }}
                                </label>
                                <textarea name="meta_description" id="meta_description" class="form-control" rows="5"
                                    placeholder="{{ __('Enter Meta Description') }}">{{ $item->meta_description }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <input type="hidden" class="check_button" name="is_button" value="0">
                            <button type="submit" class="btn btn-secondary mr-2">{{ __('Update') }}</button>

                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="regular_price">{{ __('Regular Price') }}
                                    *</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{ $curr->sign }}</span>
                                    </div>
                                    <input type="text" id="regular_price" name="regular_price" class="form-control"
                                        placeholder="{{ __('Enter Regular Price') }}" min="1" step="0.1" required
                                        value="{{ round(($item->previous_price ?: $item->discount_price) * $curr->value, 2) }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="sale_price">{{ __('Sale Price') }}
                                </label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{ $curr->sign }}</span>
                                    </div>
                                    <input type="text" id="sale_price" name="sale_price" class="form-control"
                                        placeholder="{{ __('Enter Sale Price') }}" min="1" step="0.1"
                                        value="{{ $item->previous_price ? round($item->discount_price * $curr->value, 2) : '' }}">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="sale_price_start_date">{{ __('Sale Start Date') }}</label>
                                <input type="datetime-local" id="sale_price_start_date" name="sale_price_start_date" class="form-control"
                                    value="{{ $item->sale_price_start_date ? $item->sale_price_start_date->format('Y-m-d\TH:i') : '' }}">
                            </div>

                            <div class="form-group">
                                <label for="sale_price_end_date">{{ __('Sale End Date') }}</label>
                                <input type="datetime-local" id="sale_price_end_date" name="sale_price_end_date" class="form-control"
                                    value="{{ $item->sale_price_end_date ? $item->sale_price_end_date->format('Y-m-d\TH:i') : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="category_id">{{ __('Select Category') }} *</label>
                                <select name="category_id" id="category_id" data-href="{{route('back.get.subcategory')}}"
                                    class="form-control">
                                    @foreach(DB::table('categories')->whereStatus(1)->get() as $cat)
                                        <option value="{{ $cat->id }}" {{ $cat->id == $item->category_id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="subcategory_id">{{ __('Select Sub Category') }} </label>
                                <select name="subcategory_id" id="subcategory_id" class="form-control"
                                    data-href="{{route('back.get.childcategory')}}">
                                    <option value="">{{__('Select one')}}</option>
                                    @foreach(DB::table('subcategories')->where('category_id', $item->category_id)->whereStatus(1)->get() as $subcat)
                                        <option value="{{ $subcat->id }}" {{ $subcat->id == $item->subcategory_id ? 'selected' : '' }}>{{ $subcat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="childcategory_id">{{ __('Select Child Category') }} </label>
                                <select name="childcategory_id" id="childcategory_id" data-href="{{route('back.get.subchildcategory')}}" class="form-control">
                                    <option value="">{{__('Select One')}}</option>
                                    @foreach(DB::table('chield_categories')->where('subcategory_id', $item->subcategory_id)->whereStatus(1)->get() as $chieldcategory)
                                        <option value="{{ $chieldcategory->id }}" {{ $chieldcategory->id == $item->childcategory_id ? 'selected' : '' }}>
                                            {{ $chieldcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="subchildcategory_id">{{ __('Select Sub Child Category') }} </label>
                                <select name="subchildcategory_id" id="subchildcategory_id" data-href="{{route('back.get.grandchildcategory')}}" class="form-control">
                                    <option value="">{{__('Select One')}}</option>
                                    @if($item->childcategory_id)
                                        @foreach(DB::table('sub_child_categories')->where('child_category_id', $item->childcategory_id)->get() as $subchild)
                                            <option value="{{ $subchild->id }}" {{ $subchild->id == $item->subchildcategory_id ? 'selected' : '' }}>{{ $subchild->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="grandchildcategory_id">{{ __('Select Grand Child Category') }} </label>
                                <select name="grandchildcategory_id" id="grandchildcategory_id" class="form-control">
                                    <option value="">{{__('Select One')}}</option>
                                    @if($item->subchildcategory_id)
                                        @foreach(DB::table('grand_child_categories')->where('sub_child_category_id', $item->subchildcategory_id)->get() as $grandchild)
                                            <option value="{{ $grandchild->id }}" {{ $grandchild->id == $item->grandchildcategory_id ? 'selected' : '' }}>{{ $grandchild->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="brand_id">{{ __('Select Brand') }} </label>
                                <select name="brand_id" id="brand_id" class="form-control">
                                    <option value="" selected>{{__('Select Brand')}}</option>
                                    @foreach(DB::table('brands')->whereStatus(1)->get() as $brand)
                                        <option value="{{ $brand->id }}" {{$brand->id == $item->brand_id ? 'selected' : ''}}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="stock">{{ __('Total in stock') }}
                                    *</label>
                                <div class="input-group mb-3">
                                    <input type="number" id="stock" name="stock" class="form-control"
                                        placeholder="{{ __('Total in stock') }}" value="{{$item->stock}}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="tax_id">{{ __('Select Tax') }} *</label>
                                <select name="tax_id" id="tax_id" class="form-control">
                                    <option value="">{{__('Select One')}}</option>
                                    @foreach(DB::table('taxes')->whereStatus(1)->get() as $tax)
                                        <option value="{{ $tax->id }}" {{$item->tax_id == $tax->id ? 'selected' : ''}}>
                                            {{ $tax->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="sku">{{ __('SKU') }} *</label>
                                <input type="text" name="sku" class="form-control" id="sku"
                                    placeholder="{{ __('Enter SKU') }}" value="{{$item->sku}}">
                            </div>
                            <div class="form-group">
                                <label for="video_type">{{ __('Video Type') }}</label>
                                <select class="form-control" name="video_type" id="video_type">
                                    <option value="link" {{ $item->video_type == 'link' ? 'selected' : '' }}>
                                        {{ __('Video Link') }}
                                    </option>
                                    <option value="file" {{ $item->video_type == 'file' ? 'selected' : '' }}>
                                        {{ __('Video File') }}
                                    </option>
                                </select>
                            </div>

                            <div class="form-group {{ $item->video_type == 'file' ? 'd-none' : '' }}" id="video_link_group">
                                <label for="video">{{ __('Video Link') }} </label>
                                <input type="text" name="video" class="form-control" id="video"
                                    placeholder="{{ __('Enter Video Link') }}"
                                    value="{{ $item->video_type == 'link' ? $item->video : '' }}">
                            </div>

                            <div class="form-group {{ $item->video_type == 'link' && $item->video ? 'd-none' : ($item->video_type == 'link' ? 'd-none' : '') }}"
                                id="video_file_group">
                                <label for="video_file">{{ __('Upload Video') }} </label>
                                @if($item->video_type == 'file' && $item->video)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/videos/' . $item->video) }}" target="_blank"
                                            class="btn btn-sm btn-info">{{ __('View Current Video') }}</a>
                                    </div>
                                @endif
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="video_file" id="video_file"
                                        accept="video/mp4,video/x-m4v,video/*">
                                    <label class="custom-file-label" for="video_file">{{ __('Choose file') }}</label>
                                </div>
                            </div>

                                  
                                    <style>
                                        .bg-light-soft { background-color: #fcfcfd; }
                                        .attribute-selection-card { transition: all 0.2s; border: 1px solid #edf2f7; }
                                        .attribute-selection-card:hover { border-color: #cbd5e0; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
                                        .variation-checkbox:checked + .custom-control-label { color: var(--primary-color); font-weight: 600; }
                                        .attr-group-item { animation: fadeIn 0.3s ease-in-out; }
                                        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
                                        .option-row-item { transition: all 0.2s; border: 1px dashed #cbd5e0; }
                                        .option-row-item:hover { background-color: #f8fafc !important; border-color: #a0aec0; }
                                        .cursor-pointer { cursor: pointer; }
                                        .var-img-preview { transition: transform 0.2s; }
                                        .var-img-preview:hover { transform: scale(1.1); }
                                    </style>
                                    {{-- ======= END NEW EXCELLENT ATTRIBUTES & VARIATIONS ======= --}}

                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
    {{-- DELETE MODAL --}}

    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="confirm-deleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Confirm Delete?') }}</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    {{ __('You are going to delete this image from gallery.') }} {{ __('Do you want to delete it?') }}
                </div>

                <!-- Modal footer -->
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

    {{-- DELETE MODAL ENDS --}}

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Video Type Toggle
            $('#video_type').change(function () {
                let val = $(this).val();
                if (val === 'file') {
                    $('#video_link_group').addClass('d-none');
                    $('#video_file_group').removeClass('d-none');
                } else {
                    $('#video_file_group').addClass('d-none');
                    $('#video_link_group').removeClass('d-none');
                }
            });

            // Variation Toggle
            // Variation Toggle
            $(document).on('change', '#has_variations', function () {
                var isChecked = $(this).is(':checked');
                console.log("Variation switch changed (EDIT DELEGATED): " + isChecked);
                if (isChecked) {
                    $('#stock').prop('readonly', true);
                    $('#variation_note').removeClass('d-none').show();
                    $('#attributes-variations-card').stop(true, true).slideDown();
                } else {
                    $('#stock').prop('readonly', false);
                    $('#variation_note').addClass('d-none').hide();
                    $('#attributes-variations-card').stop(true, true).slideUp();
                }
            });

            // Initial state trigger
            setTimeout(function() {
                if ($('#has_variations').is(':checked')) {
                    $('#has_variations').trigger('change');
                }
            }, 500);

            // Init state check
            if ($('#has_variations').is(':checked')) {
                $('#stock').prop('readonly', true);
            }

            // Attributes & Variations Logic
            let groupIndex = {{ $item->attributes->count() }};

            window.previewVarImg = function(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $(input).prev('.var-img-preview').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }

            // Variation Checkbox Sync
            $(document).on('change', '.variation-checkbox', function() {
                const groupName = $(this).data('group-name');
                const groupNameAr = $(this).data('group-name-ar');
                const optName = $(this).data('opt-name');
                const optNameAr = $(this).data('opt-name-ar');
                const color = $(this).data('color') || '#ffffff';
                const isChecked = $(this).is(':checked');

                if (isChecked) {
                    addVariationFromPicker(groupName, groupNameAr, optName, optNameAr, color);
                } else {
                    removeVariationFromPicker(groupName, optName);
                }
            });

            // Select All Checkbox
            $(document).on('change', '.select-all-attr', function() {
                const targetClass = $(this).data('target-class');
                const isChecked = $(this).is(':checked');
                $(`.${targetClass}`).prop('checked', isChecked).trigger('change');
            });

            function addVariationFromPicker(gName, gNameAr, oName, oNameAr, color) {
                $('#attr-empty-state').addClass('d-none');
                
                // 1. Find or Create Group
                let groupEl = $(`.attr-group-item[data-group-name="${gName}"]`);
                let gIdx;
                
                if (groupEl.length === 0) {
                    gIdx = groupIndex++;
                    const groupHtml = `
                        <div class="attr-group-item border rounded mb-4 bg-white shadow-sm overflow-hidden" id="attr-group-${gIdx}" data-group-name="${gName}">
                            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                                <div class="row flex-grow-1 mr-3">
                                    <div class="col-md-6">
                                        <input type="text" name="attributes[${gIdx}][group_name]" class="form-control form-control-sm font-weight-bold" value="${gName}" placeholder="Group Name">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="attributes[${gIdx}][group_name_ar]" class="form-control form-control-sm" value="${gNameAr || ''}" placeholder="Group Name Ar">
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-group" data-id="${gIdx}" data-linked-picker="${gName}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                            <div class="options-container p-3">
                                <div class="option-header-labels row no-gutters mb-1 px-2 text-muted small font-weight-bold">
                                    <div class="col-md-2">Name</div><div class="col-md-2">AR</div><div class="col-md-2">Price</div><div class="col-md-2">Stock</div><div class="col-md-1 text-center">Color</div><div class="col-md-2 text-center">Image</div><div class="col-md-1"></div>
                                </div>
                                <div class="option-list"></div>
                                <button type="button" class="btn btn-link btn-sm text-primary p-0 add-option-btn" data-group="${gIdx}">
                                    <i class="fas fa-plus-circle mr-1"></i> {{ __('Add Custom Option') }}
                                </button>
                            </div>
                        </div>
                    `;
                    $('#attr-groups-container').append(groupHtml);
                    groupEl = $(`#attr-group-${gIdx}`);
                } else {
                    gIdx = groupEl.attr('id').split('-')[2];
                }

                // 2. Add Option if not already there
                const optionList = groupEl.find('.option-list');
                if (optionList.find(`[data-opt-name="${oName}"]`).length === 0) {
                    const oIdx = optionList.children().length;
                    const optHtml = `
                        <div class="option-row-item row no-gutters mb-2 align-items-center bg-light p-2 rounded border-dashed" 
                             id="option-${gIdx}-${oIdx}" data-opt-name="${oName}" style="border: 1px dashed #cbd5e0;">
                            <div class="col-md-2 pr-2">
                                <input type="text" name="attributes[${gIdx}][options][${oIdx}][name]" class="form-control form-control-sm border-0 bg-transparent font-weight-bold" value="${oName}" required>
                            </div>
                            <div class="col-md-2 pr-2">
                                <input type="text" name="attributes[${gIdx}][options][${oIdx}][name_ar]" class="form-control form-control-sm border-0 bg-transparent" value="${oNameAr || ''}" placeholder="Arabic">
                            </div>
                            <div class="col-md-2 pr-2">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text bg-white border-0 text-muted">+</span></div>
                                    <input type="number" name="attributes[${gIdx}][options][${oIdx}][price]" class="form-control border-0 bg-white" value="0" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-2 pr-2">
                                <input type="number" name="attributes[${gIdx}][options][${oIdx}][stock]" class="form-control form-control-sm border-0 bg-white" value="100" placeholder="Qty">
                            </div>
                            <div class="col-md-1 text-center">
                                <div class="d-inline-block position-relative">
                                    <div class="color-preview-circle border shadow-sm" style="width:20px; height:20px; border-radius:50%; background-color: ${color}; cursor:pointer;" onclick="$(this).next().click()"></div>
                                    <input type="color" name="attributes[${gIdx}][options][${oIdx}][color]" value="${color}" class="position-absolute" style="opacity:0; width:0; height:0" onchange="$(this).prev().css('background-color', this.value)">
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <label class="mb-0 cursor-pointer variation-img-label">
                                    <img src="{{ asset('storage/images/placeholder.png') }}" class="rounded var-img-preview" style="width:30px; height:30px; object-fit:cover;">
                                    <input type="file" name="opt_img_${gIdx}_${oIdx}" class="d-none var-img-input" accept="image/*" onchange="previewVarImg(this)">
                                </label>
                            </div>
                            <div class="col-md-1 text-right">
                                <button type="button" class="btn btn-link text-danger p-0 remove-option" data-group="${gIdx}" data-option="${oIdx}" data-linked-picker="${oName}">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    optionList.append(optHtml);
                }
            }

            function removeVariationFromPicker(gName, oName) {
                const groupEl = $(`.attr-group-item[data-group-name="${gName}"]`);
                if (groupEl.length > 0) {
                    const optionEl = groupEl.find(`[data-opt-name="${oName}"]`);
                    optionEl.remove();
                    
                    if (groupEl.find('.option-row-item').length === 0) {
                        groupEl.remove();
                        if ($('#attr-groups-container').children('.attr-group-item').length === 0) {
                            $('#attr-empty-state').removeClass('d-none');
                        }
                    }
                }
            }

            $('#add-attr-group-btn').click(function () {
                $('#attr-empty-state').addClass('d-none');
                let gIdx = groupIndex++;
                let groupHtml = `
                    <div class="attr-group-item border rounded mb-4 bg-white shadow-sm overflow-hidden" id="attr-group-${gIdx}">
                        <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                            <div class="row flex-grow-1 mr-3">
                                <div class="col-md-6">
                                    <input type="text" name="attributes[${gIdx}][group_name]" class="form-control form-control-sm font-weight-bold" placeholder="e.g. Size">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="attributes[${gIdx}][group_name_ar]" class="form-control form-control-sm" placeholder="مثلا: المقاس">
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-group" data-id="${gIdx}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        <div class="options-container p-3">
                            <div class="option-header-labels row no-gutters mb-1 px-2 text-muted small font-weight-bold">
                                <div class="col-md-2">Name</div><div class="col-md-2">AR</div><div class="col-md-2">Price</div><div class="col-md-2">Stock</div><div class="col-md-1 text-center">Color</div><div class="col-md-2 text-center">Image</div><div class="col-md-1"></div>
                            </div>
                            <div class="option-list"></div>
                            <button type="button" class="btn btn-link btn-sm text-primary p-0 add-option-btn" data-group="${gIdx}">
                                <i class="fas fa-plus-circle mr-1"></i> {{ __('Add Option Item') }}
                            </button>
                        </div>
                    </div>
                `;
                $('#attr-groups-container').append(groupHtml);
            });

            function addOption(gIdx) {
                let optionsList = $(`#attr-group-${gIdx} .option-list`);
                let oIdx = optionsList.children().length;
                let optionHtml = `
                    <div class="option-row-item row no-gutters mb-2 align-items-center bg-light p-2 rounded border-dashed" id="option-${gIdx}-${oIdx}">
                        <div class="col-md-2 pr-2">
                            <input type="text" name="attributes[${gIdx}][options][${oIdx}][name]" class="form-control form-control-sm border-0 bg-white" placeholder="Name" required>
                        </div>
                        <div class="col-md-2 pr-2">
                            <input type="text" name="attributes[${gIdx}][options][${oIdx}][name_ar]" class="form-control form-control-sm border-0 bg-white" placeholder="Arabic">
                        </div>
                        <div class="col-md-2 pr-2">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text bg-white border-0 text-muted">+</span></div>
                                <input type="number" name="attributes[${gIdx}][options][${oIdx}][price]" class="form-control border-0 bg-white" value="0" step="0.01">
                            </div>
                        </div>
                        <div class="col-md-2 pr-2">
                            <input type="number" name="attributes[${gIdx}][options][${oIdx}][stock]" class="form-control form-control-sm border-0 bg-white" value="100">
                        </div>
                        <div class="col-md-1 text-center">
                            <div class="d-inline-block position-relative">
                                <div class="color-preview-circle border shadow-sm" style="width:20px; height:20px; border-radius:50%; background-color: #ffffff; cursor:pointer;" onclick="$(this).next().click()"></div>
                                <input type="color" name="attributes[${gIdx}][options][${oIdx}][color]" value="#ffffff" class="position-absolute" style="opacity:0; width:0; height:0" onchange="$(this).prev().css('background-color', this.value)">
                            </div>
                        </div>
                        <div class="col-md-2 text-center">
                            <label class="mb-0 cursor-pointer variation-img-label">
                                <img src="{{ asset('storage/images/placeholder.png') }}" class="rounded var-img-preview" style="width:30px; height:30px; object-fit:cover;">
                                <input type="file" name="opt_img_${gIdx}_${oIdx}" class="d-none var-img-input" accept="image/*" onchange="previewVarImg(this)">
                            </label>
                        </div>
                        <div class="col-md-1 text-right">
                            <button type="button" class="btn btn-link text-danger p-0 remove-option" data-group="${gIdx}" data-option="${oIdx}">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>
                `;
                optionsList.append(optionHtml);
            }

            $(document).on('click', '.add-option-btn', function () {
                addOption($(this).data('group'));
            });

            $(document).on('click', '.remove-group', function () {
                let linkedPicker = $(this).data('linked-picker');
                if (linkedPicker) {
                    $(`.variation-checkbox[data-group-name="${linkedPicker}"]`).prop('checked', false);
                }
                $(`#attr-group-${$(this).data('id')}`).remove();
                if ($('#attr-groups-container').children('.attr-group-item').length === 0) {
                    $('#attr-empty-state').removeClass('d-none');
                }
            });

            $(document).on('click', '.remove-option', function () {
                let gIdx = $(this).data('group');
                let oIdx = $(this).data('option');
                let linkedPicker = $(this).data('linked-picker');
                if (linkedPicker) {
                    $(`.variation-checkbox[data-opt-name="${linkedPicker}"]`).prop('checked', false);
                }
                $(`#option-${gIdx}-${oIdx}`).remove();
                
                const groupEl = $(`#attr-group-${gIdx}`);
                if (groupEl.find('.option-row-item').length === 0) {
                    groupEl.remove();
                    if ($('#attr-groups-container').children('.attr-group-item').length === 0) {
                        $('#attr-empty-state').removeClass('d-none');
                    }
                }
            });

            // Highlighted Features Add Row
            $(document).on('click', '.add-highlight-feature', function () {
                let html = `
                    <div class="d-flex mb-2">
                        <div class="flex-grow-1 mr-2">
                            <input type="text" class="form-control" name="highlight_labels[]" placeholder="{{ __('Feature Label') }}">
                        </div>
                        <div class="flex-grow-1 mr-2">
                            <input type="text" class="form-control" name="highlight_values[]" placeholder="{{ __('Feature Value') }}">
                        </div>
                        <div class="flex-btn">
                            <button type="button" class="btn btn-danger remove-highlight-feature"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                `;
                $('#highlighted-features-section').append(html);
            });

            $(document).on('click', '.remove-highlight-feature', function () {
                $(this).parent().parent().remove();
            });
        });
    </script>
@endsection
