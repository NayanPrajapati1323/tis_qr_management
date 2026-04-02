@extends('layouts.app')

@section('header-title', __('Edit Profile'))

@section('content')
    <div class="container-fluid my-md-0 my-4">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-12">
                    <div class="card rounded-12 border-0 shadow-md">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                            <h3 class="m-0">{{ __('Edit Profile') }}</h3>
                            <a href="{{ route('admin.profile.index') }}" class="btn btn-m btn-outline-primary">
                                {{ __('Back to Profile') }}
                            </a>    
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Company Details Card -->
                                <div class="col-lg-12 mb-4">
                                    <div class="card rounded-12 border-0 shadow-sm h-100">
                                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                                            <h5 class="m-0">{{ __('Company Details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="mt-4">
                                                <h6 class="mb-3">{{ __('Company Logo') }} <span class="text-muted small">(Optional)</span></h6>
                                                <div class="image-container position-relative d-inline-block">
                                                    <label for="company_logo_input" class="cursor-pointer" title="{{ __('Change Logo') }}">
                                                        <img id="logoPreview"
                                                            src="{{ isset($user->company->logo) ? asset($user->company->logo) : asset('default/default.jpg') }}"
                                                            alt="Company Logo" 
                                                            class="rounded-circle border shadow-sm" 
                                                            style="width: 150px; height: 150px; object-fit: cover;">
                                                    </label>
                                                    <input type="file" name="logo" id="company_logo_input" class="d-none" accept="image/*" onchange="document.getElementById('logoPreview').src = window.URL.createObjectURL(this.files[0])">
                                                </div>
                                                @error('logo')
                                                    <p class="text-danger small mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div class="row mt-4">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Company Name" name="company_name" type="text"
                                                            placeholder="Enter Company Name" required="true"
                                                            :value="$user->company->name ?? ''" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Company Email" name="company_email" type="email"
                                                            placeholder="Enter Company Email" required="true"
                                                            :value="$user->company->email ?? ''" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label">{{ __('Address') }} <span class="text-muted small">(Optional)</span></label>
                                                        <input type="text" name="address" class="form-control" placeholder="Enter Address" value="{{ $user->company->address ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label">{{ __('State') }} <span class="text-muted small">(Optional)</span></label>
                                                        <input type="text" name="state" class="form-control" placeholder="Enter State" value="{{ $user->company->state ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label">{{ __('Pincode') }} <span class="text-muted small">(Optional)</span></label>
                                                        <input type="text" name="pincode" class="form-control" placeholder="Enter Pincode" value="{{ $user->company->pincode ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label">{{ __('Customer Care Number 1') }} <span class="text-danger">*</span></label>
                                                        <input type="text" name="customer_care_number_1" class="form-control" placeholder="Enter Care #1" value="{{ $user->company->customer_care_number_1 ?? '' }}" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label">{{ __('Customer Care Number 2') }} <span class="text-muted small">(Optional)</span></label>
                                                        <input type="text" name="customer_care_number_2" class="form-control" placeholder="Enter Care #2" value="{{ $user->company->customer_care_number_2 ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label">{{ __('GST Number') }} <span class="text-muted small">(Optional)</span></label>
                                                        <input type="text" name="gst_number" class="form-control" placeholder="Enter GST Number" value="{{ $user->company->gst_number ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label">{{ __('PAN Card') }} <span class="text-muted small">(Optional)</span></label>
                                                        <input type="text" name="pancard" class="form-control" placeholder="Enter PAN Card" value="{{ $user->company->pancard ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- User Details Card -->
                                <div class="col-lg-12 mb-4">
                                    <div class="card rounded-12 border-0 shadow-sm h-100">
                                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                                            <h5 class="m-0">{{ __('User Details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="User Name" name="name" type="text"
                                                            placeholder="Enter User Name" required="true"
                                                            :value="$user->name" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input type="email" name="email" label="Email"
                                                            placeholder="Enter Email Address" required="true"
                                                            :value="$user->email" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input type="number" name="phone" label="Phone Number"
                                                            placeholder="Enter Phone Number" required="true"
                                                            :value="$user->phone ?? ''" />
                                                    </div>
                                                </div>
                                            </div>
                                            

                                            {{-- User Profile Photo Section Removed as per request --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <a href="{{ route('admin.profile.index') }}" class="btn btn-lg btn-outline-secondary">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-lg btn-primary">
                                {{ __('Update') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
