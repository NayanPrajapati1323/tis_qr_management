<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Details</title>


    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial;
            background: #f9fafb;
            color: #1f2937;
        }

        .background-gradient {
            position: fixed;
            inset: 0;
            height: 400px;
            background: linear-gradient(135deg, #ecfdf5, #fefce8, #fff7ed);
            z-index: -1;
        }

        .page-container {
            padding: 16px;
        }

        .card {
            max-width: 768px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
            overflow: hidden;
        }

        /* ================= HEADER ================= */
        .card-header {
            padding: 24px;
            background: linear-gradient(135deg, #ecfdf5, #fefce8);
        }

        .header-content {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .avatar {
            width: 96px;
            height: 96px;
            border-radius: 8px;
            overflow: hidden;
            background: #e5e7eb;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .company-name {
            font-size: 22px;
            font-weight: 700;
        }

        .company-detail {
            font-size: 14px;
            color: #4b5563;
        }

        /* ================= CONTENT ================= */
        .card-content {
            padding: 24px;
        }

        .crop-name {
            font-size: 22px;
            font-weight: 600;
        }

        /* ================= SLIDER FIX ================= */
        /* ================= VARIETIES GRID ================= */
        .varieties-section {
            width: 100%;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .varieties-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .variety-item {
            text-align: center;
        }

        .variety-image-wrapper {
            width: 100%;
            height: 250px;
            border-radius: 10px;
            overflow: hidden;
            background: #f3f4f6;
            margin-bottom: 8px;
        }

        .variety-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .variety-name {
            font-size: 14px;
            font-weight: 500;
        }

        /* ================= LANGUAGE ACCORDION ================= */

        .prose-content {
            width: 100%;
            margin-top: 24px;
        }

        /* Accordion container */
        .language-accordion {

            border-radius: 12px;
            margin-bottom: 14px;
            overflow: hidden;
            background: #eef2f7;
        }

        /* Header */
        .language-header {
            list-style: none;
            padding: 16px 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        /* Remove default arrow */
        .language-header::-webkit-details-marker {
            display: none;
        }

        /* Icon */
        .language-icon {
            width: 22px;
            height: 22px;
            color: #374151;
            transition: transform 0.35s ease;
        }

        /* Toggle Plus/Minus */
        details:not([open]) .icon-minus {
            display: none;
        }

        details[open] .icon-plus {
            display: none;
        }

        /* Content wrapper (animated) */
        .language-content {
            padding: 0 18px;
            background: #ffffff;
            font-size: 14px;
            line-height: 1.7;
            color: #374151;

            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.3s ease;
        }

        /* Open state animation */
        .language-accordion[open] .language-content {
            padding: 18px;
            max-height: none;
            /* unlimited content */
        }

        /* Hover + active feel */
        .language-header:hover {
            background: #eef2f7;
        }

        .language-accordion[open] summary {
            background: #eef2f7;
        }


        /* ================= MOBILE ================= */
        @media(max-width:640px) {
            .varieties-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .variety-image-wrapper {
                height: 140px;
            }
        }
    </style>
</head>

<body>

    <div class="background-gradient"></div>

    <div class="page-container">
        <div class="card">

            <!-- HEADER -->
            <div class="card-header">
                <div class="header-content">
                    <div class="avatar">
                        <img src="{{ $data->company_logo ?? '' }}">
                    </div>
                    <div>
                        <div class="company-name">{{ $data->company_name }}</div>
                        @if(!empty($data->address))
                            <div class="company-detail" style="margin-top:4px;"><strong>Address:</strong><br>
                                {{ $data->address }}</div>
                        @endif
                        @if(!empty($data->email))
                            <div class="company-detail" style="margin-top:2px;"><strong>Email:</strong><br>
                                {{ $data->email }}
                            </div>
                        @endif
                        @php
                            $helplines = array_filter([$data->helpline_number_primary, $data->helpline_number_secondary]);
                        @endphp
                        @if(!empty($helplines))
                            <div class="company-detail" style="margin-top:2px;">
                                <strong>Customer Care No:</strong><br>
                                {{ implode(', ', $helplines) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="card-content">

                <h2 class="crop-name">{{ $data->crop_name }}</h2>

                <!-- SLIDER -->
                <!-- SLIDER -->
                <!-- SLIDER -->
                @if(!empty($data->varieties))
                    <div class="varieties-section">
                        <h3 class="section-title">Our Varieties</h3>

                        <div class="varieties-grid">
                            @foreach($data->varieties as $v)
                                <div class="variety-item">
                                    <div class="variety-image-wrapper">
                                        <img src="{{ $v->image }}">
                                    </div>
                                    <div class="variety-name">{{ $v->name }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- LANGUAGE -->
                @if(!empty($data->languages))
                    <div class="prose-content">

                        @foreach($data->languages as $lang)
                            <details class="language-accordion">
                                <summary class="language-header">
                                    <span class="language-title">
                                        {{ $lang->name}}
                                    </span>

                                    <!-- Plus Icon -->
                                    <svg class="language-icon icon-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 5v14m-7-7h14" />
                                    </svg>

                                    <!-- Minus Icon -->
                                    <svg class="language-icon icon-minus" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14" />
                                    </svg>
                                </summary>

                                <div class="language-content">
                                    {!! $lang->description !!}
                                </div>
                            </details>
                        @endforeach

                    </div>

                @endif

            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.language-accordion').forEach((accordion) => {
            accordion.addEventListener('toggle', function () {
                if (this.open) {
                    document.querySelectorAll('.language-accordion').forEach((other) => {
                        if (other !== this && other.open) {
                            other.open = false;
                        }
                    });
                }
            });
        });


    </script>

</body>

</html>