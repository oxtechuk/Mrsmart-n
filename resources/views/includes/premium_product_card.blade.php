<div class="premium-product-card">
    <div class="premium-product-thumb">
        {{-- Wishlist Button --}}
        <a href="{{ route('user.wishlist.store', $item->id) }}" class="wishlist-wishlist wishlist_store">
            <i class="far fa-heart"></i>
        </a>

        {{-- Sale Badge --}}
        @if($item->previous_price && $item->previous_price != 0)
            <div class="badge-on-sale">
                <i class="fas fa-bolt"></i> {{ __('ON SALE') }}
            </div>
        @endif

        {{-- Product Main Image --}}
        <a href="{{ route('front.product', $item->slug) }}">
            <img class="lazy" data-src="{{ asset('storage/images/' . $item->thumbnail) }}" alt="{{ $item->name }}">
        </a>

        {{-- Best Price Badge --}}
        <div class="badge-best-price">
            {{ __('BEST PRICE') }}
        </div>

        {{-- Dynamic Ribbon at bottom of image --}}
        @php
            $ribbons = [
                ['bg' => '#ff782c', 'icon' => 'fa-tag', 'text' => '3 AED off for 2+ items'],
                ['bg' => '#6c757d', 'icon' => 'fa-box-open', 'text' => 'Free shipping'],
                ['bg' => '#ffb300', 'icon' => 'fa-star', 'text' => '#2 Most viewed'],
                ['bg' => '#ffa000', 'icon' => 'fa-award', 'text' => '#1 Most viewed'],
            ];
            $ribbon = $ribbons[$item->id % 4]; 
        @endphp
        <div class="premium-card-ribbon" style="background: {{ $ribbon['bg'] }};">
            <i class="fas {{ $ribbon['icon'] }}"></i> {{ __($ribbon['text']) }}
        </div>
    </div>

    <div class="premium-product-info">
        <div class="premium-brand">{{ $item->brand ? $item->brand->name : 'Brand Name' }}</div>
        <h3 class="premium-title">
            <a href="{{ route('front.product', $item->slug) }}">{{ Str::limit($item->name, 45) }}</a>
        </h3>
        
        <div class="premium-rating">
            <span class="rating-val">{{ number_format($item->reviews->avg('rating') ?: 4.5, 1) }}</span>
            <div class="premium-stars">
                {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
            </div>
            <span class="rating-count">({{ $item->reviews->count() ?: rand(10, 2000) }})</span>
        </div>

        <div class="premium-price-box">
            @if ($item->previous_price != 0)
                <span class="price-discount-percent">-{{ PriceHelper::DiscountPercentage($item) }}</span>
            @endif
            <span class="price-current">{{ PriceHelper::grandCurrencyPrice($item) }}</span>
            @if ($item->previous_price != 0)
                <span class="price-old">{{ PriceHelper::setPreviousPrice($item->previous_price) }}</span>
            @endif
        </div>
    </div>
</div>
