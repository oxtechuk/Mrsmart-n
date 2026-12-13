@extends('master.front')
@section('meta')
    <meta name="keywords" content="{{$setting->meta_keywords}}">
    <meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('title')
    {{__('About Us')}}
@endsection

@section('content')
<style>
    /* About Page Styles */
    .about-hero {
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #1a1a2e 100%);
        padding: 100px 0 80px;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        border-radius: 50%;
        background: rgba(var(--brand-primary-rgb), 0.08);
    }
    .about-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: rgba(var(--brand-primary-rgb), 0.05);
    }

    .stat-card {
        background: #fff;
        border-radius: 8px;
        padding: 35px 25px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        border: 1px solid #f0f0f0;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--brand-primary);
    }
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.10);
    }
    .stat-number {
        font-size: 48px;
        font-weight: 900;
        color: var(--brand-primary);
        line-height: 1;
        margin-bottom: 8px;
    }
    .stat-label {
        font-size: 14px;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .section-badge {
        display: inline-block;
        background: rgba(var(--brand-primary-rgb), 0.1);
        color: var(--brand-primary);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 6px 16px;
        border-radius: 20px;
        margin-bottom: 16px;
    }
    .section-title {
        font-size: 36px;
        font-weight: 900;
        color: #1a1a1a;
        line-height: 1.2;
        margin-bottom: 20px;
    }
    .section-title span {
        color: var(--brand-primary);
    }
    .divider-line {
        width: 60px;
        height: 4px;
        background: var(--brand-primary);
        border-radius: 2px;
        margin-bottom: 24px;
    }

    .value-card {
        background: #fff;
        border-radius: 8px;
        padding: 35px 30px;
        box-shadow: 0 5px 30px rgba(0,0,0,0.05);
        border: 1px solid #f0f0f0;
        transition: all 0.3s;
        height: 100%;
    }
    .value-card:hover {
        border-color: var(--brand-primary);
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    }
    .value-icon {
        width: 64px;
        height: 64px;
        background: rgba(var(--brand-primary-rgb), 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 26px;
        color: var(--brand-primary);
        transition: all 0.3s;
    }
    .value-card:hover .value-icon {
        background: var(--brand-primary);
        color: #fff;
    }

    .team-card {
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 5px 30px rgba(0,0,0,0.06);
        transition: all 0.3s;
        border: 1px solid #f0f0f0;
    }
    .team-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.10);
    }
    .team-img-wrap {
        height: 220px;
        background: linear-gradient(135deg, var(--brand-primary) 0%, #c84914 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
        color: rgba(255,255,255,0.3);
    }
    .team-info {
        padding: 24px;
    }
    .team-name {
        font-size: 18px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 4px;
    }
    .team-role {
        font-size: 13px;
        color: var(--brand-primary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .timeline-item {
        position: relative;
        padding-left: 60px;
        padding-bottom: 40px;
    }
    .timeline-item:not(:last-child)::before {
        content: '';
        position: absolute;
        left: 22px;
        top: 45px;
        bottom: 0;
        width: 2px;
        background: #eee;
    }
    .timeline-dot {
        position: absolute;
        left: 0;
        top: 2px;
        width: 46px;
        height: 46px;
        background: var(--brand-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 800;
        font-size: 13px;
        box-shadow: 0 5px 15px rgba(var(--brand-primary-rgb), 0.4);
    }
    .timeline-content {
        background: #fff;
        border-radius: 8px;
        padding: 24px 28px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: 1px solid #f0f0f0;
        transition: all 0.3s;
    }
    .timeline-content:hover {
        border-color: var(--brand-primary);
    }

    .cta-section {
        background: linear-gradient(135deg, var(--brand-primary) 0%, #c84914 100%);
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }
    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -5%;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
    }
    .btn-cta-white {
        background: #fff;
        color: var(--brand-primary);
        border: 2px solid #fff;
        padding: 14px 40px;
        font-weight: 800;
        border-radius: 4px;
        font-size: 15px;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-cta-white:hover {
        background: transparent;
        color: #fff;
    }
    .btn-cta-outline {
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255,255,255,0.5);
        padding: 14px 40px;
        font-weight: 800;
        border-radius: 4px;
        font-size: 15px;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-cta-outline:hover {
        border-color: #fff;
        background: rgba(255,255,255,0.1);
        color: #fff;
    }
</style>

{{-- ============ HERO SECTION ============ --}}
<section class="about-hero">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="section-badge text-white" style="background: rgba(255,255,255,0.15);">{{ __('Who We Are') }}</span>
                <h1 class="text-white font-weight-black mb-4" style="font-size: 52px; line-height: 1.15;">
                    {{ __('Your Trusted Partner For') }}<br>
                    <span style="color: var(--brand-primary);">{{ __('adding a smart touch to your car') }}</span>
                </h1>
             
                   <p class="text-white-50 mb-5" style="font-size: 18px; line-height: 1.8; max-width: 560px;">
                    {{ __('
At Mr. SMART, we redefine the driving experience by offering innovative car accessories that combine quality, technology, and modern design.
We carefully select our products to deliver practical solutions that enhance your comfort, improve safety, and elevate your car’s style.

With our experience and growing presence, we’ve become a trusted choice for those who expect more.') }}
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('front.shop') }}" class="btn btn-lg text-white font-weight-bold px-5" style="background: var(--brand-primary); border-radius: 4px; padding: 14px 40px; letter-spacing: 1px;">
                        {{ __('Shop Now') }}
                    </a>
                    <a href="{{ route('front.contact') }}" class="btn btn-lg font-weight-bold px-5" style="background: rgba(255,255,255,0.15); color: #fff; border: 2px solid rgba(255,255,255,0.4); border-radius: 4px; padding: 14px 40px; letter-spacing: 1px;">
                        {{ __('Contact Us') }}
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div style="font-size: 200px; line-height: 1; color: #fff;">
<img src="/storage/images/2h8Yicon.png" alt="Mrsmart" style="width: 70%; height: 70%; object-fit: contain;">                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ STATS ============ --}}
<section style="background: #f8f9fa; padding: 70px 0;">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card reveal" data-anim="animate__fadeInUp" data-delay="0s">
                    <div class="stat-number">10+</div>
                    <div class="stat-label">{{ __('Years Experience') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card reveal" data-anim="animate__fadeInUp" data-delay="0.1s">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">{{ __('Products Available') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card reveal" data-anim="animate__fadeInUp" data-delay="0.2s">
                    <div class="stat-number">25K+</div>
                    <div class="stat-label">{{ __('Happy Customers') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card reveal" data-anim="animate__fadeInUp" data-delay="0.3s">
                    <div class="stat-number">7</div>
                    <div class="stat-label">{{ __('Emirates Covered') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ ABOUT STORY ============ --}}
<section style="padding: 90px 0; background: #fff;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal" data-anim="animate__fadeInLeft">
                <div style="background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%); border-radius: 12px; padding: 50px; border: 1px solid #eee; position: relative;">
                    <div style="position: absolute; top: -20px; left: 30px; background: var(--brand-primary); color: #fff; padding: 10px 24px; border-radius: 4px; font-weight: 800; font-size: 14px; letter-spacing: 1px;">
                        {{ __('EST. 2014') }}
                    </div>
                    <div class="text-center mb-4" style="font-size: 120px; color: var(--brand-primary); ">
                                    <img src="{{ url('storage/images/' . $setting->logo) }}" alt="logo">
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-6">
                            <div style="background: rgba(var(--brand-primary-rgb),0.06); border-radius: 8px; padding: 20px; text-align: center;">
                                <i class="fa-solid fa-shield-halved" style="font-size: 28px; color: var(--brand-primary); margin-bottom: 10px; display: block;"></i>
                                <div style="font-weight: 800; font-size: 13px; color: #333; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('100% Genuine') }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="background: rgba(var(--brand-primary-rgb),0.06); border-radius: 8px; padding: 20px; text-align: center;">
                                <i class="fa-solid fa-truck-fast" style="font-size: 28px; color: var(--brand-primary); margin-bottom: 10px; display: block;"></i>
                                <div style="font-weight: 800; font-size: 13px; color: #333; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Fast Delivery') }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="background: rgba(var(--brand-primary-rgb),0.06); border-radius: 8px; padding: 20px; text-align: center;">
                                <i class="fa-solid fa-headset" style="font-size: 28px; color: var(--brand-primary); margin-bottom: 10px; display: block;"></i>
                                <div style="font-weight: 800; font-size: 13px; color: #333; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('24/7 Support') }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="background: rgba(var(--brand-primary-rgb),0.06); border-radius: 8px; padding: 20px; text-align: center;">
                                <i class="fa-solid fa-rotate-left" style="font-size: 28px; color: var(--brand-primary); margin-bottom: 10px; display: block;"></i>
                                <div style="font-weight: 800; font-size: 13px; color: #333; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Easy Returns') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal" data-anim="animate__fadeInRight">
                <span class="section-badge">{{ __('Our Story') }}</span>
                <h2 class="section-title">{{ __('Driving Excellence in') }} <span>{{ __('Auto Parts') }}</span></h2>
                <div class="divider-line"></div>
                <p class="text-muted mb-4" style="font-size: 18px; line-height: 1.9;">
                    {{ __('At Mr. SMART, we don’t just offer car accessories — we create a limitless driving experience.

LET NOTHING STOP YOU — it’s not just a slogan, it’s the mindset behind everything we do.

Our journey began in China in 2011, where we built a strong foundation based on quality and innovation. Today, we proudly operate branches in China and Dubai, supported by a growing network of distributors across the Middle East — bringing us closer to our customers wherever they are.

We deliver carefully selected smart accessories that combine high performance, modern design, and advanced technology, giving your car a new level of comfort, safety, and style.

Whether you are upgrading your vehicle or enhancing your everyday drive — we are your trusted choice.

Mr. SMART — LET NOTHING STOP YOU') }}
                </p>
       
                <div class="d-flex align-items-center gap-4">
                    <div>
                        <div style="font-size: 36px; font-weight: 900; color: var(--brand-primary); line-height: 1;">99%</div>
                        <div style="font-size: 13px; color: #666; font-weight: 600;">{{ __('Customer Satisfaction') }}</div>
                    </div>
                    <div style="width: 1px; height: 50px; background: #eee;"></div>
                    <div>
                        <div style="font-size: 36px; font-weight: 900; color: var(--brand-primary); line-height: 1;">48h</div>
                        <div style="font-size: 13px; color: #666; font-weight: 600;">{{ __('Average Delivery') }}</div>
                    </div>
                    <div style="width: 1px; height: 50px; background: #eee;"></div>
                    <div>
                        <div style="font-size: 36px; font-weight: 900; color: var(--brand-primary); line-height: 1;">200+</div>
                        <div style="font-size: 13px; color: #666; font-weight: 600;">{{ __('Brands Available') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ OUR VALUES ============ --}}
<section style="padding: 90px 0; background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-60 mb-5 reveal" data-anim="animate__fadeInUp">
            <span class="section-badge">{{ __('What Drives Us') }}</span>
            <h2 class="section-title">{{ __('Why Mr. SMART') }} <span>{{ __('Choose Us') }}</span></h2>
            <div class="divider-line mx-auto"></div>
            <p class="text-muted mx-auto" style="max-width: 560px; font-size: 16px; line-height: 1.8;">
                {{ __('Every decision we make is guided by these core principles that have made us the trusted choice for automotive parts across the UAE.') }}
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal" data-anim="animate__fadeInUp" data-delay="0s">
                <div class="value-card">
                    <div class="value-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 12px; color: #1a1a1a;">{{ __('Authenticity') }}</h4>
                    <p class="text-muted small mb-0" style="line-height: 1.8;">{{ __('Carefully selected original products from trusted sources.') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal" data-anim="animate__fadeInUp" data-delay="0.1s">
                <div class="value-card">
                    <div class="value-icon"><i class="fa-solid fa-users"></i></div>
                    <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 12px; color: #1a1a1a;">{{ __('Customer First') }}</h4>
                    <p class="text-muted small mb-0" style="line-height: 1.8;">{{ __('Your satisfaction comes first — smooth and reliable service.') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal" data-anim="animate__fadeInUp" data-delay="0.2s">
                <div class="value-card">
                    <div class="value-icon"><i class="fa-solid fa-bolt"></i></div>
                    <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 12px; color: #1a1a1a;">{{ __('Speed & Reliability') }}</h4>
                    <p class="text-muted small mb-0" style="line-height: 1.8;">{{ __('Fast delivery and service you can count on.') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal" data-anim="animate__fadeInUp" data-delay="0.3s">
                <div class="value-card">
                    <div class="value-icon"><i class="fa-solid fa-award"></i></div>
                    <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 12px; color: #1a1a1a;">{{ __('Expertise') }}</h4>
                    <p class="text-muted small mb-0" style="line-height: 1.8;">{{ __('Knowledgeable team to guide you to the right choice.') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ JOURNEY / TIMELINE ============ --}}
<section style="padding: 90px 0; background: #fff;">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0 reveal" data-anim="animate__fadeInLeft">
                <span class="section-badge">{{ __('Our History') }}</span>
                <h2 class="section-title">{{ __('The') }} <span>{{ __('Mr Smart') }}</span> {{ __('Journey') }}</h2>
                <div class="divider-line"></div>
                <p class="text-muted" style="font-size: 16px; line-height: 1.9;">
                    {{ __('We enhance your driving experience with smart solutions that combine comfort, safety, and modern technology for every journey.') }}
                </p>
            </div>
            <div class="col-lg-7 reveal" data-anim="animate__fadeInRight">
                <div class="timeline-item">
                    <div class="timeline-dot">2011</div>
                    <div class="timeline-content">
                        <h4 style="font-weight: 800; color: #1a1a1a; margin-bottom: 8px;">{{ __('The Beginning in China') }}</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">{{ __('Our journey began in China to stay close to the source and keep up with market demand and innovation, while focusing on quality and development in car accessories') }}</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">2014 </div>
                    <div class="timeline-content">
                        <h4 style="font-weight: 800; color: #1a1a1a; margin-bottom: 8px;">{{ __('Launch in Dubai') }}</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">{{ __('We expanded to Dubai to get closer to our UAE customers with reliable products at competitive prices.') }}</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">2016 </div>
                    <div class="timeline-content">
                        <h4 style="font-weight: 800; color: #1a1a1a; margin-bottom: 8px;">{{ __('Local Growth') }}</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">{{ __('We grew our presence across the UAE, reaching more customers with faster service and better experience.') }}</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">2019</div>
                    <div class="timeline-content">
                        <h4 style="font-weight: 800; color: #1a1a1a; margin-bottom: 8px;">{{ __('Digital Expansion') }}</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">{{ __('We launched our online store, making our products accessible anytime, anywhere.') }}</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">2024</div>
                    <div class="timeline-content">
                        <h4 style="font-weight: 800; color: #1a1a1a; margin-bottom: 8px;">{{ __('Regional Expansion') }}</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">{{ __('With branches in China and Dubai and a network of distributors across the Middle East, we now serve thousands of customers with over 50,000 products') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="cta-section">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8 reveal" data-anim="animate__fadeInUp">
                <h2 class="text-white font-weight-black mb-4" style="font-size: 40px;">
                    {{ __('Ready to upgrade your car?') }}
                </h2>
                <p class="text-white mb-5" style="font-size: 18px; opacity: 0.9; line-height: 1.7;">
                    {{ __('Start now and explore our latest accessories — everything you need in one place.') }}
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('front.shop') }}" class="btn-cta-white text-decoration-none">
                        <i class="fa-solid fa-magnifying-glass me-2"></i>{{ __('Browse categories') }}
                    </a>
                    <a href="{{ route('front.contact') }}" class="btn-cta-outline text-decoration-none">
                        <i class="fa-solid fa-headset me-2"></i>{{ __('Talk to an Expert') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
