@extends('layouts.app')
@section('content')
    <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between px-3">
        <h4>{{ __('Payment Orders') }}</h4>

        @hasPermission('admin.payment-order.create')
            <a href="{{ route('admin.payment-order.create') }}" class="btn py-2 btn-primary">
                <i class="bi bi-patch-plus"></i>
                {{ __('Add New') }}
            </a>
        @endhasPermission
    </div>

    <div class="container-fluid mt-3">

        <div class="mb-3 card">
            <div class="card-header py-3">
                <form action="{{ route('admin.payment-order.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" 
                                placeholder="{{ __('Search by order number') }}" 
                                value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                {{ __('Search') }}
                            </button>
                        </div>
                        @if(request('search'))
                            <div class="col-md-2">
                                <a href="{{ route('admin.payment-order.index') }}" class="btn btn-outline-secondary w-100">
                                    {{ __('Reset') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table border table-responsive-lg">
                        <thead>
                            <tr>
                                <th class="text-center">{{ __('SL') }}.</th>
                                <th>{{ __('Order Number') }}</th>
                                <th>{{ __('User') }}</th>
                                <th class="text-center">{{ __('Amount') }}</th>
                                <th class="text-center">{{ __('Payment Method') }}</th>
                                <th class="text-center">{{ __('Status') }}</th>
                                <th class="text-center">{{ __('Date') }}</th>
                                <th class="text-center">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($paymentOrders as $key => $order)
                            <tr>
                                <td class="text-center">{{ $paymentOrders->firstItem() + $key }}</td>
                                <td>{{ $order->order_number ?? '--' }}</td>
                                <td>{{ $order->user->fullName ?? '--' }}</td>
                                <td class="text-center">{{ $order->amount ?? '--' }}</td>
                                <td class="text-center">{{ $order->payment_method ?? '--' }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $order->status == 'completed' ? 'bg-success' : ($order->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($order->status ?? 'pending') }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $order->created_at ?? '--' }}</td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        @hasPermission('admin.payment-order.edit')
                                            <a href="{{ route('admin.payment-order.edit', $order->id ?? 1) }}"
                                                class="btn btn-outline-primary circleIcon" data-bs-toggle="tooltip"
                                                data-bs-placement="left" data-bs-title="{{ __('Edit') }}">
                                                <img src="{{ asset('assets/icons-admin/edit.svg') }}" alt="edit"
                                                    loading="lazy" />
                                            </a>
                                        @endhasPermission

                                        @hasPermission('admin.payment-order.destroy')
                                            <a href="{{ route('admin.payment-order.destroy', $order->id ?? 1) }}"
                                                class="btn btn-outline-danger circleIcon deleteConfirm" data-bs-toggle="tooltip"
                                                data-bs-placement="left" data-bs-title="{{ __('Delete') }}">
                                                <img src="{{ asset('assets/icons-admin/trash.svg') }}" alt="delete"
                                                    loading="lazy" />
                                            </a>
                                        @endhasPermission
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="100%">{{ __('No Data Found') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="my-3">
            {{ $paymentOrders->withQueryString()->links() }}
        </div>

    </div>
@endsection
