@extends('layouts.app')
@section('header-title', __('Edit Company'))
@section('content')
<div class="container-fluid my-md-0 my-4">
    <form action="{{ route('admin.company.update', $company->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card rounded-12 border-0 shadow-md">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                        <h3 class="m-0">{{ __('Edit Company') }}</h3>
                    </div>
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12">
                                <div class="mt-3">
                                    <x-input label="Company Name" name="name" type="text"
                                        placeholder="Enter Company Name" required="true" value="{{ $company->name }}" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mt-3">
                                    <x-input label="Company Email" name="email" type="email"
                                        placeholder="Enter Company Email" required="true"
                                        value="{{ $company->email }}" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mt-3">
                                    <x-input label="Phone Number" name="phone" type="text"
                                        placeholder="Enter Phone Number" required="true"
                                        value="{{ $company->phone }}" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mt-3">
                                    <x-input label="Address" name="address" type="text" placeholder="Enter Address"
                                        value="{{ $company->address }}" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="mt-3 position-relative">
                                    <x-input label="Password" name="password" type="password"
                                        placeholder="Leave blank to keep current password" value="{{ $company->original_password }}" />
                                    <button class="btn position-absolute top-50 end-0 translate-middle-y me-2 border-0 bg-transparent mt-3" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mt-3 position-relative">
                                    <x-input label="Confirm Password" name="password_confirmation" type="password"
                                        placeholder="Confirm Password" value="{{ $company->original_password }}" />
                                    <button class="btn position-absolute top-50 end-0 translate-middle-y me-2 border-0 bg-transparent mt-3" type="button" id="toggleConfirmPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h6 class="mb-3">{{ __('Company Logo') }}</h6>
                            <p class="text-muted small">
                                {{ __('Recommended size: 500 x 500 px') }}
                            </p>
                            @error('logo')
                            <p class="text-danger small">{{ $message }}</p>
                            @enderror
                            <div class="image-container text-center" data-container-id="logo_container">
                                <label for="logo" class="lfm holder mainThumbnail d-block mb-3 cursor-pointer mx-auto"
                                    data-input="logo" data-preview="logoPreview"
                                    style="width: 150px; height: 150px; border-radius: 50% !important; overflow: hidden;">
                                    <img src="{{ $company->logo ? asset($company->logo) : 'https://placehold.co/500x500/png' }}"
                                        id="logoPreview" alt="" width="150" height="150" class="rounded-circle border"
                                        style="object-fit: cover;">
                                </label>

                                <input id="logo" class="thumbnailPath d-none" type="text" name="logo"
                                    value="{{ $company->logo }}">
                                <input type="hidden" class="thumbnailAdd" />
                            </div>
                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <a href="{{ route('admin.company.index') }}" class="btn btn-lg btn-outline-secondary">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-lg btn-primary">
                            {{ __('Update Company') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function togglePasswordVisibility(toggleId, inputId) {
            const toggleBtn = document.querySelector('#' + toggleId);
            const inputInfo = document.querySelector('input[name="' + inputId + '"]');

            if (toggleBtn && inputInfo) {
                toggleBtn.addEventListener('click', function(e) {
                    // toggle the type attribute
                    const type = inputInfo.getAttribute('type') === 'password' ? 'text' : 'password';
                    inputInfo.setAttribute('type', type);

                    // toggle the eye icons
                    const icon = this.querySelector('i');
                    if (type === 'password') {
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    } else {
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    }
                });
            }
        }

        togglePasswordVisibility('togglePassword', 'password');
        togglePasswordVisibility('toggleConfirmPassword', 'password_confirmation');
    });
</script>
@endpush
@endsection