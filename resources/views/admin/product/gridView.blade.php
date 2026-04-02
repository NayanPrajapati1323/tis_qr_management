<div class="mb-3 card">
    <div class="card-body">

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-4 g-4">
            @forelse($products as $key => $product)
                <div class="col">
                    <div class="card shadow-sm d-flex flex-column h-100">
                        <img src="{{ $product->thumbnail }}" alt="" class="card-img-top" loading="lazy" width="100%"
                            style="height: 200px; object-fit: cover" />
                        <div class="card-body h-100">
                            <div class="d-flex justify-content-end align-items-center flex-wrap gap-2">
                                {{--
                                <label class="switch mb-0" data-bs-toggle="tooltip" data-bs-placement="left"
                                    data-bs-title="{{ __('Update product status') }}">
                                    <a href="{{ route('admin.product.toggle', $product->id) }}">
                                        <input type="checkbox" {{ $product->is_active ? 'checked' : '' }}>
                                        <span class="slider round"></span>
                                    </a>
                                </label>
                                --}}
                                <div class="d-flex gap-2">
                                    @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                        <a href="{{ route('admin.product.show', $product->id) }}"
                                            class="svg-bg btn-outline-primary circleIcon btn-sm" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-title="{{ __('View Product') }}">
                                            <img src="{{ asset('assets/icons-admin/eye.svg') }}" alt="icon" loading="lazy" />
                                        </a>
                                    @endif
                                    @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                        <a href="{{ route('admin.product.edit', $product->id) }}"
                                            class="btn-outline-info circleIcon btn-sm" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-title="{{ __('Edit Product') }}">
                                            <img src="{{ asset('assets/icons-admin/edit.svg') }}" alt="icon" loading="lazy" />
                                        </a>
                                    @endif
                                    @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                        <a href="{{ route('admin.product.destroy', $product->id) }}"
                                            class="btn-outline-danger circleIcon btn-sm confirmDelete" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-title="{{ __('Delete Product') }}">
                                            <img src="{{ asset('assets/icons-admin/trash.svg') }}" alt="icon" loading="lazy" />
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-3">
                                <h5 class="card-title">{{ Str::limit($product->name, 50, '...') }}</h5>

                                <p>
                                    {{ $product->category->name ?? '-' }}
                                </p>


                                {{--
                                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mt-3">
                                    <p class="card-text m-0 d-flex align-items-center gap-1">
                                        <strong>{{ showCurrency($product->price) }}</strong>
                                        @if ($product->discount_price)
                                        <span class="badge bg-primary rounded-pill">
                                            {{ showCurrency($product->discount_price) }}
                                        </span>
                                        @endif
                                    </p>

                                </div>
                                --}}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            {{ __('No Data Found') }}
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>