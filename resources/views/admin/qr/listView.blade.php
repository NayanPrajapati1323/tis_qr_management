<div class="mb-3 card">
    <div class="card-body">
        <div class="table-responsive">
            @php
                $roleId = Auth::user()->role_id;
            @endphp
            <table class="table border-left-right table-responsive-lg">
                <thead>
                    <tr>
                        <th class="text-center">{{ __('SL') }}.</th>
                        <th>{{ __('Thumbnail') }}</th>
                        <th style="min-width: 150px">{{ __('Product Name') }}</th>
                        <th style="min-width: 150px">{{ __('Start Date') }}</th>
                        <th style="min-width: 150px">{{ __('Expire Date') }}</th>
                        <!-- <th style="min-width: 150px">{{ __('Category Name') }}</th> -->
                        <!-- <th style="min-width: 150px">{{ __('Old Qr Number') }}</th> -->
                        <th class="text-center">{{ __('Action') }}</th>
                    </tr>
                </thead>
                @forelse($cropDatas as $key => $cropData)
                    <tr>
                        <td class="text-center">{{ ++$key }}</td>

                        <td>
                            <img src="{{ $cropData->thumbnailUrl() }}" width="50">
                        </td>

                        <td>
                            {{ Str::limit($cropData->name, 50, '...') }}
                            @if($cropData->old_qr_number && $roleId != 3)
                                <span class="badge bg-warning text-dark">{{ __('Old QR') }}</span>
                            @endif
                        </td>
                        <td>{{ $cropData->start_date ? \Carbon\Carbon::parse($cropData->start_date)->format('d M, Y') : '-' }}
                        </td>
                        <td>{{ $cropData->end_date ? \Carbon\Carbon::parse($cropData->end_date)->format('d M, Y') : '-' }}
                        </td>
                        <!-- <td>{{ $cropData->category->name ?? '-'}}</td> -->
                        <!-- <td>{{ $cropData->old_qr_number ?? '-'}}</td> -->
                        <td class="text-center">
                            <div class="d-flex gap-2 justify-content-center">
                                @if(in_array(auth()->user()->role_id, [1, 2, 3]))
                                    <a href="{{ route('admin.qr.show', $cropData->id) }}"
                                        class="btn btn-outline-primary btn-sm circleIcon" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-title="{{ __('View QR') }}">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-outline-dark btn-sm circleIcon download-qr-btn"
                                        data-bs-toggle="tooltip" data-bs-placement="left"
                                        data-bs-title="{{ __('Download QR') }}"
                                        data-qr-image="{{ route('admin.qr.view.png', $cropData->uuid ?? $cropData->id) }}"
                                        data-public-url="{{ route('qr.show', $cropData->uuid ?? $cropData->id) }}"
                                        data-download-svg="{{ route('admin.qr.download.svg', $cropData->uuid ?? $cropData->id) }}"
                                        data-download-png="{{ route('admin.qr.download.png', $cropData->uuid ?? $cropData->id) }}">
                                        <i class="bi bi-download"></i>
                                    </a>

                                    @if(!$cropData->end_date || \Carbon\Carbon::parse($cropData->end_date)->gte(now()->startOfDay()))
                                        <a href="{{ route('admin.qr.edit', $cropData->id) }}"
                                            class="btn btn-outline-info btn-sm circleIcon" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-title="{{ __('Edit') }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('admin.payment_orders.create') }}"
                                            class="btn btn-outline-warning btn-sm circleIcon" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-title="{{ __('Renew Plan') }}">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </a>
                                    @endif

                                    <button class="btn btn-outline-danger btn-sm circleIcon"
                                        onclick="confirmDeny({{ $cropData->id }})" data-bs-toggle="tooltip"
                                        data-bs-placement="left" data-bs-title="{{ __('Delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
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