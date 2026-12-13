@extends('master.back')

@section('styles')
<style>
/* ── Variation Product Page ── */
.vp-header { background:linear-gradient(135deg,#2c3e50 0%,#1a252f 100%); border-radius:14px; padding:28px 32px; color:#fff; margin-bottom:30px; }
.vp-header h2 { font-size:22px; font-weight:700; margin:0; }
.vp-header p  { margin:4px 0 0; opacity:.8; font-size:14px; }
.vp-header .badge-type { background:rgba(255,255,255,.15); border-radius:20px; padding:4px 14px; font-size:12px; font-weight:600; display:inline-block; margin-bottom:8px; }
.section-card { background:#fff; border-radius:12px; border:1px solid #f0f0f0; margin-bottom:24px; overflow:hidden; }
.section-card .section-title { background:#fafafa; border-bottom:1px solid #f0f0f0; padding:16px 24px; font-weight:700; font-size:15px; color:#1f2937; display:flex; align-items:center; gap:10px; justify-content:space-between; }
.section-card .section-title .title-left { display:flex; align-items:center; gap:10px; }
.section-card .section-title i { color:#df501f; font-size:16px; }
.section-card .section-body { padding:24px; }
.form-label { font-weight:600; font-size:13px; color:#374151; margin-bottom:6px; }
.required-star { color:#ef4444; margin-left:3px; }
.img-preview-box { border:2px dashed #e5e7eb; border-radius:10px; padding:20px; text-align:center; cursor:pointer; transition:.2s; background:#fafafa; }
.img-preview-box:hover { border-color:#df501f; background:#fff7f5; }
.img-preview-box img { max-height:120px; max-width:100%; border-radius:8px; display:none; }
.price-input-group { position:relative; }
.price-input-group .currency-label { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#000000; font-size:13px; font-weight:600; }
.price-input-group input { padding-left:45px; }

/* ── Variation Builder ── */
.attr-group-card { background:#fff; border:1.5px solid #e5e7eb; border-radius:12px; margin-bottom:20px; overflow:hidden; transition:.2s; }
.attr-group-card:hover { border-color:#df501f; box-shadow:0 4px 16px rgba(223,80,31,.08); }
.attr-group-header { background:linear-gradient(90deg,#fff7f5,#fff); border-bottom:1px solid #f0f0f0; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; }
.attr-group-header input { border:none; background:transparent; font-size:15px; font-weight:700; color:#1f2937; outline:none; }
.attr-group-header input::placeholder { color:#000000; }
.attr-group-body { padding:20px; }
.option-row { display:grid; grid-template-columns:1fr 90px 90px 80px 60px 44px; gap:10px; align-items:start; margin-bottom:14px; padding:14px; background:#f9fafb; border-radius:10px; border:1px solid #f3f4f6; transition:.15s; }
.option-row:hover { background:#fff7f5; border-color:#fde8df; }
.option-row .opt-img-thumb { width:60px; height:60px; border-radius:8px; overflow:hidden; border:2px dashed #d1d5db; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:.2s; background:#fff; }
.option-row .opt-img-thumb:hover { border-color:#df501f; }
.option-row .opt-img-thumb img { width:100%; height:100%; object-fit:cover; display:none; }
.option-row .opt-img-thumb .upload-icon { color:#000000; font-size:18px; }
.option-color-swatch { width:32px; height:32px; border-radius:50%; border:2px solid #e5e7eb; cursor:pointer; display:inline-block; overflow:hidden; position:relative; }
.option-color-swatch input[type=color] { position:absolute; inset:-4px; width:calc(100%+8px); height:calc(100%+8px); cursor:pointer; opacity:0; }
.color-dot { width:32px; height:32px; border-radius:50%; border:3px solid #e5e7eb; display:inline-block; }
.btn-add-option { background:#fff; border:2px dashed #d1d5db; border-radius:8px; color:#000000; font-size:13px; font-weight:600; padding:8px 16px; cursor:pointer; width:100%; transition:.2s; margin-top:4px; }
.btn-add-option:hover { border-color:#df501f; color:#df501f; background:#fff7f5; }
.btn-add-group { background:linear-gradient(135deg,#df501f,#c74719); color:#fff; border:none; border-radius:10px; padding:12px 24px; font-weight:700; font-size:14px; cursor:pointer; display:flex; align-items:center; gap:8px; transition:.2s; }
.btn-add-group:hover { opacity:.9; }
.btn-remove { background:rgba(239,68,68,.1); color:#ef4444; border:none; border-radius:6px; padding:6px 8px; cursor:pointer; transition:.2s; }
.btn-remove:hover { background:#ef4444; color:#fff; }
.btn-submit-vp { background:linear-gradient(135deg,#2c3e50,#1a252f); color:#fff; border:none; border-radius:10px; padding:14px 40px; font-weight:700; font-size:15px; cursor:pointer; width:100%; transition:.2s; }
.btn-submit-vp:hover { opacity:.9; transform:translateY(-1px); }
.unlimited-badge { background:#10b98120; color:#10b981; border-radius:20px; padding:2px 10px; font-size:11px; font-weight:700; }
.stock-cell { display:flex; flex-direction:column; gap:4px; }
.stock-cell small { color:#000000; font-size:10px; }
.opt-label { font-size:11px; font-weight:600; color:#000000; margin-bottom:4px; display:block; }

/* ── Variation Generator UI ── */
#variation-generator-ui {
    background: #fff7f2;
    border: 2px dashed #df501f;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(223,80,31,0.05);
}
#variation-generator-ui h6 {
    color: #df501f;
    font-size: 16px;
    margin-bottom: 8px;
}
#variation-generator-ui .gen-group-item {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px 15px;
    transition: .2s;
}
#variation-generator-ui .gen-group-item:hover {
    border-color: #df501f;
}
#variation-generator-ui .form-check-input:checked {
    background-color: #df501f;
    border-color: #df501f;
}
</style>
@endsection

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="vp-header">
        <span class="badge-type"><i class="fas fa-layer-group me-1"></i> Variation Product</span>
        <h2>{{ __('Add Variation Product') }}</h2>
        <p>{{ __('A product with multiple options (size, color, etc.), each with its own image, price & stock.') }}</p>
    </div>

    <form action="{{ route('back.item.store.variation') }}" method="POST" enctype="multipart/form-data" id="variation-form">
        @csrf
        <input type="hidden" name="item_type" value="normal">
        <input type="hidden" name="is_type" value="variable">
        <input type="hidden" name="is_button" value="0">
        <input type="hidden" name="stock" value="-1">

        @include('alerts.alerts')

        <div class="row">

            {{-- LEFT COLUMN --}}
            <div class="col-lg-8">

                {{-- Basic Info --}}
                <div class="section-card">
                    <div class="section-title"><div class="title-left"><i class="fas fa-info-circle"></i> {{ __('Basic Information') }}</div></div>
                    <div class="section-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Product Name (EN)') }}<span class="required-star">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="{{ __('Enter product name') }}" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Product Name (AR)') }}</label>
                                <input type="text" name="name_ar" class="form-control" dir="rtl" placeholder="اسم المنتج بالعربي" value="{{ old('name_ar') }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('SKU') }}</label>
                                <input type="text" name="sku" class="form-control" placeholder="PROD-001" value="{{ old('sku') }}">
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
                                <input type="text" name="tags" id="vp-tags" class="form-control" placeholder="{{ __('Add tags...') }}" value="{{ old('tags') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Short Description (EN)') }}</label>
                            <textarea name="sort_details" class="form-control" rows="2" placeholder="{{ __('Brief summary...') }}">{{ old('sort_details') }}</textarea>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">{{ __('Short Description (AR)') }}</label>
                            <textarea name="sort_details_ar" class="form-control" rows="2" dir="rtl" placeholder="وصف قصير بالعربي...">{{ old('sort_details_ar') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- ═══════════════════════════════════════ --}}
                {{-- VARIATION BUILDER --}}
                {{-- ═══════════════════════════════════════ --}}
                <div class="section-card">
                    <div class="section-title">
                        <div class="title-left"><i class="fas fa-layer-group"></i> {{ __('Variations & Options') }}</div>
                        <button type="button" class="btn-add-group" id="btn-add-attr-group">
                            <i class="fas fa-plus"></i> {{ __('Add Option Group') }}
                        </button>
                    </div>
                    <div class="section-body">

                        {{-- Quick-fill from existing attribute templates --}}
                        @if($all_attributes->count())
                        <div class="mb-4">
                            <label class="form-label">{{ __('Quick-add from existing groups') }}</label>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach($all_attributes as $attrName => $attrs)
                                @php
                                    $optionsData = $attrs->flatMap(function($attr) {
                                        return $attr->options->map(function($opt) {
                                            return [
                                                'name' => $opt->name,
                                                'name_ar' => $opt->name_ar,
                                                'color' => $opt->color
                                            ];
                                        });
                                    });
                                @endphp
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-add-group"
                                    data-name="{{ $attrName }}"
                                    data-options='@json($optionsData)'>
                                    <i class="fas fa-tag me-1"></i> {{ $attrName }}
                                </button>
                                @endforeach
                            </div>

                            <div id="variation-generator-ui" style="display: none;">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h6 class="font-weight-bold mb-0"><i class="fas fa-magic me-2"></i> {{ __('Variation Generator') }}</h6>
                                    <button type="button" class="btn btn-sm btn-link text-muted p-0" id="btn-clear-gen"><i class="fas fa-times"></i></button>
                                </div>
                                <p class="small text-muted mb-3">{{ __('Select groups to combine (e.g. Color x Size) to generate all possible variations automatically.') }}</p>
                                <div id="gen-groups-list" class="d-flex flex-wrap gap-2 mb-4">
                                    {{-- Group checkboxes will appear here --}}
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <button type="button" class="btn btn-sm btn-primary px-4 py-2 font-weight-bold" id="btn-generate-variations" style="background: #df501f; border: none; border-radius: 8px;">
                                        <i class="fas fa-cogs me-1"></i> {{ __('Generate All Combinations') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div id="attr-groups-container">
                            {{-- Dynamic groups injected here --}}
                        </div>

                        <p class="text-muted small mt-2" id="empty-attr-hint">
                            <i class="fas fa-info-circle me-1"></i>
                            {{ __('Click "Add Option Group" to start adding variations (e.g. Color, Size, Material).') }}
                        </p>

                    </div>
                </div>

                {{-- Description --}}
                <div class="section-card">
                    <div class="section-title"><div class="title-left"><i class="fas fa-align-left"></i> {{ __('Full Description') }}</div></div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Full Description (EN)') }}</label>
                            <textarea name="details" class="form-control summernote">{{ old('details') }}</textarea>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">{{ __('Full Description (AR)') }}</label>
                            <textarea name="details_ar" class="form-control summernote" dir="rtl">{{ old('details_ar') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Trendyol Features --}}
                <div class="section-card">
                    <div class="section-title">
                        <div class="title-left"><i class="fas fa-star text-warning"></i> {{ __('Trendyol Custom Layout Features') }}</div>
                    </div>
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
                            <div id="highlighted-features-section-variation">
                                <div class="d-flex mb-2">
                                    <div class="flex-grow-1 me-2 mr-2">
                                        <input type="text" class="form-control" name="highlight_labels[]" placeholder="{{ __('Feature Label (e.g. Ingredients)') }}">
                                    </div>
                                    <div class="flex-grow-1 me-2 mr-2">
                                        <input type="text" class="form-control" name="highlight_values[]" placeholder="{{ __('Feature Value (e.g. Citrus)') }}">
                                    </div>
                                    <div class="flex-btn">
                                        <button type="button" class="btn btn-success add-highlight-feature-variation"><i class="fa fa-plus"></i></button>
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
                    <div class="section-title"><div class="title-left"><i class="fas fa-image"></i> {{ __('Main Product Image') }}</div></div>
                    <div class="section-body">
                        <label for="vp-main-photo" class="img-preview-box w-100" id="vp-photo-box">
                            <img id="vp-photo-preview" src="" alt="preview">
                            <div id="vp-photo-placeholder">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                <p class="mb-0 text-muted small">{{ __('Default image shown before variant selected') }}</p>
                            </div>
                        </label>
                        <input type="file" name="photo" id="vp-main-photo" class="d-none" accept="image/*">
                        <p class="text-muted small mt-2 mb-0">{{ __('Optional — each variation can have its own image.') }}</p>
                    </div>
                </div>

                {{-- Base Price --}}
                <div class="section-card">
                    <div class="section-title"><div class="title-left"><i class="fas fa-dollar-sign"></i> {{ __('Base Price') }}</div></div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Regular Price') }}<span class="required-star">*</span></label>
                            <div class="price-input-group">
                                <span class="currency-label">{{ $curr->icon ?? '$' }}</span>
                                <input type="number" name="regular_price" class="form-control" step="0.01" min="0" placeholder="0.00" value="{{ old('regular_price') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Sale Price') }}</label>
                            <div class="price-input-group">
                                <span class="currency-label">{{ $curr->icon ?? '$' }}</span>
                                <input type="number" name="sale_price" class="form-control" step="0.01" min="0" placeholder="0.00" value="{{ old('sale_price') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Sale Start Date') }}</label>
                            <input type="datetime-local" name="sale_price_start_date" class="form-control" value="{{ old('sale_price_start_date') }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">{{ __('Sale End Date') }}</label>
                            <input type="datetime-local" name="sale_price_end_date" class="form-control" value="{{ old('sale_price_end_date') }}">
                        </div>
                        <p class="text-muted small mt-2 mb-0">{{ __('Each variation can override this price.') }}</p>
                    </div>
                </div>

                {{-- Category --}}
                <div class="section-card">
                    <div class="section-title"><div class="title-left"><i class="fas fa-folder"></i> {{ __('Category') }}</div></div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Category') }}<span class="required-star">*</span></label>
                            <select name="category_id" id="vp-cat_id" class="form-control select2" required>
                                <option value="">{{ __('Select Category') }}</option>
                                @foreach(\App\Models\Category::whereStatus(1)->get() as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-0" id="vp-subcat-wrap" style="display:none">
                            <label class="form-label">{{ __('Subcategory') }}</label>
                            <select name="subcategory_id" id="vp-subcat" class="form-control select2">
                                <option value="">{{ __('Select Subcategory') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Brand --}}
                <div class="section-card">
                    <div class="section-title"><div class="title-left"><i class="fas fa-trademark"></i> {{ __('Brand') }}</div></div>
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
                    <div class="section-title"><div class="title-left"><i class="fas fa-toggle-on"></i> {{ __('Status') }}</div></div>
                    <div class="section-body">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="vp-status" checked>
                            <label class="form-check-label fw-semibold" for="vp-status">{{ __('Active / Published') }}</label>
                        </div>
                    </div>
                </div>

                {{-- Meta SEO --}}
                <div class="section-card">
                    <div class="section-title"><div class="title-left"><i class="fas fa-search"></i> {{ __('SEO') }}</div></div>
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
                    <button type="submit" class="btn-submit-vp flex-grow-1">
                        <i class="fas fa-save me-2"></i> {{ __('Save Variation Product') }}
                    </button>
                    <a href="{{ route('back.item.index') }}" class="btn btn-outline-secondary px-4" style="border-radius:10px; font-weight:600">
                        {{ __('Cancel') }}
                    </a>
                </div>
            </div>
        </div>

    </form>
</div>

{{-- Hidden option row template (cloned via JS) --}}
<template id="option-row-tpl">
    <div class="option-row" data-opt-idx="IDX">
        <div>
            <span class="opt-label">{{ __('Option Name (EN)') }}</span>
            <input type="text" name="attributes[ATTR][options][IDX][name]" class="form-control form-control-sm" placeholder="{{ __('e.g. Red, XL...') }}" required>
            <input type="text" name="attributes[ATTR][options][IDX][name_ar]" class="form-control form-control-sm mt-1" dir="rtl" placeholder="الاسم بالعربي">
        </div>
        <div>
            <span class="opt-label">{{ __('Extra Price') }}</span>
            <input type="number" name="attributes[ATTR][options][IDX][price]" class="form-control form-control-sm" step="0.01" min="0" placeholder="0.00">
        </div>
        <div class="stock-cell">
            <span class="opt-label">{{ __('Stock') }}</span>
            <input type="number" name="attributes[ATTR][options][IDX][stock]" class="form-control form-control-sm opt-stock-input" min="0" placeholder="∞">
            <small>{{ __('Leave empty = unlimited') }}</small>
        </div>
        <div style="text-align:center">
            <span class="opt-label">{{ __('Color') }}</span>
            <div class="option-color-swatch mx-auto" title="{{ __('Pick color') }}">
                <div class="color-dot" style="background:#e5e7eb"></div>
                <input type="color" name="attributes[ATTR][options][IDX][color]" class="opt-color-input" value="">
            </div>
        </div>
        <div style="text-align:center">
            <span class="opt-label">{{ __('Image') }}</span>
            <label class="opt-img-thumb mx-auto" title="{{ __('Upload variation image') }}">
                <img src="" alt="" class="opt-img-preview" style="display:none; width:40px; height:40px; object-fit:cover;">
                <span class="upload-icon"><i class="fas fa-camera"></i></span>
                <input type="file" name="opt_img_ATTR_IDX" class="d-none opt-img-file" accept="image/*">
            </label>
        </div>
        <div>
            <span class="opt-label">&nbsp;</span>
            <button type="button" class="btn-remove btn-remove-opt"><i class="fas fa-trash"></i></button>
        </div>
    </div>
</template>

{{-- Hidden attr-group template --}}
<template id="attr-group-tpl">
    <div class="attr-group-card" data-attr-idx="ATTR">
        <div class="attr-group-header">
            <div style="flex:1">
                <input type="text" name="attributes[ATTR][group_name]" class="attr-name-input" placeholder="{{ __('Group name, e.g. Color, Size...') }}" required>
                <input type="text" name="attributes[ATTR][group_name_ar]" class="form-control form-control-sm mt-1" dir="rtl" placeholder="اسم المجموعة بالعربي" style="max-width:250px; border:none; background:transparent; font-size:12px; color:#000000">
            </div>
            <button type="button" class="btn-remove btn-remove-group ms-3" title="{{ __('Remove group') }}"><i class="fas fa-times"></i></button>
        </div>
        <div class="attr-group-body">
            <div class="option-col-headers" style="display:grid; grid-template-columns:1fr 90px 90px 80px 60px 44px; gap:10px; margin-bottom:8px; padding:0 2px;">
                <small class="text-muted fw-bold">{{ __('Option') }}</small>
                <small class="text-muted fw-bold">{{ __('Price') }}</small>
                <small class="text-muted fw-bold">{{ __('Qty') }}</small>
                <small class="text-muted fw-bold" style="text-align:center">{{ __('Color') }}</small>
                <small class="text-muted fw-bold" style="text-align:center">{{ __('Image') }}</small>
                <small></small>
            </div>
            <div class="options-list"></div>
            <button type="button" class="btn-add-option mt-2">
                <i class="fas fa-plus me-2"></i> {{ __('Add Option') }}
            </button>
        </div>
    </div>
</template>
@endsection

@section('scripts')
<script>
$(document).ready(function(){

    var attrIdx  = 0;  // group counter
    var optCounters = {}; // { attrIdx: optCount }

    // ── Image Preview ──
    $('#vp-main-photo').on('change', function(){
        var file = this.files[0];
        if(file){
            var r = new FileReader();
            r.onload = function(e){ $('#vp-photo-preview').attr('src',e.target.result).show(); $('#vp-photo-placeholder').hide(); };
            r.readAsDataURL(file);
        }
    });

    // ── Category → Subcategory ──
    $('#vp-cat_id').on('change', function(){
        var catId = $(this).val();
        if(catId){
            $.get('{{ route('back.get.subcategory') }}', {category_id: catId}, function(res){
                var opts = '<option value="">{{ __('Select Subcategory') }}</option>';
                if(res.data && res.data.length){
                    $.each(res.data, function(i,sub){ opts += '<option value="'+sub.id+'">'+sub.name+'</option>'; });
                    $('#vp-subcat-wrap').slideDown();
                } else { $('#vp-subcat-wrap').slideUp(); }
                $('#vp-subcat').html(opts);
            });
        } else { $('#vp-subcat-wrap').slideUp(); }
    });

    // ── Restore old attributes if validation failed ──
    var oldAttrs = @json(old('attributes'));
    if(oldAttrs && Object.keys(oldAttrs).length > 0){
        $.each(oldAttrs, function(i, attr){
            if(attr.group_name){
                var opts = [];
                if(attr.options){
                    $.each(attr.options, function(j, opt){
                        opts.push(opt);
                    });
                }
                addGroup(attr.group_name, attr.group_name_ar || '', opts);
            }
        });
    }

    // ── Add Attr Group ──
    $('#btn-add-attr-group').on('click', function(){ 
        addGroup(); 
        updateGeneratorUI();
    });

    function addGroup(name, nameAr, options){
        var aIdx = attrIdx++;
        optCounters[aIdx] = 0;

        var tplHtml = document.getElementById('attr-group-tpl').innerHTML.replace(/ATTR/g, aIdx);
        var $group = $(tplHtml);
        $('#attr-groups-container').append($group);
        $('#empty-attr-hint').hide();

        if(name){ $group.find('.attr-name-input').val(name); }
        if(nameAr){ $group.find('input[dir=rtl]').val(nameAr); }

        // Add default options if provided
        if(options && options.length){
            options.forEach(function(opt){ addOption($group, aIdx, opt); });
        } else {
            addOption($group, aIdx); // Start with one empty option
        }
        
        // Bind change event to name input to update UI
        $group.find('.attr-name-input').on('input change', function() {
            updateGeneratorUI();
        });
    }

    function addOption($group, aIdx, prefill){
        var oIdx = optCounters[aIdx]++;
        var tplHtml = document.getElementById('option-row-tpl').innerHTML
            .replace(/ATTR/g, aIdx)
            .replace(/IDX/g, oIdx);
        var $row = $(tplHtml);

        if(prefill){
            if(prefill.name){ $row.find('input[name*="[name]"]').first().val(prefill.name); }
            if(prefill.name_ar){ $row.find('input[name*="[name_ar]"]').first().val(prefill.name_ar); }
            if(prefill.price){ $row.find('input[name*="[price]"]').first().val(prefill.price); }
            if(prefill.stock !== undefined && prefill.stock !== null){ $row.find('input[name*="[stock]"]').first().val(prefill.stock); }
            if(prefill.color){ updateColorSwatch($row, prefill.color); }
        }

        $group.find('.options-list').append($row);
        bindRowEvents($row);
    }

    function bindRowEvents($row){
        // Color picker → update swatch
        $row.find('.opt-color-input').on('input change', function(){
            updateColorSwatch($row.closest('.option-row'), this.value);
        });

        // Image file → show thumbnail preview
        $row.find('.opt-img-file').on('change', function(){
            var file = this.files[0];
            if(file){
                var r = new FileReader();
                var $thumb = $(this).closest('.opt-img-thumb');
                r.onload = function(e){
                    $thumb.find('.opt-img-preview').attr('src',e.target.result).show();
                    $thumb.find('.upload-icon').hide();
                };
                r.readAsDataURL(file);
            }
        });

        // Remove option
        $row.find('.btn-remove-opt').on('click', function(){
            $row.remove();
        });
    }

    function updateColorSwatch($row, hex){
        $row.find('.color-dot').css('background', hex || '#e5e7eb');
        $row.find('.opt-color-input').val(hex);
    }

    // ── Add Option Button (inside group) ──
    $(document).on('click', '.btn-add-option', function(){
        var $group = $(this).closest('.attr-group-card');
        var aIdx   = parseInt($group.data('attr-idx'));
        addOption($group, aIdx);
    });

    // ── Remove Group ──
    $(document).on('click', '.btn-remove-group', function(){
        $(this).closest('.attr-group-card').remove();
        if($('#attr-groups-container').children().length === 0){
            $('#empty-attr-hint').show();
        }
        updateGeneratorUI();
    });

    // ── Quick-add from existing attribute groups ──
    $(document).on('click', '.quick-add-group', function(){
        var name    = $(this).data('name');
        var opts    = $(this).data('options'); // Now an array of objects
        addGroup(name, '', opts);
        updateGeneratorUI();
    });

    // ── Generator UI Logic ──
    function updateGeneratorUI() {
        var $groups = $('#attr-groups-container .attr-group-card');
        if ($groups.length > 1) {
            $('#variation-generator-ui').slideDown();
            var html = '';
            $groups.each(function() {
                 var name = $(this).find('.attr-name-input').val() || '{{ __('Unnamed Group') }}';
                 var id = $(this).data('attr-idx');
                 html += '<div class="gen-group-item d-flex align-items-center gap-2">' +
                             '<input class="form-check-input gen-group-check" type="checkbox" value="' + id + '" id="gen-check-' + id + '">' +
                             '<label class="form-check-label small fw-bold mb-0 cursor-pointer" for="gen-check-' + id + '">' + name + '</label>' +
                         '</div>';
             });
             $('#gen-groups-list').html(html);
        } else {
            $('#variation-generator-ui').slideUp();
        }
    }

    $('#btn-clear-gen').on('click', function() {
        $('#variation-generator-ui').slideUp();
    });

    $('#btn-generate-variations').on('click', function() {
        var selectedIndices = [];
        $('.gen-group-check:checked').each(function() {
            selectedIndices.push(parseInt($(this).val()));
        });

        if (selectedIndices.length < 2) {
            alert('{{ __('Please select at least 2 groups to generate combinations.') }}');
            return;
        }

        // Get all options for selected groups
        var groupsData = [];
        selectedIndices.forEach(function(idx) {
            var $group = $('.attr-group-card[data-attr-idx="' + idx + '"]');
            var groupName = $group.find('.attr-name-input').val();
            var options = [];
            $group.find('.option-row').each(function() {
                options.push({
                    name: $(this).find('input[name*="[name]"]').val(),
                    name_ar: $(this).find('input[name*="[name_ar]"]').val(),
                    color: $(this).find('.opt-color-input').val()
                });
            });
            groupsData.push({ name: groupName, options: options });
        });

        // Perform Cartesian Product (Cross Join)
        function cartesian(args) {
            var r = [], max = args.length - 1;
            function helper(arr, i) {
                for (var j = 0, l = args[i].options.length; j < l; j++) {
                    var a = arr.slice(); 
                    a.push({
                        group: args[i].name,
                        option: args[i].options[j]
                    });
                    if (i == max) r.push(a);
                    else helper(a, i + 1);
                }
            }
            helper([], 0);
            return r;
        }

        var combinations = cartesian(groupsData);
        
        if (confirm('{{ __('This will generate') }} ' + combinations.length + ' {{ __('variations. Continue?') }}')) {
            // Create a new "Generated Variations" group
            var combinedName = groupsData.map(g => g.name).join(' x ');
            var combinedOpts = combinations.map(function(c) {
                return {
                    name: c.map(o => o.option.name).join(' / '),
                    name_ar: c.map(o => o.option.name_ar || o.option.name).join(' / '),
                    color: c.find(o => o.option.color)?.option.color || ''
                };
            });
            
            addGroup(combinedName, '', combinedOpts);
            $('#variation-generator-ui').slideUp();
        }
    });

    // ── Summernote ──
    if($('.summernote').length){
        $('.summernote').summernote({height:180, toolbar:[['style',['bold','italic','underline']],['insert',['link']],['para',['ul','ol']]]});
    }

    // ── Tagify ──
    if(document.getElementById('vp-tags')){
        new Tagify(document.getElementById('vp-tags'));
    }

    // Trendyol Highlighted Features dynamic add/remove
    $(document).on('click', '.add-highlight-feature-variation', function(){
        $('#highlighted-features-section-variation').append(
            '<div class="d-flex mb-2">' +
                '<div class="flex-grow-1 me-2 mr-2">' +
                    '<input type="text" class="form-control" name="highlight_labels[]" placeholder="{{ __('Feature Label (e.g. Ingredients)') }}">' +
                '</div>' +
                '<div class="flex-grow-1 me-2 mr-2">' +
                    '<input type="text" class="form-control" name="highlight_values[]" placeholder="{{ __('Feature Value (e.g. Citrus)') }}">' +
                '</div>' +
                '<div class="flex-btn">' +
                    '<button type="button" class="btn btn-danger remove-highlight-feature-variation"><i class="fa fa-minus"></i></button>' +
                '</div>' +
            '</div>'
        );
    });
    $(document).on('click', '.remove-highlight-feature-variation', function(){
        $(this).closest('.d-flex').remove();
    });

});
</script>
@endsection
