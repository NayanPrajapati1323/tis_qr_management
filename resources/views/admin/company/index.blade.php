@extends('layouts.app')
@section('content')
<div class="d-flex align-items-center flex-wrap gap-3 justify-content-end px-3">
    <!-- <h4>{{ __('Company Management') }}</h4> -->

    <a href="{{ route('admin.company.create') }}" class="btn py-2 btn-primary">
        <i class="bi bi-patch-plus"></i>
        {{ __('Add New Company') }}
    </a>
</div>

<div class="container-fluid mt-3">

    <div class="mb-3 card">
        <div class="card-header py-3">
            <form action="{{ route('admin.company.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                            placeholder="{{ __('Search by name or email') }}" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            {{ __('Search') }}
                        </button>
                    </div>
                    @if(request('search'))
                    <div class="col-md-2">
                        <a href="{{ route('admin.company.index') }}" class="btn btn-outline-secondary w-100">
                            {{ __('Reset') }}
                        </a>
                    </div>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table border table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">{{ __('SL') }}</th>
                            <th style="min-width: 150px">{{ __('Company') }}</th>
                            <th style="min-width: 150px">{{ __('Email') }}</th>
                            <th style="min-width: 100px">{{ __('Phone') }}</th>
                            <th style="min-width: 150px">{{ __('Address') }}</th>
                            <th class="text-center" style="width: 100px;">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $key => $company)
                        <tr>
                            <td class="text-center">{{ $companies->firstItem() + $key }}</td>

                            <!-- Company Profile -->
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $company->logo ? asset($company->logo) : 'https://placehold.co/500x500/png' }}"
                                        width="45" height="45" class="rounded-circle" alt="logo"
                                        style="object-fit: cover;">
                                    <div class="fw-bold">{{ Str::limit($company->name, 20, '...') }}</div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td>
                                <small class="text-muted">{{ $company->email ?? '--' }}</small>
                            </td>

                            <!-- Phone -->
                            <td>
                                <small>{{ $company->phone ?? '--' }}</small>
                            </td>

                            <!-- Address -->
                            <td>
                                <small>{{ $company->address ?? '--' }}</small>
                            </td>

                            <!-- Action Column -->
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center flex-nowrap">
                                    <a href="{{ route('admin.company.edit', $company->id) }}"
                                        class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="top" data-bs-title="{{ __('Edit') }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="{{ route('admin.company.destroy', $company->id) }}"
                                        class="btn btn-sm btn-outline-danger deleteConfirm" data-bs-toggle="tooltip"
                                        data-bs-placement="top" data-bs-title="{{ __('Delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td class="text-center" colspan="100%">
                                <div class="alert alert-info mb-0">{{ __('No Data Found') }}</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="my-3">
        {{ $companies->withQueryString()->links() }}
    </div>

</div>
@endsection