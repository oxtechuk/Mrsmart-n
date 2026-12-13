@extends('master.back')

@section('style')
<style>
    /* ======================================================
       ORDER INVOICE — PREMIUM REDESIGN
    ====================================================== */

    body { background: #f1f5f9 !important; }

    .inv-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .inv-page-header h2 {
        font-size: 22px;
        font-weight: 800;
        color: #111827;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .inv-page-header h2 .icon-box {
        width: 44px; height: 44px;
        background: linear-gradient(135deg, #df501f, #ff7043);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 18px;
        box-shadow: 0 4px 12px rgba(223,80,31,0.3);
    }
    .inv-header-actions { display: flex; gap: 10px; }
    .btn-back-inv {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        display: flex; align-items: center; gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-back-inv:hover { border-color: #aaa; color: #111; text-decoration: none; }
    .btn-print-inv {
        background: linear-gradient(135deg, #df501f, #ff7043);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        display: flex; align-items: center; gap: 8px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(223,80,31,0.3);
        transition: all 0.2s;
    }
    .btn-print-inv:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 6px 16px rgba(223,80,31,0.4); text-decoration: none; }

    /* --- Summary Pills (top) --- */
    .inv-summary-pills {
        display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap;
    }
    .inv-pill {
        flex: 1; min-width: 160px;
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 14px;
        padding: 16px 20px;
        display: flex; align-items: center; gap: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .inv-pill-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .inv-pill-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #9ca3af; }
    .inv-pill-value { font-size: 18px; font-weight: 800; color: #111827; margin-top: 2px; }

    /* --- Main Invoice Card --- */
    .inv-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #f0f0f0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    /* Header stripe */
    .inv-header-stripe {
        background: url('{{ asset('storage/images/invoice.jpg.jpeg') }}');
        padding: 36px 40px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 20px;
    }
    .inv-brand { display: flex; flex-direction: column; gap: 10px; }
    .inv-brand img { max-height: 120px; }
    .inv-brand-name { color: rgba(255,255,255,0.6); font-size: 12px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }

    .inv-header-right { text-align: right; }
    .inv-number {
        font-size: 28px;
        font-weight: 900;
        color: #fff;
        letter-spacing: -1px;
        margin-bottom: 6px;
    }
    .inv-number span { color: #ffffffff; }
    .inv-date { font-size: 13px; color: rgba(255,255,255,0.6); margin-bottom: 12px; }
    .inv-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .inv-status-paid   { background: #dcfce7; color: #15803d; }
    .inv-status-unpaid { background: #fee2e2; color: #b91c1c; }
    .inv-order-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        margin-left: 8px;
    }
    .os-Pending    { background: rgba(245,158,11,0.2);  color: #fbbf24; }
    .os-In.Progress{ background: rgba(59,130,246,0.2);  color: #60a5fa; }
    .os-Delivered  { background: rgba(34,197,94,0.2);   color: #4ade80; }
    .os-Canceled   { background: rgba(239,68,68,0.2);   color: #f87171; }
    .os-Returned   { background: rgba(168,85,247,0.2);  color: #c084fc; }

    /* Timeline Track */
    .inv-track-wrap { padding: 24px 40px; background: #fafafa; border-bottom: 1px solid #f0f0f0; }
    .inv-track { display: flex; align-items: center; gap: 0; }
    .inv-track-step {
        display: flex; flex-direction: column; align-items: center; flex: 1; position: relative;
    }
    .inv-track-step:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 16px;
        left: calc(50% + 16px);
        right: calc(-50% + 16px);
        height: 2px;
        background: #e5e7eb;
        z-index: 0;
    }
    .inv-track-step.done:not(:last-child)::after { background: #df501f; }
    .inv-track-icon {
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px;
        background: #e5e7eb; color: #9ca3af;
        border: 2px solid #e5e7eb;
        position: relative; z-index: 1;
        transition: all 0.3s;
    }
    .inv-track-step.done .inv-track-icon { background: #df501f; color: #fff; border-color: #df501f; box-shadow: 0 0 0 4px rgba(223,80,31,0.15); }
    .inv-track-step.current .inv-track-icon { background: #fff; color: #df501f; border-color: #df501f; box-shadow: 0 0 0 4px rgba(223,80,31,0.15); }
    .inv-track-label { font-size: 10px; font-weight: 700; color: #9ca3af; margin-top: 6px; text-align: center; }
    .inv-track-step.done .inv-track-label, .inv-track-step.current .inv-track-label { color: #df501f; }

    /* Body Area */
    .inv-body { padding: 36px 40px; }

    /* Info cards row */
    .inv-info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 36px;
    }
    @media (max-width: 768px) { .inv-info-grid { grid-template-columns: 1fr; } }

    .inv-info-card {
        border: 1px solid #f0f0f0;
        border-radius: 14px;
        padding: 20px;
        background: #fff;
        transition: all 0.2s;
    }
    .inv-info-card:hover { border-color: #df501f; box-shadow: 0 4px 12px rgba(223,80,31,0.08); }
    .inv-info-card-title {
        display: flex; align-items: center; gap: 8px;
        font-size: 11px; font-weight: 800; text-transform: uppercase;
        letter-spacing: 0.8px; color: #9ca3af;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f9fafb;
    }
    .inv-info-card-title i { color: #df501f; font-size: 13px; }
    .inv-info-row { font-size: 13px; color: #374151; margin-bottom: 5px; line-height: 1.6; }
    .inv-info-row strong { color: #111827; }

    /* Product table */
    .inv-table-wrap { border: 1px solid #f0f0f0; border-radius: 14px; overflow: hidden; margin-bottom: 24px; }
    .inv-table { width: 100%; border-collapse: collapse; margin: 0; }
    .inv-table thead th {
        background: #fafafa;
        font-size: 11px; font-weight: 800;
        text-transform: uppercase; letter-spacing: 0.8px;
        color: #6b7280;
        padding: 14px 20px;
        border-bottom: 1px solid #f0f0f0;
    }
    .inv-table tbody td {
        padding: 16px 20px;
        border-bottom: 1px solid #f9fafb;
        font-size: 14px; color: #374151;
        vertical-align: middle;
    }
    .inv-table tbody tr:last-child td { border-bottom: none; }
    .inv-table tbody tr:hover td { background: #fafafa; }

    .inv-product-img {
        width: 48px; height: 48px;
        border-radius: 10px;
        object-fit: contain;
        background: #f9fafb;
        border: 1px solid #f0f0f0;
        margin-right: 12px;
    }
    .inv-product-name { font-weight: 700; color: #111827; font-size: 14px; }
    .inv-attr-tag {
        display: inline-block;
        background: #f3f4f6;
        color: #6b7280;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        margin-right: 4px;
        margin-top: 4px;
        border: 1px solid #e5e7eb;
    }
    .inv-qty-badge {
        display: inline-flex;
        align-items: center; justify-content: center;
        width: 32px; height: 32px;
        border-radius: 8px;
        background: rgba(223,80,31,0.1);
        color: #df501f;
        font-weight: 800;
        font-size: 14px;
    }
    .inv-price { font-weight: 800; color: #111827; font-size: 15px; }

    /* Totals panel */
    .inv-totals-panel {
        display: flex;
        justify-content: flex-end;
        margin-top: 8px;
    }
    .inv-totals-box {
        width: 100%;
        max-width: 380px;
        background: #fafafa;
        border: 1px solid #f0f0f0;
        border-radius: 16px;
        overflow: hidden;
    }
    .inv-totals-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 20px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
        color: #6b7280;
    }
    .inv-totals-row strong { color: #374151; }
    .inv-totals-row.discount { color: #ef4444; }
    .inv-totals-row.discount strong { color: #ef4444; }
    .inv-grand-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 20px;
        background: linear-gradient(135deg, #df501f, #ff7043);
    }
    .inv-grand-total span:first-child { font-size: 14px; font-weight: 700; color: rgba(255,255,255,0.85); }
    .inv-grand-total span:last-child { font-size: 22px; font-weight: 900; color: #fff; }

    /* Footer note */
    .inv-footer-note {
        margin-top: 36px;
        padding-top: 28px;
        border-top: 1px solid #f0f0f0;
        text-align: center;
    }
    .inv-thank-you {
        font-size: 22px; font-weight: 900; color: #111827; margin-bottom: 8px;
    }
    .inv-thank-you span { color: #df501f; }
    .inv-footer-note p { font-size: 13px; color: #9ca3af; margin: 0; }
    .inv-footer-domain {
        display: inline-flex; align-items: center; gap: 6px;
        margin-top: 12px;
        background: #f3f4f6;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 12px; font-weight: 700; color: #374151;
    }

    @media print {
        .inv-page-header, .mob-tab-bar, .mobile-bottom-nav, .sidebar, .main-header,
        .btn-back-inv, .btn-print-inv, .inv-summary-pills { display: none !important; }
        body { background: #fff !important; }
        .inv-card { box-shadow: none !important; border: none !important; border-radius: 0 !important; }
        .main-panel { margin-left: 0 !important; }
        .inv-header-stripe { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .inv-grand-total { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
@endsection

@section('content')
@php
    $state   = $order->state ? json_decode($order->state, true) : [];
    $bill    = json_decode($order->billing_info, true);
    $ship    = json_decode($order->shipping_info, true);
    $cart    = json_decode($order->cart, true);

    $subtotal = 0;
    foreach($cart as $item) $subtotal += ($item['main_price'] + $item['attribute_price']) * $item['qty'];

    $discount_data = json_decode($order->discount, true);
    $shipping_data = json_decode($order->shipping, true);

    // Track steps
    $steps = ['Pending','In Progress','Delivered'];
    $canceled = in_array($order->order_status, ['Canceled','Returned']);
    $currentStep = array_search($order->order_status, $steps);
@endphp

<div class="container-fluid">

    {{-- ===== PAGE HEADER ===== --}}
    <div class="inv-page-header">
        <h2>
            <span class="icon-box"><i class="fas fa-file-invoice"></i></span>
            {{ __('Order Invoice') }}
            <span style="font-size:14px; color:#9ca3af; font-weight:500;">#{{ $order->transaction_number }}</span>
        </h2>
        <div class="inv-header-actions">
            <a href="{{ route('back.order.index') }}" class="btn-back-inv">
                <i class="fas fa-arrow-left"></i> {{ __('Back') }}
            </a>
            <a href="{{ route('back.order.print', $order->id) }}" target="_blank" class="btn-print-inv">
                <i class="fas fa-print"></i> {{ __('Print Invoice') }}
            </a>
        </div>
    </div>

    {{-- ===== SUMMARY PILLS ===== --}}
    <div class="inv-summary-pills">
        <div class="inv-pill">
            <div class="inv-pill-icon" style="background:rgba(223,80,31,0.1); color:#df501f;">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div>
                <div class="inv-pill-label">{{ __('Total Items') }}</div>
                <div class="inv-pill-value">{{ count($cart) }}</div>
            </div>
        </div>
        <div class="inv-pill">
            <div class="inv-pill-icon" style="background:rgba(59,130,246,0.1); color:#3b82f6;">
                <i class="fas fa-credit-card"></i>
            </div>
            <div>
                <div class="inv-pill-label">{{ __('Payment') }}</div>
                <div class="inv-pill-value" style="font-size:13px; margin-top:4px;">{{ $order->payment_method }}</div>
            </div>
        </div>
        <div class="inv-pill">
            <div class="inv-pill-icon" style="background:{{ $order->payment_status=='Paid' ? 'rgba(34,197,94,0.1)' : 'rgba(239,68,68,0.1)' }}; color:{{ $order->payment_status=='Paid' ? '#22c55e' : '#ef4444' }};">
                <i class="fas fa-{{ $order->payment_status=='Paid' ? 'check-circle' : 'clock' }}"></i>
            </div>
            <div>
                <div class="inv-pill-label">{{ __('Payment Status') }}</div>
                <div class="inv-pill-value" style="font-size:14px; color:{{ $order->payment_status=='Paid' ? '#22c55e' : '#ef4444' }};">
                    {{ __($order->payment_status) }}
                </div>
            </div>
        </div>
        <div class="inv-pill">
            <div class="inv-pill-icon" style="background:rgba(111,114,128,0.1); color:#6b7280;">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <div class="inv-pill-label">{{ __('Order Date') }}</div>
                <div class="inv-pill-value" style="font-size:14px;">{{ $order->created_at->format('d M Y') }}</div>
            </div>
        </div>
        <div class="inv-pill">
            <div class="inv-pill-icon" style="background:rgba(223,80,31,0.1); color:#df501f;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div>
                <div class="inv-pill-label">{{ __('Grand Total') }}</div>
                <div class="inv-pill-value" style="color:#df501f;">
                    @if ($setting->currency_direction == 1)
                        {{ $order->currency_sign }}{{ PriceHelper::OrderTotal($order) }}
                    @else
                        {{ PriceHelper::OrderTotal($order) }}{{ $order->currency_sign }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===== MAIN INVOICE CARD ===== --}}
    <div class="inv-card">

        {{-- Header Stripe --}}
        <div class="inv-header-stripe">
            <div class="inv-brand">
                <img src="{{ url('storage/images/' . $setting->logo) }}" alt="{{ $setting->title }}">
                <span class="inv-brand-name">{{ $setting->title }}</span>
            </div>
            <div class="inv-header-right">
                <div class="inv-number">
                    <span style="color: #ffffffff; font-size:16px;">INVOICE </span>
                    <span>#{{ $order->transaction_number }}</span>
                </div>
                <div class="inv-date">
                    <i class="fas fa-calendar-alt mr-1" style="color:rgba(255,255,255,0.4);"></i>
                    {{ $order->created_at->format('d F Y') }}
                </div>
                <div>
                    @if($order->payment_status == 'Paid')
                        <span class="inv-status-badge inv-status-paid">
                            <i class="fas fa-check-circle"></i> {{ __('Paid') }}
                        </span>
                    @else
                        <span class="inv-status-badge inv-status-unpaid">
                            <i class="fas fa-clock"></i> {{ __('Unpaid') }}
                        </span>
                    @endif
                    @php
                        $osColorMap = [
                            'Pending'     => 'rgba(245,158,11,0.25)',
                            'In Progress' => 'rgba(59,130,246,0.25)',
                            'Delivered'   => 'rgba(34,197,94,0.25)',
                            'Canceled'    => 'rgba(239,68,68,0.25)',
                            'Returned'    => 'rgba(168,85,247,0.25)',
                        ];
                        $osTextMap = [
                            'Pending'     => '#fbbf24',
                            'In Progress' => '#60a5fa',
                            'Delivered'   => '#4ade80',
                            'Canceled'    => '#f87171',
                            'Returned'    => '#c084fc',
                        ];
                        $osBg   = $osColorMap[$order->order_status]  ?? 'rgba(255,255,255,0.1)';
                        $osText = $osTextMap[$order->order_status]    ?? '#fff';
                    @endphp
                    <span class="inv-order-status" style="background:{{ $osBg }}; color:{{ $osText }};">
                        {{ __($order->order_status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Order Progress Track --}}
        @if(!$canceled)
        <div class="inv-track-wrap">
            <div class="inv-track">
                @foreach([
                    ['icon'=>'fa-box', 'label'=>__('Placed')],
                    ['icon'=>'fa-clock','label'=>__('Pending')],
                    ['icon'=>'fa-spinner','label'=>__('Processing')],
                    ['icon'=>'fa-truck','label'=>__('Shipped')],
                    ['icon'=>'fa-check-circle','label'=>__('Delivered')],
                ] as $i => $step)
                    @php
                        $stepDone = false;
                        if($i == 0) $stepDone = true; // always placed
                        if($i == 1 && in_array($order->order_status, ['Pending','In Progress','Delivered'])) $stepDone = true;
                        if($i == 2 && in_array($order->order_status, ['In Progress','Delivered'])) $stepDone = true;
                        if($i == 3 && $order->order_status == 'Delivered') $stepDone = true;
                        if($i == 4 && $order->order_status == 'Delivered') $stepDone = true;
                    @endphp
                    <div class="inv-track-step {{ $stepDone ? 'done' : '' }}">
                        <div class="inv-track-icon">
                            <i class="fas {{ $step['icon'] }}"></i>
                        </div>
                        <div class="inv-track-label">{{ $step['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="inv-track-wrap" style="background:#fff5f5;">
            <div style="display:flex; align-items:center; gap:10px; color:#ef4444;">
                <i class="fas fa-times-circle" style="font-size:20px;"></i>
                <span style="font-weight:700; font-size:14px;">
                    {{ __('This order has been') }} <strong>{{ __($order->order_status) }}</strong>
                </span>
            </div>
        </div>
        @endif

        {{-- Body --}}
        <div class="inv-body">

            {{-- 3-column info grid --}}
            <div class="inv-info-grid">
                {{-- Payment Info --}}
                <div class="inv-info-card">
                    <div class="inv-info-card-title">
                        <i class="fas fa-credit-card"></i> {{ __('Payment Info') }}
                    </div>
                    <div class="inv-info-row"><strong>{{ __('Method:') }}</strong> {{ $order->payment_method }}</div>
                    @if($order->txnid)
                    <div class="inv-info-row" style="word-break:break-all;">
                        <strong>{{ __('Txn ID:') }}</strong>
                        <span style="font-size:12px; color:#6b7280;">{{ $order->txnid }}</span>
                    </div>
                    @endif
                    <div class="inv-info-row">
                        <strong>{{ __('Status:') }}</strong>
                        <span style="color:{{ $order->payment_status=='Paid' ? '#22c55e' : '#ef4444' }}; font-weight:700;">
                            {{ __($order->payment_status) }}
                        </span>
                    </div>
                </div>

                {{-- Billing Address --}}
                <div class="inv-info-card">
                    <div class="inv-info-card-title">
                        <i class="fas fa-file-invoice"></i> {{ __('Billing Address') }}
                    </div>
                    <div class="inv-info-row"><strong>{{ $bill['bill_first_name'] }} {{ $bill['bill_last_name'] }}</strong></div>
                    <div class="inv-info-row">{{ $bill['bill_email'] }}</div>
                    <div class="inv-info-row">{{ $bill['bill_phone'] }}</div>
                    <div class="inv-info-row" style="color:#6b7280; font-size:13px;">
                        {{ $bill['bill_address1'] }}{{ isset($bill['bill_address2']) ? ', '.$bill['bill_address2'] : '' }}<br>
                        {{ $bill['bill_city'] }}{{ isset($state['name']) ? ', '.$state['name'] : '' }} {{ $bill['bill_zip'] ?? '' }}<br>
                        {{ $bill['bill_country'] }}
                    </div>
                </div>

                {{-- Shipping Address --}}
                <div class="inv-info-card">
                    <div class="inv-info-card-title">
                        <i class="fas fa-truck"></i> {{ __('Shipping Address') }}
                    </div>
                    <div class="inv-info-row"><strong>{{ $ship['ship_first_name'] }} {{ $ship['ship_last_name'] }}</strong></div>
                    <div class="inv-info-row">{{ $ship['ship_email'] }}</div>
                    <div class="inv-info-row">{{ $ship['ship_phone'] }}</div>
                    <div class="inv-info-row" style="color:#6b7280; font-size:13px;">
                        {{ $ship['ship_address1'] }}{{ isset($ship['ship_address2']) ? ', '.$ship['ship_address2'] : '' }}<br>
                        {{ $ship['ship_city'] }}{{ isset($state['name']) ? ', '.$state['name'] : '' }} {{ $ship['ship_zip'] ?? '' }}<br>
                        {{ $ship['ship_country'] }}
                    </div>
                </div>
            </div>

            {{-- Products Table --}}
            <div style="font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.8px; color:#9ca3af; margin-bottom:12px;">
                {{ __('Ordered Items') }}
            </div>
            <div class="inv-table-wrap">
                <table class="inv-table">
                    <thead>
                        <tr>
                            <th>{{ __('Product') }}</th>
                            <th style="text-align:center;">{{ __('Qty') }}</th>
                            <th style="text-align:center;">{{ __('Unit Price') }}</th>
                            <th style="text-align:right;">{{ __('Total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $item)
                            @php $unit_price = $item['main_price'] + $item['attribute_price']; @endphp
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:flex-start; gap:12px;">
                                        @if(isset($item['photo']) && $item['photo'])
                                            <img src="{{ url('storage/images/'.$item['photo']) }}" class="inv-product-img" alt="">
                                        @else
                                            <div class="inv-product-img d-flex align-items-center justify-content-center" style="color:#d1d5db;">
                                                <i class="fas fa-box"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="inv-product-name">{{ $item['name'] }}</div>
                                            @if (isset($item['attribute']['names']))
                                                <div style="margin-top:5px;">
                                                    @foreach ($item['attribute']['names'] as $index => $name)
                                                        <span class="inv-attr-tag">{{ $name }}: {{ $item['attribute']['option_name'][$index] }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align:center;">
                                    <span class="inv-qty-badge">{{ $item['qty'] }}</span>
                                </td>
                                <td style="text-align:center; font-size:14px; color:#6b7280; font-weight:600;">
                                    @if ($setting->currency_direction == 1)
                                        {{ $order->currency_sign }}{{ round($unit_price * $order->currency_value, 2) }}
                                    @else
                                        {{ round($unit_price * $order->currency_value, 2) }}{{ $order->currency_sign }}
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    <span class="inv-price">
                                        @if ($setting->currency_direction == 1)
                                            {{ $order->currency_sign }}{{ round(($unit_price * $item['qty']) * $order->currency_value, 2) }}
                                        @else
                                            {{ round(($unit_price * $item['qty']) * $order->currency_value, 2) }}{{ $order->currency_sign }}
                                        @endif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Totals Panel --}}
            <div class="inv-totals-panel">
                <div class="inv-totals-box">
                    <div class="inv-totals-row">
                        <span>{{ __('Subtotal') }}</span>
                        <strong>
                            @if ($setting->currency_direction == 1)
                                {{ $order->currency_sign }}{{ round($subtotal * $order->currency_value, 2) }}
                            @else
                                {{ round($subtotal * $order->currency_value, 2) }}{{ $order->currency_sign }}
                            @endif
                        </strong>
                    </div>

                    @if ($order->tax != 0)
                    <div class="inv-totals-row">
                        <span>{{ __('Tax') }}</span>
                        <strong>
                            @if ($setting->currency_direction == 1)
                                {{ $order->currency_sign }}{{ round($order->tax * $order->currency_value, 2) }}
                            @else
                                {{ round($order->tax * $order->currency_value, 2) }}{{ $order->currency_sign }}
                            @endif
                        </strong>
                    </div>
                    @endif

                    @if ($discount_data)
                    <div class="inv-totals-row discount">
                        <span><i class="fas fa-tag mr-1"></i> {{ __('Discount') }} ({{ $discount_data['code']['code_name'] ?? '' }})</span>
                        <strong>
                            -@if ($setting->currency_direction == 1)
                                {{ $order->currency_sign }}{{ round($discount_data['discount'] * $order->currency_value, 2) }}
                            @else
                                {{ round($discount_data['discount'] * $order->currency_value, 2) }}{{ $order->currency_sign }}
                            @endif
                        </strong>
                    </div>
                    @endif

                    @if ($shipping_data)
                    <div class="inv-totals-row">
                        <span><i class="fas fa-truck mr-1" style="color:#9ca3af;"></i> {{ __('Shipping') }}</span>
                        <strong>
                            @if ($setting->currency_direction == 1)
                                {{ $order->currency_sign }}{{ round($shipping_data['price'] * $order->currency_value, 2) }}
                            @else
                                {{ round($shipping_data['price'] * $order->currency_value, 2) }}{{ $order->currency_sign }}
                            @endif
                        </strong>
                    </div>
                    @endif

                    <div class="inv-grand-total">
                        <span>{{ __('Grand Total') }}</span>
                        <span>
                            @if ($setting->currency_direction == 1)
                                {{ $order->currency_sign }}{{ PriceHelper::OrderTotal($order) }}
                            @else
                                {{ PriceHelper::OrderTotal($order) }}{{ $order->currency_sign }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            {{-- Footer Note --}}
            <div class="inv-footer-note">
                <div class="inv-thank-you">🎉 {{ __('Thank') }} <span>{{ __('You!') }}</span></div>
                <p>{{ __('Thank you for shopping with us! If you have any questions about this invoice, please contact our support team.') }}</p>
                <div class="inv-footer-domain">
                    <i class="fas fa-globe" style="color:#df501f;"></i>
                    {{ request()->getHost() }}
                </div>
            </div>

        </div>{{-- /inv-body --}}
    </div>{{-- /inv-card --}}

</div>
@endsection
