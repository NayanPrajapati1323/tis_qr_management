<div class="mb-3 card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table border-left-right table-responsive-lg">
                <thead>
                    <tr>
                        <th class="text-center">{{ __('SL') }}.</th>
                        <th>{{ __('Thumbnail') }}</th>
                        <th style="min-width: 150px">{{ __('Product Name') }}</th>
                        <th style="min-width: 150px">{{ __('Category Name') }}</th>
                        <th class="text-center">{{ __('Action') }}</th>
                    </tr>
                </thead>
                @forelse($products as $key => $product)
                    <tr>
                        <td class="text-center">{{ $products->firstItem() + $key }}</td>

                        <td>
                            <img src="{{ $product->thumbnail }}" width="50">
                        </td>

                        <td>{{ Str::limit($product->name, 50, '...') }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td class="text-center">
                            @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                <a href="{{ route('admin.product.show', $product->id) }}"
                                    class="svg-bg btn-outline-primary circleIcon btn-sm" data-bs-toggle="tooltip"
                                    data-bs-placement="left" data-bs-title="{{ __('View Product') }}">
                                    <img src="{{ asset('assets/icons-admin/eye.svg') }}" alt="icon" loading="lazy" />
                                </a>
                            @endif

                            @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                <a href="{{ route('admin.product.edit', $product->id) }}"
                                    class="btn-outline-info circleIcon btn-sm" data-bs-toggle="tooltip" data-bs-placement="left"
                                    data-bs-title="{{ __('Edit Product') }}">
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