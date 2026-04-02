@extends('layouts.frontend')

@section('title', 'Generated QRs')

@section('content')
    <div class="page-header py-5 bg-light mb-5 mt-5">
        <div class="container mt-5">
            <h1 class="text-center fw-bold">{{ __('Generated QRs') }}</h1>
            <p class="text-center text-muted col-md-8 mx-auto">
                {{ __('Explore our diverse range of Generated QRs from trusted clients.') }}
            </p>

            <div class="row justify-content-center mt-5">
                <div class="col-md-8 col-lg-6">
                    <form action="{{ route('public_qrs.all') }}" method="GET"
                        class="position-relative shadow-lg rounded-pill bg-white p-1">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 ps-4 text-muted">
                                <i class="bi bi-search fs-5"></i>
                            </span>
                            <input type="text" name="search"
                                class="form-control form-control-lg border-0 bg-transparent ps-2 py-3"
                                placeholder="{{ __('Search for QRs...') }}" value="{{ $search ?? '' }}"
                                style="box-shadow: none;">
                            @if($search)
                                <a href="{{ route('public_qrs.all') }}"
                                    class="btn btn-link text-muted text-decoration-none d-flex align-items-center me-2">
                                    <i class="bi bi-x-circle-fill fs-5"></i>
                                </a>
                            @endif
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold m-1">
                                {{ __('Search') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            @forelse($qrs as $qr)
                @php
                    $seller = $qr->user ?? null;
                    $isClient = $seller && $seller->role_id == 3;
                @endphp
                <div class="col-lg-3 col-md-4 col-sm-6">
                    {{-- Use a div card with a stretch-link overlay to avoid nested <a> tags --}}
                        <div class="card h-100 shadow-sm card-hover position-relative"
                            style="transition: transform 0.2s, box-shadow 0.2s;">
                            {{-- Full-card clickable overlay (stretched link) --}}
                            <a href="{{ route('qr.show', $qr->uuid ?? $qr->id) }}" class="stretched-link text-decoration-none"
                                aria-label="{{ $qr->name }}"></a>

                            {{-- QR image --}}
                            <div class="overflow-hidden" style="height: 220px;">
                                @php
                                    $thumb = $qr->thumbnailUrl();
                                    $isDefaultThumb = str_contains($thumb, 'default/default');
                                @endphp
                                @if(!$isDefaultThumb)
                                    <img src="{{ $thumb }}" class="w-100 h-100 object-fit-cover" alt="{{ $qr->name }}">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                        <i class="bi bi-qr-code text-muted" style="font-size:3rem; opacity:0.3;"></i>
                                    </div>
                                @endif
                            </div>

                            {{-- Card body --}}
                            <div class="card-body">
                                <h5 class="fw-bold text-dark mb-1 text-truncate">{{ $qr->name }}</h5>
                                <div class="d-flex justify-content-between align-items-center">
                                    {{-- Seller badge — must be z-index above the stretched-link overlay --}}
                                    <span>
                                        @if($isClient)
                                            <a href="{{ route('client.public_qrs', $seller->username ?? base64_encode($seller->id)) }}"
                                                class="badge bg-primary text-white text-decoration-none position-relative"
                                                style="font-size:0.72rem; z-index: 2;">
                                                <i class="bi bi-person-fill me-1"></i>{{ $seller->name }}
                                            </a>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-muted">
                        <i class="bi bi-search fs-1"></i>
                        <p class="mt-3">No Generated QRs found matching your search.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $qrs->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <style>
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
        }
    </style>
@endsection