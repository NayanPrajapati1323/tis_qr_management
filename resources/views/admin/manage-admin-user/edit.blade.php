@extends('layouts.app')
@section('header-title', __('Edit Admin User'))


@section('content')
    <div class="container-fluid my-md-0 my-4">
        <form action="{{ route('admin.manage-admin-user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-12">
                    <div class="card rounded-12 border-0 shadow-md">
                        <div class="card-header d-flex justify-content-end align-items-center flex-wrap gap-2 py-3">
                            <a href="{{ route('admin.manage-admin-user.index') }}" class="btn btn-m btn-outline-primary">
                                {{ __('Back to List') }}
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- User Details Card -->
                                <div class="col-lg-12 mb-4">
                                    <div class="card rounded-12 border-0 shadow-sm h-100">
                                        <div
                                            class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                                            <h5 class="m-0">{{ __('User Details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="mt-3">
                                                        <x-input label="Name" name="name" type="text"
                                                            placeholder="Enter Name" required="true" :value="$user->name" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="mt-3">
                                                        <x-input type="email" name="email" label="Email"
                                                            placeholder="Enter Email Address" required="true"
                                                            :value="$user->email" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="mt-3">
                                                        <x-input type="number" name="phone" label="Phone Number"
                                                            placeholder="Enter Phone Number" required="true"
                                                            :value="$user->phone ?? ''" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mt-3">
                                                        <label
                                                            class="form-label fw-semibold">{{ __('Password (Leave blank to keep current)') }}</label>
                                                        <div class="input-group">
                                                            <input type="password" name="password" id="password"
                                                                class="form-control" placeholder="Enter Password"
                                                                value="{{ $user->original_password }}">
                                                            <button class="btn btn-outline-secondary" type="button"
                                                                id="togglePassword">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mt-3">
                                                        <label
                                                            class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                                                        <div class="input-group">
                                                            <input type="password" name="password_confirmation"
                                                                id="password_confirmation" class="form-control"
                                                                placeholder="Enter Confirm Password"
                                                                value="{{ $user->original_password }}">
                                                            <button class="btn btn-outline-secondary" type="button"
                                                                id="toggleConfirmPassword">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mt-3">
                                                        <label class="form-label fw-semibold">{{ __('Is Active') }}</label>
                                                        <div class="col-xxl-10 col-xl-9">
                                                            <label class="switch mb-0">
                                                                <input type="checkbox" id="is_active" name="is_active"
                                                                    value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mt-3">
                                                        <label class="form-label fw-semibold">{{ __('Is Company Admin') }}</label>
                                                        <div class="col-xxl-10 col-xl-9">
                                                            <label class="switch mb-0">
                                                                <input type="checkbox" id="is_admin_company" name="is_admin_company"
                                                                    value="1" {{ old('is_admin_company', $user->is_admin_company) ? 'checked' : '' }}>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-4">
                                                <h6 class="mb-3">{{ __('Logo') }}</h6>
                                                @error('logo')
                                                    <p class="text-danger small">{{ $message }}</p>
                                                @enderror
                                                <div class="image-container text-center" data-container-id="logo_container">
                                                    <label for="logo"
                                                        class="lfm holder mainThumbnail d-block mb-3 cursor-pointer mx-auto"
                                                        data-input="logo" data-preview="logoPreview"
                                                        style="width: 150px; height: 150px; border-radius: 50% !important; overflow: hidden;">
                                                        <img src="{{ $user->logo ? asset($user->logo) : 'https://placehold.co/500x500/png' }}"
                                                            id="logoPreview" alt="" width="150" height="150"
                                                            class="rounded-circle border" style="object-fit: cover;">
                                                    </label>
                                                    <input id="logo" class="thumbnailPath d-none" type="text" name="logo"
                                                        value="{{ $user->logo ? str_replace('storage/', '', $user->logo) : '' }}">
                                                    <input type="hidden" class="thumbnailAdd" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <a href="{{ route('admin.manage-admin-user.index') }}" class="btn btn-lg btn-outline-secondary">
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

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const togglePassword = document.querySelector('#togglePassword');
                const password = document.querySelector('#password');

                togglePassword.addEventListener('click', function (e) {
                    // toggle the type attribute
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    // toggle the eye slash icon
                    this.querySelector('i').classList.toggle('bi-eye');
                    this.querySelector('i').classList.toggle('bi-eye-slash');
                });

                const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
                const confirmPassword = document.querySelector('#password_confirmation');

                toggleConfirmPassword.addEventListener('click', function (e) {
                    // toggle the type attribute
                    const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                    confirmPassword.setAttribute('type', type);
                    // toggle the eye slash icon
                    this.querySelector('i').classList.toggle('bi-eye');
                    this.querySelector('i').classList.toggle('bi-eye-slash');
                });
            });
        </script>
    @endpush
@endsection