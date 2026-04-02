@extends('layouts.app')
@section('header-title', __('Edit Payment Order'))
@section('content')
    <div class="page-title">
        <div class="d-flex gap-2 align-items-center justify-content-end">
            <a href="{{ route('admin.payment_orders.index') }}" class="btn btn-sm btn-outline-primary">
                {{ __('Back to List') }}
            </a>
        </div>
    </div>

    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.payment_orders.update', $order->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('User') }} <span class="text-danger">*</span></label>
                            <select name="user_id" id="user_id" class="form-select" required>
                                <option value="">{{ __('Select User') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            data-company-id="{{ $user->company ? $user->company->id : '' }}" 
                                            data-company-name="{{ $user->company ? $user->company->name : '' }}"
                                            {{ $user->id == $order->user_id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Company') }} <span class="text-danger">*</span></label>
                            <input type="text" id="company_name" class="form-control" placeholder="{{ __('Company Name') }}" value="{{ $order->company->name ?? '' }}" readonly>
                            <input type="hidden" name="company_id" id="company_id" value="{{ $order->company_id }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Plan') }} <span class="text-danger">*</span></label>
                            <select name="plan_id" id="plan_id" class="form-select" required>
                                <option value="">{{ __('Select Plan') }}</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" 
                                            data-sale-limit="{{ $plan->sale_limit }}"
                                            data-price="{{ $plan->price }}"
                                            {{ $plan->id == $order->plan_id ? 'selected' : '' }}>
                                        {{ $plan->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Quantity') }}</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" value="{{ $order->quantity }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Total Amount') }}</label>
                            <input type="number" name="total_amount" id="total_amount" class="form-control" step="0.01" value="{{ $order->total_amount }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Payment Mode') }}</label>
                            <select name="payment_mode" class="form-select">
                                <option value="cash" {{ (isset($order->payment_mode) && $order->payment_mode == 'cash') ? 'selected' : '' }}>{{ __('Cash') }}</option>
                                <option value="online" {{ (isset($order->payment_mode) && $order->payment_mode == 'online') ? 'selected' : '' }}>{{ __('Online') }}</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Proof of Payment') }}</label>
                            @if($order->proof_of_payment)
                                <div class="mb-2">
                                    <a href="{{ asset($order->proof_of_payment) }}" target="_blank"
                                        class="text-info">{{ __('View Current Proof') }}</a>
                                </div>
                            @endif
                            <input type="file" name="proof_of_payment" class="form-control" accept="image/*,.pdf">
                            <small class="text-muted">{{ __('Leave empty to keep current proof') }}</small>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">{{ __('Update Order') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userSelect = document.getElementById('user_id');
        const companyInput = document.getElementById('company_id');
        const companyNameInput = document.getElementById('company_name');
        
        const planSelect = document.getElementById('plan_id');
        const quantityInput = document.getElementById('quantity');
        const totalAmountInput = document.getElementById('total_amount');

        userSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const companyId = selectedOption.getAttribute('data-company-id');
            const companyName = selectedOption.getAttribute('data-company-name');

            if (companyId) {
                companyInput.value = companyId;
                companyNameInput.value = companyName;
            } else {
                companyInput.value = '';
                companyNameInput.value = '';
            }
        });

        planSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const saleLimit = selectedOption.getAttribute('data-sale-limit');
            const price = selectedOption.getAttribute('data-price');

            if (saleLimit) {
                quantityInput.value = saleLimit;
            } else {
                quantityInput.value = '';
            }

            if (price) {
                totalAmountInput.value = price;
            } else {
                totalAmountInput.value = '';
            }
        });
    });
</script>
@endpush