@extends('layouts.frontend')

@section('title', 'Features')

@section('content')

    <style>
        .features-hero {
            background: linear-gradient(135deg, #fff9f0 0%, #ffffff 100%);
            padding: 140px 0 120px;
            border-bottom: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .features-hero::after {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(239, 127, 26, 0.07) 0%, transparent 70%);
            border-radius: 50%;
        }

        .feature-highlight {
            padding: 80px 0;
        }

        .feature-highlight:nth-child(even) {
            background: #f9fafb;
        }

        .feature-highlight:nth-child(odd) {
            background: white;
        }

        .feature-num {
            font-size: 5rem;
            font-weight: 900;
            line-height: 1;
            -webkit-text-stroke: 2px var(--primary);
            color: transparent;
            opacity: 0.15;
            position: absolute;
            top: -20px;
            left: 0;
        }

        .ft-icon-box {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .step-card {
            text-align: center;
            padding: 2rem;
        }

        .step-num {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--primary), #d66a15);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: 800;
            margin: 0 auto 1.2rem;
        }

        .mini-feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.6rem;
            height: 100%;
            transition: all 0.3s ease;
        }

        .mini-feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border-color: rgba(239, 127, 26, 0.3);
        }

        .features-hero h1 {
            font-size: 3.5rem !important;
            font-weight: 700 !important;
            line-height: 1.15 !important;
            color: var(--text-dark) !important;
            letter-spacing: -0.5px !important;
        }

        .features-hero p.fs-5 {
            font-size: 1.2rem !important;
            color: var(--text-light) !important;
            line-height: 1.7 !important;
        }

        h2.fw-bold {
            font-size: 2.5rem !important;
            font-weight: 700 !important;
            color: var(--text-dark) !important;
            letter-spacing: -0.5px !important;
        }

        section p.text-muted {
            font-size: 1.125rem !important;
            color: var(--text-light) !important;
            line-height: 1.7 !important;
        }
    </style>

    <!-- Hero -->
    <div class="features-hero mt-5">
        <div class="container text-center position-relative">
            <span
                style="background: linear-gradient(135deg, var(--primary), #d66a15); color: white; padding: 6px 18px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; margin-bottom: 1.5rem; display: inline-block;">
                <i class="bi bi-stars me-1"></i> Powerful Features
            </span>
            <h1 class="fw-bold display-5 mb-3">Everything You Need to <span style="color: var(--primary);">Manage Your
                    Products</span></h1>
            <p class="text-muted col-md-7 mx-auto fs-5">
                From QR code generation to advanced analytics — our platform gives agricultural businesses all the tools
                they need to succeed in the digital age.
            </p>
            <a href="{{ route('register') }}" class="btn btn-primary px-5 py-3 rounded-pill fw-bold mt-3">Start for Free</a>
        </div>
    </div>

    <!-- Feature 1: QR Generation -->
    <section class="feature-highlight">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2">
                    <div class="position-relative px-2">
                        <div class="ft-icon-box" style="background: #fff9f0; color: var(--primary);">
                            <i class="bi bi-qr-code"></i>
                        </div>
                        <h2 class="fw-bold mb-3">Smart QR Code Generation</h2>
                        <p class="text-muted lh-lg mb-4">Create unique, tamper-proof QR codes for every product or batch in
                            seconds. Our generator supports both individual variety codes and multi-product bundle codes,
                            giving you complete flexibility in how you manage your inventory.</p>
                        <div class="row g-3">
                            @foreach(['Instant Generation', 'Custom Design Options', 'High-Resolution Export', 'Batch Printing Support', 'Variety-Wise & Multi-Variety'] as $b)
                                <div class="col-auto">
                                    <span class="badge border px-3 py-2 text-dark bg-light fw-normal"><i
                                            class="bi bi-check-circle-fill text-primary me-1"></i>{{ $b }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="bg-light p-5 rounded-3 border text-center"
                        style="background: linear-gradient(135deg,#fff9f0,#fff) !important;">
                        <i class="bi bi-qr-code-scan" style="font-size: 6rem; color: var(--primary); opacity: 0.7;"></i>
                        <div class="mt-3 text-muted small">Preview: QR Code Generator Dashboard</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature 2: Crop Management -->
    <section class="feature-highlight">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="ft-icon-box" style="background: #f0fdf4; color: #10b981;">
                        <i class="bi bi-flower1"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Comprehensive Crop Management</h2>
                    <p class="text-muted lh-lg mb-4">Manage your entire product catalog from a single, intuitive dashboard.
                        Add crops with images, descriptions, nutritional info, harvest dates, and origin details. Keep your
                        buyer-facing pages always up-to-date.</p>
                    <ul class="list-unstyled">
                        @foreach(['Create and manage unlimited products', 'Upload product images and descriptions', 'Track stock by variety and location', 'Assign products to specific QR codes', 'Manage multiple farms or locations'] as $item)
                            <li class="mb-2 d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <span
                                    class="text-muted">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="bg-light p-5 rounded-3 border text-center">
                        <i class="bi bi-grid-3x3-gap" style="font-size: 5rem; color: #10b981; opacity: 0.5;"></i>
                        <div class="mt-3 text-muted small">Preview: Product Management Dashboard</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">How It Works</h2>
                <p class="text-muted col-md-6 mx-auto">Get up and running in 3 simple steps.</p>
            </div>
            <div class="row g-4 text-center">
                @foreach([
                        ['1', 'bi-person-plus', '#fff9f0', 'var(--primary)', 'Create Your Account', 'Register for free in under 2 minutes. No credit card required. Set up your business profile and add your company logo and details.'],
                        ['2', 'bi-plus-square', '#f0fdf4', '#10b981', 'Add Your Products', 'Create your product catalog with photos, descriptions, and variety information. Our guided wizard makes it super easy, even for non-technical users.'],
                        ['3', 'bi-qr-code', '#eff6ff', '#3b82f6', 'Generate & Share QR Codes', 'Generate QR codes for your products, download them in high resolution, and print or attach them to packaging. Consumers scan and instantly see product details.'],
                    ] as $s)
                    <div class="col-md-4">
                        <div class="step-card">
                            <div class="step-num">{{ $s[0] }}</div>
                            <div class="mb-3" style="font-size:2.5rem; color:{{ $s[3] }};">
                                <i class="bi {{ $s[1] }}"></i>
                            </div>
                            <h4 class="fw-bold mb-2">{{ $s[4] }}</h4>
                            <p class="text-muted small">{{ $s[5] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Feature Grid -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">All the Features You Need</h2>
                <p class="text-muted col-md-6 mx-auto">A complete toolkit for modern agri businesses.</p>
            </div>
            <div class="row g-4">
                @foreach([
                                    ['bi-bar-chart-fill', '#fff9f0', 'var(--primary)', 'Advanced Analytics', 'Track scan counts, locations, device types and times. Understand your audience and make data-driven decisions about your products and marketing.'],
                                    ['bi-people-fill', '#eff6ff', '#3b82f6', 'Role-Based User Access', 'Invite team members with controlled access levels. Admins, managers, and staff each see exactly what they need — nothing more, nothing less.'],
                                    ['bi-shield-fill-check', '#f0fdf4', '#10b981', 'Product Authentication', 'Consumers can verify product authenticity by scanning. Build brand trust and protect against counterfeit products in the market.'],
                                    ['bi-phone-fill', '#faf5ff', '#8b5cf6', 'Mobile-Friendly Public Pages', 'Product pages displayed after a QR scan are fully mobile-optimized. Consumers see rich product info, images, and contact details instantly.'],
                                    ['bi-cloud-arrow-up-fill', '#fff1f2', '#f43f5e', 'Cloud Backup & Security', 'All data is securely stored with automated cloud backups. SSL encryption on all data in transit ensures nothing is ever compromised.'],
                                    ['bi-translate', '#fffbeb', '#f59e0b', 'Multilingual Support', 'Add product descriptions in multiple languages so that regional consumers can read product details in their preferred language.'],
                                    ['bi-printer-fill', '#f0fdf4', '#10b981', 'Print-Ready Exports', 'Download QR codes in print-ready formats (SVG, PNG, PDF) at any size, suitable for labels, banners, packaging, and promotional material.'],
                                    ['bi-headset', '#fff9f0', 'var(--primary)', 'Dedicated Support', 'Our expert support team is available via email, chat, and phone (on higher plans) to assist you whenever you need help.'],
                                ] as $f)
                                <div class="col-md-6 col-lg-3">
                                    <div class="mini-feature-card">
                                        <div style="width:48px;height:48px;border-radius:12px;background:{{ $f[1] }};color:{{ $f[2] }};display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:1rem;">
                                            <i class="bi {{ $f[0] }}"></i>
                                        </div>
                                        <h6 class="fw-bold mb-2">{{ $f[3] }}</h6>
                                        <p class="text-muted small mb-0">{{ $f[4] }}</p>
                                    </div>
                                </div>


                   @endforeach
            </div>
        </div>

                           </section>

    <!-- Testimonial -->
    <section class="py-5" style="background: linear-gradient(135deg, #fff9f0 0%, #fff 100%); border-top: 1px solid var(--border);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <i class="bi bi-quote fs-1 text-primary opacity-30 d-block mb-3"></i>
                    <p class="fs-4 fst-italic text-dark lh-lg mb-4">
                        "We switched from manual stickers to this QR system and the difference is night and day. Our buyers scan the code and immediately see where the mango was grown, when it was harvested, and how to reach us. It's been a game-changer for our business."
                    </p>
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center" style="width:50px;height:50px;background:var(--primary);font-size:1.2rem;">S</div>
                        <div class="text-start">
                            <strong>Suresh Mehta</strong><br>

                                       <small class="text-muted">Owner, Mehta Agro Farms, Gujarat</small>

                                   </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--primary), #d66a15); color: white;">
        <div class="container text-center py-3">
            <h2 class="fw-bold mb-3">Ready to Experience These Features?</h2>
            <p class="mb-4 opacity-90 col-md-6 mx-auto">Start your free account today and see why 500+ businesses trust our platform.</p>
            <a href="{{ route('register') }}" class="btn btn-light fw-bold px-5 py-3 rounded-pill me-2" style="color: var(--primary);">Get Started Free</a>
            <a href="{{ route('pricing') }}" class="btn btn-outline-light fw-bold px-5 py-3 rounded-pill">View Pricing</a>
        </div>
    </section>

@endsection