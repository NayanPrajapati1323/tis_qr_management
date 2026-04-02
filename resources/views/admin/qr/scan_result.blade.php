<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="QR Details for {{ $data->company_name ?? 'Company' }}">
    <title>QR Details - {{ $data->company_name ?? 'N/A' }}</title>
    <style>
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f9fafb;
            min-height: 100vh;
            line-height: 1.6;
            color: #1f2937;
            -webkit-font-smoothing: antialiased;
        }

        /* Background Gradient */
        .background-gradient {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 400px;
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 25%, #fefce8 50%, #fff7ed 100%);
            z-index: -1;
            pointer-events: none;
        }

        .page-container {
            min-height: 100vh;
            padding: 16px;
            position: relative;
            z-index: 1;
        }

        @media (min-width: 640px) {
            .page-container {
                padding: 24px;
            }
        }

        @media (min-width: 768px) {
            .page-container {
                padding: 32px;
            }
        }

        /* Card Styles */
        .card {
            max-width: 768px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        /* Card Header */
        .card-header {
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 50%, #fefce8 100%);
            padding: 24px;
        }

        .header-content {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        @media (min-width: 640px) {
            .header-content {
                flex-direction: row;
                align-items: center;
            }
        }

        /* Avatar */
        .avatar {
            width: 96px;
            height: 96px;
            border-radius: 8px;
            border: 2px solid #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-fallback {
            font-size: 36px;
            font-weight: 600;
            color: #6b7280;
        }

        .company-info {
            display: grid;
            gap: 2px;
        }

        .company-name {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .company-detail {
            font-size: 14px;
            color: #4b5563;
            margin: 0;
        }

        .helpline-separator {
            margin: 0 8px;
            color: #9ca3af;
        }

        /* Card Content */
        .card-content {
            padding: 24px;
        }

        .content-grid {
            display: grid;
            gap: 12px;
        }

        /* Product Header */
        .product-header {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .category-name {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        @media (min-width: 640px) {
            .category-name {
                font-size: 36px;
            }
        }

        .crop-name {
            font-size: 22px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 8px 0;
        }

        @media (min-width: 640px) {
            .crop-name {
                font-size: 26px;
            }
        }

        /* Product Image */
        .product-image-container {
            display: flex;
        }

        .product-image-wrapper {
            position: relative;
            width: 144px;
            height: 208px;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background: #f3f4f6;
        }

        .product-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Varieties Section */
        .varieties-section {
            padding: 4px 0;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 16px 0;
        }

        .varieties-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
        }

        .variety-card {
            text-align: center;
        }

        .variety-image-wrapper {
            position: relative;
            width: 144px;
            height: 208px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background: #f3f4f6;
        }

        .variety-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .variety-card:hover .variety-image-wrapper img {
            transform: scale(1.05);
        }

        .variety-name {
            margin-top: 8px;
            font-weight: 500;
            color: #374151;
            font-size: 14px;
        }

        /* Separator */
        .separator {
            height: 1px;
            background: linear-gradient(to right, transparent, #d1d5db, transparent);
            margin: 16px 0;
        }

        /* Prose Content - For HTML content display */
        .prose-content {
            max-width: none;
            white-space: pre-wrap;
            font-size: 14px;
            line-height: 1.75;
            color: #374151;
        }

        .prose-content h1,
        .prose-content h2,
        .prose-content h3,
        .prose-content h4,
        .prose-content h5,
        .prose-content h6 {
            font-weight: 600;
            color: #1f2937;
            margin-top: 1.5em;
            margin-bottom: 0.5em;
        }

        .prose-content h1 {
            font-size: 2em;
        }

        .prose-content h2 {
            font-size: 1.5em;
        }

        .prose-content h3 {
            font-size: 1.25em;
        }

        .prose-content h4 {
            font-size: 1.125em;
        }

        .prose-content p {
            margin-bottom: 1em;
            color: #374151;
        }

        .prose-content ul,
        .prose-content ol {
            margin-bottom: 1em;
            padding-left: 1.5em;
        }

        .prose-content li {
            margin-bottom: 0.5em;
        }

        .prose-content a {
            color: #2563eb;
            text-decoration: underline;
        }

        .prose-content a:hover {
            color: #1d4ed8;
        }

        .prose-content strong,
        .prose-content b {
            font-weight: 600;
            color: #1f2937;
        }

        .prose-content em,
        .prose-content i {
            font-style: italic;
        }

        .prose-content blockquote {
            border-left: 4px solid #e5e7eb;
            padding-left: 1em;
            margin: 1em 0;
            color: #6b7280;
            font-style: italic;
        }

        .prose-content pre,
        .prose-content code {
            background: #f3f4f6;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.875em;
        }

        .prose-content pre {
            padding: 1em;
            overflow-x: auto;
        }

        .prose-content code {
            padding: 0.2em 0.4em;
        }

        .prose-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1em 0;
        }

        .prose-content th,
        .prose-content td {
            border: 1px solid #e5e7eb;
            padding: 8px 12px;
            text-align: left;
        }

        .prose-content th {
            background: #f9fafb;
            font-weight: 600;
        }

        .prose-content hr {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 2em 0;
        }

        /* Error State */
        .error-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 16px;
            background: #f9fafb;
        }

        .error-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 32px;
            text-align: center;
        }

        .error-icon-wrapper {
            width: 48px;
            height: 48px;
            margin: 0 auto 16px;
            background: #fef2f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-icon {
            width: 24px;
            height: 24px;
            color: #ef4444;
        }

        .error-title {
            font-size: 24px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 8px 0;
        }

        .error-description {
            font-size: 14px;
            color: #6b7280;
            margin: 0;
        }

        /* Image placeholder/error state */
        .image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f4f6;
            color: #9ca3af;
        }

        .image-placeholder svg {
            width: 48px;
            height: 48px;
        }
    </style>
</head>

<body>
    <div class="background-gradient"></div>
    <div class="page-container">
        <div class="card">
            <!-- Company Header -->
            <div class="card-header">
                <div class="header-content">
                    <div class="avatar">
                        @if (!empty($data->company_logo))
                            <img src="{{ $data->company_logo }}" alt="{{ $data->company_name ?? 'Company' }} Logo"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <span class="avatar-fallback"
                                style="display: none;">{{ strtoupper(substr($data->company_name ?? 'C', 0, 1)) }}</span>
                        @else
                            <span class="avatar-fallback">{{ strtoupper(substr($data->company_name ?? 'C', 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="company-info">
                        <h1 class="company-name">{{ $data->company_name ?? '' }}</h1>
                        @if (!empty($data->address))
                            <p class="company-detail">{{ $data->address }}</p>
                        @endif
                        @if (!empty($data->helpline_number_primary))
                            <p class="company-detail">
                                Customer Care: {{ $data->helpline_number_primary }}
                                @if (!empty($data->helpline_number_secondary))
                                    <span class="helpline-separator">|</span>
                                    {{ $data->helpline_number_secondary }}
                                @endif
                            </p>
                        @endif
                        @if (!empty($data->email))
                            <p class="company-detail">Email: {{ $data->email }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Card Content -->
            <div class="card-content">
                <div class="content-grid">
                    <!-- Crop Name -->
                    @if (!empty($data->crop_name))
                        <h2 class="crop-name">{{ $data->crop_name }}</h2>
                    @endif
                    @if (!empty($data->category_name))
                        <h4 class="text-muted" style="margin-top:-5px; font-weight:normal;">{{ $data->category_name }}</h4>
                    @endif

                    <!-- Main Crop Image Added Here based on previous requests to show main image -->
                    @if (!empty($data->crop_image))
                        <div class="varieties-section">
                            <div class="variety-image-wrapper"
                                style="width: 100%; height: auto; max-height: 400px; margin-bottom: 20px;">
                                <img src="{{ $data->crop_image }}" alt="{{ $data->crop_name ?? 'Crop' }}"
                                    style="object-fit: contain;">
                            </div>
                        </div>
                    @endif

                    <!-- Variety Section -->
                    @if (!empty($data->varieties) && count($data->varieties) > 0)
                        <div class="varieties-section">
                            <h3 class="section-title">Our Varieties</h3>
                            <div class="varieties-grid">
                                @foreach($data->varieties as $variety)
                                    <div class="variety-card">
                                        <div class="variety-image-wrapper">
                                            <img src="{{ $variety->image }}" alt="{{ $variety->name ?? '' }}" loading="lazy"
                                                onerror="this.parentElement.innerHTML='<div class=\'image-placeholder\'><svg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\' /></svg></div>';">
                                        </div>
                                        <p class="variety-name">{{ $variety->name ?? '' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Separator -->
                    <div class="separator"></div>

                    <!-- Crop Content (Languages) -->
                    @if (!empty($data->languages) && count($data->languages) > 0)
                        <div class="prose-content">
                            @foreach($data->languages as $lang)
                                <div class="mb-4">
                                    <h4 style="font-size: 1.1em; font-weight: bold; margin-bottom: 5px;">{{ $lang->name }}</h4>
                                    <div>{!! $lang->description !!}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>

</html>