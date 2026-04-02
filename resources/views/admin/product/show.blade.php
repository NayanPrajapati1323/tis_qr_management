@extends('layouts.app')

@section('header-title', __('Product Details'))

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h4>
            {{ __('Product Details') }}
        </h4>
        <a href="{{ route('admin.product.index') }}" class="btn btn-outline-primary">
            {{ __('Back to Product List') }}
        </a>
    </div>

    <div class="card mt-3 shadow-sm">
        <div class="card-body">
            <div class="row g-4">
                @php
                    $sliderImages = [];
                    // Add Main Thumbnail
                    if ($product->thumbnail) {
                        $sliderImages[] = [
                            'url' => $product->thumbnail,
                            'name' => $product->name
                        ];
                    }
                    // Add Additional Media
                    foreach ($product->thumbnails() as $photo) {
                        $sliderImages[] = [
                            'url' => $photo->thumbnail,
                            'name' => null
                        ];
                    }
                @endphp

                <!-- Column 1: Product Info & Image -->
                <div class="col-lg-4 border-end">
                    <div class="mb-3">
                        <span class="badge bg-primary mb-2">{{ $product->brand?->name }}</span>
                        <h2 class="fw-bold">{{ $product->name }}</h2>
                        <!-- <p class="text-muted fs-5">
                                {{ $product->category->name ?? '-' }}
                            </p> -->
                    </div>

                    <!-- Main Slider Area -->
                    <div class="position-relative bg-white rounded border mb-3 d-flex align-items-center justify-content-center overflow-hidden"
                        style="height: 400px;">
                        <img id="mainCropImage" src="{{ count($sliderImages) > 0 ? $sliderImages[0]['url'] : '' }}"
                            class="img-fluid" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                    </div>

                    <!-- Thumbnails -->
                    @if(count($sliderImages) > 1)
                        <div class="d-flex align-items-center justify-content-center gap-2 mt-2">
                            <button
                                class="btn btn-dark rounded-circle border-0 d-flex justify-content-center align-items-center flex-shrink-0"
                                style="width: 30px; height: 30px;" onclick="changeSlide(-1)">
                                <i class="bi bi-chevron-left"></i>
                            </button>

                            <div class="d-flex gap-2 overflow-auto px-1 py-1 align-items-center justify-content-start"
                                style="white-space: nowrap; scrollbar-width: none;" id="thumbnailStrip">
                                @foreach($sliderImages as $key => $img)
                                    <div class="thumb-item border rounded overflow-hidden position-relative flex-shrink-0"
                                        style="width: 100px; height: 100px; cursor: pointer; transition: all 0.2s;"
                                        onclick="setSlide({{ $key }})" id="thumb-{{ $key }}">
                                        <img src="{{ $img['url'] }}" class="img-fluid"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>

                            <button
                                class="btn btn-dark rounded-circle border-0 d-flex justify-content-center align-items-center flex-shrink-0"
                                style="width: 30px; height: 30px;" onclick="changeSlide(1)">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    @endif

                </div>

                <!-- Column 2: Language Description -->
                <div class="col-lg-8">
                    <h4 class="fw-bold mb-4">
                        {{ __('Description') }}
                    </h4>

                    <div class="prose-content">
                        @foreach ($product->cropLanguages as $index => $lang)
                            <details class="language-accordion">
                                <summary class="language-header">
                                    <span
                                        class="language-title">{{ strtoupper($lang->language->title ?? 'Unknown Language') }}</span>

                                    <!-- Plus Icon -->
                                    <svg class="language-icon icon-plus" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 5v14m-7-7h14" />
                                    </svg>

                                    <!-- Minus Icon -->
                                    <svg class="language-icon icon-minus" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14" />
                                    </svg>
                                </summary>

                                <div class="language-content">
                                    {!! $lang->content !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        var sliderImages = @json($sliderImages ?? []);
        var currentSlideIndex = 0;
        var autoPlayInterval;

        function initSlider() {
            if (sliderImages.length > 0) {
                showSlide(0);
                startAutoPlay();
            }

            // Pause auto-play on hover over the slider area
            const sliderArea = document.querySelector('.col-lg-4');
            if (sliderArea) {
                sliderArea.addEventListener('mouseenter', stopAutoPlay);
                sliderArea.addEventListener('mouseleave', startAutoPlay);
            }
        }

        function startAutoPlay() {
            stopAutoPlay(); // Clear existing to be safe
            autoPlayInterval = setInterval(() => {
                changeSlide(1);
            }, 3000); // Change image every 3 seconds
        }

        function stopAutoPlay() {
            if (autoPlayInterval) clearInterval(autoPlayInterval);
        }

        function showSlide(index) {
            if (sliderImages.length === 0) return;

            if (index < 0) index = sliderImages.length - 1;
            if (index >= sliderImages.length) index = 0;

            currentSlideIndex = index;

            const imgObj = sliderImages[index];
            const mainImg = document.getElementById('mainCropImage');

            if (mainImg) mainImg.src = imgObj.url;

            // Highlight active thumb
            document.querySelectorAll('.thumb-item').forEach((el, i) => {
                if (i === index) {
                    el.classList.add('border-primary', 'border-2');
                    el.classList.remove('border');

                    // Scroll to view if needed
                    el.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest',
                        inline: 'center'
                    });
                } else {
                    el.classList.remove('border-primary', 'border-2');
                    el.classList.add('border');
                }
            });
        }

        function changeSlide(direction) {
            showSlide(currentSlideIndex + direction);
        }

        function setSlide(index) {
            showSlide(index);
        }

        document.addEventListener('DOMContentLoaded', function () {
            initSlider();
        });
    </script>
@endpush

@push('css')
    <style>
        iframe {
            height: 380px;
        }

        /* Hide scrollbar for cleaner look but allow scroll */
        #thumbnail-container::-webkit-scrollbar {
            height: 4px;
        }

        #thumbnail-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        #thumbnail-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        #thumbnail-container::-webkit-scrollbar-thumb:hover {
            background: #555;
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