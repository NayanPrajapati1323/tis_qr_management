@php
    $primaryColor = $page->primary_color ?? $generaleSetting?->primary_color ?? '#ef7f1a';

    // Determine the highest contrast text color (dark or light) for a given background
    $hex = str_replace('#', '', $primaryColor);
    if (strlen($hex) == 3) {
        $hex = str_repeat(substr($hex, 0, 1), 2) . str_repeat(substr($hex, 1, 1), 2) . str_repeat(substr($hex, 2, 1), 2);
    }
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    $yiq = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
    $contrastColor = ($yiq >= 140) ? '#1f2937' : '#ffffff';

    $logo = $generaleSetting?->logo ?? asset('assets/logo.png');
    $favicon = $generaleSetting?->favicon ?? asset('assets/favicon.png');
    $siteName = $generaleSetting?->title ?? config('app.name');

    // Editable content with smart defaults
    $heroTitle = $page->hero_title ?? $user->name;
    $heroSubtitle = $page->hero_subtitle ?? 'Quality Products & Trusted Service';
    $heroDesc = $page->hero_description ?? 'Explore our premium selection of products, sourced with care and delivered with passion.';
    $heroCta = $page->hero_cta_text ?? 'View My Products';
    $aboutTitle = $page->about_title ?? 'About ' . $user->name;
    $aboutDesc = $page->about_description ?? 'We are committed to providing quality products and excellent customer service. Every product is carefully selected to meet the highest standards.';
    $contactTitle = $page->contact_title ?? 'Get In Touch';
    $contactDesc = $page->contact_description ?? 'Have questions about our products? We\'d love to hear from you.';

    $stat1Num = $page->stat1_number ?? '100+';
    $stat1Lbl = $page->stat1_label ?? 'Products';
    $stat2Num = $page->stat2_number ?? '5+';
    $stat2Lbl = $page->stat2_label ?? 'Years Experience';
    $stat3Num = $page->stat3_number ?? '500+';
    $stat3Lbl = $page->stat3_label ?? 'Happy Customers';

    $userAvatar = $user->thumbnail;
    $userEmail = $user->email;
    $userPhone = $user->phone;
    $userAddress = $user->address;
    $username = $user->username;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $heroTitle }} – {{ $siteName }}</title>
    <meta name="description" content="{{ Str::limit($heroDesc, 160) }}">
    <link rel="shortcut icon" type="image/png" href="{{ $favicon }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary:
                {{ $primaryColor }}
            ;
            --primary-contrast:
                {{ $contrastColor }}
            ;
            --primary-light:
                {{ $primaryColor }}
                22;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
            --white: #ffffff;
            --border: #e5e7eb;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 20px 40px -10px rgba(0, 0, 0, 0.15);
            --radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background: var(--white);
            overflow-x: hidden;
        }

        /* === NAVBAR === */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            z-index: 1000;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid var(--primary-light);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .navbar-brand img {
            height: 44px;
            object-fit: contain;
        }

        .navbar-brand .brand-name {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            list-style: none;
        }

        .navbar-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .navbar-links a:hover {
            color: var(--primary);
        }

        .btn-visit-site {
            background: var(--primary);
            color: var(--primary-contrast);
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
            border: 2px solid var(--primary);
        }

        .btn-visit-site:hover {
            opacity: 0.88;
            transform: translateY(-1px);
            color: var(--primary-contrast);
        }

        /* === HERO === */
        .hero {
            padding: 140px 2rem 120px;
            background: linear-gradient(135deg, #fff9f0 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--border);
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle,
                    {{ $primaryColor }}
                    18 0%, transparent 70%);
            animation: float 15s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(-20px, 30px);
            }
        }

        .hero-container {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-light);
            color: var(--primary);
            padding: 0.4rem 1rem;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            border: 1px solid
                {{ $primaryColor }}
                44;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.15;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            letter-spacing: -0.5px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            color: var(--text-light);
            line-height: 1.7;
            max-width: 540px;
            margin-bottom: 2.5rem;
        }

        .hero-btns {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-primary-hero {
            background: var(--primary);
            color: var(--primary-contrast);
            padding: 0.875rem 2.25rem;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px
                {{ $primaryColor }}
                44;
        }

        .btn-primary-hero:hover {
            opacity: 0.88;
            transform: translateY(-2px);
            color: var(--primary-contrast);
            box-shadow: 0 6px 20px
                {{ $primaryColor }}
                55;
        }

        .btn-outline-hero {
            background: transparent;
            color: var(--text-dark);
            padding: 0.875rem 2.25rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.95rem;
            border: 2px solid var(--border);
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-hero:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .hero-image {
            position: relative;
            animation: float 6s ease-in-out infinite;
            width: 100%;
            max-width: 500px;
            aspect-ratio: 1 / 1;
        }

        .hero-image img,
        .hero-image svg {
            width: 100%;
            height: 100%;
            border-radius: 20px;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.1));
            object-fit: cover;
        }

        /* === STATS === */
        .stats {
            background: var(--primary);
            padding: 3.5rem 2rem;
        }

        .stats-grid {
            max-width: 900px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            text-align: center;
        }

        .stats-item h2 {
            font-size: 2.75rem;
            font-weight: 800;
            color: var(--primary-contrast);
        }

        .stats-item p {
            color: var(--primary-contrast);
            font-size: 0.9rem;
            font-weight: 500;
            margin-top: 0.25rem;
            opacity: 0.8;
        }

        /* === ABOUT === */
        .about {
            padding: 5rem 2rem;
            background: var(--bg-light);
        }

        .section-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        /* === PRODUCTS === */
        .products-section {
            padding: 5rem 2rem;
            background: var(--white);
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .section-header p {
            font-size: 1.125rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.7;
        }

        .products-grid {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.25s;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
            border-color:
                {{ $primaryColor }}
                66;
        }

        .product-img {
            height: 200px;
            overflow: hidden;
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-img .no-img {
            font-size: 3rem;
            color: #d1d5db;
        }

        .product-body {
            padding: 1rem;
        }

        .product-name {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.05rem;
        }

        .view-all-btn {
            display: block;
            text-align: center;
            margin-top: 2.5rem;
        }

        .view-all-btn a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: var(--primary-contrast);
            padding: 0.875rem 2.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.25s;
        }

        .view-all-btn a:hover {
            opacity: 0.88;
            transform: translateY(-2px);
            color: var(--primary-contrast);
        }

        /* === CONTACT === */
        .contact {
            padding: 5rem 2rem;
            background: var(--bg-light);
        }

        .contact-container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .contact h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .contact p {
            font-size: 1.125rem;
            color: var(--text-light);
            margin-bottom: 2rem;
            line-height: 1.7;
        }

        .contact-cards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1.25rem;
        }

        .contact-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem 2rem;
            text-align: center;
            min-width: 180px;
            transition: all 0.25s;
            text-decoration: none;
            color: inherit;
        }

        .contact-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow);
            transform: translateY(-2px);
        }

        .contact-card i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
            display: block;
        }

        .contact-card span {
            font-size: 0.85rem;
            color: var(--text-light);
            display: block;
            margin-bottom: 0.25rem;
        }

        .contact-card strong {
            font-size: 0.9rem;
            word-break: break-all;
        }

        /* === FOOTER === */
        .footer {
            background: var(--text-dark);
            color: rgba(255, 255, 255, 0.7);
            text-align: center;
            padding: 1.75rem 2rem;
            font-size: 0.85rem;
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .hero-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .hero-image {
                min-width: auto;
            }



            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .navbar-links {
                display: none;
            }
        }
    </style>
</head>

<body>

    {{-- ═══ NAVBAR ═══ --}}
    <nav class="navbar">
        <a href="{{ url('/') }}" class="navbar-brand">
            <img src="{{ $userAvatar ?? $logo }}" alt="{{ $user->company->company_name ?? $user->name }}">
            <span class="brand-name">{{ $user->company->company_name ?? $user->name }}</span>
        </a>
        <ul class="navbar-links">
            <li><a href="#about">About</a></li>
            <li><a href="#products">Products</a></li>
            <li><a href="#contact">Contact</a></li>
            <li>
                <a href="{{ route('client.public_qrs', $user->username ?? base64_encode($user->id)) }}"
                    class="btn-visit-site">
                    <i class="bi bi-shop me-1"></i>Visit Store
                </a>
            </li>
        </ul>
    </nav>

    {{-- ═══ HERO ═══ --}}
    <section class="hero" id="home">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="bi bi-patch-check-fill"></i>
                    Verified Seller
                </div>
                <h1>{{ $heroTitle }}<span>.</span></h1>
                <div class="hero-subtitle">{{ $heroSubtitle }}</div>
                <p>{{ $heroDesc }}</p>
                <div class="hero-btns">
                    <a href="#products" class="btn-primary-hero">
                        <i class="bi bi-grid-3x3-gap"></i>{{ $heroCta }}
                    </a>
                    <a href="#contact" class="btn-outline-hero">
                        <i class="bi bi-chat-dots"></i>Contact Me
                    </a>
                </div>
            </div>

            {{-- Hero Image --}}
            <div class="hero-image">
                @if($page->seller_image)
                    <img src="{{ $page->seller_image }}" alt="Hero Image">
                @else
                    <img src="{{ $userAvatar ?? $logo }}" alt="{{ $user->name }}">
                @endif
            </div>
        </div>
    </section>

    {{-- ═══ STATS ═══ --}}
    <section class="stats">
        <div class="stats-grid">
            <div class="stats-item">
                <h2>{{ $stat1Num }}</h2>
                <p>{{ $stat1Lbl }}</p>
            </div>
            <div class="stats-item">
                <h2>{{ $stat2Num }}</h2>
                <p>{{ $stat2Lbl }}</p>
            </div>
            <div class="stats-item">
                <h2>{{ $stat3Num }}</h2>
                <p>{{ $stat3Lbl }}</p>
            </div>
        </div>
    </section>

    {{-- ═══ ABOUT ═══ --}}
    <section class="about" id="about">
        <div class="container">
            <div class="section-header" style="margin-bottom: 0;">
                <div class="section-label">Our Story</div>
                <h2>{{ $aboutTitle }}</h2>
                <p>{{ $aboutDesc }}</p>
            </div>
        </div>
    </section>

    {{-- ═══ PRODUCTS ═══ --}}
    <section class="products-section" id="products">
        <div class="section-header">
            <div class="section-label">Our Offerings</div>
            <h2>Featured Products</h2>
            <p>Browse the latest products from {{ $user->name }}</p>
        </div>

        @if(count($products))
            <div class="products-grid">
                @foreach($products as $product)
                    @php
                        $thumb = $product->thumbnail;
                        $isDefault = str_contains($thumb, 'default/default');
                    @endphp
                    <a href="{{ route('product.show', $product->id) }}" class="product-card">
                        @if($product->discount_price)
                            <div
                                style="position:absolute;top:8px;left:8px;background:#ef4444;color:#fff;padding:0.2rem 0.6rem;border-radius:6px;font-size:0.7rem;font-weight:700;z-index:1;">
                                SALE</div>
                        @endif
                        <div class="product-img">
                            @if(!$isDefault)
                                <img src="{{ $thumb }}" alt="{{ $product->name }}">
                            @else
                                <i class="bi bi-image no-img"></i>
                            @endif
                        </div>
                        <div class="product-body">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }} {{ $product->unit ?? '' }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="view-all-btn">
                <a href="{{ route('client.public_qrs', $user->username ?? base64_encode($user->id)) }}">
                    <i class="bi bi-grid-3x3-gap"></i>View All Products
                </a>
            </div>
        @else
            <div style="text-align:center;padding:3rem;color:#9ca3af;">
                <i class="bi bi-box-seam" style="font-size:3rem;display:block;margin-bottom:1rem;"></i>
                No products listed yet.
            </div>
        @endif
    </section>

    {{-- ═══ CONTACT ═══ --}}
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="section-label">Contact</div>
            <h2>{{ $contactTitle }}</h2>
            <p>{{ $contactDesc }}</p>
            <div class="contact-cards">
                @if($userEmail)
                    <a href="mailto:{{ $userEmail }}" class="contact-card">
                        <i class="bi bi-envelope-fill"></i>
                        <span>Email</span>
                        <strong>{{ $userEmail }}</strong>
                    </a>
                @endif
                @if($userPhone)
                    <a href="tel:{{ $userPhone }}" class="contact-card">
                        <i class="bi bi-telephone-fill"></i>
                        <span>Phone</span>
                        <strong>{{ $userPhone }}</strong>
                    </a>
                @endif
                @if($userAddress)
                    <div class="contact-card">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Address</span>
                        <strong>{{ $userAddress }}</strong>
                    </div>
                @endif
                <a href="{{ route('client.public_qrs', $user->username ?? base64_encode($user->id)) }}"
                    class="contact-card">
                    <i class="bi bi-shop-window"></i>
                    <span>Online Store</span>
                    <strong>View Products</strong>
                </a>
            </div>
        </div>
    </section>

    {{-- ═══ FOOTER ═══ --}}
    <footer class="footer">
        <p>
            © {{ date('Y') }} <strong>{{ $user->name }}</strong> &nbsp;·&nbsp;
            Powered by <a href="{{ url('/') }}">{{ $siteName }}</a>
        </p>
    </footer>

</body>

</html>