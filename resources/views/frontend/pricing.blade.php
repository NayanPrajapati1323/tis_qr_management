@extends('layouts.frontend')

@section('title', 'Pricing')

@section('content')

<style>
    .pricing-hero {
        background: linear-gradient(135deg, #fff9f0 0%, #ffffff 100%);
        padding: 140px 0 120px;
        border-bottom: 1px solid var(--border);
        position: relative;
        overflow: hidden;
    }
    .pricing-hero::before {
        content: '';
        position: absolute;
        top: -100px; right: -100px;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(239,127,26,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .pricing-badge-label {
        display: inline-block;
        background: linear-gradient(135deg, var(--primary), #d66a15);
        color: white;
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        margin-bottom: 1.5rem;
    }
    .plan-card {
        background: #fff;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        border: 2px solid var(--border);
        position: relative;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .plan-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-color: var(--primary);
    }
    .plan-card.popular {
        border-color: var(--primary);
        box-shadow: 0 8px 30px rgba(239,127,26,0.2);
        background: linear-gradient(180deg, #fff9f0 0%, #ffffff 100%);
    }
    .popular-tag {
        position: absolute;
        top: -14px; left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(135deg, var(--primary), #d66a15);
        color: white;
        padding: 5px 20px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .plan-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }
    .plan-subtitle {
        font-size: 0.88rem;
        color: var(--text-light);
        margin-bottom: 1.5rem;
    }
    .plan-price-big {
        font-size: 3rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1;
        letter-spacing: -1px;
    }
    .plan-price-big sup {
        font-size: 1.3rem;
        font-weight: 600;
        vertical-align: top;
        margin-top: 8px;
        display: inline-block;
    }
    .plan-price-big sub {
        font-size: 0.9rem;
        font-weight: 400;
        color: var(--text-light);
        bottom: 0;
    }
    .plan-range {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        margin: 1rem 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .plan-features-list li {
        padding: 8px 0;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9rem;
        color: var(--text-dark);
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .plan-features-list li:last-child { border-bottom: none; }
    .plan-features-list li i { margin-top: 2px; flex-shrink: 0; }
    .plan-features-list li.disabled { color: var(--text-light); }
    .plan-features-list li.disabled i { color: #d1d5db !important; }
    .plan-cta {
        margin-top: auto;
        padding-top: 1.5rem;
    }
    .btn-plan-primary {
        display: block;
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, var(--primary), #d66a15);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1rem;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(239,127,26,0.3);
    }
    .btn-plan-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239,127,26,0.4);
        color: white;
    }
    .btn-plan-outline {
        display: block;
        width: 100%;
        padding: 14px;
        background: transparent;
        color: var(--primary);
        border: 2px solid var(--primary);
        border-radius: 10px;
        font-weight: 700;
        font-size: 1rem;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
    }
    .btn-plan-outline:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }
    /* Compare Table */
    .compare-table th { font-weight: 700; color: var(--text-dark); }
    .compare-table td, .compare-table th { padding: 14px 20px; vertical-align: middle; }
    .compare-table .row-label { font-weight: 500; color: var(--text-dark); }
    .compare-table .check { color: #10b981; font-size: 1.2rem; }
    .compare-table .cross { color: #d1d5db; font-size: 1.2rem; }
    .compare-table .highlight-col { background: #fff9f0; }
    /* FAQ */
    .faq-item {
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .faq-item:hover { border-color: rgba(239,127,26,0.3); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .faq-btn {
        width: 100%;
        text-align: left;
        background: white;
        border: none;
        padding: 18px 20px;
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-dark);
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .faq-btn .icon { transition: transform 0.3s ease; font-size: 1.2rem; color: var(--primary); }
    .faq-btn[aria-expanded="true"] .icon { transform: rotate(45deg); }
    .faq-body { padding: 0 20px 18px; color: var(--text-light); font-size: 0.93rem; line-height: 1.7; }
    /* Trust */
    .trust-item {
        text-align: center;
        padding: 2rem;
    }
    .trust-num { font-size: 2.8rem; font-weight: 800; color: var(--primary); line-height: 1; }
    .trust-label { font-size: 0.9rem; color: var(--text-light); margin-top: 0.5rem; }

    .pricing-hero h1 {
        font-size: 3.5rem !important;
        font-weight: 700 !important;
        line-height: 1.15 !important;
        color: var(--text-dark) !important;
        letter-spacing: -0.5px !important;
    }

    .pricing-hero p.fs-5 {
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
<div class="pricing-hero mt-5">
    <div class="container text-center">
        <span class="pricing-badge-label"><i class="bi bi-tag me-1"></i> Simple, Transparent Pricing</span>
        <h1 class="fw-bold display-5 mb-3">Choose the Right Plan for <span style="color: var(--primary);">Your Business</span></h1>
        <p class="text-muted col-md-7 mx-auto fs-5">
            No hidden fees. No surprises. Just powerful QR code management at a price that works for your scale.
        </p>
    </div>
</div>

<!-- Pricing Cards -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 justify-content-center align-items-stretch">
            @forelse($plans as $index => $plan)
                @php
                    $isPopular = $index === 1; // Middle plan is most popular
                    $featuresMatrix = [
                        0 => [
                            'Full Dashboard Access',
                            'Unlimited QR Scans',
                            'High-Res QR Download',
                            'Basic Analytics',
                            'Email Support',
                            false, // Advanced Reports
                            false, // Custom Branding
                            false, // Priority Support
                            false, // API Access
                        ],
                        1 => [
                            'Full Dashboard Access',
                            'Unlimited QR Scans',
                            'High-Res QR Download',
                            'Advanced Analytics',
                            'Email Support',
                            'Advanced Reports',
                            'Custom Branding',
                            false, // Priority Support
                            false, // API Access
                        ],
                        2 => [
                            'Full Dashboard Access',
                            'Unlimited QR Scans',
                            'High-Res QR Download',
                            'Advanced Analytics',
                            'Priority Phone & Email Support',
                            'Advanced Reports',
                            'Custom Branding',
                            'Dedicated Account Manager',
                            'API Access',
                        ],
                    ];
                    $features = $featuresMatrix[$index] ?? $featuresMatrix[0];
                    $subtitles = [
                        0 => 'Perfect for individual farmers or small operations.',
                        1 => 'Best fit for growing agri businesses.',
                        2 => 'Full power for large-scale producers.',
                    ];
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="plan-card {{ $isPopular ? 'popular' : '' }}">
                        @if($isPopular)
                            <div class="popular-tag">⭐ Most Popular</div>
                        @endif
                        <div class="plan-name">{{ $plan->name }}</div>
                        <div class="plan-subtitle">{{ $subtitles[$index] ?? '' }}</div>
                        <div class="plan-price-big">
                            <sup>₹</sup>{{ number_format($plan->price, 0) }}<sub>/per QR</sub>
                        </div>
                        <div class="plan-range">
                            <i class="bi bi-box-seam"></i>
                            @if($plan->min_qty && $plan->sale_limit)
                                {{ $plan->min_qty }} – {{ $plan->sale_limit }} QR Codes
                            @elseif($plan->sale_limit)
                                Up to {{ number_format($plan->sale_limit) }} QR Codes
                            @else
                                Unlimited QR Codes
                            @endif
                        </div>
                        <ul class="list-unstyled plan-features-list mt-3">
                            @foreach($features as $feature)
                                <li class="{{ $feature === false ? 'disabled' : '' }}">
                                    <i class="bi {{ $feature !== false ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill' }}"></i>
                                    {{ $feature !== false ? $feature : '<s>'.(['Advanced Reports','Custom Branding','Priority Support','API Access'][ array_keys(array_filter($features, fn($f) => $f === false))[array_search(false, $features, true)] ?? 0 ] ?? 'Not Available').'</s>' }}
                                </li>
                            @endforeach
                        </ul>
                        <div class="plan-cta">
                            @if($isPopular)
                                <a href="{{ route('register') }}" class="btn-plan-primary">Get Started Now</a>
                            @else
                                <a href="{{ route('register') }}" class="btn-plan-outline">Get Started</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                {{-- Default 3 plans --}}
                @foreach([
                    ['name'=>'Starter','price'=>'2,000','range'=>'1 – 4 QR Codes','subtitle'=>'Perfect for individual farmers.','popular'=>false],
                    ['name'=>'Professional','price'=>'1,750','range'=>'5 – 9 QR Codes','subtitle'=>'Best for growing operations.','popular'=>true],
                    ['name'=>'Enterprise','price'=>'1,500','range'=>'10 – 14 QR Codes','subtitle'=>'Full power at scale.','popular'=>false],
                ] as $i => $p)
                <div class="col-md-6 col-lg-4">
                    <div class="plan-card {{ $p['popular'] ? 'popular' : '' }}">
                        @if($p['popular'])
                            <div class="popular-tag">⭐ Most Popular</div>
                        @endif
                        <div class="plan-name">{{ $p['name'] }}</div>
                        <div class="plan-subtitle">{{ $p['subtitle'] }}</div>
                        <div class="plan-price-big">
                            <sup>₹</sup>{{ $p['price'] }}<sub>/per QR</sub>
                        </div>
                        <div class="plan-range">
                            <i class="bi bi-box-seam"></i> {{ $p['range'] }}
                        </div>
                        <ul class="list-unstyled plan-features-list mt-3">
                            @foreach([
                                'Full Dashboard Access',
                                'Unlimited QR Scans',
                                'High-Res QR Download',
                                $i > 0 ? 'Advanced Analytics' : 'Basic Analytics',
                                $i > 0 ? 'Email Support' : 'Email Support',
                                $i > 1 ? 'Custom Branding' : null,
                                $i > 1 ? 'Dedicated Account Manager' : null,
                            ] as $f)
                                @if($f)
                                    <li><i class="bi bi-check-circle-fill text-success"></i> {{ $f }}</li>
                                @endif
                            @endforeach
                        </ul>
                        <div class="plan-cta">
                            @if($p['popular'])
                                <a href="{{ route('register') }}" class="btn-plan-primary">Get Started Now</a>
                            @else
                                <a href="{{ route('register') }}" class="btn-plan-outline">Get Started</a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            @endforelse
        </div>
        <p class="text-center text-muted mt-4 small"><i class="bi bi-shield-check me-1 text-success"></i> 14-Day Money-Back Guarantee &nbsp;|&nbsp; <i class="bi bi-lock me-1 text-success"></i> Secure Payments &nbsp;|&nbsp; <i class="bi bi-headset me-1 text-success"></i> Dedicated Support</p>
    </div>
</section>

<!-- Feature Comparison Table -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="fw-bold text-center mb-2">Plan Comparison</h2>
        <p class="text-muted text-center mb-5">See exactly what's included in each plan.</p>
        <div class="table-responsive rounded-3 border shadow-sm">
            <table class="table compare-table mb-0 table-hover">
                <thead style="background:#f9fafb;">
                    <tr>
                        <th style="width:35%;">Feature</th>
                        <th class="text-center">Starter</th>
                        <th class="text-center highlight-col" style="border-left:2px solid var(--primary); border-right:2px solid var(--primary);">
                            Professional <span class="badge ms-1" style="background:var(--primary); font-size:0.65rem;">Popular</span>
                        </th>
                        <th class="text-center">Enterprise</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['QR Code Generation', true, true, true],
                        ['Unlimited Scans', true, true, true],
                        ['High-Res QR Download', true, true, true],
                        ['Product Dashboard', true, true, true],
                        ['Crop Management', true, true, true],
                        ['Variety-Wise QR', true, true, true],
                        ['Multi-Variety QR', false, true, true],
                        ['Advanced Analytics & Reports', false, true, true],
                        ['Custom QR Branding', false, true, true],
                        ['Team / Multi-User Access', false, false, true],
                        ['Priority Phone Support', false, false, true],
                        ['Dedicated Account Manager', false, false, true],
                        ['API Access', false, false, true],
                        ['Custom Integrations', false, false, true],
                    ] as $row)
                        <tr>
                            <td class="row-label">{{ $row[0] }}</td>
                            <td class="text-center">
                                @if($row[1]) <i class="bi bi-check-circle-fill check"></i> @else <i class="bi bi-dash cross"></i> @endif
                            </td>
                            <td class="text-center highlight-col" style="border-left:2px solid var(--primary); border-right:2px solid var(--primary);">
                                @if($row[2]) <i class="bi bi-check-circle-fill check"></i> @else <i class="bi bi-dash cross"></i> @endif
                            </td>
                            <td class="text-center">
                                @if($row[3]) <i class="bi bi-check-circle-fill check"></i> @else <i class="bi bi-dash cross"></i> @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Trust Signals -->
<section class="py-5" style="background: linear-gradient(135deg, #fff9f0 0%, #fff 100%); border-top: 1px solid var(--border);">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3 trust-item">
                <div class="trust-num">10K+</div>
                <div class="trust-label">QR Codes Generated</div>
            </div>
            <div class="col-6 col-md-3 trust-item">
                <div class="trust-num">500+</div>
                <div class="trust-label">Happy Businesses</div>
            </div>
            <div class="col-6 col-md-3 trust-item">
                <div class="trust-num">99.9%</div>
                <div class="trust-label">Platform Uptime</div>
            </div>
            <div class="col-6 col-md-3 trust-item">
                <div class="trust-num">14-Day</div>
                <div class="trust-label">Money-Back Guarantee</div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fw-bold text-center mb-2">Frequently Asked Questions</h2>
                <p class="text-muted text-center mb-5">Everything you need to know about our pricing.</p>

                @foreach([
                    ['Can I upgrade or downgrade my plan?', 'Yes! You can change your plan at any time from your account settings. Upgrades take effect immediately. Downgrades apply at the start of the next billing cycle.'],
                    ['Is there a limit on how many times a QR code can be scanned?', 'No limits at all. Once you purchase a QR code, it can be scanned an unlimited number of times by any user, anywhere in the world.'],
                    ['What happens if I exceed my QR code quantity?', 'You will be notified before you reach your limit. You can easily top-up or upgrade to a higher plan to generate more QR codes.'],
                    ['Do you offer a free trial?', 'We offer a 14-day money-back guarantee on all plans. Try the platform risk-free and get a full refund if you\'re not satisfied.'],
                    ['What payment methods do you accept?', 'We accept all major payment methods including credit/debit cards, UPI, net banking, and wallets via our secure payment gateway.'],
                    ['Can I use the platform for multiple products or businesses?', 'Absolutely. Our platform supports multiple products, crop varieties, and even multiple business profiles under one account, depending on your plan.'],
                ] as $idx => $faq)
                <div class="faq-item">
                    <button class="faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $idx }}" aria-expanded="false">
                        {{ $faq[0] }}
                        <i class="bi bi-plus icon"></i>
                    </button>
                    <div id="faq{{ $idx }}" class="accordion-collapse collapse">
                        <div class="faq-body">{{ $faq[1] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary), #d66a15); color: white;">
    <div class="container text-center py-3">
        <h2 class="fw-bold mb-3">Ready to Get Started?</h2>
        <p class="mb-4 opacity-90 col-md-6 mx-auto">Join hundreds of agri businesses already using our platform to track and authenticate their products.</p>
        <a href="{{ route('register') }}" class="btn btn-light fw-bold px-5 py-3 rounded-pill me-2" style="color: var(--primary);">Create Free Account</a>
        <a href="{{ route('features') }}" class="btn btn-outline-light fw-bold px-5 py-3 rounded-pill">Learn More</a>
    </div>
</section>

<script>
    // Toggle FAQ icon on show/hide
    document.querySelectorAll('.faq-btn').forEach(btn => {
        const target = document.querySelector(btn.getAttribute('data-bs-target'));
        if (target) {
            target.addEventListener('show.bs.collapse', () => btn.setAttribute('aria-expanded', 'true'));
            target.addEventListener('hide.bs.collapse', () => btn.setAttribute('aria-expanded', 'false'));
        }
    });
</script>
@endsection