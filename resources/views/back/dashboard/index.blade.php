@extends('master.back')

@section('styles')
<style>
    .dashboard-page {
        font-family: 'Nunito', sans-serif;
        color: #334155;
    }
    .page-inner {
        padding-top: 14px !important;
    }
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .dashboard-title {
        font-size: 22px;
        font-weight: 800;
        color: #1e293b;
        margin: 0;
    }
    .dashboard-subtitle {
        font-size: 13px;
        color: #64748b;
        margin-top: 2px;
    }

    /* Slim Welcome Strip */
    .welcome-banner {
        background: linear-gradient(135deg, #df501f 0%, #f97316 100%);
        border-radius: 16px;
        padding: 20px 26px;
        color: #fff;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(223, 80, 31, 0.18);
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -60%;
        right: -5%;
        width: 240px;
        height: 240px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        pointer-events: none;
    }
    .welcome-banner h2 {
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 4px;
    }
    .welcome-banner p {
        opacity: 0.92;
        font-size: 13.5px;
        margin-bottom: 12px;
    }
    .quick-action-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.18);
        color: #fff !important;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.2s ease, transform 0.2s ease;
        backdrop-filter: blur(4px);
    }
    .quick-action-pill:hover {
        background: rgba(255, 255, 255, 0.28);
        transform: translateY(-1px);
    }
    .sales-today-box {
        background: rgba(255, 255, 255, 0.16);
        border-radius: 14px;
        padding: 12px 20px;
        display: inline-block;
        text-align: center;
        min-width: 130px;
    }

    /* KPI Stat Cards */
    .stat-card-link {
        display: block;
        text-decoration: none !important;
        color: inherit;
    }
    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
        border: 1px solid #eef2f6;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        position: relative;
        height: calc(100% - 22px);
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.07);
        border-color: #e2e8f0;
    }
    .stat-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .stat-card .icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .stat-card.green .icon-box { background: rgba(16, 185, 129, 0.12); color: #10b981; }
    .stat-card.blue .icon-box { background: rgba(59, 130, 246, 0.12); color: #3b82f6; }
    .stat-card.purple .icon-box { background: rgba(139, 92, 246, 0.12); color: #8b5cf6; }
    .stat-card.orange .icon-box { background: rgba(223, 80, 31, 0.12); color: #df501f; }

    .stat-card h5 {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 6px;
    }
    .stat-card h2 {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 50px;
        background: #f1f5f9;
        color: #475569;
    }

    /* Chart & Stats Cards */
    .chart-card {
        background: #fff;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
        border: 1px solid #eef2f6;
        margin-bottom: 22px;
        height: calc(100% - 22px);
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }
    .chart-title {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
    }

    /* Order Status Breakdown */
    .status-row {
        margin-bottom: 12px;
    }
    .status-row:last-child {
        margin-bottom: 0;
    }
    .status-progress {
        height: 7px;
        border-radius: 10px;
        background: #f1f5f9;
        overflow: hidden;
    }

    /* Recent Orders Table */
    .table-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
        border: 1px solid #eef2f6;
        overflow: hidden;
        margin-bottom: 25px;
    }
    .table-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eef2f6;
        padding: 16px 22px;
    }
    .table-modern {
        margin-bottom: 0;
    }
    .table-modern thead th {
        background: #f8fafc !important;
        color: #64748b !important;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-top: none !important;
        border-bottom: 1px solid #eef2f6 !important;
        padding: 12px 20px !important;
    }
    .table-modern tbody td {
        padding: 14px 20px !important;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
    }
    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }
    .badge-modern {
        padding: 5px 11px;
        border-radius: 30px;
        font-size: 11.5px;
        font-weight: 700;
    }
    .badge-success-light { background: rgba(16, 185, 129, 0.12); color: #059669; }
    .badge-warning-light { background: rgba(245, 158, 11, 0.14); color: #d97706; }
    .badge-danger-light { background: rgba(239, 68, 68, 0.12); color: #dc2626; }
    .badge-info-light { background: rgba(59, 130, 246, 0.12); color: #2563eb; }
</style>
@endsection

@section('content')
@php
    $inProgressOrders = max(0, $totalOrders - $totalPendingOrders - $totalDeliveredOrders - $totalCanceledOrders);
    $orderBase = max(1, $totalOrders);
@endphp

<div class="dashboard-page container-fluid">

    @if(session()->has('multipledomain'))
        <div class="alert alert-danger" style="background-color: #FFE4E4; border-radius: 12px; margin-bottom: 20px;">
            <strong>Multiple Domain Detected:</strong>
            @foreach (session()->get('multipledomain') as $item)
                <p style="margin-bottom: 0px;color: #d32f2f;">{{ $item }}</p>
            @endforeach
        </div>
    @endif

    <!-- Header -->
    <div class="dashboard-header">
        <div>
            <h3 class="dashboard-title">{{ __('Dashboard Overview') }}</h3>
            <div class="dashboard-subtitle">{{ date('l, d M Y') }}</div>
        </div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <a href="{{ route('back.item.create.simple') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 font-weight-bold">
                <i class="fas fa-plus mr-1"></i> {{ __('Add Product') }}
            </a>
            <a href="{{ route('back.clear.homepage.cache') }}" class="btn btn-primary btn-sm rounded-pill px-3 font-weight-bold">
                <i class="fas fa-broom mr-1"></i> {{ __('Clear Homepage Cache') }}
            </a>
        </div>
    </div>

    @include('alerts.alerts')

    <!-- Slim Welcome Strip -->
    <div class="welcome-banner">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>{{ __('Welcome back, Admin!') }}</h2>
                <p>{{ __('Here is what is happening with your store today.') }}</p>
                <div class="d-flex flex-wrap" style="gap: 8px;">
                    <a href="{{ route('back.order.index') }}" class="quick-action-pill">
                        <i class="fas fa-shopping-bag"></i> {{ __('Manage Orders') }}
                    </a>
                    <a href="{{ route('back.item.index') }}" class="quick-action-pill">
                        <i class="fas fa-boxes"></i> {{ __('All Products') }}
                    </a>
                    <a href="{{ url('/') }}" target="_blank" class="quick-action-pill">
                        <i class="fas fa-external-link-alt"></i> {{ __('Visit Store') }}
                    </a>
                </div>
            </div>
            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <div class="sales-today-box">
                    <div style="font-size: 30px; font-weight: 800; line-height: 1.1;">{{ $totalTodayProductSale }}</div>
                    <div style="font-size: 12px; opacity: 0.9; margin-top: 4px;">{{ __('Sales Today') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('back.order.index') }}" class="stat-card-link">
                <div class="stat-card green">
                    <div class="stat-card-top">
                        <div class="icon-box"><i class="fas fa-wallet"></i></div>
                        <span class="stat-pill"><i class="fas fa-arrow-up text-success"></i> {{ __('Lifetime') }}</span>
                    </div>
                    <h5>{{ __('Total Revenue') }}</h5>
                    <h2>{{ $totalEarning }}</h2>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('back.order.index') }}" class="stat-card-link">
                <div class="stat-card blue">
                    <div class="stat-card-top">
                        <div class="icon-box"><i class="fas fa-shopping-bag"></i></div>
                        <span class="stat-pill">
                            <span class="text-warning font-weight-bold">{{ $totalPendingOrders }}</span> {{ __('Pending') }}
                        </span>
                    </div>
                    <h5>{{ __('Total Orders') }}</h5>
                    <h2>{{ $totalOrders }}</h2>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('back.item.index') }}" class="stat-card-link">
                <div class="stat-card purple">
                    <div class="stat-card-top">
                        <div class="icon-box"><i class="fas fa-box-open"></i></div>
                        <span class="stat-pill">{{ $totalCategory }} {{ __('Categories') }}</span>
                    </div>
                    <h5>{{ __('Products') }}</h5>
                    <h2>{{ $totalItems }}</h2>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card orange">
                <div class="stat-card-top">
                    <div class="icon-box"><i class="fas fa-users"></i></div>
                    <span class="stat-pill">{{ $totalSubscriber }} {{ __('Subscribers') }}</span>
                </div>
                <h5>{{ __('Customers') }}</h5>
                <h2>{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>

    <!-- Charts & Income Breakdown -->
    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">{{ __('Sales Analytics') }}</div>
                        <small class="text-muted">{{ __('Delivered orders over the last 30 days') }}</small>
                    </div>
                    <span class="badge badge-light border px-3 py-2" style="font-size: 12px;">{{ __('Last 30 Days') }}</span>
                </div>
                <div class="chart-container" style="height: 330px; position: relative;">
                    <canvas id="multipleLineChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="chart-card d-flex flex-column justify-content-between">
                <div>
                    <div class="chart-header">
                        <div class="chart-title">{{ __('Income Stats') }}</div>
                    </div>
                    <div class="stat-list">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <small class="text-muted d-block">{{ __('Today') }}</small>
                                <h4 class="font-weight-bold mb-0 text-success">{{ $totalTodayEarning }}</h4>
                            </div>
                            <div class="text-right">
                                <small class="text-muted d-block">{{ __('Sales') }}</small>
                                <span class="font-weight-bold">{{ $totalTodayProductSale }}</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <small class="text-muted d-block">{{ __('This Month') }}</small>
                                <h4 class="font-weight-bold mb-0 text-primary">{{ $totalMonthEarning }}</h4>
                            </div>
                            <div class="text-right">
                                <small class="text-muted d-block">{{ __('Sales') }}</small>
                                <span class="font-weight-bold">{{ $totalCurrentMonthProductSale }}</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <small class="text-muted d-block">{{ __('This Year') }}</small>
                                <h4 class="font-weight-bold mb-0 text-info">{{ $totalYearEarning }}</h4>
                            </div>
                            <div class="text-right">
                                <small class="text-muted d-block">{{ __('Sales') }}</small>
                                <span class="font-weight-bold">{{ $totalLatYearProductSale }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Status Breakdown -->
                <div class="pt-1">
                    <div class="font-weight-bold mb-3" style="font-size: 13px; color: #475569;">{{ __('Order Status Breakdown') }}</div>

                    <div class="status-row">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">{{ __('Pending') }}</span>
                            <span class="font-weight-bold">{{ $totalPendingOrders }}</span>
                        </div>
                        <div class="status-progress">
                            <div style="width: {{ round(($totalPendingOrders / $orderBase) * 100) }}%; height: 100%; background: #f59e0b;"></div>
                        </div>
                    </div>

                    <div class="status-row">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">{{ __('In Progress') }}</span>
                            <span class="font-weight-bold">{{ $inProgressOrders }}</span>
                        </div>
                        <div class="status-progress">
                            <div style="width: {{ round(($inProgressOrders / $orderBase) * 100) }}%; height: 100%; background: #3b82f6;"></div>
                        </div>
                    </div>

                    <div class="status-row">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">{{ __('Delivered') }}</span>
                            <span class="font-weight-bold">{{ $totalDeliveredOrders }}</span>
                        </div>
                        <div class="status-progress">
                            <div style="width: {{ round(($totalDeliveredOrders / $orderBase) * 100) }}%; height: 100%; background: #10b981;"></div>
                        </div>
                    </div>

                    <div class="status-row">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">{{ __('Canceled') }}</span>
                            <span class="font-weight-bold">{{ $totalCanceledOrders }}</span>
                        </div>
                        <div class="status-progress">
                            <div style="width: {{ round(($totalCanceledOrders / $orderBase) * 100) }}%; height: 100%; background: #ef4444;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="row">
        <div class="col-12">
            <div class="table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="chart-title">{{ __('Recent Orders') }}</div>
                    <a href="{{ route('back.order.index') }}" class="btn btn-sm btn-primary rounded-pill px-3">{{ __('View All') }}</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern" id="recent-orders">
                        <thead>
                            <tr>
                                <th>{{ __('Order ID') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Total') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($recentOrders->count() > 0)
                                @foreach($recentOrders as $data)
                                <tr>
                                    <td>
                                        <a href="{{ route('back.order.invoice', $data->id) }}" class="font-weight-bold text-dark">
                                            #{{ $data->transaction_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $data->user->displayName() }}</div>
                                        <small class="text-muted">{{ $data->user->email }}</small>
                                    </td>
                                    <td>{{ $data->created_at->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge badge-modern
                                            @if($data->order_status == 'Pending') badge-warning-light
                                            @elseif($data->order_status == 'In Progress') badge-info-light
                                            @elseif($data->order_status == 'Delivered') badge-success-light
                                            @else badge-danger-light @endif">
                                            {{ $data->order_status }}
                                        </span>
                                    </td>
                                    <td class="font-weight-bold">
                                        {{ $data->currency_sign }}{{ PriceHelper::OrderTotal($data) }}
                                    </td>
                                    <td>
                                        <a href="{{ route('back.order.invoice', $data->id) }}" class="btn btn-sm btn-light border" data-toggle="tooltip" title="{{ __('View Details') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-inbox text-muted mb-2" style="font-size: 28px; opacity: 0.4;"></i>
                                        <div class="text-muted font-weight-bold">{{ __('No Recent Orders') }}</div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    var multipleLineChart = document.getElementById('multipleLineChart').getContext('2d');
    var salesGradient = multipleLineChart.createLinearGradient(0, 0, 0, 300);
    salesGradient.addColorStop(0, 'rgba(223, 80, 31, 0.20)');
    salesGradient.addColorStop(1, 'rgba(223, 80, 31, 0.0)');

    new Chart(multipleLineChart, {
        type: 'line',
        data: {
            labels: [{!! $order_days !!}],
            datasets: [{
                label: "{{ __('Sales') }}",
                borderColor: "#df501f",
                pointBorderColor: "#fff",
                pointBackgroundColor: "#df501f",
                pointBorderWidth: 2,
                pointHoverRadius: 6,
                pointHoverBorderWidth: 2,
                pointRadius: 3,
                backgroundColor: salesGradient,
                fill: true,
                borderWidth: 2.5,
                tension: 0.35,
                data: [{!! $order_sales !!}]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            tooltips: {
                backgroundColor: '#1e293b',
                titleFontColor: '#fff',
                bodyFontColor: '#e2e8f0',
                bodySpacing: 4,
                xPadding: 12,
                yPadding: 10,
                cornerRadius: 8,
                mode: "nearest",
                intersect: false
            },
            scales: {
                yAxes: [{
                    gridLines: {
                        drawBorder: false,
                        color: 'rgba(15, 23, 42, 0.05)'
                    },
                    ticks: {
                        fontColor: "#94a3b8",
                        beginAtZero: true,
                        precision: 0,
                        suggestedMax: 5
                    }
                }],
                xAxes: [{
                    gridLines: {
                        display: false
                    },
                    ticks: {
                        fontColor: "#94a3b8",
                        maxTicksLimit: 8,
                        maxRotation: 0
                    }
                }]
            }
        }
    });
</script>
@endsection
