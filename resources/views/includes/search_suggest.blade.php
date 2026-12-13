<div class="suggestion-header">{{ __('Related results') }}</div>
<div class="suggestion-item-list">
    @if($suggested_brands->count() > 0 || $suggested_models->count() > 0)
        @foreach($suggested_brands as $brand)
            <a class="suggestion-list-item" href="{{ route('front.shop', ['brand_id' => $brand->id]) }}">
                <span class="item-text"><i class="fas fa-search me-2 opacity-50"></i> {{ $brand->name }}</span>
            </a>
        @endforeach
        
        @foreach($suggested_models as $model)
            <a class="suggestion-list-item" href="{{ route('front.shop', ['brand_id' => $model->brand_id, 'car_model_id' => $model->id]) }}">
                <span class="item-text"><i class="fas fa-search me-2 opacity-50"></i> {{ $model->brand->name }} {{ $model->name }}</span>
            </a>
        @endforeach
    @endif

    @foreach ($items as $item)
        <a class="suggestion-list-item" href="{{route('front.product', $item->slug)}}">
            <span class="item-text">{{ $item->name }}</span>
            <div class="ms-auto d-flex align-items-center">
                <span class="small text-primary fw-bold me-3">{{ PriceHelper::grandCurrencyPrice($item) }}</span>
                <img class="item-image" src="{{url('/storage/images/' . $item->thumbnail)}}" alt="{{ $item->name }}">
            </div>
        </a>
    @endforeach
</div>

@if($items->count() > 0)
    <a href="{{ route('front.shop', ['search' => $search]) }}" class="search-view-all-btn">
        {{ __('View all results for') }} "{{ $search }}"
    </a>
@elseif($suggested_brands->count() == 0 && $suggested_models->count() == 0)
    <div class="p-5 text-center text-muted small">
        <i class="fas fa-search-minus d-block mb-3 opacity-25" style="font-size: 30px;"></i>
        {{ __('No results found for') }} "{{ $search }}"
    </div>
@endif
