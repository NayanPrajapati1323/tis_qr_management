@extends('layouts.app')
@section('header-title', __('Payment Orders'))
@section('content')
    <div class="d-flex align-items-center flex-wrap gap-3 justify-content-end px-3">
        <!-- <h4>{{ __('Payment Orders') }}</h4> -->

        <a href="{{ route('admin.payment_orders.create') }}" class="btn py-2 btn-primary">
            <i class="bi bi-patch-plus"></i>
            {{ __('Add New Order') }}
        </a>
    </div>

    <form action="" method="GET" class="card card-body filterForm">

        <input type="hidden" name="view_type" value="{{ request('view_type') }}">

        @php
            $roleId = Auth::user()->role_id;
        @endphp

        <div class="d-flex justify-content-end align-items-center  gap-4">
            @if (in_array($roleId, [1, 2]))
                <div>
                    <select class="form-select" name="company_id">
                        <option value="">
                            {{ __('Select User Company') }}
                        </option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <div class="mt-2 d-flex gap-2 justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                        <a href="{{ route('admin.qr.index') }}" class="btn btn-dark"><i class="fa fa-refresh"></i></a>
                    </div>
                </div>
            @endif
            <div>
                <div class="input-group" style="max-width: 400px">
                    <input type="text" class="form-control" placeholder="Search here" aria-label="Username"
                        aria-describedby="basic-addon1" name="search" value="{{ request('search') }}">
                    <button type="submit" class="input-group-text btn btn-primary" id="basic-addon1"><i
                            class="fa fa-search"></i></button>
                </div>
            </div>
        </div>


    </form>
    <div class="container-fluid mt-3">
        <div class="mb-3 card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table border table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">{{ __('SL') }}</th>
                                <th class="text-center">{{ __('Order Date') }}</th>
                                <th>{{ __('User') }}</th>
                                <th>{{ __('Company') }}</th>
                                <th>{{ __('Plan') }}</th>
                                <th class="text-center">{{ __('Quantity') }}</th>
                                <th class="text-center">{{ __('Amount') }}</th>
                                <th class="text-center">{{ __('Status') }}</th>
                                <th class="text-center">{{ __('Proof') }}</th>
                                <th class="text-center">{{ __('Remarks') }}</th>
                                @php
                                    $roleId = Auth::user()->role_id;
                                @endphp
                                @if(in_array($roleId, [1, 2]))
                                    @if($orders->contains('status', 'pending'))
                                        <th class="text-center">{{ __('Action') }}</th>
                                    @endif
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $key => $order)
                                <tr>
                                    <td class="text-center">{{ $orders->firstItem() + $key }}</td>
                                    <td class="text-center">
                                        {{ $order->order_date ? $order->order_date->format('d M, Y h:i A') : '--' }}
                                    </td>
                                    <td>{{ $order->user->name ?? '--' }}</td>
                                    <td>{{ $order->company->name ?? '--' }}</td>
                                    <td>{{ $order->plan->name ?? '--' }}</td>
                                    <td class="text-center">{{ $order->quantity }}</td>
                                    <td class="text-center">{{ $order->total_amount }}</td>
                                    <td class="text-center">
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">{{ ucfirst($order->status) }}</span>
                                        @elseif($order->status == 'complete' || $order->status == 'approve')
                                            <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($order->proof_of_payment)
                                            <a href="{{ asset($order->proof_of_payment) }}" target="_blank"
                                                class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-file-earmark-image"></i> View
                                            </a>
                                        @else
                                            --
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{ $order->remarks ?? '--' }}
                                    </td>
                                    @php
                                        $roleId = Auth::user()->role_id;
                                    @endphp
                                    @if(in_array($roleId, [1, 2]))
                                        @if($orders->contains('status', 'pending'))
                                            <td class="text-center">
                                                <div class="d-flex gap-1 justify-content-center flex-nowrap">
                                                    @if($order->status == 'pending')
                                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                            data-bs-target="#statusModal" data-id="{{ $order->id }}" data-status="approve"
                                                            data-url="{{ route('admin.payment_orders.status', $order->id) }}"
                                                            title="Approve">
                                                            <i class="bi bi-check-lg"></i>
                                                        </button>

                                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                            data-bs-target="#statusModal" data-id="{{ $order->id }}" data-status="reject"
                                                            data-url="{{ route('admin.payment_orders.status', $order->id) }}"
                                                            title="Reject">
                                                            <i class="bi bi-x-lg"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        @endif
                                    @endif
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
                <div class="mt-3">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Status Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="statusForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusModalLabel">{{ __('Update Status') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="status" id="modalStatus">
                        <p>{{ __('Are you sure you want to') }} <span id="statusText" class="fw-bold"></span>
                            {{ __('this order?') }}</p>
                        <div class="mb-3">
                            <label for="remarks" class="form-label">{{ __('Remarks') }} <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" name="remarks" id="remarks" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var statusModal = document.getElementById('statusModal');
            statusModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var status = button.getAttribute('data-status');
                var url = button.getAttribute('data-url');

                var modalStatusInput = statusModal.querySelector('#modalStatus');
                var statusText = statusModal.querySelector('#statusText');
                var form = statusModal.querySelector('#statusForm');

                // Clear previous remarks
                statusModal.querySelector('#remarks').value = '';

                modalStatusInput.value = status;
                statusText.textContent = status === 'approve' ? 'approve' : 'reject';

                // Set text color based on status
                statusText.className = status === 'approve' ? 'fw-bold text-success' : 'fw-bold text-danger';

                form.action = url;
            });
        });

        @if($errors->any())
            @foreach($errors->all() as $error)
                Toast.fire({
                    icon: 'error',
                    title: "{{ $error }}"
                });
            @endforeach
        @endif
    </script>
@endsection