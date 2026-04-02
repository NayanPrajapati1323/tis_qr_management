@extends('layouts.app')

@section('header-title', __('Referral Settings'))

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.referral.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('Discount Percentage for Referrer (%)') }} <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="discount_percentage" class="form-control" step="0.01" min="0"
                                    max="100" value="{{ old('discount_percentage', $setting->discount_percentage) }}"
                                    required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">{{ __('Terms and Conditions') }}</label>
                                <textarea name="terms_conditions" class="form-control"
                                    rows="10">{{ old('terms_conditions', $setting->terms_conditions) }}</textarea>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">{{ __('Update Settings') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection