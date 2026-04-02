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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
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
        /* Search Section Styles */
        .search-section {
            padding: 40px 0 20px;
            background: var(--white);
            position: relative;
            z-index: 100;
        }
        .search-container {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }
        .search-input {
            width: 100%;
            padding: 1.25rem 3rem 1.25rem 1.5rem;
            border-radius: 50px;
            border: 1px solid var(--border);
            font-size: 1.1rem;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: var(--shadow-lg);
        }
        .search-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 50px;
            padding: 0.75rem 2rem;
        }
        .suggestions-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            margin-top: 10px;
            display: none;
            z-index: 1000;
            overflow: hidden;
            border: 1px solid var(--border);
        }
        .suggestions-dropdown.active {
            display: block;
        }
        .suggestion-group {
            padding: 10px 0;
        }
        .suggestion-header {
            padding: 5px 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-light);
            background: var(--bg-light);
        }
        .suggestion-item {
            padding: 10px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: var(--text-dark);
            transition: background 0.2s;
            cursor: pointer;
        }
        .suggestion-item:hover {
            background: #f3f4f6;
        }
        .suggestion-img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 15px;
            background: #eee;
        }
        .suggestion-info h4 {
            font-size: 0.95rem;
            margin: 0;
            font-weight: 600;
        }
        .suggestion-info p {
            font-size: 0.8rem;
            margin: 0;
            color: var(--text-light);
        }
        
        /* Swiper & Card Styles */
        .swiper {
            width: 100%;
            padding: 40px 0 !important;
        }
        .swiper-wrapper {
            transition-timing-function: linear;
        }
        .swiper-slide {
            width: 300px;
            height: auto;
            display: flex;
            justify-content: center;
        }
        .qr-card {
            display: block;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            text-decoration: none;
            width: 100%;
            height: 100%;
            box-shadow: var(--shadow-sm);
        }
        .qr-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary);
        }
        .qr-img-wrapper {
            width: 100%;
            height: 200px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid var(--border);
            overflow: hidden;
            padding: 1.5rem;
        }
        .qr-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        .qr-card:hover .qr-img {
            transform: scale(1.05);
        }
        .qr-title {
            padding: 1rem 1rem 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1.1rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
        }
        .qr-company {
            padding: 0 1rem 1rem;
            color: var(--text-light);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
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
                    <li><a href="{{ route('register') }}" class="nav-btn btn-register" style="color:white;">Register</a></li>
                @endauth
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content fade-in-up">
                <h1>Create & Manage <span class="highlight">Smart QR Codes</span> For Your Business</h1>
                <p>Generate, track, and share digital QRs seamlessly with our advanced management system. Built for global connectivity.</p>
                <div class="hero-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary">Start Your Journey</a>
                    <a href="#features" class="btn btn-outline">Learn More</a>
                </div>
            </div>
            <div class="hero-image">
                @php
                    $heroImage = asset('storage/landing_page_image.png');
                    $localHeroExists = file_exists(public_path('storage/landing_page_image.png'));
                @endphp
                @if($localHeroExists)
                    <img src="{{ $heroImage }}" alt="Hero Image">
                @else
                    <!-- Beautiful Inline SVG Alternative -->
                    <svg viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:var(--primary);stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#d66a15;stop-opacity:1" />
                            </linearGradient>
                            <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
                            </linearGradient>
                            <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
                                <feDropShadow dx="0" dy="15" stdDeviation="15" flood-opacity="0.1"/>
                            </filter>
                        </defs>
                        <!-- Background Circle -->
                        <circle cx="250" cy="250" r="220" fill="url(#grad1)" opacity="0.05" />
                        <!-- Smartphone Box -->
                        <rect x="130" y="60" width="240" height="400" rx="30" fill="white" filter="url(#shadow)" stroke="#e5e7eb" stroke-width="2"/>
                        <!-- Screen -->
                        <rect x="145" y="80" width="210" height="350" rx="15" fill="#f9fafb" />
                        <!-- Top Notch -->
                        <path d="M 220 80 Q 250 80 250 90 Q 250 80 280 80" stroke="#e5e7eb" stroke-width="3" fill="none" />
                        <!-- QR Code Elements (Simplified) -->
                        <rect x="180" y="160" width="140" height="140" rx="10" fill="white" stroke="url(#grad1)" stroke-width="4"/>
                        <!-- QR Inner Squares -->
                        <rect x="195" y="175" width="25" height="25" rx="5" fill="var(--primary)"/>
                        <rect x="280" y="175" width="25" height="25" rx="5" fill="var(--primary)"/>
                        <rect x="195" y="260" width="25" height="25" rx="5" fill="var(--primary)"/>
                        <!-- QR Data Blocks -->
                        <rect x="235" y="175" width="30" height="25" rx="4" fill="#1f2937"/>
                        <rect x="195" y="215" width="40" height="15" rx="4" fill="#1f2937"/>
                        <rect x="250" y="215" width="55" height="15" rx="4" fill="#1f2937"/>
                        <rect x="280" y="245" width="25" height="40" rx="4" fill="#1f2937"/>
                        <rect x="235" y="245" width="30" height="15" rx="4" fill="#1f2937"/>
                        <rect x="235" y="270" width="30" height="15" rx="4" fill="var(--primary)"/>
                        <!-- Scanner Line -->
                        <line x1="160" y1="230" x2="340" y2="230" stroke="url(#grad2)" stroke-width="4" stroke-linecap="round" opacity="0.8">
                            <animate attributeName="y1" values="150;290;150" dur="2s" repeatCount="indefinite" />
                            <animate attributeName="y2" values="150;290;150" dur="2s" repeatCount="indefinite" />
                        </line>
                        <!-- Crop Leaf -->
                        <path d="M 320 380 Q 320 300 370 280 Q 370 380 320 380 Z" fill="url(#grad2)" filter="url(#shadow)"/>
                        <!-- Product Details Lines -->
                        <rect x="170" y="325" width="160" height="12" rx="6" fill="#e5e7eb"/>
                        <rect x="170" y="350" width="120" height="12" rx="6" fill="#e5e7eb"/>
                        <!-- Checkmark -->
                        <circle cx="250" cy="390" r="25" fill="url(#grad2)"/>
                        <path d="M 238 390 L 246 398 L 262 382" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                @endif
            </div>
        </div>
    </section>

    <!-- Global Search Section -->
    <section class="search-section">
        <div class="container">
            <div class="search-container">
                <form action="#" method="GET" onsubmit="return false;">
                    <div class="position-relative">
                        <input type="text" id="globalSearch" class="search-input" 
                            placeholder="Search for clients or products..." autocomplete="off">
                        <button class="btn btn-primary search-btn">Search</button>
                    </div>
                </form>
                <div id="searchSuggestions" class="suggestions-dropdown">
                    <!-- Suggestions will be injected here -->
                </div>
            </div>
        </div>
    </section>

    <!-- Marquee Section (Clients) -->
    <section class="marquee-section">
            <div class="container">
                <div class="section-header mb-5">
                    <h2 class="fw-bold mb-2">{{ __('Our Trusted Clients') }}</h2>
                    <p class="text-muted mb-0">{{ __('Leading companies trust our solutions') }}</p>
                </div>
            </div>

            <div class="swiper client-swiper">
                <div class="swiper-wrapper">
                    @foreach($companiesRow1 as $company)
                        <div class="swiper-slide">
                            <a href="{{ route('client.public_qrs', $company->username ?? base64_encode($company->id)) }}" class="client-card">
                                <div class="qr-img-wrapper">
                                    @php
                                        $logo = $company->logo;
                                        if (empty($logo) && $company->company) {
                                            $logo = $company->company->logo;
                                        }
                                        $logoUrl = null;
                                        if ($company->thumbnail) {
                                            $logoUrl = $company->thumbnail;
                                        } elseif (!empty($logo)) {
                                            if (filter_var($logo, FILTER_VALIDATE_URL)) {
                                                $logoUrl = $logo;
                                            } elseif (file_exists(public_path('storage/' . $logo))) {
                                                $logoUrl = asset('storage/' . $logo);
                                            } elseif (file_exists(public_path($logo))) {
                                                $logoUrl = asset($logo);
                                            } elseif (file_exists(public_path('assets/' . $logo))) {
                                                $logoUrl = asset('assets/' . $logo);
                                            } elseif (file_exists(public_path('images/' . $logo))) {
                                                $logoUrl = asset('images/' . $logo);
                                            }
                                        }
                                    @endphp
                                    @if($logoUrl)
                                        <img src="{{ $logoUrl }}" class="qr-img" alt="{{ $company->name }}">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted fw-bold small rounded-circle">
                                            {{ $company->name }}
                                        </div>
                                    @endif
                                </div>
                                <div class="qr-title">{{ $company->name }}</div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
    </section>

    <!-- Marquee Section (Generated QRs) -->
    <section class="marquee-section">
            <div class="container mt-5">
                <div class="section-header mb-5">
                    <h2 class="fw-bold mb-2">{{ __('Generated QRs') }}</h2>
                    <p class="text-muted mb-0">{{ __('Explore our latest generated QRs') }}</p>
                </div>
            </div>

            <div class="swiper product-swiper">
                <div class="swiper-wrapper">
                    @foreach($qrsRow1 as $qr)
                        <div class="swiper-slide">
                            <a href="{{ route('qr.show', $qr->uuid ?? $qr->id) }}" class="qr-card">
                                <div class="qr-img-wrapper">
                                    @php
                                        $thumbUrl = $qr->thumbnailUrl();
                                        $isDefault = str_contains($thumbUrl, 'default/default');
                                    @endphp

                                    @if(!$isDefault)
                                        <img src="{{ $thumbUrl }}" class="qr-img" alt="{{ $qr->name }}">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted fw-bold small">
                                            <i class="bi bi-qr-code fs-2 opacity-25"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="qr-title">{{ $qr->name }}</div>
                                <div class="qr-company">
                                    @php
                                        $pOwner = $qr->user;
                                    @endphp
                                    @if($pOwner && $pOwner->role_id == 3)
                                        {{ $pOwner->name }}
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header">
                <h2>Powerful QR Features for Modern Agriculture</h2>
                <p>Everything you need to generate, view, and connect your agricultural products</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                        </svg>
                    </div>
                    <h3>Global Search by QR</h3>
                    <p>Easily search and find specific generated QR codes instantly using our advanced global search functionality.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                        </svg>
                    </div>
                    <h3>View Generated QR Details</h3>
                    <p>Get a comprehensive view of each QR code, including product details, origin metrics, and complete tracking history.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                        </svg>
                    </div>
                    <h3>Client & QR Connection</h3>
                    <p>Seamlessly connect clients with their respective QR codes and products, building a transparent and trustworthy supply chain.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-header">
                <h2>Choose Your Plan</h2>
                <p>Flexible pricing options to match your business needs</p>
            </div>
            <div class="pricing-grid">
                @forelse($plans as $index => $plan)
                    <div class="pricing-card {{ $plan->is_popular ? 'featured' : '' }}">
                        @if($index === 0)
                            <div class="pricing-badge best-value">Best Value</div>
                        @elseif($index === 1)
                            <div class="pricing-badge popular">Most Popular</div>
                        @elseif($index === 2)
                            <div class="pricing-badge recommended">Recommended</div>
                        @endif
                        <h3>{{ $plan->name }}</h3>
                        <div class="price">
                            ₹{{ number_format($plan->price, 0) }}
                            <span>/ per QR</span>
                        </div>
                        <span class="duration">
                            @if($plan->min_qty && $plan->sale_limit)
                                Range: {{ $plan->min_qty }} to {{ $plan->sale_limit }} QR Codes
                            @elseif($plan->sale_limit)
                                Up to {{ number_format($plan->sale_limit) }} QR Codes
                            @else
                                Unlimited QR Codes
                            @endif
                        </span>
                        <a href="{{ route('register') }}" class="btn {{ $index === 1 ? 'btn-primary' : 'btn-outline' }}">Get
                            Started</a>
                    </div>
                @empty
                    <!-- Default Plans if no plans in database -->
                    <div class="pricing-card">
                        <div class="pricing-badge recommended">Recommended</div>
                        <h3>Starter</h3>
                        <div class="price">
                            ₹2,000
                            <span>/ per QR</span>
                        </div>
                        <span class="duration">Range: 1 to 4 QR Codes</span>
                        <a href="{{ route('register') }}" class="btn btn-outline">Get Started</a>
                    </div>
                    <div class="pricing-card featured">
                        <div class="pricing-badge popular">Most Popular</div>
                        <h3>Professional</h3>
                        <div class="price">
                            ₹1,750
                            <span>/ per QR</span>
                        </div>
                        <span class="duration">Range: 5 to 9 QR Codes</span>
                        <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                    </div>
                    <div class="pricing-card">
                        <div class="pricing-badge best-value">Best Value</div>
                        <h3>Enterprise</h3>
                        <div class="price">
                            ₹1,500
                            <span>/ per QR</span>
                        </div>
                        <span class="duration">Range: 10 to 14 QR Codes</span>
                        <a href="{{ route('register') }}" class="btn btn-outline">Get Started</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats" id="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="number">10K+</span>
                    <span class="label">QR Codes Generated</span>
                </div>
                <div class="stat-item">
                    <span class="number">500+</span>
                    <span class="label">Active Users</span>
                </div>
                <div class="stat-item">
                    <span class="number">50K+</span>
                    <span class="label">Products Tracked</span>
                </div>
                <div class="stat-item">
                    <span class="number">99.9%</span>
                    <span class="label">Uptime</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your Agricultural Business?</h2>
                <p>Join thousands of farmers and producers who trust our platform for their product management needs.
                </p>
                <div class="cta-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary">Start Your Journey</a>
                    <a href="/admin/login" class="btn btn-outline">Sign In</a>
                </div>
            </div>
        </div>
    </section>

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
    <style>
        /* Client Card Specific Styles */
        .client-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 1.5rem;
            height: 100%;
            width: 100%;
            text-decoration: none;
            color: inherit;
            transition: transform 0.3s ease;
            border: 1px solid var(--border);
            border-radius: 10px;
        }
        
        .client-card:hover {
            transform: translateY(-5px);
        }

        .client-card .qr-img-wrapper {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 1rem auto;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
        }

        .client-card .qr-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .client-card .qr-title {
            width: 100%;
            font-weight: 600;
            color: var(--text-dark);
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Common configuration for linear infinite scroll
            const getSwiperConfig = (itemCount) => {
                const isScrollable = itemCount >= 5;
                return {
                    slidesPerView: 'auto',
                    spaceBetween: 30,
                    loop: isScrollable,
                    speed: 3000, 
                    allowTouchMove: isScrollable, 
                    autoplay: isScrollable ? {
                        delay: 0,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: false, 
                    } : false,
                    centerInsufficientSlides: true,
                    pagination: false,
                    observer: true,
                    observeParents: true,
                };
            };

            // Initialize Client Swiper
            const clientCount = {{ $companiesRow1->count() }};
            const clientSwiper = new Swiper('.client-swiper', getSwiperConfig(clientCount));

            // Initialize Product Swiper (Now Generated QRs)
            const qrCount = {{ $qrsRow1->count() }};
            const productSwiper = new Swiper('.product-swiper', getSwiperConfig(qrCount));

            // Ensure autoplay continues even after potential interruptions
            const restartAutoplay = () => {
                if (clientSwiper && clientSwiper.autoplay && !clientSwiper.autoplay.running && clientCount >= 5) {
                    clientSwiper.autoplay.start();
                }
                if (productSwiper && productSwiper.autoplay && !productSwiper.autoplay.running && qrCount >= 5) {
                    productSwiper.autoplay.start();
                }
            };

            document.addEventListener('scroll', restartAutoplay, { passive: true });
            document.addEventListener('visibilitychange', restartAutoplay);
            window.addEventListener('focus', restartAutoplay);

            // Search Autocomplete Logic
            const searchInput = document.getElementById('globalSearch');
            const suggestionsBox = document.getElementById('searchSuggestions');
            let debounceTimer;

            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                clearTimeout(debounceTimer);
                
                if (query.length < 2) {
                    suggestionsBox.classList.remove('active');
                    suggestionsBox.innerHTML = '';
                    return;
                }

                debounceTimer = setTimeout(() => {
                    fetchSuggestions(query);
                }, 300);
            });

            // Close suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                    suggestionsBox.classList.remove('active');
                }
            });

            function fetchSuggestions(query) {
                fetch(`{{ route('search.suggestions') }}?query=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        let html = '';
                        
                        // Clients Group
                        if (data.clients && data.clients.length > 0) {
                            html += `<div class="suggestion-header">Clients</div>`;
                            data.clients.forEach(client => {
                                html += `
                                    <a href="${client.url}" class="suggestion-item">
                                        <div class="suggestion-img-wrapper">
                                             <img src="${client.image || '{{ asset('default/default.jpg') }}'}" class="suggestion-img" alt="${client.name}">
                                        </div>
                                        <div class="suggestion-info">
                                            <h4>${client.name}</h4>
                                            <p>View Products</p>
                                        </div>
                                    </a>
                                `;
                            });
                        }

                        // Products Group
                        if (data.products && data.products.length > 0) {
                            html += `<div class="suggestion-header">Products</div>`;
                            data.products.forEach(product => {
                                html += `
                                    <a href="${product.url}" class="suggestion-item">
                                        <div class="suggestion-img-wrapper">
                                            <img src="${product.image || '{{ asset('default/default.jpg') }}'}" class="suggestion-img" alt="${product.name}">
                                        </div>
                                        <div class="suggestion-info">
                                            <h4>${product.name}</h4>
                                            <p>View Details</p>
                                        </div>
                                    </a>
                                `;
                            });
                        }

                        if (html === '') {
                             html = `<div class="p-3 text-center text-muted">No results found for "${query}"</div>`;
                        }

                        suggestionsBox.innerHTML = html;
                        suggestionsBox.classList.add('active');
                    })
                    .catch(error => {
                        console.error('Error fetching suggestions:', error);
                    });
            }
        });
    </script>
</body>

</html>