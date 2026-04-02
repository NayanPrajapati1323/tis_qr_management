@extends('layouts.frontend')

@section('title', 'About Us')

@section('content')

    <style>
        .about-hero {
            background: linear-gradient(135deg, #fff9f0 0%, #ffffff 100%);
            padding: 140px 0 120px;
            border-bottom: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            top: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(239, 127, 26, 0.07) 0%, transparent 70%);
            border-radius: 50%;
        }

        .value-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            border-color: rgba(239, 127, 26, 0.3);
        }

        .value-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 1.2rem;
        }

        .stat-block {
            text-align: center;
            padding: 2rem 1rem;
        }

        .stat-block .num {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(135deg, var(--primary), #d66a15);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-block .label {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-top: 0.4rem;
            font-weight: 500;
        }

        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, var(--primary), #d66a15);
            border-radius: 2px;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 2rem;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -26px;
            top: 6px;
            width: 14px;
            height: 14px;
            background: var(--primary);
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--primary);
        }

        .timeline-year {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .timeline-title {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .timeline-desc {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .about-hero h1 {
            font-size: 3.5rem !important;
            font-weight: 700 !important;
            line-height: 1.15 !important;
            color: var(--text-dark) !important;
            letter-spacing: -0.5px !important;
        }

        .about-hero p.fs-5 {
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
    <div class="about-hero mt-5">
        <div class="container text-center position-relative">
            <span class="pricing-badge-label"
                style="background: linear-gradient(135deg, var(--primary), #d66a15); color: white; padding: 6px 18px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; margin-bottom: 1.5rem; display: inline-block;">
                <i class="bi bi-building me-1"></i> Our Story
            </span>
            <h1 class="fw-bold display-5 mb-3">We're on a Mission to <span style="color: var(--primary);">Digitize Indian
                    Agriculture</span></h1>
            <p class="text-muted col-md-7 mx-auto fs-5">
                Born from the need for transparency in the agri supply chain, our platform empowers farmers and producers
                with cutting-edge digital tools — starting with smart QR codes.
            </p>
            <a href="{{ route('register') }}" class="btn btn-primary px-5 py-3 rounded-pill fw-bold mt-3 me-2">Join Us
                Free</a>
            <a href="{{ route('features') }}" class="btn btn-outline-secondary px-5 py-3 rounded-pill fw-bold mt-3">See
                Features</a>
        </div>
    </div>

    <!-- Mission & Vision -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="text-primary fw-bold small text-uppercase letter-spacing-1">Our Mission</span>
                    <h2 class="fw-bold mt-2 mb-3">Bridging the Gap Between Farm and Consumer</h2>
                    <p class="text-muted lh-lg">
                        We believe every consumer deserves to know where their food comes from. Our mission is to make that
                        possible — affordably, reliably, and at scale. By providing a simple yet powerful QR management
                        system, we enable farmers, producers, and distributors to tell the full story of their products.
                    </p>
                    <p class="text-muted lh-lg">
                        From the seed to the shelf, our platform tracks every step of the journey, building consumer trust
                        and opening new markets for agricultural businesses of all sizes.
                    </p>
                    <div class="d-flex gap-4 mt-4">
                        <div class="text-center">
                            <div class="fw-bold fs-3" style="color: var(--primary);">5+</div>
                            <div class="small text-muted">Years of Experience</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold fs-3" style="color: var(--primary);">50K+</div>
                            <div class="small text-muted">Products Tracked</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold fs-3" style="color: var(--primary);">15+</div>
                            <div class="small text-muted">States Covered</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-light rounded-3 p-5 text-center border position-relative overflow-hidden">
                        <div
                            style="position:absolute;top:-30px;right:-30px;width:150px;height:150px;background:radial-gradient(circle,rgba(239,127,26,0.1) 0%,transparent 70%);border-radius:50%;">
                        </div>
                        <i class="bi bi-qr-code-scan" style="font-size: 5rem; color: var(--primary); opacity: 0.8;"></i>
                        <h4 class="fw-bold mt-3 text-dark">Smart QR Management</h4>
                        <p class="text-muted small">Connecting producers to consumers through secure digital identity</p>
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <span class="badge bg-light text-muted border px-3 py-2"><i
                                    class="bi bi-shield-check me-1 text-success"></i>Secure</span>
                            <span class="badge bg-light text-muted border px-3 py-2"><i
                                    class="bi bi-lightning-charge me-1 text-warning"></i>Fast</span>
                            <span class="badge bg-light text-muted border px-3 py-2"><i
                                    class="bi bi-globe me-1 text-primary"></i>Scalable</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--primary), #d66a15);">
        <div class="container">
            <div class="row g-4 text-white text-center">
                @foreach([
                        ['10,000+', 'QR Codes Generated', 'bi-qr-code'],
                        ['500+', 'Active Businesses', 'bi-building'],
                        ['50,000+', 'Products Tracked', 'bi-box-seam'],
                        ['99.9%', 'Platform Uptime', 'bi-server'],
                    ] as $s)
                    <div class="col-6 col-md-3">
                        <div class="py-2">
                            <i class="bi {{ $s[2] }} fs-2 mb-2 d-block opacity-80"></i>
                            <div style="font-size: 2.2rem; font-weight: 800; line-height: 1;">{{ $s[0] }}</div>
                            <div class="mt-1 opacity-80 small">{{ $s[1] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Core Values -->

          <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Core Values</h2>
                <p class="text-muted col-md-6 mx-auto">The principles that guide everything we build and every decision we make.</p>
            </div>
            <div class="row g-4">
                @foreach([
                        ['bi-eye', '#fff9f0', '#ef7f1a', 'Transparency', 'We believe in open, honest systems. Every QR code we generate is a promise of authenticity — for the producer and the consumer.'],
                        ['bi-lightning-charge', '#f0fdf4', '#10b981', 'Innovation', 'We continuously improve our technology to stay ahead of the curve, bringing the latest in digital agriculture to our users first.'],
                        ['bi-people', '#eff6ff', '#3b82f6', 'Community', 'Farmers and producers are at the heart of everything we do. We build for the community, with the community.'],
                        ['bi-shield-check', '#faf5ff', '#8b5cf6', 'Security', 'Enterprise-grade security on every plan. Your data and your customers\' data stay protected at all times.'],
                        ['bi-graph-up-arrow', '#fff1f2', '#f43f5e', 'Growth', 'We are committed to growing alongside our clients — offering tools that scale from 1 QR to 10,000+.'],
                        ['bi-heart', '#fffbeb', '#f59e0b', 'Trust', 'Everything we build is designed to deepen trust — between you and your buyers, and between us and you.'],
                    ] as $v)
                    <div class="col-md-6 col-lg-4">
                        <div class="value-card">
                            <div class="value-icon" style="background: {{ $v[1] }}; color: {{ $v[2] }};">
                                <i class="bi {{ $v[0] }}"></i>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $v[3] }}</h5>
                            <p class="text-muted small mb-0">{{ $v[4] }}</p>
                        </div>
                    </div>

                   @endforeach
            </div>
        </div>
    </section>

    <!-- Our Journey Timeline -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold text-center mb-2">Our Journey</h2>
                    <p class="text-muted text-center mb-5">From a simple idea to a platform trusted by hundreds of businesses.</p>
                    <div class="timeline">
                        @foreach([
                                ['2019', 'The Idea is Born', 'Founders identified the lack of product traceability in Indian agriculture. Initial research and concept development began.'],
                                ['2020', 'Platform Development', 'Built the first version of our QR management system with core features: generation, management, and public scanning.'],
                                ['2021', 'First 100 Clients', 'Onboarded 100 agricultural businesses across Gujarat and Maharashtra. Received critical early feedback to shape the roadmap.'],
                                ['2022', 'Subscription Plans Launched', 'Introduced flexible pricing tiers to serve businesses of all sizes. Added advanced analytics and multi-user support.'],
                                ['2023', 'Platform Expansion', 'Expanded to 15+ Indian states. Launched API access for enterprise clients and integrated payment gateways.'],
                                ['2024', 'Today & Beyond', 'Serving 500+ active businesses with 10,000+ QR codes generated. Continuing to innovate with AI-driven insights and global expansion plans.'],
                            ] as $t)
                            <div class="timeline-item">
                                <div class="timeline-year">{{ $t[0] }}</div>
                                <div class="timeline-title">{{ $t[1] }}</div>
                                <div class="timeline-desc">{{ $t[2] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Why Businesses Choose Us</h2>


                                       </div>
            <div class="row g-4 align-items-center">

                                     <div class="col-lg-6">
                    <ul class="list-unstyled">
                        @foreach([
                                ['bi-check-circle-fill text-success', 'Purpose-Built for Agriculture', 'Designed specifically for agri-businesses, unlike generic QR tools.'],
                                ['bi-check-circle-fill text-success', 'Extremely Easy to Use', 'No technical knowledge needed. Generate, manage and share QR codes in minutes.'],
                                ['bi-check-circle-fill text-success', 'Affordable Pricing', 'Competitive per-QR pricing that scales with your business needs.'],
                                ['bi-check-circle-fill text-success', 'Reliable Infrastructure', '99.9% uptime backed by cloud infrastructure. Your QR codes always work.'],
                                ['bi-check-circle-fill text-success', 'Dedicated Support', 'Our team is always available to help you get the most from the platform.'],
                                ['bi-check-circle-fill text-success', 'Regular Updates', 'New features and improvements shipped continuously based on user feedback.'],
                            ] as $w)
                            <li class="d-flex align-items-start gap-3 mb-4">
                                <i class="bi {{ $w[0] }} fs-5 mt-1 flex-shrink-0"></i>
                                <div>
                                    <div class="fw-semibold">{{ $w[1] }}</div>
                                    <div class="text-muted small">{{ $w[2] }}</div>
                                </div>
                            </li>

                           @endforeach

                               </ul>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 border rounded-3 bg-light">
                        <blockquote class="mb-0">
                            <p class="fs-5 fst-italic text-dark mb-3">"This platform transformed how we manage and market our products. Now our buyers can trace every crop from our farm with a single scan. Trust has increased and so have our sales."</p>
                            <footer class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:46px;height:46px;font-size:1.1rem;">R</div>
                                <div>
                                    <strong>Ramesh Patel</strong><br>
                                    <small class="text-muted">Mango Farmer, Gujara</small>
                                </div>
                            </footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5" style="background: linear-gradient(135deg, #1a1a1a, #2d2d2d); color: white;">
        <div class="container text-center py-3">
            <h2 class="fw-bold mb-3">Start Your Digital Transformation Today</h2>
            <p class="mb-4 opacity-75 col-md-6 mx-auto">Whether you're a small farmer or a large agri company, we have the right tools to help you grow.</p>
            <a href="{{ route('register') }}" class="btn fw-bold px-5 py-3 rounded-pill me-2" style="background: var(--primary); color: white;">Get Started Free</a>
            <a href="{{ route('pricing') }}" class="btn btn-outline-light fw-bold px-5 py-3 rounded-pill">View Pricing</a>
        </div>
    </section>

@endsection