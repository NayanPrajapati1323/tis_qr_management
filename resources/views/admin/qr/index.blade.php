@extends('layouts.app')
@section('header-title', __('QR List'))

@section('content')
    <div class="d-flex gap-2 justify-content-end mb-2">
        <div class="mt-2 d-flex gap-2 justify-content-end">
            <a href=" {{ route('admin.qr.index', ['view_type' => 'grid']) }}"
                class="btn btn-{{request('view_type') == 'grid' ? 'primary' : 'secondary'}}"><i class="bi bi-grid"></i></a>
            <a href=" {{ route('admin.qr.index', ['view_type' => 'list']) }}"
                class="btn btn-{{request('view_type') == 'list' || !request('view_type') ? 'primary' : 'secondary'}}"><i
                    class="bi bi-list-ul"></i></a>
            <a href="{{ route('admin.qr.create') }}" class="btn btn-primary gap-2 d-flex align-items-center"><i
                    class="fa fa-plus-circle"></i> {{ __('Create New') }}</a>
        </div>
    </div>

    <form action="" method="GET" class="card card-body filterForm">

        <input type="hidden" name="view_type" value="{{ request('view_type') }}">

        @php
            $roleId = Auth::user()->role_id;
        @endphp

        <div class="d-flex justify-content-end align-items-center  gap-4">
            @if (in_array($roleId, [1, 2]))
                <div>
                    <select class="form-select" name="company_id">
                        <option value="">
                            {{ __('Select User Company') }}
                        </option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <div class="mt-2 d-flex gap-2 justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                        <a href="{{ route('admin.qr.index') }}" class="btn btn-dark"><i class="fa fa-refresh"></i></a>
                    </div>
                </div>
            @endif
            <div>
                <div class="input-group" style="max-width: 400px">
                    <input type="text" class="form-control" placeholder="Search here" aria-label="Username"
                        aria-describedby="basic-addon1" name="search" value="{{ request('search') }}">
                    <button type="submit" class="input-group-text btn btn-primary" id="basic-addon1"><i
                            class="fa fa-search"></i></button>
                </div>
            </div>
        </div>


    </form>

    <div class="container-fluid">

        @if (request('view_type') == 'grid')
            @include('admin.qr.gridView')
        @else
            @include('admin.qr.listView')
        @endif

        <div class="my-3">
            {{ $cropDatas->withQueryString()->links() }}
        </div>

        <form action="" method="POST" class="d-none" id="deleteForm">
            @csrf
            @method('DELETE')
        </form>

        <!-- Generic QR Code Modal -->
        <div class="modal fade" id="qrDownloadModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('QR Code') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="mb-3 p-3 border rounded d-inline-block bg-white">
                            <img id="modalQrImage" src="" alt="QR Code" class="img-fluid" width="200">
                        </div>

                        <label class="form-label text-start d-block fw-bold">{{ __('Public URL') }}</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="modalQrUrl" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="copyModalUrl()">
                                <i class="bi bi-clipboard"></i> {{ __('Copy') }}
                            </button>
                        </div>

                        <div class="d-flex justify-content-center gap-2">
                            <a id="modalDownloadPng" href="#" download class="btn btn-success">
                                <i class="bi bi-download"></i> {{ __('PNG') }}
                            </a>
                            <a id="modalDownloadSvg" href="#" class="btn btn-warning">
                                <i class="bi bi-file-earmark-code"></i> {{ __('SVG') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function copyModalUrl() {
            var copyText = document.getElementById("modalQrUrl");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value);
        }

        $(document).ready(function () {
            // Event delegation for dynamically loaded content if needed, but here simple click handler works
            $(document).on('click', '.download-qr-btn', function (e) {
                e.preventDefault();

                const qrImage = $(this).data('qr-image');
                const publicUrl = $(this).data('public-url');
                const downloadSvg = $(this).data('download-svg');
                const downloadPng = $(this).data('download-png'); // If available via data attribute

                $('#modalQrImage').attr('src', qrImage);
                $('#modalQrUrl').val(publicUrl);
                $('#modalDownloadSvg').attr('href', downloadSvg);
                $('#modalDownloadPng').attr('href', downloadPng || qrImage); // Fallback to displaying image as download link not ideal but serves purpose if just raw file

                $('#qrDownloadModal').modal('show');
            });
        });

        $(".confirmApprove").on("click", function (e) {
            e.preventDefault();
            const url = $(this).attr("href");
            Swal.fire({
                title: "Are you sure?",
                text: "You want to approve this product",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Approve it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });

        const confirmDeny = (id) => {
            const form = document.getElementById('deleteForm');
            form.action = `{{ route('admin.qr.destroy', ':id') }}`.replace(':id', id);
            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this product! If you confirm, it will be deleted permanently.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#ef4444",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Yes, Delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
@endpush