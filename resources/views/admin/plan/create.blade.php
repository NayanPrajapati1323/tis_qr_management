@extends('layouts.app')
@section('header-title', __('Add New Plan'))

@section('content')
    <div class="page-title">
        <div class="d-flex gap-2 align-items-center">
            <i class="fa-solid fa-plus"></i> {{ __('Add New Plan') }}
        </div>
    </div>
    <form action="{{ route('admin.plan.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="card mt-3">
                    <div class="card-body">
                        <x-input label="Name" name="name" type="text" placeholder="Enter Plan Name" />
                        
                        <div class="mt-3">
                            <label class="form-label">{{ __('Description') }}</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mt-3">
                             <x-input label="Price" name="price" type="number" step="0.01" />
                        </div>

                        <div class="mt-3">
                             <x-input label="Duration (Days)" name="duration" type="number" value="30" />
                        </div>

                        <div class="mt-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="status" name="status" value="1" checked>
                            <label class="form-check-label" for="status">Active</label>
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-4">
                            <button class="btn btn-primary py-2 px-5">
                                {{ __('Submit') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
