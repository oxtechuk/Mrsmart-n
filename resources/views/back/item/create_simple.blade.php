@extends('master.back')

@section('styles')
<style>
/* ── Simple Product Page ── */
.sp-header { background: linear-gradient(135deg,#df501f 0%,#c74719 100%); border-radius:14px; padding:28px 32px; color:#fff; margin-bottom:30px; }
.sp-header h2 { font-size:22px; font-weight:700; margin:0; }
.sp-header p  { margin:4px 0 0; opacity:.8; font-size:14px; }
.sp-header .badge-type { background:rgba(255,255,255,.2); border-radius:20px; padding:4px 14px; font-size:12px; font-weight:600; display:inline-block; margin-bottom:8px; }
.section-card { background:#fff; border-radius:12px; border:1px solid #f0f0f0; margin-bottom:24px; overflow:hidden; }
.section-card .section-title { background:#fafafa; border-bottom:1px solid #f0f0f0; padding:16px 24px; font-weight:700; font-size:15px; color:#1f2937; display:flex; align-items:center; gap:10px; }
.section-card .section-title i { color:#df501f; font-size:16px; }
.section-card .section-body { padding:24px; }
.form-label { font-weight:600; font-size:13px; color:#374151; margin-bottom:6px; }
.required-star { color:#ef4444; margin-left:3px; }
.img-preview-box { border:2px dashed #e5e7eb; border-radius:10px; padding:30px; text-align:center; cursor:pointer; transition:.2s; background:#fafafa; }
.img-preview-box:hover { border-color:#df501f; background:#fff7f5; }
.img-preview-box img { max-height:150px; max-width:100%; border-radius:8px; display:none; }
.price-input-group { position:relative; }
.price-input-group .currency-label { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#000000; font-size:13px; font-weight:600; }
.price-input-group input { padding-left:45px; }
.stock-toggle-wrapper { background:#f9fafb; border-radius:10px; padding:16px; border:1px solid #f0f0f0; }
.btn-submit-sp { background:linear-gradient(135deg,#df501f,#c74719); color:#fff; border:none; border-radius:10px; padding:14px 40px; font-weight:700; font-size:15px; cursor:pointer; width:100%; transition:.2s; }
.btn-submit-sp:hover { opacity:.9; transform:translateY(-1px); }
.form-check-input:checked { background-color:#df501f; border-color:#df501f; }
</style>
@endsection

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="sp-header">
        <span class="badge-type"><i class="fas fa-cube me-1"></i> Simple Product</span>
        <h2>{{ __('Add Simple Product') }}</h2>
        <p>{{ __('A product with a single price and stock quantity.') }}</p>
    </div>

    <form action="{{ route('back.item.store') }}" method="POST" enctype="multipart/form-data" id="simple-product-form">
        @csrf
        <input type="hidden" name="item_type" value="normal">
        <input type="hidden" name="is_type" value="simple">
        <input type="hidden" name="is_button" value="0">

        @include('alerts.alerts')

        <div class="row">

            {{-- LEFT COLUMN --}}
            <div class="col-lg-8">

                {{-- Basic Info --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-info-circle"></i> {{ __('Basic Information') }}</div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Product Name (EN)') }}<span class="required-star">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="{{ __('Enter product name in English') }}" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Product Name (AR)') }}</label>
                            <input type="text" name="name_ar" class="form-control" dir="rtl" placeholder="اسم المنتج بالعربي" value="{{ old('name_ar') }}">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('SKU') }}</label>
                                <input type="text" name="sku" class="form-control" placeholder="e.g. PROD-001" value="{{ old('sku') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Slug (EN)') }}</label>
                                <input type="text" name="slug" class="form-control" placeholder="{{ __('e.g. product-slug') }}" value="{{ old('slug') }}">
                                <small class="text-muted">{{ __('Leave empty to generate from name') }}</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Slug (AR)') }}</label>
                                <input type="text" name="slug_ar" class="form-control" dir="rtl" placeholder="{{ __('مثال: رابط-المنتج') }}" value="{{ old('slug_ar') }}">
                                <small class="text-muted">{{ __('Leave empty to generate from name') }}</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Tax') }}</label>
                                <select name="tax_id" class="form-control select2">
                                    <option value="">{{ __('Select Tax (Optional)') }}</option>
                                    @foreach($taxes as $tax)
                                        <option value="{{ $tax->id }}" {{ old('tax_id') == $tax->id ? 'selected' : '' }}>{{ $tax->name }} ({{ $tax->value }}%)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Tags') }}</label>
                                <input type="text" name="tags" class="form-control" id="sp-tags" placeholder="{{ __('Add tags...') }}" value="{{ old('tags') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-align-left"></i> {{ __('Description') }}</div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Short Description (EN)') }}</label>
                            <textarea name="sort_details" class="form-control" rows="2" placeholder="{{ __('Brief summary...') }}">{{ old('sort_details') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Short Description (AR)') }}</label>
                            <textarea name="sort_details_ar" class="form-control" rows="2" dir="rtl" placeholder="وصف قصير بالعربي...">{{ old('sort_details_ar') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Full Description (EN)') }}</label>
                            <textarea name="details" id="sp-details-en" class="form-control summernote">{{ old('details') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Full Description (AR)') }}</label>
                            <textarea name="details_ar" id="sp-details-ar" class="form-control summernote" dir="rtl">{{ old('details_ar') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-dollar-sign"></i> {{ __('Pricing') }}</div>
                    <div class="section-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Regular Price') }}<span class="required-star">*</span></label>
                                <div class="price-input-group">
                                    <span class="currency-label">{{ $curr->icon ?? '$' }}</span>
                                    <input type="number" name="regular_price" class="form-control" step="0.01" min="0" placeholder="0.00" value="{{ old('regular_price') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Sale Price') }}</label>
                                <div class="price-input-group">
                                    <span class="currency-label">{{ $curr->icon ?? '$' }}</span>
                                    <input type="number" name="sale_price" class="form-control" step="0.01" min="0" placeholder="0.00" value="{{ old('sale_price') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Sale Start Date') }}</label>
                                <input type="datetime-local" name="sale_price_start_date" class="form-control" value="{{ old('sale_price_start_date') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Sale End Date') }}</label>
                                <input type="datetime-local" name="sale_price_end_date" class="form-control" value="{{ old('sale_price_end_date') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Stock --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-warehouse"></i> {{ __('Stock & Inventory') }}</div>
                    <div class="section-body">
                        <div class="stock-toggle-wrapper mb-3">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="unlimited-stock-sp" checked>
                                <label class="form-check-label fw-semibold" for="unlimited-stock-sp">{{ __('Unlimited Stock') }}</label>
                            </div>
                            <div id="stock-qty-wrapper" style="display:none">
                                <input type="number" name="stock" id="stock-input-sp" class="form-control" min="0" placeholder="{{ __('Enter stock quantity') }}" value="{{ old('stock', 0) }}">
                            </div>
                            <input type="hidden" name="stock" id="stock-hidden-sp" value="-1">
                        </div>
                    </div>
                </div>

                {{-- Trendyol Features --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-star text-warning"></i> {{ __('Trendyol Custom Layout Features') }}</div>
                    <div class="section-body">
                        <p class="text-muted small mb-3">{{ __('Add special layout highlights like delivery info, attributes and shop info.') }}</p>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Estimated Delivery') }}</label>
                                <input type="text" name="estimated_delivery" class="form-control" placeholder="{{ __('e.g. 2 days - 5 days') }}" value="{{ old('estimated_delivery') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Shipped From') }}</label>
                                <input type="text" name="shipped_from" class="form-control" placeholder="{{ __('e.g. United Arab Emirates') }}" value="{{ old('shipped_from') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Sold By Store Name') }}</label>
                                <input type="text" name="sold_by_store" class="form-control" placeholder="{{ __('e.g. Trendyol Official') }}" value="{{ old('sold_by_store') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Return Policy Notice') }}</label>
                                <input type="text" name="custom_return_policy" class="form-control" placeholder="{{ __('e.g. Return unavailable') }}" value="{{ old('custom_return_policy') }}">
                            </div>
                        </div>

                        <div class="form-group border p-3 rounded bg-light mb-3">
                            <label class="form-label d-block">{{ __('Delivery Partners') }}</label>
                            <p class="text-muted small mb-2">{{ __('Add comma separated names or use the fields below.') }}</p>
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" name="delivery_partners[]" class="form-control" placeholder="{{ __('Partner 1 (e.g. Aramex)') }}">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="delivery_partners[]" class="form-control" placeholder="{{ __('Partner 2 (e.g. DHL)') }}">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="delivery_partners[]" class="form-control" placeholder="{{ __('Partner 3') }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group border p-3 rounded bg-light">
                            <label class="form-label d-block">{{ __('Highlighted Features (Gray Boxes)') }}</label>
                            <p class="text-muted small mb-2">{{ __('These appear below shipping info. Keep them short like "Ingredients: Citrus".') }}</p>
                            <div id="highlighted-features-section-simple">
                                <div class="d-flex mb-2">
                                    <div class="flex-grow-1 me-2 mr-2">
                                        <input type="text" class="form-control" name="highlight_labels[]" placeholder="{{ __('Feature Label (e.g. Ingredients)') }}">
                                    </div>
                                    <div class="flex-grow-1 me-2 mr-2">
                                        <input type="text" class="form-control" name="highlight_values[]" placeholder="{{ __('Feature Value (e.g. Citrus)') }}">
                                    </div>
                                    <div class="flex-btn">
                                        <button type="button" class="btn btn-success add-highlight-feature-simple"><i class="fa fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-lg-4">

                {{-- Main Image --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-image"></i> {{ __('Product Image') }}</div>
                    <div class="section-body">
                        <label for="sp-main-photo" class="img-preview-box w-100" id="sp-photo-box">
                            <img id="sp-photo-preview" src="" alt="preview">
                            <div id="sp-photo-placeholder">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                <p class="mb-0 text-muted small">{{ __('Click to upload main image') }}</p>
                            </div>
                        </label>
                        <input type="file" name="photo" id="sp-main-photo" class="d-none" accept="image/*" required>
                    </div>
                </div>

                {{-- Thumbnail --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-images"></i> {{ __('Thumbnail') }}</div>
                    <div class="section-body">
                        <label for="sp-thumb" class="img-preview-box w-100" id="sp-thumb-box">
                            <img id="sp-thumb-preview" src="" alt="thumb">
                            <div id="sp-thumb-placeholder">
                                <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                <p class="mb-0 text-muted small">{{ __('Click to upload thumbnail') }}</p>
                            </div>
                        </label>
                        <input type="file" name="thumbnail" id="sp-thumb" class="d-none" accept="image/*">
                    </div>
                </div>

                {{-- Category --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-folder"></i> {{ __('Category') }}</div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Category') }}<span class="required-star">*</span></label>
                            <select name="category_id" id="cat_id" class="form-control select2" required>
                                <option value="">{{ __('Select Category') }}</option>
                                @foreach(\App\Models\Category::whereStatus(1)->get() as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3" id="sp-subcat-wrap" style="display:none">
                            <label class="form-label">{{ __('Subcategory') }}</label>
                            <select name="subcategory_id" id="sp-subcat" class="form-control select2">
                                <option value="">{{ __('Select Subcategory') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Brand --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-trademark"></i> {{ __('Brand') }}</div>
                    <div class="section-body">
                        <select name="brand_id" class="form-control select2">
                            <option value="">{{ __('Select Brand') }}</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Status --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-toggle-on"></i> {{ __('Status') }}</div>
                    <div class="section-body">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="sp-status" {{ old('status', 1) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="sp-status">{{ __('Active / Published') }}</label>
                        </div>
                    </div>
                </div>

                {{-- Meta SEO --}}
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-search"></i> SEO</div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Meta Keywords') }}</label>
                            <input type="text" name="meta_keywords" class="form-control" placeholder="{{ __('Keywords...') }}" value="{{ old('meta_keywords') }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">{{ __('Meta Description') }}</label>
                            <textarea name="meta_description" class="form-control" rows="3" placeholder="{{ __('Short description for search engines...') }}">{{ old('meta_description') }}</textarea>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Submit --}}
        <div class="row mb-5">
            <div class="col-lg-8">
                <div class="d-flex gap-3">
                    <button type="submit" class="btn-submit-sp flex-grow-1">
                        <i class="fas fa-save me-2"></i> {{ __('Save Simple Product') }}
                    </button>
                    <a href="{{ route('back.item.index') }}" class="btn btn-outline-secondary px-4" style="border-radius:10px; font-weight:600">
                        {{ __('Cancel') }}
                    </a>
                </div>
            </div>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){

    // Image Preview Helper
    function imagePreview(inputId, imgId, placeholderId){
        $('#'+inputId).on('change', function(){
            var file = this.files[0];
            if(file){
                var reader = new FileReader();
                reader.onload = function(e){
                    $('#'+imgId).attr('src', e.target.result).show();
                    $('#'+placeholderId).hide();
                }
                reader.readAsDataURL(file);
            }
        });
    }
    imagePreview('sp-main-photo','sp-photo-preview','sp-photo-placeholder');
    imagePreview('sp-thumb','sp-thumb-preview','sp-thumb-placeholder');

    // Unlimited Stock Toggle
    $('#unlimited-stock-sp').on('change', function(){
        if(this.checked){
            $('#stock-qty-wrapper').slideUp();
            $('#stock-hidden-sp').val('-1').attr('name','stock');
            $('#stock-input-sp').removeAttr('name');
        } else {
            $('#stock-qty-wrapper').slideDown();
            $('#stock-input-sp').attr('name','stock').val('');
            $('#stock-hidden-sp').removeAttr('name');
        }
    });

    // Category → Subcategory AJAX
    $('#cat_id').on('change', function(){
        var catId = $(this).val();
        if(catId){
            $.get('{{ route('back.get.subcategory') }}', {category_id: catId}, function(res){
                var opts = '<option value="">{{ __('Select Subcategory') }}</option>';
                if(res.data && res.data.length){
                    $.each(res.data, function(i,sub){ opts += '<option value="'+sub.id+'">'+sub.name+'</option>'; });
                    $('#sp-subcat-wrap').slideDown();
                } else {
                    $('#sp-subcat-wrap').slideUp();
                }
                $('#sp-subcat').html(opts);
            });
        } else {
            $('#sp-subcat-wrap').slideUp();
        }
    });

    // Summernote
    if($('.summernote').length){
        $('.summernote').summernote({height:200, toolbar:[['style',['bold','italic','underline']],['insert',['link']],['para',['ul','ol']]]});
    }

    // Tagify
    if(document.getElementById('sp-tags')){
        new Tagify(document.getElementById('sp-tags'));
    }

    // Trendyol Highlighted Features dynamic add/remove
    $(document).on('click', '.add-highlight-feature-simple', function(){
        $('#highlighted-features-section-simple').append(
            '<div class="d-flex mb-2">' +
                '<div class="flex-grow-1 me-2 mr-2">' +
                    '<input type="text" class="form-control" name="highlight_labels[]" placeholder="{{ __('Feature Label (e.g. Ingredients)') }}">' +
                '</div>' +
                '<div class="flex-grow-1 me-2 mr-2">' +
                    '<input type="text" class="form-control" name="highlight_values[]" placeholder="{{ __('Feature Value (e.g. Citrus)') }}">' +
                '</div>' +
                '<div class="flex-btn">' +
                    '<button type="button" class="btn btn-danger remove-highlight-feature-simple"><i class="fa fa-minus"></i></button>' +
                '</div>' +
            '</div>'
        );
    });
    $(document).on('click', '.remove-highlight-feature-simple', function(){
        $(this).closest('.d-flex').remove();
    });
});
</script>
@endsection
