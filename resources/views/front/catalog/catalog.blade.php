<div class="row g-3 {{ $checkType == 'grid6' ? 'view-grid6' : '' }}" id="main_div">
    @if($items->count() > 0)
        @if ($checkType != 'list')
            @php
                $columnClass = 'col-xl-3 col-lg-4 col-md-6 col-6'; // Default Grid (4 columns)
                if ($checkType == 'grid6') {
                    $columnClass = 'col-xl-4 col-lg-4 col-md-6 col-12';
                }
            @endphp
            @foreach ($items as $item)
                <div class="{{ $columnClass }}">
                    <article class="product__card precision-product-card h-100 bg-white">
                        <div class="product__card--thumbnail">
                            <a class="product__card--thumbnail__link display-block" href="{{ route('front.product', $item->slug) }}">
                                <img class="product__card--thumbnail__img product__primary--img lazy"
                                    data-src="{{ $item->thumbnail ? url('/storage/images/' . $item->thumbnail) : url('/storage/images/placeholder.png') }}"
                                    alt="{{ $item->name }}">
                                <img class="product__card--thumbnail__img product__secondary--img lazy"
                                    data-src="{{ $item->photo ? url('/storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}"
                                    alt="{{ $item->name }}">
                            </a>

                            @if($item->previous_price > $item->discount_price)
                                <span class="product__badge">{{ PriceHelper::DiscountPercentage($item) }}</span>
                            @endif

                            <ul class="product__card--action d-flex align-items-center justify-content-center">
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn" title="View Product"
                                        href="{{ route('front.product', $item->slug) }}">
                                        <i class="far fa-eye"></i>
                                    </a>
                                </li>
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn product_compare" title="Compare" href="javascript:;"
                                        data-target="{{ route('fornt.compare.product', $item->id) }}">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                </li>
                                <li class="product__card--action__list">
                                    <a class="product__card--action__btn wishlist_store" title="Wishlist"
                                        href="{{ route('user.wishlist.store', $item->id) }}">
                                        <i class="far fa-heart"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="product__card--content p-3 text-start">
                            <span class="text-muted small text-uppercase mb-1 d-block"
                                style="font-size: 10px; letter-spacing: 1px;">{{ $item->category->name }}</span>
                            <h3 class="product__card--title mb-2" style="min-height: 42px; max-height: 42px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><a
                                    href="{{ route('front.product', $item->slug) }}" class="text-dark font-weight-bold"
                                    style="font-size: 18px; line-height: 21px;">{{ $item->name }}</a></h3>
                            <div class="product__card--price mb-3">
                                <span
                                    class="current__price text-dark font-weight-black h6">{{ PriceHelper::grandCurrencyPrice($item) }}</span>
                                @if($item->previous_price > $item->discount_price)
                                    <span
                                        class="old__price text-muted text-decoration-line-through x-small ms-1">{{ PriceHelper::setPreviousPrice($item->previous_price) }}</span>
                                @endif
                            </div>
                            <div class="product__card--footer">
                                @if ($item->item_type != 'affiliate')
                                    @if ($item->is_stock())
                                        <a class="product__card--btn primary__btn w-100 py-2 rounded-0 font-weight-bold add_to_single_cart"
                                            href="javascript:;" data-target="{{ $item->id }}">
                                            <i class="fas fa-shopping-cart me-2"></i> {{ __('Add to cart') }}
                                        </a>
                                    @else
                                        <a class="product__card--btn primary__btn w-100 py-2 rounded-0 font-weight-bold"
                                            href="{{route('front.product', $item->slug)}}">
                                            <i class="fas fa-info-circle me-2"></i> {{ __('Details') }}
                                        </a>
                                    @endif
                                @else
                                    <a class="product__card--btn primary__btn w-100 py-2 rounded-0 font-weight-bold"
                                        href="{{$item->affiliate_link}}" target="_blank">
                                        <i class="fas fa-external-link-alt me-2"></i> {{ __('Buy Now') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        @else
            @foreach ($items as $item)
                <div class="col-lg-12">
                    <article
                        class="product__card precision-product-card product__list h-100 bg-white d-flex align-items-center mb-3">
                        <div class="product__card--thumbnail" style="width: 280px; flex-shrink: 0;">
                            <a class="product__card--thumbnail__link display-block" href="{{ route('front.product', $item->slug) }}">
                                <img class="product__card--thumbnail__img product__primary--img lazy"
                                    data-src="{{ $item->thumbnail ? url('/storage/images/' . $item->thumbnail) : url('/storage/images/placeholder.png') }}"
                                    alt="{{ $item->name }}">
                                <img class="product__card--thumbnail__img product__secondary--img lazy"
                                    data-src="{{ $item->photo ? url('/storage/images/' . $item->photo) : url('/storage/images/placeholder.png') }}"
                                    alt="{{ $item->name }}">
                            </a>

                            @if($item->previous_price > $item->discount_price)
                                <span class="product__badge">{{ PriceHelper::DiscountPercentage($item) }}</span>
                            @endif
                        </div>

                        <div class="product__card--content p-3 text-start flex-grow-1">
                            <span class="text-muted small text-uppercase mb-1 d-block"
                                style="font-size: 10px; letter-spacing: 1px;">{{ $item->category->name }}</span>
                            <h3 class="product__card--title text-truncate-2 mb-2"><a href="{{ route('front.product', $item->slug) }}"
                                    class="text-dark font-weight-bold" style="font-size: 16px;">{{ $item->name }}</a></h3>

                            <div class="product__card--price mb-3">
                                <span
                                    class="current__price text-dark font-weight-black h5">{{ PriceHelper::grandCurrencyPrice($item) }}</span>
                                @if($item->previous_price > $item->discount_price)
                                    <span
                                        class="old__price text-muted text-decoration-line-through small ms-1">{{ PriceHelper::setPreviousPrice($item->previous_price) }}</span>
                                @endif
                            </div>

                            <p class="product__card--content__desc text-muted mb-4 small">
                                {{ Str::limit(strip_tags($item->sort_details), 150) }}
                            </p>

                            <div class="d-flex align-items-center gap-3">
                                @if ($item->item_type != 'affiliate')
                                    @if ($item->is_stock())
                                        <a class="product__card--btn primary__btn py-2 px-4 rounded-0 font-weight-bold add_to_single_cart"
                                            href="javascript:;" data-target="{{ $item->id }}">
                                            <i class="fas fa-shopping-cart me-2"></i> {{ __('Add to cart') }}
                                        </a>
                                    @else
                                        <a class="product__card--btn primary__btn py-2 px-4 rounded-0 font-weight-bold"
                                            href="{{route('front.product', $item->slug)}}">
                                            <i class="fas fa-info-circle me-2"></i> {{ __('Details') }}
                                        </a>
                                    @endif
                                @else
                                    <a class="product__card--btn primary__btn py-2 px-4 rounded-0 font-weight-bold"
                                        href="{{$item->affiliate_link}}" target="_blank">
                                        <i class="fas fa-external-link-alt me-2"></i> {{ __('Buy Now') }}
                                    </a>
                                @endif

                                <a class="product__card--action__btn wishlist_store border rounded-circle p-2 d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;" href="{{ route('user.wishlist.store', $item->id) }}"
                                    title="{{ __('Wishlist') }}">
                                    <i class="far fa-heart"></i>
                                </a>
                                <a class="product__card--action__btn product_compare border rounded-circle p-2 d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;" href="javascript:;"
                                    data-target="{{ route('fornt.compare.product', $item->id) }}" title="{{ __('Compare') }}">
                                    <i class="fas fa-sync-alt"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        @endif
    @else
        <div class="col-lg-12">
            <div class="card border-0 box-shadow-small rounded-lg">
                <div class="card-body text-center p-5">
                    <img class="mb-4" src="{{ url('/storage/images/no-product.png') }}" alt="No Product"
                        style="width: 150px; opacity: 0.5;">
                    <h4 class="h4 mb-2 font-weight-bold text-dark">{{ __('No Product Found') }}</h4>
                    <p class="text-muted">{{ __('Try adjusting your filters to find what you are looking for.') }}</p>
                    <a href="{{ route('front.shop') }}"
                        class="primary__btn px-5 py-2 rounded-pill mt-3">{{ __('Reset Filters') }}</a>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Pagination-->
<div class="row mt-30" id="item_pagination">
    <div class="col-lg-12 text-center">
        {{$items->links()}}
    </div>
</div>

<script type="text/javascript" src="{{asset('assets/front/js/catalog.js')}}"></script>
