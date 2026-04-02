@extends('layouts.app')
@section('header-title', __('Edit User'))

@section('content')
    <div class="container-fluid my-md-0 my-4">
        <form action="{{ route('admin.user-management.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-12">
                    <div class="card rounded-12 border-0 shadow-md">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                            <h3 class="m-0">{{ __('Edit User') }}</h3>
                            <a href="{{ route('admin.user-management.index') }}" class="btn btn-m btn-outline-primary">
                                {{ __('Back to List') }}
                            </a>    
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Company Details Card -->
                                <div class="col-lg-12 mb-4">
                                    <div class="card rounded-12 border-0 shadow-sm h-100">
                                        <div
                                            class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                                            <h5 class="m-0">{{ __('Company Details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="mt-4">
                                                <h6 class="mb-3">{{ __('Company Logo') }}</h6>
                                                @error('logo')
                                                    <p class="text-danger small">{{ $message }}</p>
                                                @enderror
                                                <div class="image-container text-center" data-container-id="logo_container">
                                                    <label for="logo"
                                                        class="lfm holder mainThumbnail d-block mb-3 cursor-pointer mx-auto"
                                                        data-input="logo" data-preview="logoPreview"
                                                        style="width: 150px; height: 150px; border-radius: 50% !important; overflow: hidden;">
                                                        <img src="{{ isset($user->company->logo) ? asset($user->company->logo) : 'https://placehold.co/500x500/png' }}"
                                                            id="logoPreview" alt="" width="150" height="150"
                                                            class="rounded-circle border" style="object-fit: cover;">
                                                    </label>
                                                    <input id="logo" class="thumbnailPath d-none" type="text" name="logo"
                                                        value="{{ isset($user->company->logo) ? str_replace('storage/', '', $user->company->logo) : '' }}">
                                                    <input type="hidden" class="thumbnailAdd" />
                                                </div>
                                            </div>

                                            <div class="row">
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
                                                        <x-input label="Address" name="address" type="text"
                                                            placeholder="Enter Address" required="true"
                                                            :value="$user->company->address ?? ''" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="State" name="state" type="text"
                                                            placeholder="Enter State" required="true"
                                                            :value="$user->company->state ?? ''" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Pincode" name="pincode" type="text"
                                                            placeholder="Enter Pincode" required="true"
                                                            :value="$user->company->pincode ?? ''" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Customer Care Number 1"
                                                            name="customer_care_number_1" type="text"
                                                            placeholder="Enter Care #1" required="true"
                                                            :value="$user->company->customer_care_number_1 ?? ''" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Customer Care Number 2"
                                                            name="customer_care_number_2" type="text"
                                                            placeholder="Enter Care #2"
                                                            :value="$user->company->customer_care_number_2 ?? ''" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="GST Number" name="gst_number" type="text"
                                                            placeholder="Enter GST Number"
                                                            :value="$user->company->gst_number ?? ''" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="PAN Card" name="pancard" type="text"
                                                            placeholder="Enter PAN Card" :value="$user->company->pancard ?? ''" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- User Details Card -->
                                <div class="col-lg-12 mb-4">
                                    <div class="card rounded-12 border-0 shadow-sm h-100">
                                        <div
                                            class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                                            <h5 class="m-0">{{ __('User Details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="User Name" name="user_name" type="text"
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

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label
                                                            class="form-label fw-semibold">{{ __('User Active') }}</label>
                                                        <div class="col-xxl-10 col-xl-9">
                                                            <label class="switch mb-0">
                                                                <input type="checkbox" id="user_active" name="user_active" value="1" {{ old('user_active', $user->is_active) ? 'checked' : '' }}>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- <div class="mt-4">
                                                <h6 class="mb-3">{{ __('User Logo') }}</h6>
                                                @error('user_logo')
                                                    <p class="text-danger small">{{ $message }}</p>
                                                @enderror
                                                <div class="image-container text-center"
                                                    data-container-id="user_logo_container">
                                                    <label for="user_logo"
                                                        class="lfm holder mainThumbnail d-block mb-3 cursor-pointer mx-auto"
                                                        data-input="user_logo" data-preview="userLogoPreview"
                                                        style="width: 150px; height: 150px; border-radius: 50% !important; overflow: hidden;">
                                                        <img src="{{ $user->logo ? asset($user->logo) : 'https://placehold.co/500x500/png' }}"
                                                            id="userLogoPreview" alt="" width="150" height="150"
                                                            class="rounded-circle border" style="object-fit: cover;">
                                                    </label>
                                                    <input id="user_logo" class="thumbnailPath d-none" type="text"
                                                        name="user_logo"
                                                        value="{{ $user->logo ? str_replace('storage/', '', $user->logo) : '' }}">
                                                    <input type="hidden" class="thumbnailAdd" />
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <a href="{{ route('admin.user-management.index') }}" class="btn btn-lg btn-outline-secondary">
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