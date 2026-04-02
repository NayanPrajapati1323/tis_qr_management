@extends('layouts.app')

@section('header-title', __('QR Details'))

@section('content')
    <div class="d-flex justify-content-end align-items-center">

        <div class="d-flex gap-2">
            <a href="{{ route('admin.qr.index') }}" class="btn btn-m btn-outline-primary">
                {{ __('Back to List') }}
            </a>
            <button type="button" class="btn btn-m btn-primary" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
                <i class="bi bi-qr-code"></i> {{ __('View QR Code') }}
            </button>
        </div>
    </div>


    <div class="card mt-3 shadow-sm border-0 rounded-4">
        <div class="card-body p-4 p-lg-5">
            @php
                $sliderImages = [];
                // Add Main Thumbnail
                if ($cropDatas->thumbnail) {
                    $sliderImages[] = [
                        'url' => $cropDatas->thumbnailUrl(),
                        'name' => $cropDatas->name
                    ];
                }
                // Add Additional Media
                if ($cropDatas->medias) {
                    foreach ($cropDatas->medias as $media) {
                        $sliderImages[] = [
                            'url' => asset('storage/' . $media->additional_thumbnail),
                            'name' => $media->name
                        ];
                    }
                }
            @endphp
            <div class="row mb-4">
                <div class="col-md-12">
                    <h5 class="mb-3">{{ __('Images') }}</h5>
                    <div class="row g-3">
                        @foreach($sliderImages as $img)
                            <div class="col-6 col-md-2">
                                <div class="d-flex flex-column h-100">
                                    <div class="rounded-5 overflow-hidden shadow-sm w-100 position-relative border"
                                        style="aspect-ratio: 1/1;">
                                        <img src="{{ $img['url'] }}" class="w-100 h-100"
                                            style="object-fit: cover; display: block;" alt="{{ $img['name'] }}">
                                    </div>
                                    <div class="mt-2 text-center text-dark fw-bold text-truncate" style="font-size: 14px;">
                                        {{ $img['name'] ?? '' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12" style="border:black 1px solid;border-radius:20px;">
                    <div class="border rounded-4 p-4">
                        <div class="mb-4">
                            <h6 class="text-muted fw-bold text-uppercase small mb-1">{{ __('Product Name') }}</h6>
                            <h4 class="fw-bold mb-0 text-dark">{{ $cropDatas->name }}</h4>
                            @if($cropDatas->old_qr_number)
                                <h5 class="text-muted mt-2 fw-normal small">
                                    <span class="fw-bold">{{ __('Old Qr Number') }}:</span> {{ $cropDatas->old_qr_number }}
                                </h5>
                            @endif
                            <h5 class="text-muted mt-2 fw-normal small">
                                <span class="fw-bold">{{ __('Start Date') }}:</span>
                                {{ $cropDatas->start_date ? \Carbon\Carbon::parse($cropDatas->start_date)->format('d M, Y') : '-' }}
                            </h5>
                            <h5 class="text-muted mt-2 fw-normal small">
                                <span class="fw-bold">{{ __('Expire Date') }}:</span>
                                {{ $cropDatas->end_date ? \Carbon\Carbon::parse($cropDatas->end_date)->format('d M, Y') : '-' }}
                            </h5>
                        </div>

                        <div class="prose-content">
                            @foreach($cropDatas->cropQrLanguages as $index => $languageData)
                                <details class="language-accordion">
                                    <summary class="language-header">
                                        <span
                                            class="language-title">{{ $languageData->language->title ?? 'Unknown Language' }}</span>

                                        <!-- Plus Icon -->
                                        <svg class="language-icon icon-plus" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 5v14m-7-7h14" />
                                        </svg>

                                        <!-- Minus Icon -->
                                        <svg class="language-icon icon-minus" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 12h14" />
                                        </svg>
                                    </summary>

                                    <div class="language-content">
                                        {!! $languageData->content !!}
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="border-top my-3"></div>

    </div>
    <!-- QR Code Modal -->
    <div class="modal fade" id="qrCodeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('QR Code') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">

                    @if($cropDatas->qr_code)
                        <div class="mb-3 p-3 border rounded d-inline-block bg-white">
                            <img src="{{ asset('storage/' . $cropDatas->qr_code) }}" alt="QR Code" class="img-fluid"
                                width="200">
                        </div>
                    @else
                        <div class="text-danger mb-3">{{ __('QR Code not generated') }}</div>
                    @endif

                    <label class="form-label text-start d-block fw-bold">{{ __('Public URL') }}</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control"
                            value="{{ route('qr.show', $cropDatas->uuid ?? $cropDatas->id) }}" id="qrUrl" readonly>
                        <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard()">
                            <i class="bi bi-clipboard"></i> {{ __('Copy') }}
                        </button>
                    </div>

                    <div class="d-flex justify-content-center gap-2">
                        @if($cropDatas->qr_code)
                            <a href="{{ asset('storage/' . $cropDatas->qr_code) }}" download="qr-{{ $cropDatas->uuid }}.png"
                                class="btn btn-success">
                                <i class="bi bi-download"></i> {{ __('PNG') }}
                            </a>
                        @endif
                        <a href="{{ route('admin.qr.download.svg', $cropDatas->uuid ?? $cropDatas->id) }}"
                            class="btn btn-warning">
                            <i class="bi bi-file-earmark-code"></i> {{ __('SVG') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard() {
            var copyText = document.getElementById("qrUrl");
            copyText.select();
            copyText.setSelectionRange(0, 99999); // For mobile devices
            navigator.clipboard.writeText(copyText.value).then(function () {
                // You can add a toast notification here
                // alert('URL Copied!');
            }, function (err) {
                console.error('Async: Could not copy text: ', err);
            });
        }
    </script>

@endsection

@push('css')
    <style>
        iframe {
            height: 380px;
        }

        /* Accordion Styles */
        details.language-accordion {
            background: #f3f4f6;
            border-radius: 12px;
            margin-bottom: 15px !important;
            overflow: hidden;
        }

        summary.language-header {
            list-style: none;
            /* Remove default marker */
            cursor: pointer;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }

        /* Webkit-specific to hide marker if list-style:none doesn't catch it */
        summary.language-header::-webkit-details-marker {
            display: none;
        }

        .language-title {
            flex: 1;
            text-align: left;
        }

        .language-icon {
            width: 20px;
            height: 20px;
            color: #374151;
        }

        details:not([open]) .icon-minus {
            display: none;
        }

        details[open] .icon-plus {
            display: none;
        }

        .language-content {
            background: #ffffff;
            padding: 20px 24px;
            font-size: 14px;
            line-height: 1.7;
            color: #374151;
        }
    </style>
@endpush