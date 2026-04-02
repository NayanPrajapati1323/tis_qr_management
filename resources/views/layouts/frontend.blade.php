@php
    $title = $generaleSetting?->title ?? config('app.name', 'QR Management System');
    $favicon = $generaleSetting?->favicon ?? asset('assets/favicon.png');
    $logo = $generaleSetting?->logo ?? asset('assets/logo.png');
    $primaryColor = $generaleSetting?->primary_color ?? '#ef7f1a';
    $secondaryColor = $generaleSetting?->secondary_color ?? '#fce5d1';
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Digital QR Code Management System</title>
    <meta name="description"
        content="Professional QR code management system for agricultural products. Track, manage, and authenticate your crops with advanced digital solutions.">
    <link rel="shortcut icon" type="image/png" href="{{ $favicon }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary:
                {{ $primaryColor }}
            ;
            --secondary:
                {{ $secondaryColor }}
            ;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
            --white: #ffffff;
            --success: #10b981;
            --border: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            overflow-x: hidden;
            background: var(--white);
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            z-index: 1000;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(239, 127, 26, 0.1);
            padding: 0 !important;
        }

        .navbar.scrolled {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            border-bottom-color: rgba(239, 127, 26, 0.2);
        }

        .nav-container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo img {
            height: 55px;
            width: auto;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .logo:hover img {
            transform: scale(1.05);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
            margin-bottom: 0 !important;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.9375rem;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a:not(.btn)::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-links a:not(.btn):hover::after {
            width: 100%;
        }

        .nav-btn {
            padding: 0.625rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
            font-size: 0.9375rem;
            letter-spacing: 0.3px;
        }

        .nav-btn::after {
            display: none !important;
        }

        .btn-login {
            background: transparent;
            color: var(--text-dark);
            border: 2px solid var(--border);
        }

        .btn-login:hover {
            background: var(--bg-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-register {
            background: var(--primary);
            color: var(--white);
            border: 2px solid var(--primary);
            box-shadow: 0 2px 6px rgba(239, 127, 26, 0.2);
        }

        .btn-register:hover {
            background: #d66a15;
            border-color: #d66a15;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(239, 127, 26, 0.3);
        }

        .btn {
            padding: 0.875rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 0.9375rem;
            letter-spacing: 0.3px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 2px 8px rgba(239, 127, 26, 0.25);
        }

        .btn-primary:hover {
            background: #d66a15;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 127, 26, 0.35);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 127, 26, 0.25);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 4px;
            cursor: pointer;
            padding: 8px;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: var(--text-dark);
            border-radius: 2px;
            transition: all 0.3s;
        }

        /* Hero Section */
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
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle at top right, rgba(239, 127, 26, 0.08) 0%, transparent 70%);
            pointer-events: none;
            animation: heroFloat 20s ease-in-out infinite;
        }

        @keyframes heroFloat {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(-30px, 30px) scale(1.1);
            }
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(239, 127, 26, 0.05) 0%, transparent 70%);
            pointer-events: none;
            animation: heroFloat 15s ease-in-out infinite reverse;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .hero-content .highlight {
            color: var(--primary);
            position: relative;
        }

        .hero-content p {
            font-size: 1.2rem;
            color: var(--text-light);
            margin-bottom: 2.5rem;
            line-height: 1.7;
            max-width: 540px;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .hero-image {
            position: relative;
            animation: float 6s ease-in-out infinite;
            width: 100%;
            max-width: 500px;
        }

        .hero-image img,
        .hero-image svg {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.1));
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* Features Section */
        .features {
            padding: 100px 2rem;
            background: var(--white);
            position: relative;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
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

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
        }

        .feature-card {
            padding: 2.5rem 2rem;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            border-color: rgba(239, 127, 26, 0.3);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--secondary) 0%, #fff5e6 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(239, 127, 26, 0.2);
        }

        .feature-icon svg {
            width: 32px;
            height: 32px;
            fill: var(--primary);
        }

        .feature-card h3 {
            font-size: 1.375rem;
            font-weight: 600;
            margin-bottom: 0.875rem;
            color: var(--text-dark);
            letter-spacing: -0.3px;
        }

        .feature-card p {
            color: var(--text-light);
            line-height: 1.7;
            font-size: 0.95rem;
        }

        /* Pricing Section */
        .pricing {
            padding: 100px 2rem;
            background: #fafbfc;
            border-top: 1px solid var(--border);
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-top: 3rem;
            max-width: 1100px;
            margin-left: auto;
            margin-right: auto;
        }

        .pricing-card {
            background: var(--white);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            flex-direction: column;
            overflow: visible;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .pricing-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
            border-color: rgba(239, 127, 26, 0.3);
        }

        .pricing-card.featured {
            border-color: var(--primary);
            border-width: 2px;
            box-shadow: 0 8px 24px rgba(239, 127, 26, 0.15);
        }

        .pricing-card.featured:hover {
            box-shadow: 0 16px 40px rgba(239, 127, 26, 0.2);
        }

        .pricing-badge {
            position: absolute;
            top: -12px;
            right: 24px;
            color: var(--white);
            padding: 0.4rem 1rem;
            border-radius: 16px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .pricing-badge.popular {
            background: #10b981;
        }

        .pricing-badge.recommended {
            background: #3b82f6;
        }

        .pricing-badge.best-value {
            background: var(--primary);
        }

        .pricing-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
            letter-spacing: -0.3px;
        }

        .pricing-card .price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.75rem;
            letter-spacing: -1px;
            line-height: 1;
        }

        .pricing-card .price span {
            font-size: 1rem;
            color: var(--text-light);
            font-weight: 400;
        }

        .pricing-card .duration {
            color: var(--text-light);
            margin-bottom: 2rem;
            display: block;
            font-size: 0.9375rem;
            font-weight: 500;
            line-height: 1.6;
        }

        .pricing-card .btn {
            width: 100%;
            text-align: center;
            margin-top: auto;
        }

        /* Statistics Section */
        .stats {
            padding: 100px 2rem;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .stats::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--primary) 0%, #d66a15 100%);
            opacity: 0.95;
        }

        .stats::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .stats .container {
            position: relative;
            z-index: 1;
        }

        .stat-item {
            text-align: center;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 4rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item .number {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: block;
            letter-spacing: -1px;
        }

        .stat-item .label {
            font-size: 1.0625rem;
            opacity: 0.95;
            font-weight: 500;
        }

        /* Marquee / Slider Styles */
        .marquee-section {
            padding: 80px 0;
            overflow: hidden;
            background: var(--white);
            text-align: center;
        }

        .marquee-container {
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .marquee-content {
            display: flex;
            gap: 4rem;
            width: max-content;
            animation: marquee 40s linear infinite;
        }

        .marquee-content:hover {
            animation-play-state: paused;
        }

        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* Client Logo */
        .client-logo-item {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 150px;
            height: 100px;
            filter: grayscale(100%);
            opacity: 0.6;
            transition: all 0.3s;
        }

        .client-logo-item:hover {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.05);
        }

        .client-logo-item img {
            max-width: 100%;
            max-height: 80px;
            object-fit: contain;
        }

        /* QR Card */
        .qr-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1rem;
            min-width: 220px;
            max-width: 220px;
            text-align: center;
            text-decoration: none;
            color: var(--text-dark);
            transition: all 0.3s;
            display: block;
            box-shadow: var(--shadow-sm);
        }

        .qr-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary);
        }

        .qr-img-wrapper {
            width: 100%;
            height: 180px;
            background: #f8f9fa;
            border-radius: 100px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .qr-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .qr-title {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .qr-company {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        /* CTA Section */
        .cta {
            padding: 100px 2rem;
            background: var(--white);
            border-top: 1px solid var(--border);
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            padding: 3rem;
            background: linear-gradient(135deg, #fff9f0 0%, #ffffff 100%);
            border-radius: 16px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .cta-content:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(239, 127, 26, 0.12);
            border-color: rgba(239, 127, 26, 0.2);
        }

        .cta-content h2 {
            font-size: 2.25rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .cta-content p {
            font-size: 1.125rem;
            color: var(--text-light);
            margin-bottom: 2rem;
            line-height: 1.7;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Footer */
        .footer {
            background: #1a1a1a;
            color: var(--white);
            padding: 60px 2rem 30px;
            border-top: 1px solid #2d2d2d;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section h3 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--white);
            letter-spacing: 0.3px;
        }

        .footer-section p {
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.8;
            margin-bottom: 1rem;
            font-size: 0.9375rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9375rem;
        }

        .footer-links a:hover {
            color: var(--primary);
            padding-left: 4px;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            color: rgba(255, 255, 255, 0.65);
            font-size: 0.9375rem;
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .nav-links {
                position: fixed;
                top: 70px;
                right: -100%;
                width: 300px;
                height: calc(100vh - 70px);
                background: var(--white);
                flex-direction: column;
                padding: 2rem 1.5rem;
                box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
                transition: right 0.3s;
                align-items: stretch;
                gap: 0.75rem;
            }

            .nav-links.active {
                right: 0;
            }

            .nav-links li {
                width: 100%;
            }

            .nav-links a {
                display: block;
                padding: 0.75rem 1rem;
                text-align: center;
            }

            .nav-btn {
                width: 100%;
                text-align: center;
                padding: 0.875rem 1.5rem;
                margin: 0;
            }

            .hamburger {
                display: flex;
            }

            .hero {
                padding: 100px 1.5rem 80px;
            }

            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2.5rem;
            }

            .hero-content h1 {
                font-size: 2.25rem;
                line-height: 1.2;
            }

            .hero-content p {
                font-size: 1.0625rem;
                margin: 0 auto 2rem;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image {
                order: -1;
                max-width: 380px;
                margin: 0 auto;
                width: 100%;
            }

            .hero-image svg {
                width: 100%;
                height: auto;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .section-header p {
                font-size: 1.0625rem;
            }

            .features,
            .pricing,
            .stats,
            .cta {
                padding: 80px 1.5rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .feature-card {
                max-width: 500px;
                margin: 0 auto;
            }

            .pricing-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
                max-width: 450px;
                margin-left: auto;
                margin-right: auto;
            }

            .pricing-card {
                max-width: 100%;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .cta-content {
                padding: 2.5rem 2rem;
            }

            .cta-content h2 {
                font-size: 2rem;
            }
        }

        @media (max-width: 640px) {
            .nav-container {
                padding: 1rem 1.5rem;
            }

            .logo img {
                height: 45px;
            }

            .hero {
                padding: 100px 1.25rem 60px;
            }

            .hero-content h1 {
                font-size: 1.875rem;
                line-height: 1.2;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .hero-image {
                max-width: 320px;
                width: 100%;
            }

            .hero-image svg {
                width: 100%;
                height: auto;
            }

            .btn {
                padding: 0.875rem 1.75rem;
                font-size: 0.9375rem;
            }

            .section-header h2 {
                font-size: 1.75rem;
            }

            .section-header p {
                font-size: 1rem;
            }

            .features,
            .pricing,
            .stats,
            .cta {
                padding: 60px 1.25rem;
            }

            .features-grid {
                gap: 1.75rem;
            }

            .feature-card {
                padding: 2rem 1.5rem;
                max-width: 100%;
            }

            .pricing-grid {
                gap: 1.75rem;
                max-width: 100%;
            }

            .pricing-card {
                padding: 2rem 1.5rem;
            }

            .pricing-card .price {
                font-size: 2.25rem;
            }

            .pricing-badge {
                top: -10px;
                right: 20px;
                padding: 0.35rem 0.875rem;
                font-size: 0.6875rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .stat-item .number {
                font-size: 2.75rem;
            }

            .stat-item .label {
                font-size: 1rem;
            }

            .cta-content {
                padding: 2rem 1.5rem;
            }

            .cta-content h2 {
                font-size: 1.75rem;
            }

            .cta-content p {
                font-size: 1rem;
            }

            .footer {
                padding: 50px 1.25rem 25px;
            }

            .footer-content {
                gap: 2rem;
            }
        }

        @media (max-width: 480px) {
            .nav-links {
                width: 100%;
                right: -100%;
            }

            .nav-container {
                padding: 0.875rem 1rem;
            }

            .logo img {
                height: 40px;
            }

            .hero {
                padding: 90px 1rem 50px;
            }

            .hero-content h1 {
                font-size: 1.625rem;
            }

            .hero-content p {
                font-size: 0.9375rem;
            }

            .hero-image {
                max-width: 280px;
                width: 100%;
            }

            .hero-image svg {
                width: 100%;
                height: auto;
                min-height: 280px;
            }

            .hero-buttons {
                flex-direction: column;
                width: 100%;
                gap: 0.75rem;
            }

            .hero-buttons .btn {
                width: 100%;
            }

            .section-header h2 {
                font-size: 1.5rem;
            }

            .section-header p {
                font-size: 0.9375rem;
            }

            .features,
            .pricing,
            .stats,
            .cta {
                padding: 50px 1rem;
            }

            .features-grid {
                gap: 1.5rem;
            }

            .feature-card {
                padding: 1.75rem 1.25rem;
            }

            .feature-icon {
                width: 56px;
                height: 56px;
            }

            .feature-icon svg {
                width: 28px;
                height: 28px;
            }

            .feature-card h3 {
                font-size: 1.25rem;
            }

            .feature-card p {
                font-size: 0.9375rem;
            }

            .pricing-grid {
                gap: 1.5rem;
            }

            .pricing-card {
                padding: 1.75rem 1.25rem;
            }

            .pricing-card h3 {
                font-size: 1.375rem;
            }

            .pricing-card .price {
                font-size: 2rem;
            }

            .pricing-card .price span {
                font-size: 0.9375rem;
            }

            .pricing-card .duration {
                font-size: 0.875rem;
                margin-bottom: 1.5rem;
            }

            .pricing-badge {
                top: -10px;
                right: 16px;
                padding: 0.3rem 0.75rem;
                font-size: 0.625rem;
            }

            .stat-item {
                padding: 1.25rem 1rem;
            }

            .stat-item .number {
                font-size: 2.25rem;
            }

            .stat-item .label {
                font-size: 0.9375rem;
            }

            .cta-content {
                padding: 1.75rem 1.25rem;
            }

            .cta-content h2 {
                font-size: 1.5rem;
            }

            .cta-content p {
                font-size: 0.9375rem;
            }

            .cta-buttons {
                flex-direction: column;
                width: 100%;
                gap: 0.75rem;
            }

            .cta-buttons .btn {
                width: 100%;
            }

            .footer {
                padding: 40px 1rem 20px;
            }

            .footer-section h3 {
                font-size: 1rem;
            }

            .footer-section p,
            .footer-links a {
                font-size: 0.875rem;
            }

            .footer-bottom {
                font-size: 0.875rem;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="logo">
                <img src="{{ $logo }}" alt="{{ $title }}">
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="{{ route('public_qrs.all') }}">Generated QRs</a></li>
                <li><a href="{{ route('clients.all') }}">Clients</a></li>
                <li><a href="{{ route('features') }}">Features</a></li>
                <li><a href="{{ route('pricing') }}">Pricing</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                @auth
                    @php 
                        $user = Auth::user();
                        $siteUrl = $user->website_active && $user->username ? route('user.landing', $user->username) : null;
                    @endphp
                    @if($siteUrl)
                    <li>
                        <a href="{{ $siteUrl }}" class="nav-btn" style="background:var(--primary);color:var(--white);border:none;">
                            Visit My Site
                        </a>
                    </li>
                    @endif
                    <li><a href="{{ route('admin.dashboard.index') }}" class="nav-btn btn-login">Dashboard</a></li>
                @else
                    <li><a href="/admin/login" class="nav-btn btn-login">Login</a></li>
                    <li><a href="{{ route('register') }}" class="nav-btn btn-register" style="color:white;">Register</a>
                    </li>
                @endauth
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <main style="padding-top: 100px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>{{ $title }}</h3>
                <p>Professional QR code management system for agricultural products. Track, manage, and authenticate
                    your crops with advanced digital solutions.</p>
            </div>
            <div class="footer-section">
                <h3>Product</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('features') }}">Features</a></li>
                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('register') }}">Get Started</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Company</h3>
                <ul class="footer-links">
                    <li><a href="#">About</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Legal</h3>
                <ul class="footer-links">
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                    <li><a href="#">GDPR</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ $title }}. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.classList.toggle('active');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('active');
                hamburger.classList.remove('active');
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu after clicking
                    navLinks.classList.remove('active');
                    hamburger.classList.remove('active');
                }
            });
        });

        // Navbar scroll effect
        let lastScroll = 0;
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            lastScroll = currentScroll;
        });

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all feature cards and pricing cards
        document.querySelectorAll('.feature-card, .pricing-card, .stat-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(el);
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>