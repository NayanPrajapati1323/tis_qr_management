@extends('layouts.app')

@section('content')
    <div class="container-fluid my-md-0 my-4">
        <form action="{{ route('admin.payment-order.update', 1) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row h-100vh">
                <div class="col-12 m-auto">
                    <div class="card rounded-12 border-0 shadow-md">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                            <h3 class="m-0">{{ __('Edit Payment Order') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <x-input label="Order Number" name="order_number" type="text"
                                            placeholder="Enter Order Number" required="true" />
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3">
                                        <x-input label="Amount" name="amount" type="number" step="0.01"
                                            placeholder="Enter Amount" required="true" />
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
                                        <textarea name="notes" class="form-control" rows="3" placeholder="{{ __('Enter notes') }}"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <a href="{{ route('admin.payment-order.index') }}" class="btn btn-lg btn-outline-secondary">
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
@endsection
