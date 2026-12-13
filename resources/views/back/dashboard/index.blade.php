@extends('master.back')

@section('styles')
<style>
    /* Dashboard Redesign Custom CSS */
    .dashboard-page {
        font-family: 'Nunito', sans-serif;
        color: #444;
    }
    .page-inner {
        padding-top: 10px !important;
    }
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .dashboard-title {
        font-size: 24px;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }
    
    /* Stats Cards */
    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: none;
        transition: transform 0.2s;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    }
    .stat-card .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 15px;
        background: rgba(223, 80, 31, 0.1);
        color: #df501f;
    }
    .stat-card.green .icon-box { background: rgba(30, 194, 142, 0.1); color: #1ec28e; }
    .stat-card.blue .icon-box { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .stat-card.orange .icon-box { background: rgba(223, 80, 31, 0.1); color: #df501f; }
    .stat-card.purple .icon-box { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }

    .stat-card h5 {
        font-size: 14px;
        color: #8898aa;
        margin-bottom: 5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .stat-card h2 {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0;
    }
    .stat-card .trend {
        font-size: 12px;
        margin-top: 10px;
        display: inline-block;
        padding: 2px 8px;
        border-radius: 20px;
        background: #f3f4f6;
        color: #000000;
    }

    /* Main Chart Section */
    .chart-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }
    .chart-title {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
    }

    /* Modern Table */
    .table-card {
        background: #fff;
        border-radius: 16px;
        padding: 0;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        overflow: hidden;
    }
    .table-card .card-header {
        background: transparent;
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
    }
    .table-modern {
        width: 100%;
        margin-bottom: 0;
    }
    .table-modern th {
        background-color: #f9fafb;
        color: #000000;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 25px;
        border-bottom: 1px solid #f0f0f0;
        border-top: none;
    }
    .table-modern td {
        padding: 15px 25px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        color: #374151;
        font-size: 14px;
    }
    .table-modern tr:last-child td {
        border-bottom: none;
    }
    
    /* Status Badges */
    .badge-modern {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-success-light { background: rgba(30, 194, 142, 0.15); color: #1ec28e; }
    .badge-warning-light { background: rgba(249, 115, 22, 0.15); color: #f97316; }
    .badge-danger-light { background: rgba(239, 68, 68, 0.15); color: #ef4444; }
    .badge-info-light { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }

    .welcome-banner {
        background: linear-gradient(135deg, #df501f 0%, #ff7849 100%);
        border-radius: 16px;
        padding: 30px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }
    .welcome-banner h2 {
        font-weight: 800;
        margin-bottom: 10px;
    }
    .welcome-banner p {
        opacity: 0.9;
        font-size: 16px;
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
</style>
@endsection

@section('content')

<div class="dashboard-page container-fluid">

    @if(session()->has('multipledomain'))
        <div class="alert alert-danger" style="background-color: #FFE4E4; border-radius: 12px; margin-bottom: 20px;">
            <strong>Multiple Domain Detected:</strong>
            @foreach (session()->get('multipledomain') as $item)
                <p style="margin-bottom: 0px;color: #d32f2f;">{{ $item }}</p>
            @endforeach
        </div>
    @endif

    <div class="dashboard-header">
        <h3 class="dashboard-title">{{ __('Dashboard Overview') }}</h3>
        <a href="{{ route('back.clear.homepage.cache') }}" class="btn btn-primary btn-sm rounded-pill px-4">
            <i class="fas fa-broom mr-2"></i> {{ __('Clear Homepage Cache') }}
        </a>
    </div>

    @include('alerts.alerts')

    <!-- Welcome Banner / Highlight -->
    <div class="welcome-banner">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>{{ __('Welcome back, Admin!') }}</h2>
                <p>{{ __('Here is what is happening with your store today.') }}</p>
            </div>
            <div class="col-md-4 text-right">
                <h2 style="font-size: 36px;">{{ $totalTodayProductSale }}</h2>
                <p style="margin-bottom: 0;">{{ __('Sales Today') }}</p>
            </div>
        </div>
    </div>

    <!-- Stats Row 1 -->
    <div class="row">
        <!-- Total Earning -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card green">
                <div class="icon-box">
                    <i class="fas fa-wallet"></i>
                </div>
                <h5>{{ __('Total Revenue') }}</h5>
                <h2>{{ $totalEarning }}</h2>
                <div class="trend">
                    <i class="fas fa-arrow-up"></i> {{ __('Lifetime') }}
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card blue">
                <div class="icon-box">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h5>{{ __('Total Orders') }}</h5>
                <h2>{{ $totalOrders }}</h2>
                 <div class="trend">
                    <span class="text-primary">{{ $totalPendingOrders }}</span> {{ __('Pending') }}
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card purple">
                <div class="icon-box">
                    <i class="fas fa-box-open"></i>
                </div>
                <h5>{{ __('Products') }}</h5>
                <h2>{{ $totalItems }}</h2>
                <div class="trend">
                    {{ $totalCategory }} {{ __('Categories') }}
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card orange">
                <div class="icon-box">
                    <i class="fas fa-users"></i>
                </div>
                <h5>{{ __('Customers') }}</h5>
                <h2>{{ $totalUsers }}</h2>
                <div class="trend">
                    {{ $totalSubscriber }} {{ __('Subscribers') }}
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">{{__('Sales Analytics')}}</div>
                    <select class="form-control form-control-sm" style="width: 120px;">
                        <option>Last 30 Days</option>
                    </select>
                </div>
                <div class="chart-container" style="min-height: 350px;">
                    <canvas id="multipleLineChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-lg-5">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">{{__('Income Stats')}}</div>
                </div>
                <div class="stat-list">
                    <div class="stat-item d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <small class="text-muted d-block">{{ __('Today') }}</small>
                            <h4 class="font-weight-bold mb-0 text-success">{{$totalTodayEarning}}</h4>
                        </div>
                        <div class="text-right">
                             <small class="text-muted d-block">{{ __('Sales') }}</small>
                            <span class="font-weight-bold">{{ $totalTodayProductSale }}</span>
                        </div>
                    </div>
                    <div class="stat-item d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <small class="text-muted d-block">{{ __('This Month') }}</small>
                            <h4 class="font-weight-bold mb-0 text-primary">{{$totalMonthEarning}}</h4>
                        </div>
                         <div class="text-right">
                             <small class="text-muted d-block">{{ __('Sales') }}</small>
                            <span class="font-weight-bold">{{ $totalCurrentMonthProductSale }}</span>
                        </div>
                    </div>
                    <div class="stat-item d-flex justify-content-between mb-0">
                        <div>
                            <small class="text-muted d-block">{{ __('This Year') }}</small>
                            <h4 class="font-weight-bold mb-0 text-info">{{$totalYearEarning}}</h4>
                        </div>
                         <div class="text-right">
                             <small class="text-muted d-block">{{ __('Sales') }}</small>
                            <span class="font-weight-bold">{{ $totalLatYearProductSale }}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 chart-container" style="height: 180px;">
                     <!-- Mini Chart for earnings if needed, reusing the second chart for now in a smaller container or just list -->
                     <canvas id="multipleLineChart2"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="row">
        <div class="col-12">
            <div class="table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="chart-title">{{__('Recent Orders')}}</div>
                    <a href="{{ route('back.order.index') }}" class="btn btn-sm btn-primary">{{ __('View All') }}</a>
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
                                        <a href="{{route('back.order.invoice',$data->id)}}" class="font-weight-bold text-dark">
                                            #{{ $data->transaction_number}}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <!-- Avatar placeholder if needed -->
                                            <div>
                                                <div class="font-weight-bold">{{ $data->user->displayName()}}</div>
                                                <small class="text-muted">{{ $data->user->email }}</small>
                                            </div>
                                        </div>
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
                                        {{$data->currency_sign}}{{PriceHelper::OrderTotal($data)}}
                                    </td>
                                    <td>
                                        <a href="{{route('back.order.invoice',$data->id)}}" class="btn btn-sm btn-light" data-toggle="tooltip" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            @else 
                                <tr>
                                    <td colspan="6" class="text-center py-4">{{ __('No Recent Orders') }}</td>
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
    // Chart configurations
    var multipleLineChart = document.getElementById('multipleLineChart').getContext('2d');
    var multipleLineChart2 = document.getElementById('multipleLineChart2').getContext('2d');

    var myMultipleLineChart = new Chart(multipleLineChart, {
        type: 'line',
        data: {
            labels: [{!! $order_days !!}],
            datasets: [{
                label: "Sales",
                borderColor: "#df501f",
                pointBorderColor: "#fff",
                pointBackgroundColor: "#df501f",
                pointBorderWidth: 2,
                pointHoverRadius: 6,
                pointHoverBorderWidth: 2,
                pointRadius: 4,
                backgroundColor: 'rgba(223, 80, 31, 0.08)',
                fill: true,
                borderWidth: 3,
                tension: 0.4,
                data: [{!! $order_sales !!}]
            }]
        },
        options : {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            tooltips: {
                backgroundColor: '#fff',
                titleFontColor: '#333',
                bodyFontColor: '#666',
                bodySpacing: 4,
                xPadding: 12,
                mode: "nearest",
                intersect: 0,
                position: "nearest"
            },
            scales: {
                yAxes: [{
                    gridLines: {
                        drawBorder: false,
                        color: 'rgba(0,0,0,0.02)'
                    },
                    ticks: {
                        fontColor: "#9aa0ac", 
                        beginAtZero: true
                    }
                }],
                xAxes: [{
                    gridLines: {
                        display: false
                    },
                    ticks: {
                        fontColor: "#9aa0ac"
                    }
                }]
            }
        }
    });

    var myMultipleLineChart2 = new Chart(multipleLineChart2, {
        type: 'line',
        data: {
            labels: [{!! $earning_days !!}],
            datasets: [ {
                label: "Income",
                borderColor: "#3b82f6",
                pointBorderColor: "#FFF",
                pointBackgroundColor: "#3b82f6",
                pointBorderWidth: 2,
                pointHoverRadius: 4,
                pointHoverBorderWidth: 1,
                pointRadius: 0,
                backgroundColor: 'transparent',
                fill: true,
                borderWidth: 2,
                tension: 0.4,
                data: [{!!$total_incomess!!}]
            }]
        },
        options : {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            scales: {
                yAxes: [{ display: false }],
                xAxes: [{ display: false }]
            },
            tooltips: {
                 mode: "nearest",
                 intersect: 0,
            }
        }
    });
</script>
@endsection
