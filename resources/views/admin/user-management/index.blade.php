@extends('layouts.app')
@section('header-title', __('User Management'))
@section('content')
<div class="d-flex align-items-center flex-wrap gap-3 justify-content-end px-3 pb-2">
    @hasPermission('admin.user-management.create')
    <a href="{{ route('admin.user-management.create') }}" class="btn py-2 btn-primary">
        <i class="bi bi-patch-plus"></i>
        {{ __('Add New User') }}
    </a>
    @endhasPermission
</div>

<div class="container-fluid mt-3">

    <div class="mb-3 card">
        <div class="card-header py-3">
            <form action="{{ route('admin.user-management.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                            placeholder="{{ __('Search by name, email or phone') }}" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            {{ __('Search') }}
                        </button>
                    </div>
                    @if(request('search'))
                        <div class="col-md-2">
                            <a href="{{ route('admin.user-management.index') }}" class="btn btn-outline-secondary w-100">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table border table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">{{ __('SL') }}</th>
                            <!-- <th style="min-width: 150px">{{ __('User') }}</th>
                            <th style="min-width: 150px">{{ __('User Email') }}</th>
                            <th style="min-width: 100px">{{ __('User No') }}</th> -->
                            <th style="min-width: 150px">{{ __('Company') }}</th>
                            <th style="min-width: 150px">{{ __('Company Email') }}</th>
                            <th style="min-width: 100px">{{ __('Company No') }}</th>
                            <th class="text-center" style="min-width: 80px">{{ __('Status') }}</th>
                            <th style="min-width: 100px">{{ __('Purchase Qr') }}</th>
                            <th style="min-width: 100px">{{ __('Remaining Qr') }}</th>
                            <th class="text-center" style="width: 140px;">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $key => $user)
                        <tr>
                            <td class="text-center">{{ $users->firstItem() + $key }}</td>

                            <!-- User Profile -->
                            <!-- <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $user->logo ? asset($user->logo) : 'https://placehold.co/500x500/png' }}"
                                        width="45" height="45" class="rounded-circle" alt="logo"
                                        style="object-fit: cover;">
                                    <div class="fw-bold">{{ Str::limit($user->name, 20, '...') }}</div>
                                </div>
                            </td> -->

                            <!-- User Email -->
                            <!-- <td>
                                <small class="text-muted">{{ $user->email ?? '--' }}</small>
                            </td> -->

                            <!-- User Number -->
                            <!-- <td>
                                <small>{{ $user->phone ?? '--' }}</small>
                            </td> -->

                            <!-- Company Profile -->
                            <td>
                                @if($user->company)
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $user->company->logo ? asset($user->company->logo) : 'https://placehold.co/500x500/png' }}"
                                            width="45" height="45" class="rounded-circle" alt="logo"
                                            style="object-fit: cover;">
                                        <div class="fw-bold">{{ Str::limit($user->company->name, 20, '...') }}</div>
                                    </div>
                                @else
                                    <span class="text-muted">No Company</span>
                                @endif
                            </td>

                            <!-- Company Email -->
                            <td>
                                <small class="text-muted">{{ $user->company->email ?? '--' }}</small>
                            </td>

                            <!-- Company Number -->
                            <td>
                                <small>{{ $user->company->customer_care_number_1 ?? '--' }}</small>
                            </td>

                            <!-- Status -->
                            <td class="text-center">
                                @if($user)
                                    <div class="d-flex justify-content-center">
                                        <label class="switch mb-0">
                                            <input type="checkbox" {{ $user->is_active ? 'checked' : '' }}
                                                onchange="window.location.href='{{ route('admin.user-management.toggle', $user->id) }}'">
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <small>{{ $user->total_qr ?? '--' }}</small>
                            </td>

                            <td>
                                <small>{{ $user->available_qr ?? '--' }}</small>
                            </td>

                            <!-- Action Column -->
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center flex-nowrap">
                                    <a href="{{ route('admin.user-management.show', $user->id) }}"
                                        class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip"
                                        data-bs-placement="top" data-bs-title="{{ __('View') }}">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.user-management.edit', $user->id) }}"
                                        class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="top" data-bs-title="{{ __('Edit') }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    @hasPermission('admin.user-management.destroy')
                                    <a href="{{ route('admin.user-management.destroy', $user->id) }}"
                                        class="btn btn-sm btn-outline-danger deleteConfirm" data-bs-toggle="tooltip"
                                        data-bs-placement="top" data-bs-title="{{ __('Delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    @endhasPermission
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td class="text-center" colspan="100%">
                                <div class="alert alert-info mb-0">{{ __('No Data Found') }}</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="my-3">
        {{ $users->withQueryString()->links() }}
    </div>

    <form action="" method="POST" id="resetPasswordForm">
        @csrf
        <div class="modal fade" id="resetPasswordModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title fs-5">{{ __('Reset Password') }} <span id="userName"></span></h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="password1" class="form-label">
                                {{ __('Password') }}
                            </label>
                            <div class="position-relative passwordInput">
                                <input type="password" name="password" id="password1" class="form-control"
                                    required="true" placeholder="Enter Password">
                                <span class="eye" onclick="showHidePassword(1)">
                                    <i class="fa fa-eye-slash" id="togglePassword1"></i>
                                </span>
                            </div>
                            @error('password')
                                <p class="text text-danger m-0">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password2" class="form-label">
                                {{ __('Confirm Password') }}
                            </label>
                            <div class="position-relative passwordInput">
                                <input type="password" name="password_confirmation" id="password2" class="form-control"
                                    required="true" placeholder="Enter Password again">
                                <span class="eye" onclick="showHidePassword(2)">
                                    <i class="fa fa-eye-slash" id="togglePassword2"></i>
                                </span>
                            </div>
                            <span id="passwordMatch" class="text text-danger d-none"></span>
                            @error('password_confirmation')
                                <p class="text text-danger m-0">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('Close') }}
                        </button>
                        <button type="submit" id="submit" class="btn btn-primary">
                            {{ __('Save changes') }}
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
        function openResetPasswordModal(userId, userName) {
            $('#resetPasswordModal').modal('show');
            $('#userName').html('(' + userName + ')');
            $('#resetPasswordForm').attr('action', `{{ route('admin.user-management.reset-password', ':id') }}`.replace(':id',
                userId));
        }

        function showHidePassword(num) {
            const toggle = document.getElementById("togglePassword" + num);
            const password = document.getElementById("password" + num);

            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            toggle.classList.toggle("fa-eye");
            toggle.classList.toggle("fa-eye-slash");
        }

        document.getElementById('password2').addEventListener('keyup', function (e) {
            $password1 = document.getElementById('password1').value;
            $password2 = document.getElementById('password2').value;

            $message = document.getElementById('passwordMatch');

            if ($password1 == $password2) {
                document.getElementById('password2').classList.remove('is-invalid');
                $message.classList.add('d-none');
                document.getElementById('submit').disabled = false;
            } else {
                document.getElementById('password2').classList.add('is-invalid');
                $message.classList.remove('d-none');
                $message.innerHTML = "Password doesn't match";
                document.getElementById('submit').disabled = true;
            }
        });
    </script>
@endpush