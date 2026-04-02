@extends('layouts.app')
@section('header-title', __('Add New User'))

@section('content')
    <div class="container-fluid my-md-0 my-4">
        <form action="{{ route('admin.user-management.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-12">
                    <div class="card rounded-12 border-0 shadow-md">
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
                                                <p class="text-muted small">
                                                    {{ __('Recommended size: 500 x 500 px') }}
                                                </p>
                                                @error('logo')
                                                    <p class="text-danger small">{{ $message }}</p>
                                                @enderror
                                                <div class="image-container text-center" data-container-id="logo_container">
                                                    <label for="logo"
                                                        class="lfm holder mainThumbnail d-block mb-3 cursor-pointer mx-auto"
                                                        data-input="logo" data-preview="logoPreview"
                                                        style="width: 150px; height: 150px; border-radius: 50% !important; overflow: hidden;">
                                                        <img src="{{ old('logo') ? asset('storage/' . old('logo')) : 'https://placehold.co/500x500/png' }}"
                                                            id="logoPreview" alt="" width="150" height="150"
                                                            class="rounded-circle border" style="object-fit: cover;">
                                                    </label>

                                                    <input id="logo" class="thumbnailPath d-none" type="text" name="logo"
                                                        value="{{ old('logo') }}">
                                                    <input type="hidden" class="thumbnailAdd" />
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Company Name" name="company_name" type="text"
                                                            placeholder="Enter Company Name" required="true" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Company Email" name="company_email" type="email"
                                                            placeholder="Enter Company Email" required="true" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Address" name="address" type="text"
                                                            placeholder="Enter Address" required="true" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="State" name="state" type="text"
                                                            placeholder="Enter State" required="true" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Pincode" name="pincode" type="text"
                                                            placeholder="Enter Pincode" required="true" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Customer Care Number 1"
                                                            name="customer_care_number_1" type="text"
                                                            placeholder="Enter Customer Care Number 1" required="true" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Customer Care Number 2"
                                                            name="customer_care_number_2" type="text"
                                                            placeholder="Enter Customer Care Number 2" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="GST Number" name="gst_number" type="text"
                                                            placeholder="Enter GST Number" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="PAN Card" name="pancard" type="text"
                                                            placeholder="Enter PAN Card Number" />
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
                                                            placeholder="Enter User Name" required="true" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input type="email" name="email" label="Email"
                                                            placeholder="Enter Email Address" required="true" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <x-input label="Phone Number" name="phone" type="number"
                                                            placeholder="Enter phone number" required="true" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label" for="password">{{ __('Password') }} <span
                                                                class="text-danger">*</span></label>
                                                        <div class="position-relative passwordInput">
                                                            <input type="password" name="password" id="password"
                                                                class="form-control"
                                                                placeholder="{{ __('Enter Password') }}" required>
                                                            <span class="eye"
                                                                onclick="togglePassword('password', 'togglePasswordIcon')"
                                                                style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; z-index: 10;">
                                                                <i class="fa fa-eye-slash" id="togglePasswordIcon"></i>
                                                            </span>
                                                        </div>
                                                        @error('password')
                                                            <p class="text-danger small">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label class="form-label"
                                                            for="password_confirmation">{{ __('Confirm Password') }} <span
                                                                class="text-danger">*</span></label>
                                                        <div class="position-relative passwordInput">
                                                            <input type="password" name="password_confirmation"
                                                                id="password_confirmation" class="form-control"
                                                                placeholder="{{ __('Enter Confirm Password') }}" required>
                                                            <span class="eye"
                                                                onclick="togglePassword('password_confirmation', 'toggleConfirmPasswordIcon')"
                                                                style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; z-index: 10;">
                                                                <i class="fa fa-eye-slash"
                                                                    id="toggleConfirmPasswordIcon"></i>
                                                            </span>
                                                        </div>
                                                        @error('password_confirmation')
                                                            <p class="text-danger small">{{ $message }}</p>
                                                        @enderror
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
                                                                <input type="checkbox" id="user_active" name="user_active"
                                                                    value="1" checked="">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mt-3">
                                                        <label
                                                            class="form-label fw-semibold">{{ __('Email Verified') }}</label>
                                                        <div class="col-xxl-10 col-xl-9">
                                                            <label class="switch mb-0">
                                                                <input type="checkbox" id="is_email_verify"
                                                                    name="is_email_verify" value="1" checked="">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- <div class="mt-4">
                                                                <h6 class="mb-3">{{ __('User Logo') }}</h6>
                                                                <p class="text-muted small">
                                                                    {{ __('Recommended size: 500 x 500 px') }}
                                                                </p>
                                                                @error('user_logo')
                                                                    <p class="text-danger small">{{ $message }}</p>
                                                                @enderror
                                                                <div class="image-container text-center"
                                                                    data-container-id="user_logo_container">
                                                                    <label for="user_logo"
                                                                        class="lfm holder mainThumbnail d-block mb-3 cursor-pointer mx-auto"
                                                                        data-input="user_logo" data-preview="userLogoPreview"
                                                                        style="width: 150px; height: 150px; border-radius: 50% !important; overflow: hidden;">
                                                                        <img src="{{ old('user_logo') ? asset('storage/' . old('user_logo')) : 'https://placehold.co/500x500/png' }}"
                                                                            id="userLogoPreview" alt="" width="150" height="150"
                                                                            class="rounded-circle border" style="object-fit: cover;">
                                                                    </label>

                                                                    <input id="user_logo" class="thumbnailPath d-none" type="text"
                                                                        name="user_logo" value="{{ old('user_logo') }}">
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
                                {{ __('Create User') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);

            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        }
    </script>
@endpush