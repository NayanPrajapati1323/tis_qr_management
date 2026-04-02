@extends('layouts.app')
@section('header-title', __('History Of Transferred QR'))

@section('content')
    <div class="d-flex gap-2 justify-content-end mb-2">
        <div class="mt-2 d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.qr_transfer.create') }}" class="btn btn-primary gap-2 d-flex align-items-center"><i
                    class="fa fa-plus-circle"></i> {{ __('Sell / Transfer QR') }}</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <!-- Search Form -->
            <form action="" method="GET" class="filterForm mb-3">
                <div class="d-flex justify-content-end align-items-center gap-4">
                    <div class="input-group" style="max-width: 400px">
                        <input type="text" class="form-control" placeholder="{{ __('Search Seller Company') }}"
                            aria-label="Search" name="search" value="{{ request('search') }}">
                        <button type="submit" class="input-group-text btn btn-primary"><i class="fa fa-search"></i></button>
                    </div>
                    @if(request('search'))
                        <a href="{{ route('admin.qr_transfer.index') }}" class="btn btn-danger"><i class="fa fa-times"></i></a>
                    @endif
                </div>
            </form>

            <ul class="nav nav-tabs mb-3" id="qrTabs" role="tablist">
                {{-- <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="marketplace-tab" data-bs-toggle="tab" data-bs-target="#marketplace"
                        type="button" role="tab" aria-controls="marketplace" aria-selected="true">{{ __('Marketplace')
                        }}</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="active-listings-tab" data-bs-toggle="tab" data-bs-target="#active-listings"
                        type="button" role="tab" aria-controls="active-listings" aria-selected="false">{{ __('My Active
                        Listings') }}</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sold-listings-tab" data-bs-toggle="tab" data-bs-target="#sold-listings"
                        type="button" role="tab" aria-controls="sold-listings" aria-selected="false">{{ __('My Sold
                        Listings') }}</button>
                </li> --}}
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="history-tab" data-bs-toggle="tab" data-bs-target="#history"
                        type="button" role="tab" aria-controls="history" aria-selected="true">{{ __('History') }}</button>
                </li>
            </ul>

            <div class="tab-content" id="qrTabsContent">
                {{-- <!-- Marketplace Section -->
                ...omitted...
                <!-- My Sold Listings Section --> --}}

                <!-- History Section -->
                <div class="tab-pane fade show active" id="history" role="tabpanel" aria-labelledby="history-tab">
                    <div class="table-responsive">
                        <table class="table border-left-right table-responsive-lg">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('From Company') }}</th>
                                    <th>{{ __('To Company') }}</th>
                                    <th>{{ __('Quantity') }}</th>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Notes') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transfers as $transfer)
                                    <tr>
                                        <td>{{ $transfer->fromCompany->name ?? 'N/A' }}</td>
                                        <td>{{ $transfer->toCompany->name ?? 'N/A' }}</td>
                                        <td>{{ $transfer->quantity }}</td>
                                        <td>{{ $transfer->created_at->format('d M, Y') }}</td>
                                        <td>
                                            @if($transfer->status == 'completed')
                                                <span class="badge bg-success">{{ ucfirst($transfer->status) }}</span>
                                            @elseif($transfer->status == 'cancelled')
                                                <span class="badge bg-danger">{{ ucfirst($transfer->status) }}</span>
                                            @else
                                                <span class="badge bg-warning">{{ ucfirst($transfer->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $transfer->notes }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">{{ __('No records found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="my-3">
                        {{ $transfers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .nav-tabs .nav-link {
            font-size: 1.1rem;
            color: #555;
            font-weight: 500;
            padding: 10px 20px;
        }

        .nav-tabs .nav-link.active {
            background-color: var(--theme-color, #fd7e14) !important;
            color: #fff !important;
            border-color: var(--theme-color, #fd7e14);
        }

        .nav-tabs .nav-link:hover {
            border-color: #e9ecef #e9ecef #dee2e6;
            color: var(--theme-color, #fd7e14);
        }
    </style>
@endpush