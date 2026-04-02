<!doctype html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    <!-- App favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ $generaleSetting?->favicon ?? asset('assets/favicon.png') }}" />

    <!-- App title -->
    <title>Register | {{ config('app.name') }}</title>
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="description" content="">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    <style>
        body {
            font-family: "Inter", serif;
            /* Override login.css fixed height/overflow to allow scrolling on long form */
            height: auto !important;
            min-height: 100vh;
            overflow-y: auto !important;
            padding: 40px 20px !important;
        }

        .login-section {
            height: auto !important;
            min-height: 100%;
            justify-content: center;
        }

        .login-section .card {
            width: 70% !important;
            max-width: 100% !important;
            margin: auto;
        }

        .logo_right img {
            height: 90px;
        }

        .logo_right {
            position: absolute;
            top: 15%;
            right: 47%;
            transform: translateX(47%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0;
        }

        .logo_right .site_name {
            font-size: 26px;
            font-weight: 900;
            color: #848589;
            text-transform: capitalize;
            text-align: center;
            letter-spacing: 0.5px;
            font-family: 'Poppins', sans-serif;
        }

        @media (max-width: 768px) {
            .login-section .card {
                padding: 10px !important;
            }

            .card-body {
                padding: 15px !important;
            }
        }
    </style>
</head>

@php
    $backgroundImg = asset('assets/admin_login_img.png');
    if (isset($generaleSetting) && $generaleSetting->admin_login_img && \Storage::exists($generaleSetting->admin_login_img)) {
        $backgroundImg = \Storage::url($generaleSetting->admin_login_img);
    }
@endphp

<body style="background: url('{{ $backgroundImg }}')">

    <section class="login-section">

        <div class="thumbnail position-relative text-primary">
            {{-- Placeholder for side image if used --}}
        </div>

        <!-- Register Card -->
        <div class="card">
            <div class="card-body">
                @if (app()->isLocal())
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="powerBy">Powered by <a class="text-primary text-decoration-none fw-bold"
                                href="https://tanishinfoservices.com/" target="_blank">Tanish Info Services</a>
                            ©{{ date('Y') }}</span>
                        <span class="version fw-bold">{{ config('app.version') }}</span>
                    </div>
                @endif

                <div class="text-center mt-4">
                    <img src="{{ $generaleSetting?->logo ?? asset('assets/logo.png') }}" alt="" height="80"
                        style="max-width: 100%">
                </div>

                <div class="page-content text-center mb-4">
                    <p class="pagePera my-3">
                        Create your account to get started with
                        <span class="fw-bold text-primary text-capitalize">
                            {{ $generaleSetting?->name ?? config('app.name', 'Laravel') }}
                        </span>
                    </p>

                    <h2 class="pageTitle">Register New Account</h2>
                </div>

                <hr>

                <form id="registerForm" action="{{ route('register.submit') }}" method="POST"
                    enctype="multipart/form-data" novalidate>
                    @csrf

                    <h5 class="mb-3 text-primary">{{ __('Company Details') }}</h5>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">{{ __('Company Logo') }} <span
                                    class="text-danger">*</span></label>

                            <div class="mb-2 text-center">
                                <img id="logoPreview" src="#" alt="Logo Preview"
                                    style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 2px solid #ddd; display: none; margin: 0 10px;">
                            </div>

                            <input type="hidden" name="logo_base64" id="logoBase64" value="{{ old('logo_base64') }}">
                            <input type="file" name="logo" id="logoInput" class="form-control" accept="image/*" required
                                onchange="
                                    var file = this.files[0];
                                    if(file) {
                                        var reader = new FileReader();
                                        reader.onload = function(e) {
                                            document.getElementById('logoPreview').src = e.target.result;
                                            document.getElementById('logoPreview').style.display = 'block';
                                            document.getElementById('logoBase64').value = e.target.result;
                                            document.getElementById('logoInput').removeAttribute('required');
                                        };
                                        reader.readAsDataURL(file);
                                    }
                                ">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Company Name') }} <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control" placeholder="Enter Company Name"
                                required value="{{ old('company_name') }}">
                            @error('company_name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Company Email') }} <span
                                    class="text-danger">*</span></label>
                            <input type="email" name="company_email" class="form-control"
                                placeholder="Enter Company Email" required value="{{ old('company_email') }}">
                            @error('company_email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Address') }} <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control" placeholder="Enter Address" required
                                value="{{ old('address') }}">
                            @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('State') }} <span class="text-danger">*</span></label>
                            <input type="text" name="state" class="form-control" placeholder="Enter State" required
                                value="{{ old('state') }}">
                            @error('state') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Pincode') }} <span class="text-danger">*</span></label>
                            <input type="text" name="pincode" class="form-control" placeholder="Enter Pincode" required
                                value="{{ old('pincode') }}" maxlength="6"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);">
                            @error('pincode') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Customer Care Number 1') }} <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="customer_care_number_1" class="form-control"
                                placeholder="Enter Number" required value="{{ old('customer_care_number_1') }}"
                                maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                            @error('customer_care_number_1') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Customer Care Number 2') }} <span
                                    class="text-muted small">(Optional)</span></label>
                            <input type="text" name="customer_care_number_2" class="form-control"
                                placeholder="Enter Number" value="{{ old('customer_care_number_2') }}" maxlength="10"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                            @error('customer_care_number_2') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('GST Number') }} <span
                                    class="text-muted small">(Optional)</span></label>
                            <input type="text" name="gst_number" class="form-control" placeholder="Enter GST Number"
                                value="{{ old('gst_number') }}" style="text-transform: uppercase;" maxlength="15"
                                oninput="this.value = this.value.slice(0, 15);">
                            @error('gst_number') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('PAN Card') }} <span
                                    class="text-muted small">(Optional)</span></label>
                            <input type="text" name="pancard" class="form-control" placeholder="Enter PAN Card"
                                value="{{ old('pancard') }}" style="text-transform: uppercase;" maxlength="12"
                                oninput="this.value = this.value.slice(0, 12);">
                            @error('pancard') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3 text-primary">{{ __('User Details') }}</h5>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('User Name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="user_name" class="form-control" placeholder="Enter User Name"
                                required value="{{ old('user_name') }}">
                            @error('user_name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Email Address') }} <span
                                    class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Enter Email" required
                                value="{{ old('email') }}">
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Phone Number') }} <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter Phone" required
                                value="{{ old('phone') }}" maxlength="10"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Password') }} <span class="text-danger">*</span></label>
                            <div class="position-relative passwordInput">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Enter Password" required>
                                <span class="eye" onclick="showHidePassword('password', 'togglePassword')">
                                    <i class="fa fa-eye-slash" id="togglePassword"></i>
                                </span>
                            </div>
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Confirm Password') }} <span
                                    class="text-danger">*</span></label>
                            <div class="position-relative passwordInput">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" placeholder="Confirm Password" required>
                                <span class="eye"
                                    onclick="showHidePassword('password_confirmation', 'toggleConfirmPassword')">
                                    <i class="fa fa-eye-slash" id="toggleConfirmPassword"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Referral Code') }} <span
                                    class="text-muted small">(Optional)</span></label>
                            <input type="text" name="referral_code" class="form-control"
                                placeholder="Enter Referral Code" value="{{ old('referral_code') }}"
                                style="text-transform: uppercase;">
                            @error('referral_code') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <button class="btn loginButton" type="submit">Register</button>

                    <div class="text-center mt-3">
                        <p class="mb-0">Already have an account? <a href="{{ route('admin.login') }}"
                                class="text-decoration-none fw-bold text-primary">Login Here</a></p>
                    </div>

                </form>
            </div>
        </div>
    </section>

    <script src="{{ asset('assets/scripts/sweetalert2.min.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var themeColor = "{{ $generaleSetting?->primary_color ?? '#EE456B' }}";
            document.documentElement.style.setProperty('--theme_color', themeColor);

            var oldLogoBase64 = document.getElementById('logoBase64').value;
            if (oldLogoBase64) {
                document.getElementById('logoPreview').src = oldLogoBase64;
                document.getElementById('logoPreview').style.display = 'block';
                document.getElementById('logoInput').removeAttribute('required');
            }
        });

        function showHidePassword(inputId, iconId) {
            const toggle = document.getElementById(iconId);
            const password = document.getElementById(inputId);

            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);

            toggle.classList.toggle("fa-eye");
            toggle.classList.toggle("fa-eye-slash");
        }

        document.getElementById('registerForm').addEventListener('submit', function (e) {
            let isValid = true;
            let firstInvalidInput = null;
            // Remove existing client-side errors
            document.querySelectorAll('.client-error').forEach(el => el.remove());

            // Check all inputs that check for 'required'
            const requiredInputs = this.querySelectorAll('input[required], select[required], textarea[required]');

            requiredInputs.forEach(input => {
                // Check if empty
                if (!input.value.trim()) {
                    isValid = false;

                    if (firstInvalidInput === null) {
                        firstInvalidInput = input;
                    }

                    const errorMsg = document.createElement('small');
                    errorMsg.classList.add('text-danger', 'client-error', 'd-block');
                    errorMsg.innerText = 'This field is required';

                    // Insert error message in correct position
                    if (input.closest('.passwordInput')) {
                        // For password inputs inside key wrapper
                        input.closest('.passwordInput').parentNode.appendChild(errorMsg);
                    } else {
                        // For standard inputs
                        input.parentNode.appendChild(errorMsg);
                    }

                    // Add listener to remove error when user types
                    input.addEventListener('input', function () {
                        const parent = this.closest('.passwordInput') ? this.closest('.passwordInput').parentNode : this.parentNode;
                        const error = parent.querySelector('.client-error');
                        if (error && this.value.trim()) {
                            error.remove();
                        }
                    }, { once: true });
                }
            });

            if (!isValid) {
                e.preventDefault();
                if (firstInvalidInput) {
                    firstInvalidInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalidInput.focus();
                }
            }
        });
    </script>
</body>

</html>