@extends('layouts.app')
@section('header-title', __('Manage Admin Users'))
@section('content')

    @php
        $roleId = Auth::user()->role_id;
    @endphp
    @if($roleId == 1)
        <div class="d-flex align-items-center flex-wrap gap-3 justify-content-end px-3">
            <!-- <h4>{{ __('Manage Admin Users') }}</h4> -->

            <a href="{{ route('admin.manage-admin-user.create') }}" class="btn py-2 btn-primary">
                <i class="bi bi-patch-plus"></i>
                {{ __('Add New Admin User') }}
            </a>
        </div>
    @endif

    <div class="container-fluid mt-3">

        <div class="mb-3 card">
            <div class="card-header py-3">
                <form action="{{ route('admin.manage-admin-user.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control"
                                placeholder="{{ __('Search by name, email') }}" value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                {{ __('Search') }}
                            </button>
                        </div>
                        @if(request('search'))
                            <div class="col-md-2">
                                <a href="{{ route('admin.manage-admin-user.index') }}" class="btn btn-outline-secondary w-100">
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
                                <th style="min-width: 150px">{{ __('Name') }}</th>
                                <th style="min-width: 150px">{{ __('Email') }}</th>
                                <th style="min-width: 100px">{{ __('Phone') }}</th>
                                <th class="text-center" style="min-width: 80px">{{ __('Status') }}</th>
                                <th class="text-center" style="min-width: 100px">{{ __('Company Admin') }}</th>
                                <th class="text-center" style="width: 140px;">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $key => $user)
                                <tr>
                                    <td class="text-center">{{ $users->firstItem() + $key }}</td>

                                    <!-- User Profile -->
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="fw-bold">{{ Str::limit($user->name, 20, '...') }}</div>
                                        </div>
                                    </td>

                                    <!-- User Email -->
                                    <td>
                                        <small class="text-muted">{{ $user->email ?? '--' }}</small>
                                    </td>

                                    <!-- User Number -->
                                    <td>
                                        <small>{{ $user->phone ?? '--' }}</small>
                                    </td>

                                    <!-- Status -->
                                    <td class="text-center">
                                        @if($user)
                                            <div class="d-flex justify-content-center">
                                                <label class="switch mb-0">
                                                    <input type="checkbox" {{ $user->is_active ? 'checked' : '' }}
                                                        onchange="window.location.href='{{ route('admin.manage-admin-user.toggle', $user->id) }}'">
                                                    <span class="slider round"></span>
                                                </label>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Is Company Admin -->
                                    <td class="text-center">
                                        @if($user->is_admin_company)
                                            <span class="badge bg-success">{{ __('Yes') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('No') }}</span>
                                        @endif
                                    </td>

                                    <!-- Action Column -->
                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center flex-nowrap">
                                            <a href="{{ route('admin.manage-admin-user.show', $user->id) }}"
                                                class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip"
                                                data-bs-placement="top" data-bs-title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if($roleId == 1)
                                                <a href="{{ route('admin.manage-admin-user.edit', $user->id) }}"
                                                    class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" data-bs-title="{{ __('Edit') }}">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <a href="{{ route('admin.manage-admin-user.destroy', $user->id) }}"
                                                    class="btn btn-sm btn-outline-danger deleteConfirm" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" data-bs-title="{{ __('Delete') }}">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            @endif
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
            {{ $users->withQueryString()->links() }}
        </div>

    </div>
@endsection