@extends('layouts.app')
@section('header-title', __('User Details'))

@section('content')
    <div class="container-fluid my-md-0 my-4">
        <div class="row">
            <div class="col-12">
                <div class="card rounded-12 border-0 shadow-md">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                        <h3 class="m-0">{{ __('User Details') }}</h3>
                        <a href="{{ route('admin.user-management.index') }}" class="btn btn-m btn-outline-primary">
                            {{ __('Back to List') }}
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">{{ __('User Company Information') }}</h5>
                            </div>
                            <div class="text-center mt-4 mb-4">
                                <img src="{{ $user->company->logo ? asset($user->company->logo) : 'https://placehold.co/150x150/png' }}"
                                    alt="Company Logo" class="rounded-circle img-thumbnail"
                                    style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                            <!-- User Information -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="50%">{{ __(' User Name') }}</th>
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
                                                <th>{{ __('Joined At') }}</th>
                                                <td>{{ $user->created_at->format('d M, Y h:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Available QR') }}</th>
                                                <td>{{ $user->available_qr }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Total QR') }}</th>
                                                <td>{{ $user->total_qr }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Company Information -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        @if($user->company)
                                            <table class="table table-borderless">
                                                <tr>
                                                    <th width="50%">{{ __('Company Name') }}</th>
                                                    <td>{{ $user->company->name }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Email') }}</th>
                                                    <td>{{ $user->company->email }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Customer Care Number 1') }}</th>
                                                    <td>{{ $user->company->customer_care_number_1 ?? '--' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Customer Care Number 2') }}</th>
                                                    <td>{{ $user->company->customer_care_number_2 ?? '--' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Address') }}</th>
                                                    <td>{{ $user->company->address ?? '--' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('State') }}</th>
                                                    <td>{{ $user->company->state ?? '--' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Pincode') }}</th>
                                                    <td>{{ $user->company->pincode ?? '--' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('GST Number') }}</th>
                                                    <td>{{ $user->company->gst_number ?? '--' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('PAN Card') }}</th>
                                                    <td>{{ $user->company->pancard ?? '--' }}</td>
                                                </tr>
                                            </table>
                                        @else
                                            <div class="alert alert-warning">
                                                {{ __('No Company Information Found') }}
                                            </div>
                                        @endif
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