@extends('layouts.frontend')

@section('title', $product->name . ' - Product Details')

@section('content')
    <div class="page-header py-5 bg-light mb-5 mt-5">
        <div class="container mt-5">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('public_qrs.all') }}">{{ __('Generated QRs') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-5">
            <!-- Product Images -->
            <div class="col-lg-6">
                <div id="productCarousel" class="carousel slide shadow-sm rounded overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @forelse($product->thumbnails() as $media)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                @if($media->type == 'video' || $media->type == 'file')
                                    <video class="d-block w-100 object-fit-contain" controls
                                        style="max-height: 500px; background: #000;">
                                        <source src="{{ $media->url }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                @else
                                    <img src="{{ $media->thumbnail ?? $media->url }}" class="d-block w-100 object-fit-contain"
                                        alt="{{ $product->name }}" style="max-height: 500px; background: #f8f9fa;">
                                @endif
                            </div>
                        @empty
                            <div class="carousel-item active">
                                <img src="{{ $product->thumbnail }}" class="d-block w-100 object-fit-contain"
                                    alt="{{ $product->name }}" style="max-height: 500px; background: #f8f9fa;">
                            </div>
                        @endforelse
                    </div>
                    @if($product->thumbnails()->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon p-3 bg-dark rounded-circle" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon p-3 bg-dark rounded-circle" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    @endif
                </div>

                <!-- Thumbnail Navigation -->
                @if($product->thumbnails()->count() > 1)
                    <div class="d-flex gap-2 mt-3 overflow-auto">
                        @foreach($product->thumbnails() as $index => $media)
                            <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="{{ $index }}"
                                class="btn p-1 border {{ $loop->first ? 'border-primary' : '' }}"
                                style="width: 80px; height: 80px;">
                                @if($media->type == 'video' || $media->type == 'file')
                                    <i class="bi bi-play-circle fs-3 text-muted"></i>
                                @else
                                    <img src="{{ $media->thumbnail ?? $media->url }}" class="w-100 h-100 object-fit-cover"
                                        alt="Thumbnail">
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="col-lg-6">
                <h1 class="fw-bold mb-2">{{ $product->name }}</h1>

                <div class="d-flex align-items-center mb-3">
                    @php
                        // Prefer shop owner, fallback to the user who created this product
                        $shopOwner = $product->shop->user ?? $product->createdBy ?? null;
                        $isClientSeller = $shopOwner && $shopOwner->role_id == 3;
                    @endphp
                    @if($isClientSeller)
                        <a href="{{ route('client.public_qrs', $shopOwner->username ?? base64_encode($shopOwner->id)) }}"
                            class="badge bg-secondary me-2 text-decoration-none">
                            <i class="bi bi-person-circle"></i> {{ $shopOwner->name }}
                        </a>
                    @elseif($product->brand)
                        <span class="badge bg-dark me-2">{{ $product->brand->name }}</span>
                    @endif

                    @if($product->categories->count() > 0)
                        @foreach($product->categories as $category)
                            <span class="badge bg-light text-secondary border me-1">{{ $category->name }}</span>
                        @endforeach
                    @endif
                </div>

                <div class="mb-4">
                    @if($product->discount_price)
                        <h3 class="text-danger fw-bold d-inline-block me-2">{{ $product->price - $product->discount_price }}
                            {{ $product->unit }}
                        </h3>
                        <span class="text-muted text-decoration-line-through fs-5">{{ $product->price }}</span>
                        <span class="badge bg-danger ms-2">Sale</span>
                    @else
                        <h3 class="fw-bold text-primary">{{ $product->price }} {{ $product->unit }}</h3>
                    @endif
                </div>

                @if($product->short_description)
                    <p class="lead text-muted mb-4">{{ $product->short_description }}</p>
                @endif

                <hr>


                <!-- Description Section -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-bottom-0">
                        <h5 class="fw-bold mb-0">Description</h5>
                    </div>
                    <div class="card-body">
                        @if($product->cropLanguages && $product->cropLanguages->count() > 0)
                            <div class="accordion accordion-flush" id="languageAccordion">
                                @foreach($product->cropLanguages as $index => $lang)
                                    <div class="accordion-item border mb-2 rounded overflow-hidden">
                                        <h2 class="accordion-header" id="heading{{ $index }}">
                                            <button class="accordion-button collapsed bg-light" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}"
                                                aria-expanded="false" aria-controls="collapse{{ $index }}">
                                                <span
                                                    class="fw-bold">{{ strtoupper($lang->language->title ?? $lang->language->name ?? 'Language') }}</span>
                                            </button>
                                        </h2>
                                        <div id="collapse{{ $index }}" class="accordion-collapse collapse"
                                            aria-labelledby="heading{{ $index }}" data-bs-parent="#languageAccordion">
                                            <div class="accordion-body bg-white">
                                                {!! $lang->content !!}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            {!! $product->description ?? '<p class="text-muted">No description available.</p>' !!}
                        @endif
                    </div>
                </div>

                @php
                    // Prefer shop owner, fallback to createdBy for products without shop
                    $clientUser = ($product->shop && $product->shop->user && $product->shop->user->role_id == 3)
                        ? $product->shop->user
                        : (($product->createdBy && $product->createdBy->role_id == 3) ? $product->createdBy : null);
                @endphp
                @if($clientUser)
                    <a href="{{ route('client.public_qrs', $clientUser->username ?? base64_encode($clientUser->id)) }}"
                        class="text-decoration-none" id="seller-profile-link">
                        <div class="card mt-4 border-0 shadow-sm bg-light seller-card" style="transition: box-shadow 0.2s;">
                            <div class="card-body d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    @if($clientUser->thumbnail)
                                        <img src="{{ $clientUser->thumbnail }}" class="rounded-circle" width="60" height="60"
                                            alt="Seller">
                                    @else
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 60px; height: 60px;">
                                            <span class="fs-4">{{ strtoupper(substr($clientUser->name, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-bold mb-1 text-dark">{{ $clientUser->name }}</h6>
                                    @if($product->shop && $product->shop->address)
                                        <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> {{ $product->shop->address }}
                                        </p>
                                    @endif
                                    <small class="text-primary"><i class="bi bi-arrow-right-circle me-1"></i>View all products
                                        by this seller</small>
                                </div>
                                <div class="ms-auto">
                                    <i class="bi bi-chevron-right text-muted fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                    <style>
                        .seller-card:hover {
                            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12) !important;
                        }

                        #seller-profile-link:hover .seller-card {
                            transform: translateY(-2px);
                        }

                        #seller-profile-link .seller-card {
                            transition: transform 0.2s, box-shadow 0.2s;
                        }
                    </style>
                @endif

            </div>
        </div>
    </div>
@endsection