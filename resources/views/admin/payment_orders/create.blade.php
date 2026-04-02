@extends('layouts.app')
@section('header-title', __('Create Payment Order'))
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
                <form action="{{ route('admin.payment_orders.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('User Name') }} <span class="text-danger">*</span></label>
                            @if(auth()->user()->role_id == 3)
                                <select class="form-select" name="user_id" id="user_id" style="pointer-events: none; background-color: #e9ecef;" readonly>
                                    <option value="{{ auth()->user()->id }}" 
                                        data-company-name="{{ auth()->user()->company->name ?? '' }}"
                                        data-company-id="{{ auth()->user()->company->id ?? '' }}"
                                        data-wallet-balance="{{ auth()->user()->wallet ? auth()->user()->wallet->balance : 0 }}"
                                        selected
                                    >{{ auth()->user()->name }}</option>
                                </select>
                            @else
                                <select class="form-select" name="user_id" id="user_id" required>
                                    <option value="">{{ __('Select User') }}</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" 
                                            data-company-name="{{ $user->company->name ?? '' }}"
                                            data-company-id="{{ $user->company->id ?? '' }}"
                                            data-wallet-balance="{{ $user->wallet ? $user->wallet->balance : 0 }}"
                                        >{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Company Name') }}</label>
                            <input type="text" class="form-control" id="company_name" placeholder="Company Name" readonly
                                value="{{ auth()->user()->role_id == 3 ? (auth()->user()->company->name ?? '') : '' }}">
                            <input type="hidden" class="form-control" id="company_id" name="company_id"
                                value="{{ auth()->user()->role_id == 3 ? (auth()->user()->company->id ?? '') : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Plan') }} <span class="text-danger">*</span></label>
                            <select name="plan_id" id="plan_id" class="form-select" required>
                                <option value="">{{ __('Select Plan') }}</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" data-min-qty="{{ $plan->min_qty }}"
                                        data-max-qty="{{ $plan->sale_limit }}" data-price="{{ $plan->price }}">
                                        {{ $plan->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Quantity') }}</label>
                            <select name="quantity" id="quantity" class="form-select" required>
                                <option value="">{{ __('Select Quantity') }}</option>
                            </select>
                        </div>
                        
                        {{-- Wallet Section --}}
                        <div class="col-md-6" id="walletSection" style="display: none;">
                            <label class="form-label">{{ __('Wallet Balance') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" class="form-control" id="walletBalance" readonly>
                                <div class="input-group-text">
                                    <input class="form-check-input mt-0" type="checkbox" id="useWallet" value="1" name="use_wallet">
                                    <span class="ms-2">{{ __('Use Wallet') }}</span>
                                </div>
                            </div>
                        </div>

                        @php 
                        $roleId = Auth::user()->role_id;
                        @endphp
                        @if(in_array($roleId, [1, 2]))
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Discount Amount') }} <span class="text-danger">*</span></label>
                            <input type="number" name="discount_amount" id="discount_amount" class="form-control"
                                step="0.01" value="0" required>
                        </div>
                        @endif

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Total Amount') }}</label>
                            <input type="number" name="total_amount" id="total_amount" class="form-control" step="0.01"
                                readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Payment Mode') }} <span class="text-danger">*</span></label>
                            <select name="payment_mode" class="form-select" required>
                                <option value="cash">{{ __('Cash') }}</option>
                                <option value="online">{{ __('Online') }}</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Proof of Payment') }}
                                @if(auth()->user()->role_id == 3)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>
                            <input type="file" name="proof_of_payment" class="form-control" accept="image/*,.pdf"
                                @if(auth()->user()->role_id == 3) required @endif>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">{{ __('Create Order') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const userSelect = document.getElementById('user_id');
            const companyInput = document.getElementById('company_id');
            const companyNameInput = document.getElementById('company_name');

            const planSelect = document.getElementById('plan_id');
            const quantitySelect = document.getElementById('quantity');
            const discountInput = document.getElementById('discount_amount');
            const totalAmountInput = document.getElementById('total_amount');

            // Wallet Elements
            const walletSection = document.getElementById('walletSection');
            const walletBalanceInput = document.getElementById('walletBalance');
            const useWalletCheckbox = document.getElementById('useWallet');
            let currentWalletBalance = 0;


            // Function to calculate total amount
            function calculateTotal() {
                const quantity = parseInt(quantitySelect.value) || 0;
                const selectedOption = planSelect.options[planSelect.selectedIndex];
                const price = parseFloat(selectedOption?.getAttribute('data-price')) || 0;
                
                // Check if discount input exists (it's only for admins)
                let discount = 0;
                if (discountInput) {
                    discount = parseFloat(discountInput.value) || 0;
                }

                if (quantity > 0) {
                    const subTotal = price * quantity;

                    // Manual admin discount logic
                    if (discountInput && discount > subTotal) {
                        discount = subTotal;
                        discountInput.value = subTotal.toFixed(2);
                    }

                    // Wallet discount logic
                    if (useWalletCheckbox && useWalletCheckbox.checked) {
                        let walletDiscount = Math.min(currentWalletBalance, subTotal - discount);
                         // If admin already applied discount, wallet covers remaining
                         // OR logic: wallet is applied ON TOP of admin discount? 
                         // Usually wallet usage reduces the payable amount.
                        
                        // Let's assume wallet is applied AFTER admin discount if enabled.
                        // But wait, if admin sets discount manually, maybe we shouldn't auto-apply wallet unless explicitly requested.
                        // The user said "use this amount as discount".

                        // If user (Role 3) is making purchase, they don't see discountInput.
                        // So for them, discount = 0 initially.
                        
                        walletDiscount = Math.min(currentWalletBalance, subTotal - discount);
                        
                        // We are NOT updating discountInput value for wallet usage, 
                        // because that field is for "Discount Amount" (manual).
                        // Instead we should probably have a hidden field or just subtract from total.
                        // BUT create method sends 'discount_amount' to store.
                        // If we want to use wallet, we should probably add it to discount_amount OR have a separate wallet_deduction.
                        // Given the current database structure, we might treat wallet usage as a form of discount or payment.
                        // Simple approach: Reduce the Total Amount display, and send 'use_wallet' flag to backend.
                        
                        let total = subTotal - discount - walletDiscount;
                        if (total < 0) total = 0;
                        totalAmountInput.value = total.toFixed(2);
                    } else {
                        let total = subTotal - discount;
                        if (total < 0) total = 0;
                        totalAmountInput.value = total.toFixed(2);
                    }

                } else {
                    totalAmountInput.value = '';
                }
            }

            userSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                const companyId = selectedOption.getAttribute('data-company-id');
                const companyName = selectedOption.getAttribute('data-company-name');
                const walletBalance = parseFloat(selectedOption.getAttribute('data-wallet-balance')) || 0;

                currentWalletBalance = walletBalance;
                
                if (walletSection) {
                    if (currentWalletBalance > 0) {
                        walletSection.style.display = 'block';
                        walletBalanceInput.value = currentWalletBalance.toFixed(2);
                    } else {
                        walletSection.style.display = 'none';
                        walletBalanceInput.value = '0.00';
                        useWalletCheckbox.checked = false;
                    }
                }

                if (companyId) {
                    companyInput.value = companyId;
                    companyNameInput.value = companyName;
                } else {
                    companyInput.value = '';
                    companyNameInput.value = '';
                }
                
                calculateTotal();
            });

            planSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                const minQty = parseInt(selectedOption.getAttribute('data-min-qty')) || 1;
                const maxQty = parseInt(selectedOption.getAttribute('data-max-qty')) || 1;
                const price = parseFloat(selectedOption.getAttribute('data-price')) || 0; // Fix: Get price here

                // Clear existing options
                quantitySelect.innerHTML = '<option value="">{{ __('Select Quantity') }}</option>';

                if (selectedOption.value) {
                    for (let i = minQty; i <= maxQty; i++) {
                        let option = document.createElement('option');
                        option.value = i;
                        option.textContent = i;
                        quantitySelect.appendChild(option);
                    }
                }

                calculateTotal();
            });

            quantitySelect.addEventListener('change', calculateTotal);
            if (discountInput) {
                discountInput.addEventListener('input', calculateTotal);
            }
            if (useWalletCheckbox) {
                useWalletCheckbox.addEventListener('change', calculateTotal);
            }

            // Initial load for logged in user (Role 3) or if selection exists
            if (userSelect.value) {
                 const selectedOption = userSelect.options[userSelect.selectedIndex];
                 const walletBalance = parseFloat(selectedOption.getAttribute('data-wallet-balance')) || 0;
                 currentWalletBalance = walletBalance;
                 
                  if (walletSection) {
                    if (currentWalletBalance > 0) {
                        walletSection.style.display = 'block';
                        walletBalanceInput.value = currentWalletBalance.toFixed(2);
                    } else {
                        walletSection.style.display = 'none';
                        walletBalanceInput.value = '0.00';
                    }
                }
            }

            @if($users->count() == 1)
                if (userSelect.options.length > 1) {
                    userSelect.selectedIndex = 1; // Select the first available user
                    userSelect.dispatchEvent(new Event('change'));
                }
            @endif
        });
    </script>
@endpush