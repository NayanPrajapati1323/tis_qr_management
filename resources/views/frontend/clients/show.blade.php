@extends('layouts.frontend')

@section('title', $client->name . ' - Generated QRs')

@section('content')
    <div class="page-header py-5 bg-light mb-5 mt-5">
        <div class="container mt-5">
            <div class="d-flex align-items-center justify-content-center mb-3">
                @php
                    $logo = $client->logo;
                    $logoUrl = null;
                    if ($client->thumbnail) {
                        $logoUrl = $client->thumbnail;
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
                    <img src="{{ $logoUrl }}" alt="{{ $client->name }}" class="me-3 rounded-circle shadow-sm"
                        style="width: 80px; height: 80px; object-fit: cover;">
                @else
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm"
                        style="width: 80px; height: 80px;">
                        <span class="fs-2">{{ substr($client->name, 0, 1) }}</span>
                    </div>
                @endif
                <div>
                    <h1 class="fw-bold mb-0">{{ $client->name }}</h1>
                    <p class="text-muted mb-0"><i class="bi bi-geo-alt"></i>
                        {{ $client->address ?? 'Address not available' }}</p>
                    <p class="text-muted mb-0"><i class="bi bi-envelope"></i> {{ $client->email }}</p>
                    @if($client->phone)
                        <p class="text-muted mb-0"><i class="bi bi-telephone"></i> {{ $client->phone }}</p>
                    @endif
                </div>
            </div>

            <div class="row justify-content-center mt-4">
                <div class="col-md-6">
                    <form action="{{ route('client.public_qrs', $client->username ?? base64_encode($client->id)) }}"
                        method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control" placeholder="{{ __('Search QRs...') }}"
                            value="{{ $search ?? '' }}">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                        @if($search)
                            <a href="{{ route('client.public_qrs', $client->username ?? base64_encode($client->id)) }}"
                                class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Generated QRs <span class="badge bg-secondary rounded-pill">{{ $qrs->total() }}</span>
            </h4>
            <a href="{{ route('clients.all') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i>
                Back to Clients</a>
        </div>

        <div class="row g-4">
            @forelse($qrs as $qr)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('qr.show', $qr->uuid ?? $qr->id) }}"
                        class="card text-decoration-none h-100 shadow-sm card-hover">
                        <div class="position-relative overflow-hidden" style="height: 250px;">
                            <img src="{{ $qr->thumbnailUrl() }}" class="w-100 h-100 object-fit-cover" alt="{{ $qr->name }}">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold text-dark mb-1 text-truncate">{{ $qr->name }}</h5>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small
                                    class="text-muted">{{ $qr->user->company->name ?? $qr->user->name ?? 'Generated QR' }}</small>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-muted">
                        <i class="bi bi-search fs-1"></i>
                        <p class="mt-3">No Generated QRs found for this client.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $qrs->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection