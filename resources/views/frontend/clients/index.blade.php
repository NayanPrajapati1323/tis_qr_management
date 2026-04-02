@extends('layouts.frontend')

@section('title', 'Our Clients')

@section('content')
    <div class="page-header py-5 bg-light mb-5 mt-5">
        <div class="container mt-5">
            <h1 class="text-center fw-bold">{{ __('Our Trusted Clients') }}</h1>
            <p class="text-center text-muted col-md-8 mx-auto">
                {{ __('Discover the companies using our digital solutions to authenticate their products.') }}
            </p>

            <div class="row justify-content-center mt-5">
                <div class="col-md-8 col-lg-6">
                    <form action="{{ route('clients.all') }}" method="GET"
                        class="position-relative shadow-lg rounded-pill bg-white p-1">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 ps-4 text-muted">
                                <i class="bi bi-search fs-5"></i>
                            </span>
                            <input type="text" name="search"
                                class="form-control form-control-lg border-0 bg-transparent ps-2 py-3"
                                placeholder="{{ __('Search for companies...') }}" value="{{ $search ?? '' }}"
                                style="box-shadow: none;">
                            @if($search)
                                <a href="{{ route('clients.all') }}"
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
            @forelse($clients as $client)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('client.public_qrs', $client->username ?? base64_encode($client->id)) }}"
                        class="card text-decoration-none h-200 text-center p-4">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center">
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
                                    }
                                }
                            @endphp
                            @if($logoUrl)
                                <img src="{{ $logoUrl }}" alt="{{ $client->name }}" class="mb-3 rounded-circle shadow-sm"
                                    style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3"
                                    style="width: 150px; height: 150px;">
                                    <span class="fw-bold fs-3 text-secondary">{{ substr($client->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <h5 class="fw-bold text-dark mb-1">{{ $client->name }}</h5>
                            <p class="text-muted small mb-0"><i class="bi bi-envelope me-1"></i>{{ $client->email }}</p>
                            @if($client->phone)
                                <p class="text-muted small mb-0"><i class="bi bi-telephone me-1"></i>{{ $client->phone }}</p>
                            @endif
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-muted">
                        <i class="bi bi-search fs-1"></i>
                        <p class="mt-3">No clients found matching your search.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $clients->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection