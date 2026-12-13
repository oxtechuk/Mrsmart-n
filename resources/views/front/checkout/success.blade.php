@extends('master.front')

@section('title')
    {{ __('Order Successful') }}
@endsection

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #d44d16 0%, #ee0979 100%);
        --glass-bg: rgba(255, 255, 255, 0.98);
        --premium-shadow: 0 40px 100px rgba(0,0,0,0.08);
        --success-green: #00b894;
        --transition: all 0.5s cubic-bezier(0.19, 1, 0.22, 1);
    }

    body {
        font-family: 'Outfit', sans-serif !important;
        background: #f8fafc;
    }

    .success-hero {
        background: #1a1a1a;
        padding: 100px 0 160px;
        position: relative;
        overflow: hidden;
        text-align: center;
        margin-bottom: -100px;
    }

    .success-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23d44d16" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        opacity: 0.2;
    }

    .hero-content {
        position: relative;
        z-index: 5;
    }

    .hero-content h1 {
        font-size: 4rem;
        font-weight: 900;
        color: white;
        margin-bottom: 20px;
        letter-spacing: -2px;
    }

    .illustration-wrap {
        max-width: 280px;
        margin: -40px auto 30px;
        animation: float 6s ease-in-out infinite;
        position: relative;
        z-index: 10;
    }

    .illustration-wrap img {
        width: 100%;
        filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .order-card {
        background: var(--glass-bg);
        border-radius: 40px;
        box-shadow: var(--premium-shadow);
        border: 1px solid rgba(255,255,255,1);
        padding: 50px;
        position: relative;
        z-index: 20;
        backdrop-filter: blur(20px);
        animation: fadeInUp 1s cubic-bezier(0.19, 1, 0.22, 1);
    }

    .order-status-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 60px;
        position: relative;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .order-status-steps::before {
        content: '';
        position: absolute;
        top: 25px; left: 0; width: 100%; height: 4px;
        background: #ecf0f1;
        z-index: 1;
    }

    .status-step {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .step-icon {
        width: 50px; height: 50px;
        background: #ecf0f1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.2rem;
        color: #bdc3c7;
        transition: var(--transition);
        border: 4px solid white;
    }

    .status-step.active .step-icon {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 10px 20px rgba(212, 77, 22, 0.2);
    }

    .status-step.active span {
        color: #2c3e50;
        font-weight: 700;
    }

    .step-label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
        color: #95a5a6;
    }

    .order-summary-box {
        background: #fcfcfc;
        border-radius: 30px;
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .summary-header {
        background: #1a1a1a;
        padding: 25px 40px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-premium {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-premium th {
        background: #f8fafc;
        padding: 20px 40px;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        color: #64748b;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-premium td {
        padding: 25px 40px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .product-img {
        width: 80px; height: 80px;
        border-radius: 20px;
        object-fit: cover;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    }

    .btn-premium {
        padding: 18px 35px;
        border-radius: 20px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }

    .btn-primary-premium {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 15px 30px rgba(212, 77, 22, 0.2);
    }

    .btn-primary-premium:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 40px rgba(212, 77, 22, 0.3);
        color: white;
    }

    .confetti {
        position: absolute;
        width: 8px; height: 8px;
        background: red;
        z-index: 100;
        animation: confetti-fall 4s linear infinite;
    }

    @keyframes confetti-fall {
        0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
        100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }

</style>

<div class="success-hero">
    <div class="hero-content container">
        <div class="illustration-wrap animate__animated animate__zoomIn">
            <img src="{{ asset('storage/images/2h8Yicon.png') }}" alt="Success Illustration">
        </div>
        <h1 class="animate__animated animate__fadeInUp">{{ __('CONGRATULATIONS!') }}</h1>
        <p class="text-white-50 lead mb-0">{{ __('Your premium selection is now being prepared for delivery.') }}</p>
    </div>
</div>

<div class="container pb-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="order-card">
                <!-- Order Status Steps -->
                <div class="order-status-steps">
                    <div class="status-step active">
                        <div class="step-icon"><i class="fas fa-check"></i></div>
                        <span class="step-label">{{ __('Ordered') }}</span>
                    </div>
                    <div class="status-step">
                        <div class="step-icon"><i class="fas fa-box-open"></i></div>
                        <span class="step-label">{{ __('Processing') }}</span>
                    </div>
                    <div class="status-step">
                        <div class="step-icon"><i class="fas fa-shipping-fast"></i></div>
                        <span class="step-label">{{ __('Shipped') }}</span>
                    </div>
                    <div class="status-step">
                        <div class="step-icon"><i class="fas fa-home"></i></div>
                        <span class="step-label">{{ __('Delivered') }}</span>
                    </div>
                </div>

                <div class="text-center mb-5">
                    <h2 class="font-weight-black mb-3">{{ __('Order Successful!') }}</h2>
                    <p class="text-muted">{{ __('Thank you for choosing Mr Smart. Your order number is') }} <b class="text-dark">#{{ $order->transaction_number }}</b></p>
                </div>

                <!-- Order Summary Table -->
                <div class="order-summary-box mb-5 shadow-sm">
                    <div class="summary-header">
                        <h5 class="mb-0 text-white font-weight-bold"><i class="fas fa-shopping-bag mr-2"></i> {{ __('Purchase Summary') }}</h5>
                        <div class="badge badge-pill badge-primary py-2 px-3">{{ __('Confirmed') }}</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table-premium">
                            <thead>
                                <tr>
                                    <th>{{ __('Product') }}</th>
                                    <th class="text-center">{{ __('Qty') }}</th>
                                    <th class="text-right">{{ __('Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ asset('storage/images/'.$item['photo']) }}" class="product-img" alt="{{ $item['name'] }}" onerror="this.onerror=null;this.src='{{ asset('storage/images/placeholder.png') }}'">
                                            <div>
                                                <h6 class="font-weight-bold mb-1">{{ $item['name'] }}</h6>
                                                @if(!empty($item['attribute']['option_name']))
                                                <small class="text-muted">{{ implode(', ', $item['attribute']['option_name']) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center font-weight-bold text-muted">× {{ $item['qty'] }}</td>
                                    <td class="text-right font-weight-bold text-primary" style="font-size: 1.1rem;">{{ PriceHelper::setCurrencyPrice($item['main_price'] * $item['qty']) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="background: #fcfcfc;">
                                <tr>
                                    <td colspan="2" class="text-right py-3 border-0"><b>{{ __('Subtotal') }}</b></td>
                                    <td class="text-right py-3 border-0"><b>{{ PriceHelper::setCurrencyPrice($order->cart_amount) }}</b></td>
                                </tr>
                                @if($order->shipping_amount > 0)
                                <tr>
                                    <td colspan="2" class="text-right py-2 border-0"><b>{{ __('Shipping Fee') }}</b></td>
                                    <td class="text-right py-2 border-0"><b>+ {{ PriceHelper::setCurrencyPrice($order->shipping_amount) }}</b></td>
                                </tr>
                                @endif
                                @if($order->tax > 0)
                                <tr>
                                    <td colspan="2" class="text-right py-2 border-0"><b>{{ __('Tax') }}</b></td>
                                    <td class="text-right py-2 border-0"><b>+ {{ PriceHelper::setCurrencyPrice($order->tax) }}</b></td>
                                </tr>
                                @endif
                                @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="2" class="text-right py-2 border-0 text-danger"><b>{{ __('Coupon Discount') }}</b></td>
                                    <td class="text-right py-2 border-0 text-danger"><b>- {{ PriceHelper::setCurrencyPrice($order->discount_amount) }}</b></td>
                                </tr>
                                @endif
                                <tr style="border-top: 2px dashed #f1f5f9;">
                                    <td colspan="2" class="text-right pt-4 border-0">
                                        <h4 class="font-weight-black mb-0">{{ __('Grand Total') }}</h4>
                                    </td>
                                    <td class="text-right pt-4 border-0">
                                        <h4 class="font-weight-black text-primary mb-0">{{ PriceHelper::setCurrencyPrice($order->total_amount) }}</h4>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="row g-4 justify-content-center">
                    <div class="col-md-6 col-lg-5">
                        <a href="{{ route('front.shop') }}" class="btn-premium btn-primary-premium w-100 justify-content-center">
                            <i class="fas fa-shopping-cart"></i> {{ __('Continue Shopping') }}
                        </a>
                    </div>
                    @if(Auth::check())
                    <div class="col-md-6 col-lg-5">
                        <a href="{{ route('front.order.track') }}" class="btn-premium w-100 justify-content-center" style="background: #f1f5f9; color: #1e293b;">
                            <i class="fas fa-map-marker-alt"></i> {{ __('Track My Order') }}
                        </a>
                    </div>
                    @endif
                </div>

                <div class="mt-5 text-center">
                    <div class="p-4 rounded-xl border-0" style="background: #fafafb; border-radius: 24px;">
                        <span class="text-muted d-block mb-2">{{ __('Need help with your order?') }}</span>
                        <a href="{{ route('front.contact') }}" class="text-primary font-weight-bold" style="text-decoration: none;">{{ __('Contact Specialist Support') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Pure CSS/JS Confetti Effect
    function createConfetti() {
        const colors = ['#d44d16', '#ee0979', '#00b894', '#0984e3', '#f1c40f'];
        const confettiCount = 50;
        const container = document.body;

        for (let i = 0; i < confettiCount; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.style.left = Math.random() * 100 + 'vw';
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.animationDuration = (Math.random() * 3 + 2) + 's';
            confetti.style.opacity = Math.random();
            confetti.style.width = confetti.style.height = (Math.random() * 8 + 5) + 'px';
            container.appendChild(confetti);

            setTimeout(() => {
                confetti.remove();
            }, 4000);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        createConfetti();
        // Fire again after 1s for more celebration
        setTimeout(createConfetti, 1000);
    });
</script>
@endsection
