@extends('layouts.app')

@section('content')
    <div class="container-fluid my-md-0 my-4">
        <form action="{{ route('admin.payment-order.store') }}" method="POST">
            @csrf
            <div class="row h-100vh">
                <div class="col-12 m-auto">
                    <div class="card rounded-12 border-0 shadow-md">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                            <h3 class="m-0">{{ __('Add Payment Order') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <x-select label="User" name="user_id" required="true">
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}
                                                </option>
                                            @endforeach
                                        </x-select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <x-select label="Plan" name="plan_id" required="true"
                                            onchange="updateQuantityDropdown()">
                                            <option value="">{{ __('Select Plan') }}</option>
                                            @foreach ($plans as $plan)
                                                <option value="{{ $plan->id }}" data-min="{{ $plan->min_qty }}"
                                                    data-max="{{ $plan->sale_limit }}" data-price="{{ $plan->price }}">
                                                    {{ $plan->name }}
                                                </option>
                                            @endforeach
                                        </x-select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <label class="form-label">{{ __('Quantity') }}</label>
                                        <select class="form-control" name="quantity" id="quantity" onchange="updateAmount()"
                                            required>
                                            <option value="">{{ __('Select Quantity') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <x-input label="Order Number" name="order_number" type="text"
                                            placeholder="Enter Order Number" required="true" />
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <x-input label="Amount" name="amount" id="amount" type="number" step="0.01"
                                            placeholder="Enter Amount" required="true" readonly />
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <x-select label="Payment Method" name="payment_method">
                                            <option value="">{{ __('Select Payment Method') }}</option>
                                            <option value="cash">{{ __('Cash') }}</option>
                                            <option value="card">{{ __('Card') }}</option>
                                            <option value="bank_transfer">{{ __('Bank Transfer') }}</option>
                                            <option value="online">{{ __('Online') }}</option>
                                        </x-select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <x-select label="Status" name="status" required="true">
                                            <option value="pending">{{ __('Pending') }}</option>
                                            <option value="completed">{{ __('Completed') }}</option>
                                            <option value="failed">{{ __('Failed') }}</option>
                                            <option value="refunded">{{ __('Refunded') }}</option>
                                        </x-select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mt-3">
                                        <label class="form-label">{{ __('Notes') }}</label>
                                        <textarea name="notes" class="form-control" rows="3"
                                            placeholder="{{ __('Enter notes') }}"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <a href="{{ route('admin.payment-order.index') }}" class="btn btn-lg btn-outline-secondary">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-lg btn-primary">
                                {{ __('Submit') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    @push('scripts')
        <script>
            function updateQuantityDropdown() {
                var planSelect = document.querySelector('select[name="plan_id"]');
                var selectedOption = planSelect.options[planSelect.selectedIndex];
                var minQty = parseInt(selectedOption.getAttribute('data-min')) || 1;
                var maxQty = parseInt(selectedOption.getAttribute('data-max')) || 1;
                var quantitySelect = document.getElementById('quantity');

                quantitySelect.innerHTML = '<option value="">{{ __('Select Quantity') }}</option>';

                if (selectedOption.value) {
                    for (var i = minQty; i <= maxQty; i++) {
                        var option = document.createElement('option');
                        option.value = i;
                        option.text = i;
                        quantitySelect.appendChild(option);
                    }
                }
                updateAmount();
            }

            function updateAmount() {
                var planSelect = document.querySelector('select[name="plan_id"]');
                var selectedOption = planSelect.options[planSelect.selectedIndex];
                var price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                var quantity = parseInt(document.getElementById('quantity').value) || 0;
                var amountField = document.getElementById('amount');

                if (quantity > 0) {
                    amountField.value = (price * quantity).toFixed(2);
                } else {
                    amountField.value = '';
                }
            }
        </script>
    @endpush
@endsection