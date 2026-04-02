<div class="mb-3 card">
    <div class="card-body">
        @php
            $roleId = Auth::user()->role_id;
        @endphp
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-6 g-4">
            @forelse($cropDatas as $key => $cropData)
                <div class="col">
                    <div class="card shadow-sm d-flex flex-column h-100">
                        <div style="position: relative;">
                            <img src="{{ $cropData->thumbnailUrl() }}" alt="" class="card-img-top" loading="lazy"
                                width="100%" style="height: 200px; object-fit: contain" />
                            <!-- @if($cropData->old_qr_number && $roleId != 3)
                                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 shadow-sm"
                                        style="z-index: 10;">
                                        {{ __('Old QR') }}
                                    </span>
                                @endif -->
                        </div>
                        <div class="card-body h-100">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex gap-2">
                                    @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->role_id == 3)
                                        <a href="{{ route('admin.qr.show', $cropData->id) }}"
                                            class="btn btn-outline-primary circleIcon btn-sm" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-title="{{ __('View QR') }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="#" class="btn btn-outline-dark circleIcon btn-sm download-qr-btn"
                                            data-bs-toggle="tooltip" data-bs-placement="left"
                                            data-bs-title="{{ __('Download QR') }}"
                                            data-qr-image="{{ route('admin.qr.view.png', $cropData->uuid ?? $cropData->id) }}"
                                            data-public-url="{{ route('qr.show', $cropData->uuid ?? $cropData->id) }}"
                                            data-download-svg="{{ route('admin.qr.download.svg', $cropData->uuid ?? $cropData->id) }}"
                                            data-download-png="{{ route('admin.qr.download.png', $cropData->uuid ?? $cropData->id) }}">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endif

                                    @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->role_id == 3)
                                        @if(!$cropData->end_date || \Carbon\Carbon::parse($cropData->end_date)->gte(now()->startOfDay()))
                                            <a href="{{ route('admin.qr.edit', $cropData->id) }}"
                                                class="btn btn-outline-info circleIcon btn-sm" data-bs-toggle="tooltip"
                                                data-bs-placement="left" data-bs-title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('admin.payment_orders.create') }}"
                                                class="btn btn-outline-warning circleIcon btn-sm" data-bs-toggle="tooltip"
                                                data-bs-placement="left" data-bs-title="{{ __('Renew Plan') }}">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </a>
                                        @endif
                                    @endif

                                    @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->role_id == 3)
                                        <button class="btn btn-outline-danger btn-sm circleIcon"
                                            onclick="confirmDeny({{ $cropData->id }})" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-title="{{ __('Delete') }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h5 class="card-title">
                                <span class="fw-bold">{{ __('Crop Name') }}:</span>
                                {{ Str::limit($cropData->name, 50, '...') }}
                            </h5>

                            <!-- <p class="mb-0 text-muted small">
                                                        <span class="fw-bold">{{ __('Category') }}:</span> {{ $cropData->category->name ?? '-' }}
                                                    </p> -->
                            <p class="mb-0 text-muted small">
                                <span class="fw-bold">{{ __('Start Date') }}:</span>
                                {{ $cropData->start_date ? \Carbon\Carbon::parse($cropData->start_date)->format('d M, Y') : '-' }}
                            </p>
                            <p class="mb-0 text-muted small">
                                <span class="fw-bold">{{ __('Expire Date') }}:</span>
                                {{ $cropData->end_date ? \Carbon\Carbon::parse($cropData->end_date)->format('d M, Y') : '-' }}
                            </p>
                            @if($cropData->old_qr_number)
                                <p class="mb-0 text-muted small">
                                    <span class="fw-bold">{{ __('Old QR') }}: {{ $cropData->old_qr_number }}
                                </p>
                            @endif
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