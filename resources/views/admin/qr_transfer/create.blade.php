@extends('layouts.app')

@section('header-title', __('Sell / Transfer QR'))

@section('content')
    <form action="{{ route('admin.qr_transfer.store') }}" method="POST">
        @csrf

        <div class="pb-2 fz-18 mt-3">
            {{ __('Transfer / Sale Information') }}
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label class="form-label mb-2 fw-bold">{{ __('Action Type') }} <span
                                class="text-danger">*</span></label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="type" id="type_transfer" value="transfer"
                                checked>
                            <label class="form-check-label" for="type_transfer">{{ __('Direct Transfer') }}</label>
                        </div>
                        {{-- <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="type" id="type_sale" value="sale">
                            <label class="form-check-label" for="type_sale">{{ __('Sell on Marketplace') }}</label>
                        </div> --}}
                    </div>

                    <div class="col-md-6" id="company_field">
                        <label class="form-label">{{ __('Select Company to Transfer To') }} <span
                                class="text-danger">*</span></label>
                        <select class="form-select select2" name="to_company_id" id="to_company_id" required>
                            <option value="">{{ __('Select Company') }}</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}">{{ $company->name }}
                                    ({{ $company->role_id == 2 ? 'Company' : 'User' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Number of QRs') }}
                            <small class="text-muted">({{ __('Available') }}: {{ auth()->user()->available_qr }})</small>
                            <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" name="quantity" id="quantity_input" placeholder="Ex: 50"
                            min="1" required>
                        <div id="quantity_error" class="text-danger mt-1 small" style="display:none; font-weight:bold;">
                            <i class="fa fa-exclamation-triangle"></i>
                            {{ __('You don\'t have enough QR codes available.') }}
                        </div>
                    </div>

                    <div class="col-md-6" id="price_field" style="display: none;">
                        <label class="form-label">{{ __('Price') }} <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="price" id="price_input" placeholder="Ex: 100.00"
                            step="0.01" min="0">
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ __('Notes') }}</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 justify-content-end align-items-center my-3">
            <button type="reset" class="btn btn-lg btn-outline-secondary rounded py-2">
                {{ __('Reset') }}
            </button>
            <button type="submit" class="btn btn-lg btn-primary rounded py-2 px-5">
                {{ __('Submit') }}
            </button>
        </div>

    </form>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.select2').select2({
                width: '100%'
            });

            $('input[name="type"]').change(function () {
                if ($(this).val() === 'sale') {
                    $('#company_field').hide();
                    $('#to_company_id').prop('required', false);

                    $('#price_field').show();
                    $('#price_input').prop('required', true);
                } else {
                    $('#company_field').show();
                    $('#to_company_id').prop('required', true);

                    $('#price_field').hide();
                    $('#price_input').prop('required', false);
                }
            });

            var availableQr = {{ auth()->user()->available_qr }};

            $('#quantity_input').on('keyup change', function () {
                var val = parseInt($(this).val()) || 0;
                var submitBtn = $('button[type="submit"]');

                if (val > availableQr) {
                    $('#quantity_error').show();
                    $(this).addClass('is-invalid');
                    submitBtn.prop('disabled', true);
                } else {
                    $('#quantity_error').hide();
                    $(this).removeClass('is-invalid');
                    submitBtn.prop('disabled', false);
                }
            });
        });
    </script>
@endpush