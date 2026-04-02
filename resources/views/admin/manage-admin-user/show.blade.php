@extends('layouts.app')

@section('content')
    <div class="container-fluid my-md-0 my-4">
        <div class="row">
            <div class="col-12">
                <div class="card rounded-12 border-0 shadow-md">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                        <h3 class="m-0">{{ __('Admin User Details') }}</h3>
                        <a href="{{ route('admin.manage-admin-user.index') }}" class="btn btn-m btn-outline-primary">
                            {{ __('Back to List') }}
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- User Information -->
                            <div class="col-md-12 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">{{ __('User Information') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="text-center mb-4">
                                            <img src="{{ $user->logo ? asset($user->logo) : 'https://placehold.co/150x150/png' }}"
                                                alt="User Logo" class="rounded-circle img-thumbnail"
                                                style="width: 150px; height: 150px; object-fit: cover;">
                                        </div>
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="50%">{{ __('Name') }}</th>
                                                <td>{{ $user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Email') }}</th>
                                                <td>{{ $user->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Phone') }}</th>
                                                <td>{{ $user->phone ?? '--' }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Status') }}</th>
                                                <td>
                                                    @if($user)
                                                        <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $user->is_active ? __('Active') : __('Inactive') }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Is Company Admin') }}</th>
                                                <td>
                                                    <span class="badge {{ $user->is_admin_company ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $user->is_admin_company ? __('Yes') : __('No') }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Joined At') }}</th>
                                                <td>{{ $user->created_at->format('d M, Y h:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Role ID') }}</th>
                                                <td>{{ $user->role_id }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
