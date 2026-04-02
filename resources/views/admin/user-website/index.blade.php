@extends('layouts.app')

@section('header-title', __('User Websites'))
@section('header-subtitle', __('Manage which users have active public landing pages.'))

@section('content')
    <div class="card">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h4 class="card-title m-0"><i class="bi bi-globe me-2 text-primary"></i>{{ __('User Websites') }}</h4>
            <span class="badge bg-primary rounded-pill">{{ $users->total() }} users</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Website Active') }}</th>
                            <th>{{ __('Website URL') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($user->thumbnail)
                                            <img src="{{ $user->thumbnail }}" class="rounded-circle" width="36" height="36"
                                                style="object-fit:cover;">
                                        @else
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                                                style="width:36px;height:36px;font-size:0.85rem;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="fw-semibold">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-muted small">{{ $user->email }}</td>
                                <td>
                                    @if($user->website_active)
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Active</span>
                                    @else
                                        <span class="badge bg-secondary"><i class="bi bi-dash-circle me-1"></i>Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->username && $user->website_active)
                                        <a href="{{ route('user.landing', $user->username) }}" target="_blank"
                                            class="text-primary text-decoration-none small">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>
                                            {{ url($user->username) }}
                                        </a>
                                    @elseif($user->username)
                                        <span class="text-muted small">{{ url($user->username) }} <span
                                                class="badge bg-warning text-dark ms-1">Inactive</span></span>
                                    @else
                                        <span class="text-muted small fst-italic">Not set</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.website.edit', $user->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </a>
                                    @if($user->username && $user->website_active)
                                        <a href="{{ route('user.landing', $user->username) }}" target="_blank"
                                            class="btn btn-sm btn-outline-success ms-1">
                                            <i class="bi bi-eye me-1"></i>View
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    No client users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection