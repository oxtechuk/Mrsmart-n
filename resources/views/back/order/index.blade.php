@extends('master.back')

@section('styles')
<link rel="stylesheet" href="{{asset('assets/back/css/datepicker.css')}}">
<style>
    /* ======================================================
       ORDERS PAGE — PREMIUM REDESIGN
    ====================================================== */

    /* --- Stats Bar --- */
    .orders-stats-bar {
        display: flex;
        gap: 16px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }
    .stat-pill {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 14px;
        padding: 14px 20px;
        flex: 1;
        min-width: 150px;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        cursor: pointer;
        text-decoration: none;
    }
    .stat-pill:hover {
        border-color: var(--primary-color);
        box-shadow: 0 4px 16px rgba(223,80,31,0.1);
        transform: translateY(-2px);
        text-decoration: none;
    }
    .stat-pill.active {
        border-color: var(--primary-color);
        background: linear-gradient(135deg, #df501f, #ff7043);
        box-shadow: 0 6px 20px rgba(223,80,31,0.3);
    }
    .stat-pill .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .stat-pill .stat-info .label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #9ca3af;
        line-height: 1;
    }
    .stat-pill.active .stat-info .label { color: rgba(255,255,255,0.75); }
    .stat-pill .stat-info .value {
        font-size: 22px;
        font-weight: 800;
        color: #111827;
        line-height: 1.2;
        margin-top: 2px;
    }
    .stat-pill.active .stat-info .value { color: #fff; }

    /* Pill colors */
    .stat-pill-all    .stat-icon { background: rgba(107,114,128,0.12); color: #6b7280; }
    .stat-pill-pending .stat-icon { background: rgba(245,158,11,0.12); color: #f59e0b; }
    .stat-pill-progress .stat-icon { background: rgba(59,130,246,0.12); color: #3b82f6; }
    .stat-pill-delivered .stat-icon { background: rgba(34,197,94,0.12); color: #22c55e; }
    .stat-pill-canceled .stat-icon { background: rgba(239,68,68,0.12); color: #ef4444; }
    .stat-pill-returned .stat-icon { background: rgba(168,85,247,0.12); color: #a855f7; }

    /* --- Page Header --- */
    .orders-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .orders-page-header h2 {
        font-size: 24px;
        font-weight: 800;
        color: #111827;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .orders-page-header h2 .icon-box {
        width: 44px; height: 44px;
        background: linear-gradient(135deg, #df501f, #ff7043);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(223,80,31,0.3);
    }
    .header-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .btn-export {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-export:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(223,80,31,0.1);
    }
    .btn-delete-bulk {
        background: #fff;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        color: #ef4444;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-delete-bulk:hover {
        background: #fef2f2;
        border-color: #ef4444;
    }

    /* --- Filter Card --- */
    .filter-card {
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .filter-card label {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: block;
    }
    .filter-card .form-control {
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        font-size: 14px;
        padding: 10px 14px;
        height: auto;
    }
    .filter-card .btn-filter {
        background: linear-gradient(135deg, #df501f, #ff7043);
        border: none;
        border-radius: 10px;
        padding: 10px 24px;
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(223,80,31,0.25);
        transition: all 0.2s;
        cursor: pointer;
    }
    .filter-card .btn-filter:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(223,80,31,0.35); }
    .filter-card .btn-reset {
        background: #f3f4f6;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 600;
        color: #6b7280;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .filter-card .btn-reset:hover { background: #e5e7eb; color: #374151; text-decoration: none; }

    /* --- Table Card --- */
    .orders-table-card {
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .orders-table-card .table {
        margin-bottom: 0;
    }
    .orders-table-card thead th {
        background: #fafafa !important;
        color: #6b7280 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 14px 20px !important;
        border-bottom: 1px solid #f0f0f0 !important;
        border-top: none !important;
        white-space: nowrap;
    }
    .orders-table-card tbody td {
        padding: 16px 20px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f9fafb !important;
        font-size: 14px;
        color: #374151;
        background: #fff;
    }
    .orders-table-card tbody tr:last-child td { border-bottom: none !important; }
    .orders-table-card tbody tr:hover td { background: #fafafa !important; }

    /* Order ID badge */
    .order-id-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(223,80,31,0.08);
        color: var(--primary-color);
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    /* Customer info */
    .customer-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .customer-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #df501f, #ff7043);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .customer-name { font-weight: 600; color: #111827; font-size: 14px; }

    /* Amount */
    .amount-tag {
        font-weight: 700;
        font-size: 15px;
        color: #111827;
    }

    /* Status Badges */
    .status-dropdown-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .status-dropdown-btn::after { display: none; }
    .status-dropdown-btn .dot {
        width: 7px; height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* Payment status */
    .payment-paid   { background: rgba(34,197,94,0.12) !important;  color: #16a34a !important; }
    .payment-unpaid { background: rgba(239,68,68,0.12) !important;  color: #dc2626 !important; }
    .payment-paid .dot   { background: #16a34a; }
    .payment-unpaid .dot { background: #dc2626; }

    /* Order status */
    .os-pending    { background: rgba(245,158,11,0.12) !important; color: #b45309 !important; }
    .os-in-progress{ background: rgba(59,130,246,0.12) !important;  color: #1d4ed8 !important; }
    .os-delivered  { background: rgba(34,197,94,0.12) !important;  color: #16a34a !important; }
    .os-canceled   { background: rgba(239,68,68,0.12) !important;  color: #dc2626 !important; }
    .os-returned   { background: rgba(168,85,247,0.12) !important; color: #7e22ce !important; }
    .os-pending .dot     { background: #b45309; }
    .os-in-progress .dot { background: #1d4ed8; }
    .os-delivered .dot   { background: #16a34a; }
    .os-canceled .dot    { background: #dc2626; }
    .os-returned .dot    { background: #7e22ce; }

    /* Dropdown menus for statuses */
    .status-dropdown-menu {
        border: 1px solid #f0f0f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.12) !important;
        padding: 8px !important;
        min-width: 160px;
        overflow: hidden;
    }
    .status-dropdown-menu .dropdown-item {
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        padding: 9px 14px !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        color: #374151 !important;
    }
    .status-dropdown-menu .dropdown-item:hover {
        background: #f3f4f6 !important;
    }
    .status-dropdown-menu .dropdown-item .menu-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* Action Buttons */
    .action-btn {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        border: none;
        transition: all 0.2s;
        text-decoration: none;
        flex-shrink: 0;
    }
    .btn-view-action  { background: rgba(59,130,246,0.1);  color: #3b82f6; }
    .btn-edit-action  { background: rgba(245,158,11,0.1);  color: #f59e0b; }
    .btn-del-action   { background: rgba(239,68,68,0.1);   color: #ef4444; }
    .btn-print-action { background: rgba(107,114,128,0.1); color: #6b7280; }
    .action-btn:hover { transform: scale(1.15); text-decoration: none; }
    .btn-view-action:hover  { background: rgba(59,130,246,0.2);  color: #3b82f6; }
    .btn-edit-action:hover  { background: rgba(245,158,11,0.2);  color: #f59e0b; }
    .btn-del-action:hover   { background: rgba(239,68,68,0.2);   color: #ef4444; }
    .btn-print-action:hover { background: rgba(107,114,128,0.2); color: #6b7280; }

    .actions-cell { display: flex; gap: 6px; align-items: center; }

    /* Checkbox styling */
    .form-check-input-custom {
        width: 17px; height: 17px;
        border-radius: 5px;
        border: 2px solid #d1d5db;
        cursor: pointer;
        accent-color: var(--primary-color);
    }

    /* Empty state */
    .empty-orders {
        text-align: center;
        padding: 60px 30px;
    }
    .empty-orders .empty-icon {
        width: 80px; height: 80px;
        background: #f3f4f6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 30px;
        color: #9ca3af;
    }

    /* Modal redesign */
    .modal-content {
        border-radius: 20px !important;
        border: none !important;
        box-shadow: 0 25px 60px rgba(0,0,0,0.15) !important;
        overflow: hidden;
    }
    .modal-header {
        background: linear-gradient(135deg,#df501f,#ff7043);
        border: none !important;
        padding: 20px 28px !important;
    }
    .modal-header .modal-title { color: #fff; font-weight: 700; font-size: 17px; }
    .modal-header .close { color: #fff; opacity: 0.85; font-size: 24px; }
    .modal-body { padding: 28px !important; font-size: 15px; color: #374151; line-height: 1.6; }
    .modal-footer { border-top: 1px solid #f0f0f0 !important; padding: 16px 24px !important; gap: 10px; display: flex; }
    .modal-footer .btn { border-radius: 10px !important; padding: 10px 22px !important; font-weight: 700 !important; font-size: 14px; }

    /* Pagination override */
    .pagination { padding: 20px 20px 10px; justify-content: center; }
    .page-item .page-link {
        border: 1px solid #e5e7eb;
        border-radius: 8px !important;
        margin: 0 3px;
        color: #374151;
        font-weight: 600;
        font-size: 13px;
        padding: 7px 14px;
    }
    .page-item.active .page-link {
        background: linear-gradient(135deg, #df501f, #ff7043) !important;
        border-color: transparent !important;
        color: #fff;
        box-shadow: 0 4px 10px rgba(223,80,31,0.3);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .orders-stats-bar { flex-direction: row; }
        .stat-pill { min-width: calc(50% - 8px); }
        .orders-page-header { flex-direction: column; align-items: flex-start; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">

    {{-- ===== PAGE HEADER ===== --}}
    <div class="orders-page-header">
        <h2>
            <span class="icon-box"><i class="fas fa-shopping-bag"></i></span>
            {{ request()->input('type') ? request()->input('type') : __('All') }} {{ __('Orders') }}
        </h2>
        <div class="header-actions">
            <a href="{{ route('back.csv.order.export') }}" class="btn-export">
                <i class="fas fa-file-csv"></i> {{ __('Export CSV') }}
            </a>
            <form action="{{ route('back.bulk.delete') }}" method="get" id="bulk-delete-form" style="margin:0;">
                <input type="hidden" value="" name="ids[]" id="bulk_delete">
                <input type="hidden" value="orders" name="table">
                <button type="submit" class="btn-delete-bulk">
                    <i class="fas fa-trash-alt"></i> {{ __('Delete Selected') }}
                </button>
            </form>
        </div>
    </div>

    {{-- ===== STATS / STATUS FILTER BAR ===== --}}
    <div class="orders-stats-bar">
        <a href="{{ route('back.order.index') }}" class="stat-pill stat-pill-all {{ !request()->input('type') ? 'active' : '' }}">
            <span class="stat-icon"><i class="fas fa-layer-group"></i></span>
            <div class="stat-info">
                <div class="label">{{ __('All') }}</div>
                <div class="value">{{ $total ?? $datas->total() }}</div>
            </div>
        </a>
        <a href="{{ route('back.order.index', ['type' => 'Pending']) }}" class="stat-pill stat-pill-pending {{ request()->input('type') == 'Pending' ? 'active' : '' }}">
            <span class="stat-icon"><i class="fas fa-clock"></i></span>
            <div class="stat-info">
                <div class="label">{{ __('Pending') }}</div>
                <div class="value">{{ $pending_count ?? $datas->where('order_status','Pending')->count() }}</div>
            </div>
        </a>
        <a href="{{ route('back.order.index', ['type' => 'In Progress']) }}" class="stat-pill stat-pill-progress {{ request()->input('type') == 'In Progress' ? 'active' : '' }}">
            <span class="stat-icon"><i class="fas fa-spinner"></i></span>
            <div class="stat-info">
                <div class="label">{{ __('In Progress') }}</div>
                <div class="value">{{ $progress_count ?? 0 }}</div>
            </div>
        </a>
        <a href="{{ route('back.order.index', ['type' => 'Delivered']) }}" class="stat-pill stat-pill-delivered {{ request()->input('type') == 'Delivered' ? 'active' : '' }}">
            <span class="stat-icon"><i class="fas fa-check-circle"></i></span>
            <div class="stat-info">
                <div class="label">{{ __('Delivered') }}</div>
                <div class="value">{{ $delivered_count ?? 0 }}</div>
            </div>
        </a>
        <a href="{{ route('back.order.index', ['type' => 'Canceled']) }}" class="stat-pill stat-pill-canceled {{ request()->input('type') == 'Canceled' ? 'active' : '' }}">
            <span class="stat-icon"><i class="fas fa-times-circle"></i></span>
            <div class="stat-info">
                <div class="label">{{ __('Canceled') }}</div>
                <div class="value">{{ $canceled_count ?? 0 }}</div>
            </div>
        </a>
        <a href="{{ route('back.order.index', ['type' => 'Returned']) }}" class="stat-pill stat-pill-returned {{ request()->input('type') == 'Returned' ? 'active' : '' }}">
            <span class="stat-icon"><i class="fas fa-undo-alt"></i></span>
            <div class="stat-info">
                <div class="label">{{ __('Returned') }}</div>
                <div class="value">{{ $returned_count ?? 0 }}</div>
            </div>
        </a>
    </div>

    {{-- ===== DATE FILTER CARD ===== --}}
    <div class="filter-card">
        <form action="{{ route('back.order.index') }}" method="GET">
            <div class="row align-items-end g-3">
                <div class="col-md-4">
                    <label>{{ __('Start Date') }}</label>
                    <input type="text" name="start_date" id="datepicker" class="form-control datepicker"
                        placeholder="{{ __('e.g. 01/01/2025') }}"
                        value="{{ request()->input('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label>{{ __('End Date') }}</label>
                    <input type="text" name="end_date" id="datepicker1" class="form-control datepicker"
                        placeholder="{{ __('e.g. 31/12/2025') }}"
                        value="{{ request()->input('end_date') }}">
                </div>
                <div class="col-md-4">
                    <div style="display:flex; gap:10px; padding-top:8px;">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i> {{ __('Apply Filter') }}
                        </button>
                        <a href="{{ route('back.order.index') }}" class="btn-reset">
                            <i class="fas fa-times"></i> {{ __('Reset') }}
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- ===== ALERTS ===== --}}
    @include('alerts.alerts')

    {{-- ===== ORDERS TABLE ===== --}}
    <div class="orders-table-card">
        <div class="table-responsive">
            <table class="table" id="admin-table" width="100%">
                <thead>
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox" data-target="order-bulk-delete" class="form-check-input-custom bulk_all_delete">
                        </th>
                        <th>{{ __('Order ID') }}</th>
                        <th>{{ __('Customer') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Payment') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th style="text-align:right;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datas as $data)
                        @php
                            $billing  = json_decode(@$data->billing_info, true);
                            $fname    = $billing['bill_first_name'] ?? 'N/A';
                            $lname    = $billing['bill_last_name'] ?? '';
                            $fullname = trim($fname . ' ' . $lname);
                            $initial  = strtoupper(substr($fname, 0, 1));

                            $osClass = match($data->order_status) {
                                'Pending'     => 'os-pending',
                                'In Progress' => 'os-in-progress',
                                'Delivered'   => 'os-delivered',
                                'Canceled'    => 'os-canceled',
                                'Returned'    => 'os-returned',
                                default       => 'os-pending',
                            };
                        @endphp
                        <tr id="order-bulk-delete">
                            <td>
                                <input type="checkbox" class="form-check-input-custom bulk-item" value="{{ $data->id }}">
                            </td>
                            <td>
                                <span class="order-id-badge">
                                    <i class="fas fa-hashtag" style="font-size:10px;"></i>
                                    {{ $data->transaction_number }}
                                </span>
                            </td>
                            <td>
                                <div class="customer-cell">
                                    <div class="customer-avatar">{{ $initial }}</div>
                                    <div class="customer-name">{{ $fullname }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="amount-tag">
                                    @if ($setting->currency_direction == 1)
                                        {{ $data->currency_sign }}{{ PriceHelper::OrderTotal($data) }}
                                    @else
                                        {{ PriceHelper::OrderTotal($data) }}{{ $data->currency_sign }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="status-dropdown-btn {{ $data->payment_status == 'Paid' ? 'payment-paid' : 'payment-unpaid' }} dropdown-toggle"
                                        type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="dot"></span>
                                        {{ $data->payment_status == 'Paid' ? __('Paid') : __('Unpaid') }}
                                        <i class="fas fa-chevron-down" style="font-size:9px;margin-left:3px;"></i>
                                    </button>
                                    <div class="dropdown-menu status-dropdown-menu animated--fade-in">
                                        <a class="dropdown-item" data-toggle="modal" data-target="#statusModal" href="javascript:;"
                                            data-href="{{ route('back.order.status', [$data->id, 'payment_status', 'Paid']) }}">
                                            <span class="menu-dot" style="background:#16a34a;"></span> {{ __('Paid') }}
                                        </a>
                                        <a class="dropdown-item" data-toggle="modal" data-target="#statusModal" href="javascript:;"
                                            data-href="{{ route('back.order.status', [$data->id, 'payment_status', 'Unpaid']) }}">
                                            <span class="menu-dot" style="background:#dc2626;"></span> {{ __('Unpaid') }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="status-dropdown-btn {{ $osClass }} dropdown-toggle"
                                        type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="dot"></span>
                                        {{ __($data->order_status) }}
                                        <i class="fas fa-chevron-down" style="font-size:9px;margin-left:3px;"></i>
                                    </button>
                                    <div class="dropdown-menu status-dropdown-menu animated--fade-in">
                                        <a class="dropdown-item" data-toggle="modal" data-target="#statusModal" href="javascript:;"
                                            data-href="{{ route('back.order.status', [$data->id, 'order_status', 'Pending']) }}">
                                            <span class="menu-dot" style="background:#b45309;"></span> {{ __('Pending') }}
                                        </a>
                                        <a class="dropdown-item" data-toggle="modal" data-target="#statusModal" href="javascript:;"
                                            data-href="{{ route('back.order.status', [$data->id, 'order_status', 'In Progress']) }}">
                                            <span class="menu-dot" style="background:#1d4ed8;"></span> {{ __('In Progress') }}
                                        </a>
                                        <a class="dropdown-item" data-toggle="modal" data-target="#statusModal" href="javascript:;"
                                            data-href="{{ route('back.order.status', [$data->id, 'order_status', 'Delivered']) }}">
                                            <span class="menu-dot" style="background:#16a34a;"></span> {{ __('Delivered') }}
                                        </a>
                                        <a class="dropdown-item" data-toggle="modal" data-target="#statusModal" href="javascript:;"
                                            data-href="{{ route('back.order.status', [$data->id, 'order_status', 'Canceled']) }}">
                                            <span class="menu-dot" style="background:#dc2626;"></span> {{ __('Canceled') }}
                                        </a>
                                        <a class="dropdown-item" data-toggle="modal" data-target="#statusModal" href="javascript:;"
                                            data-href="{{ route('back.order.status', [$data->id, 'order_status', 'Returned']) }}">
                                            <span class="menu-dot" style="background:#7e22ce;"></span> {{ __('Returned') }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="color:#9ca3af; font-size:13px;">
                                    {{ $data->created_at ? $data->created_at->format('d M Y') : '—' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions-cell" style="justify-content:flex-end;">
                                    <a class="action-btn btn-view-action" href="{{ route('back.order.invoice', $data->id) }}" title="{{ __('View Invoice') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a class="action-btn btn-print-action" href="{{ route('back.order.print', $data->id) }}" target="_blank" title="{{ __('Print') }}">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a class="action-btn btn-edit-action" href="{{ route('back.order.edit', $data->id) }}" title="{{ __('Edit') }}">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a class="action-btn btn-del-action" data-toggle="modal" data-target="#confirm-delete" href="javascript:;"
                                        data-href="{{ route('back.order.delete', $data->id) }}" title="{{ __('Delete') }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-orders">
                                    <div class="empty-icon"><i class="fas fa-shopping-bag"></i></div>
                                    <h5 style="font-weight:700; color:#374151; margin-bottom:8px;">{{ __('No Orders Found') }}</h5>
                                    <p style="color:#9ca3af; font-size:14px;">{{ __('No orders match your current filters. Try adjusting your search.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($datas->hasPages())
        <div class="d-flex justify-content-center py-3">
            {{ $datas->links() }}
        </div>
        @endif
    </div>

</div><!-- /container-fluid -->


{{-- ======== STATUS MODAL ======== --}}
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-sync-alt mr-2"></i> {{ __('Update Status') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="color:#fff; font-size:22px;">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div style="display:flex; align-items:flex-start; gap:16px;">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(245,158,11,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-question-circle" style="color:#f59e0b;font-size:22px;"></i>
                    </div>
                    <div>
                        <p style="font-weight:700;color:#111827;margin-bottom:6px;font-size:16px;">{{ __('Confirm Status Update') }}</p>
                        <p style="color:#6b7280;margin:0;font-size:14px;">{{ __('You are about to update the status of this order. Do you want to proceed?') }}</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal" style="color:#6b7280;">{{ __('Cancel') }}</button>
                <a href="" class="btn btn-ok btn-primary" style="background:linear-gradient(135deg,#df501f,#ff7043)!important;border:none!important;">
                    <i class="fas fa-check mr-1"></i> {{ __('Yes, Update') }}
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ======== DELETE MODAL ======== --}}
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#dc2626,#ef4444);">
                <h5 class="modal-title"><i class="fas fa-trash-alt mr-2"></i> {{ __('Confirm Delete') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="color:#fff; font-size:22px;">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div style="display:flex; align-items:flex-start; gap:16px;">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-exclamation-triangle" style="color:#ef4444;font-size:22px;"></i>
                    </div>
                    <div>
                        <p style="font-weight:700;color:#111827;margin-bottom:6px;font-size:16px;">{{ __('Delete This Order?') }}</p>
                        <p style="color:#6b7280;margin:0;font-size:14px;">{{ __('This action is irreversible. All data related to this order will be permanently deleted.') }}</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal" style="color:#6b7280;">{{ __('Cancel') }}</button>
                <form action="" class="d-inline btn-ok" method="POST" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="background:linear-gradient(135deg,#dc2626,#ef4444)!important;border:none!important;">
                        <i class="fas fa-trash-alt mr-1"></i> {{ __('Yes, Delete') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
