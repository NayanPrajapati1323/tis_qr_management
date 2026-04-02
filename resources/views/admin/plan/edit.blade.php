@extends('layouts.app')
@section('header-title', __('Edit Plan'))

@section('content')
    <div class="page-title">
        <div class="d-flex gap-2 align-items-center">
            <i class="fa-solid fa-pen"></i> {{ __('Edit Plan') }}
        </div>
    </div>
    <form action="{{ route('admin.plan.update', $plan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="card mt-3">
                    <div class="card-body">
                        <x-input label="Name" name="name" type="text" value="{{ $plan->name }}" />

                        <div class="mt-3">
                            <label class="form-label">{{ __('Description') }}</label>
                            <textarea name="description" class="form-control" rows="3">{{ $plan->description }}</textarea>
                        </div>

                        <div class="mt-3">
                            <x-input label="Price" name="price" type="number" step="0.01" value="{{ $plan->price }}" />
                        </div>

                        <div class="mt-3">
                            <x-input label="Duration (Days)" name="duration" type="number" value="{{ $plan->duration }}" />
                        </div>

                        <div class="mt-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{ $plan->status ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">Active</label>
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-4">
                            <button class="btn btn-primary py-2 px-5">
                                {{ __('Update') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection