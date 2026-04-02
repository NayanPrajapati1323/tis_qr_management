@extends('layouts.app')

@section('header-title', __('Profile Details'))

@section('content')
    <div class="container-fluid my-md-0 my-4">
        <div class="row">
            <div class="col-12">
                <div class="card rounded-12 border-0 shadow-md">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                        <h3 class="m-0">{{ __('Profile Details') }}</h3>
                        <a href="{{ route('admin.profile.edit') }}" class="btn btn-m btn-primary">
                            <i class="fas fa-edit me-1"></i> {{ __('Edit Profile') }}
                        </a>
                    </div>
                    <div class="card-body">
                        @php
                            $user = auth()->user();
                        @endphp
                        <div class="row">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">{{ __('Company Information') }}</h5>
                            </div>
                            <div class="text-center mt-4 mb-4">
                                <img src="{{ $user->company && $user->company->logo ? asset($user->company->logo) : asset('assets/logo.png') }}"
                                    alt="Company Logo" class="rounded-circle img-thumbnail"
                                    style="width: 150px; height: 150px; object-fit: cover; ">
                                    {{-- Fallback logic: check company logo, else user thumbnail, else default --}}
                            </div>
                            <!-- User Information -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3 border-bottom pb-2">{{ __('User Information') }}</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="40%">{{ __('Name') }}</th>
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
                                        <h5 class="card-title mb-3 border-bottom pb-2">{{ __('Company Details') }}</h5>
                                        @if($user->company)
                                            <table class="table table-borderless">
                                                <tr>
                                                    <th width="40%">{{ __('Company Name') }}</th>
                                                    <td>{{ $user->company->name }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Email') }}</th>
                                                    <td>{{ $user->company->email }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Care Number 1') }}</th>
                                                    <td>{{ $user->company->customer_care_number_1 ?? '--' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Care Number 2') }}</th>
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
