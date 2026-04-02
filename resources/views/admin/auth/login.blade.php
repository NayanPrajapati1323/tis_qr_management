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
    <title>{{ $generaleSetting?->title ?? config('app.name', 'Laravel') }} Admin Login</title>
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="description" content="">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<style>
    body {
        font-family: "Inter", serif;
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
</style>

@php
    $backgroundImg = asset('assets/admin_login_img.png');
    if ($generaleSetting->admin_login_img && \Storage::exists($generaleSetting->admin_login_img)) {
        $backgroundImg = \Storage::url($generaleSetting->admin_login_img);
    }
@endphp

<body style="background: url('{{ $backgroundImg }}')">

    <section class="login-section">

        <div class="thumbnail position-relative text-primary">
            {{-- <img src="{{ $backgroundImg }}" alt="thumbnail" width="100%" loading="lazy" />
            <div class="logo_right">
                <img src="{{ $generaleSetting?->favicon ?? asset('assets/favicon.png') }}" alt="logo" loading="lazy" />
                <span class="site_name">{{ $generaleSetting?->name ?? config('app.name') }}</span>
            </div> --}}
        </div>

        <!-- Login Card -->
        <div class="card loginCard">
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
                        Please sign in to continue to the
                        <span class="fw-bold text-primary text-capitalize">
                            {{ $generaleSetting?->name ?? config('app.name', 'Laravel') }}
                        </span>
                        platform.
                    </p>
                </div>

                <hr>

                <form action="{{ route('admin.login.submit') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="mb-3">
                        <label for="email">Enter Address</label>
                        <input type="email" value="{{ old('email') }}" name="email" id="email" class="form-control"
                            placeholder="Enter Email Address">

                        @error('email')
                            <span class="text text-danger" role="alert">
                                <span>{{ $message }}</span>
                            </span>
                        @enderror
                        <span class="text-danger small" id="error-email"></span>
                    </div>

                    <div class="mb-3">
                        <label for="password">Password</label>
                        <div class="position-relative passwordInput">
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Enter Password">
                            <span class="eye" onclick="showHidePassword()">
                                <i class="fa fa-eye-slash" id="togglePassword"></i>
                            </span>
                        </div>
                        @error('password')
                            <span class="text text-danger" role="alert">
                                <span>{{ $message }}</span>
                            </span>
                        @enderror
                        <span class="text-danger small" id="error-password"></span>
                        <div class="d-flex justify-content-end mt-1">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal"
                                class="text-decoration-none small">Forgot Password?</a>
                        </div>
                    </div>



                    <div class="mb-3">
                        <label for="captcha">Captcha</label>
                        <div class="d-flex align-items-center gap-2">
                            <div class="position-relative w-100">
                                <input type="text" name="captcha" id="captcha" class="form-control"
                                    placeholder="Enter CAPTCHA" required>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <img src="{{ route('captcha.generate') }}" id="captcha-img" class="rounded border"
                                    style="height: 40px; min-width: 120px;" alt="Captcha">
                                <button type="button" class="btn btn-light border" onclick="refreshCaptcha()"
                                    title="Refresh Captcha" style="height: 40px;">
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>
                        @error('captcha')
                            <span class="text text-danger" role="alert">
                                <span>{{ $message }}</span>
                            </span>
                        @enderror
                        <span class="text-danger small" id="error-captcha"></span>
                    </div>

                    <button class="btn loginButton" type="submit" id="loginBtn">Login</button>

                    <div class="text-center mt-3">
                        <p class="mb-0">Don't have an account? <a href="{{ route('register') }}"
                                class="text-decoration-none fw-bold text-primary">Sign Up</a></p>
                    </div>

                    <!-- @if (app()->isLocal())
                        <div class="credentials-section">
                            <div class="item">
                                <div class="header">Admin Credentials</div>
                                <div class="content">
                                    <div class="credentials">
                                        <span>Email: {{config('app.demo_email')}}</span>
                                        <span>Password: {{config('app.demo_password')}}</span>
                                    </div>
                                    <div class="copyBtn" onclick="loginAdmin()">
                                        <i class="fa-regular fa-copy"></i>
                                    </div>
                                </div>
                            </div>



                        </div>
                    @endif -->
                </form>
            </div>
        </div>
    </section>
    <script src="{{ asset('assets/scripts/sweetalert2.min.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var themeColor = "{{ $generaleSetting?->primary_color ?? '#EE456B' }}";
            document.documentElement.style.setProperty('--theme_color', themeColor);
        });

        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        function showHidePassword() {
            const toggle = document.getElementById("togglePassword");
            const password = document.getElementById("password");

            // toggle the type attribute
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            // toggle the icon
            toggle.classList.toggle("fa-eye");
            toggle.classList.toggle("fa-eye-slash");
        }

        var email = document.getElementById("email");
        var password = document.getElementById("password");

        function loginAdmin() {
            email.value = "{{config('app.demo_email')}}";
            password.value = "{{config('app.demo_password')}}";

            if (!sessionStorage.getItem('fromShop')) {
                Toast.fire({
                    icon: 'success',
                    title: 'Admin Credentials Copied'
                });
            }
        }

        const checkSession = () => {
            if (sessionStorage.getItem('fromShop')) {
                loginAdmin();
                sessionStorage.removeItem('fromShop');
            }
        }

        checkSession();

        function refreshCaptcha() {
            fetch("{{ route('captcha.refresh') }}")
                .then(response => response.json())
                .then(data => {
                    document.getElementById('captcha-img').src = data.url;
                })
                .catch(error => console.error('Error refreshing captcha:', error));
        }
    </script>

    <!-- OTP Modal -->
    <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4" style="overflow: hidden;">
                <div class="modal-body p-5 text-center">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>

                    <div class="mb-4">
                        <img src="{{ $generaleSetting?->logo ?? asset('assets/logo.png') }}" alt="CSRDIGI Logo"
                            style="height: 60px; object-fit: contain;">
                    </div>

                    <h3 class="fw-bold mb-2 text-dark">OTP Verification</h3>
                    <p class="text-muted mb-4 small">
                        Enter the verification code we just sent to your email address.
                    </p>

                    <form action="{{ route('admin.otp.verify') }}" method="POST" id="otpForm">
                        @csrf

                        <div class="mb-4">
                            <div class="position-relative">
                                <input type="text" class="form-control form-control-lg text-center fw-bold border-2"
                                    id="otp" name="otp" maxlength="6" pattern="\d{6}" placeholder="- - - - - -" required
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    style="font-size: 24px; letter-spacing: 12px; height: 60px; background-color: #f8f9fa; border-color: #e9ecef;">
                            </div>
                            <!-- Error Container for AJAX -->
                            <div class="text-danger mt-2 small fw-semibold" id="error-otp"></div>
                            @error('otp')
                                <div class="text-danger mt-2 small fw-semibold">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg py-3 fw-semibold rounded-3" id="otpBtn"
                                style="background-color: var(--theme_color); border-color: var(--theme_color);">
                                Verify & Proceed
                            </button>
                        </div>

                        <div class="text-center">
                            <span class="text-muted small">Didn't receive OTP? </span>
                            <a href="#" class="text-decoration-none fw-bold small text-primary" id="resendOtpLink"
                                style="pointer-events: none; opacity: 0.6;">
                                Resend in <span id="resendTimer">60</span>s
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="forgotPasswordModalLabel">Forgot Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Step 1: Enter Email -->
                    <div id="fp-step-1">
                        <p class="mb-3">Enter your email address to receive an OTP.</p>
                        <form id="fp-email-form">
                            <div class="mb-3">
                                <label for="fp-email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="fp-email" required>
                                <span class="text-danger small" id="fp-email-error"></span>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" id="btn-send-otp">Send OTP</button>
                        </form>
                    </div>

                    <!-- Step 2: Enter OTP -->
                    <div id="fp-step-2" style="display: none;">
                        <p class="mb-3">Enter the OTP sent to your email.</p>
                        <form id="fp-otp-form">
                            <div class="mb-3">
                                <label for="fp-otp" class="form-label">OTP Code</label>
                                <input type="text" class="form-control text-center" id="fp-otp" maxlength="6"
                                    pattern="\d{6}" required style="letter-spacing: 5px; font-size: 20px;">
                                <span class="text-danger small" id="fp-otp-error"></span>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" id="btn-verify-otp">Verify OTP</button>
                        </form>
                    </div>

                    <!-- Step 3: Reset Password -->
                    <div id="fp-step-3" style="display: none;">
                        <p class="mb-3">Enter your new password.</p>
                        <form id="fp-reset-form">
                            <input type="hidden" id="fp-verified-email">
                            <input type="hidden" id="fp-verified-otp">
                            <div class="mb-3">
                                <label for="fp-password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="fp-password" required>
                            </div>
                            <div class="mb-3">
                                <label for="fp-confirm-password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="fp-confirm-password" required>
                                <span class="text-danger small" id="fp-password-error"></span>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" id="btn-reset-password">Reset
                                Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS (includes Popper) -->
    <script src="{{ asset('assets/scripts/bootstrap.bundle.min.js') }}"></script>

    @if (session('verify_otp'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var myModal = new bootstrap.Modal(document.getElementById('otpModal'));
                myModal.show();
            });
        </script>
    @endif
    @if ($errors->has('otp'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var myModal = new bootstrap.Modal(document.getElementById('otpModal'));
                myModal.show();
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                Toast.fire({
                    icon: 'success',
                    title: "{{ session('success') }}"
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                Toast.fire({
                    icon: 'error',
                    title: "{{ session('error') }}"
                });
            });
        </script>
    @endif

    <script>
        // Forgot Password Logic
        document.getElementById('fp-email-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const email = document.getElementById('fp-email').value;
            const btn = document.getElementById('btn-send-otp');
            const errorSpan = document.getElementById('fp-email-error');

            btn.disabled = true;
            btn.innerHTML = 'Sending...';
            errorSpan.innerText = '';

            fetch("{{ route('admin.password.otp.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ email: email })
            })
                .then(response => response.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = 'Send OTP';

                    if (data.success) {
                        document.getElementById('fp-step-1').style.display = 'none';
                        document.getElementById('fp-step-2').style.display = 'block';
                        document.getElementById('fp-verified-email').value = email;
                        Toast.fire({ icon: 'success', title: data.message });
                    } else {
                        errorSpan.innerText = data.message;
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerHTML = 'Send OTP';
                    errorSpan.innerText = 'Something went wrong. Please try again.';
                });
        });

        document.getElementById('fp-otp-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const email = document.getElementById('fp-verified-email').value;
            const otp = document.getElementById('fp-otp').value;
            const btn = document.getElementById('btn-verify-otp');
            const errorSpan = document.getElementById('fp-otp-error');

            btn.disabled = true;
            btn.innerHTML = 'Verifying...';
            errorSpan.innerText = '';

            fetch("{{ route('admin.password.otp.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ email: email, otp: otp })
            })
                .then(response => response.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = 'Verify OTP';

                    if (data.success) {
                        document.getElementById('fp-step-2').style.display = 'none';
                        document.getElementById('fp-step-3').style.display = 'block';
                        document.getElementById('fp-verified-otp').value = otp;
                        Toast.fire({ icon: 'success', title: data.message });
                    } else {
                        errorSpan.innerText = data.message;
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerHTML = 'Verify OTP';
                    errorSpan.innerText = 'Something went wrong. Please try again.';
                });
        });

        document.getElementById('fp-reset-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const email = document.getElementById('fp-verified-email').value;
            const otp = document.getElementById('fp-verified-otp').value;
            const password = document.getElementById('fp-password').value;
            const confirmPassword = document.getElementById('fp-confirm-password').value;
            const btn = document.getElementById('btn-reset-password');
            const errorSpan = document.getElementById('fp-password-error');

            if (password !== confirmPassword) {
                errorSpan.innerText = 'Passwords do not match.';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = 'Resetting...';
            errorSpan.innerText = '';

            fetch("{{ route('admin.password.reset.submit') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    email: email,
                    otp: otp,
                    password: password,
                    password_confirmation: confirmPassword
                })
            })
                .then(response => response.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = 'Reset Password';

                    if (data.success) {
                        Toast.fire({ icon: 'success', title: data.message });
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        errorSpan.innerText = data.message;
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerHTML = 'Reset Password';
                    errorSpan.innerText = 'Something went wrong. Please try again.';
                });
        });

        // AJAX Login Logic
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            e.preventDefault();

            // Clear previous errors
            document.getElementById('error-email').innerText = '';
            document.getElementById('error-password').innerText = '';
            document.getElementById('error-captcha').innerText = '';

            const btn = document.getElementById('loginBtn');
            const originalBtnText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Verifying Data...';

            const formData = new FormData(this);

            fetch("{{ route('admin.login.submit') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerText = originalBtnText;

                    if (data.success) {
                        // Show OTP Modal
                        var myModal = new bootstrap.Modal(document.getElementById('otpModal'));
                        myModal.show();
                        Toast.fire({ icon: 'success', title: data.message });
                        // Explicitly call refreshCaptcha as session captcha is consumed
                        refreshCaptcha();

                        // Start Resend Timer
                        startResendTimer();
                    } else {
                        // Handle Errors
                        if (data.errors) {
                            if (data.errors.email) document.getElementById('error-email').innerText = data.errors.email[0];
                            if (data.errors.password) document.getElementById('error-password').innerText = data.errors.password[0];
                            if (data.errors.captcha) document.getElementById('error-captcha').innerText = data.errors.captcha[0];

                            // If it's a general error not in 'errors' object (like 500)
                            if (data.message && !data.errors) {
                                Toast.fire({ icon: 'error', title: data.message });
                            }
                        } else {
                            Toast.fire({ icon: 'error', title: data.message || 'Login failed' });
                        }
                        // Refresh Captcha on error because validation likely consumed the previous one
                        refreshCaptcha();
                        document.getElementById('captcha').value = '';
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerText = originalBtnText;
                    console.error('Error:', error);
                    Toast.fire({ icon: 'error', title: 'An error occurred. Please try again.' });
                    refreshCaptcha();
                });
        });

        // AJAX OTP Verification Logic
        document.getElementById('otpForm').addEventListener('submit', function (e) {
            e.preventDefault();

            // Clear errors
            document.getElementById('error-otp').innerText = '';

            const btn = document.getElementById('otpBtn');
            const originalBtnText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Verifying...';

            const formData = new FormData(this);

            fetch("{{ route('admin.otp.verify') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Toast.fire({ icon: 'success', title: 'Verified Successfully' });
                        window.location.href = data.redirect_url;
                    } else {
                        btn.disabled = false;
                        btn.innerText = originalBtnText;

                        if (data.errors && data.errors.otp) {
                            document.getElementById('error-otp').innerText = data.errors.otp[0];
                        } else {
                            document.getElementById('error-otp').innerText = data.message || 'Verification failed';
                        }

                        // Session expired or User not found triggers re-login
                        if (response.status === 401 || response.status === 404) {
                            setTimeout(() => { window.location.reload(); }, 2000);
                        }
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerText = originalBtnText;
                    Toast.fire({ icon: 'error', title: 'An error occurred. Please try again.' });
                });
        });

        // Resend OTP Logic
        let resendInterval;
        let resendCount = 0; // Local tracker (server handles actual validation)

        function startResendTimer() {
            let timeLeft = 60;
            const link = document.getElementById('resendOtpLink');
            const timerSpan = document.getElementById('resendTimer');

            // Disable link
            link.style.pointerEvents = 'none';
            link.style.opacity = '0.6';
            link.innerHTML = `Resend in <span id="resendTimer">${timeLeft}</span>s`;

            clearInterval(resendInterval);
            resendInterval = setInterval(() => {
                timeLeft--;
                document.getElementById('resendTimer').innerText = timeLeft;

                if (timeLeft <= 0) {
                    clearInterval(resendInterval);
                    if (resendCount < 2) {
                        link.innerHTML = 'Resend OTP';
                        link.style.pointerEvents = 'auto';
                        link.style.opacity = '1';
                    } else {
                        link.innerHTML = '<span class="text-danger">Max attempts reached</span>';
                        link.style.pointerEvents = 'none';
                    }
                }
            }, 1000);
        }

        document.getElementById('resendOtpLink').addEventListener('click', function (e) {
            e.preventDefault();
            const link = this;
            link.innerHTML = 'Sending...';
            link.style.pointerEvents = 'none';

            fetch("{{ route('admin.otp.resend') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Toast.fire({ icon: 'success', title: data.message });
                        resendCount++;
                        startResendTimer();
                    } else {
                        Toast.fire({ icon: 'error', title: data.message });
                        // If error is wait time, arguably we should parse it to set timer, 
                        // but simple 60s reset or keeping "Resend" active might be better depending on UX.
                        // For now, if max limit, it will show error and stay 'Sending' or we reset?
                        // Let's reset to "Resend OTP" if it was a rate limit error so they can try again?
                        // But if it's max limit, valid logic handles it above. 
                        // Let's just reset text if it failed internally:
                        if (data.message.includes('wait')) {
                            startResendTimer(); // Reset timer if they clicked too early (hacked client side)
                        } else if (data.message.includes('limit')) {
                            link.innerHTML = '<span class="text-danger">Max attempts reached</span>';
                        } else {
                            link.innerHTML = 'Resend OTP';
                            link.style.pointerEvents = 'auto';
                        }
                    }
                })
                .catch(error => {
                    console.error(error);
                    link.innerHTML = 'Resend OTP';
                    link.style.pointerEvents = 'auto';
                });
        });
    </script>

</body>

</html>