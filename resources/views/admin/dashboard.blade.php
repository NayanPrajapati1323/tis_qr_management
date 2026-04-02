@extends('layouts.app')

@section('header-title', __('Welcome Back,') . ' ' . Str::limit(auth()->user()?->name, 20))
@section('header-subtitle', __('Monitor your business analytics and statistics.'))

@section('content')

<!-- Alert Box
@if (app()->environment('local'))
<div id="alertBox" class="alert alert-danger align-items-center gap-1 justify-content-between mb-3" role="alert"
    style="display: flex">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-bell"></i>
        <div>
            <strong>{{ __('Note') }}</strong> {{ __('Every 3 hours all data will be cleared') }}
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif -->

@php
    $text = 'Total ' . ($businessModel == 'single' ? 'Categories' : 'Shops');
    $roleId = Auth::user()->role_id;
@endphp

<!-- Flash Deal Alert -->
@if ($flashSale)
<div>
    <div class="alert flash-deal-alert d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex flex-column">
            <div class="deal-text">{{ $flashSale->name }}</div>
            <div class="deal-title">{{ __('Coming Soon') }}</div>
        </div>
        <div class="countdown d-flex align-items-center">
            <!-- Days -->
            <div class="countdown-section">
                <div class="countdown-label">{{__('Days') }}</div>
                <div id="days" class="countdown-time">00</div>
            </div>
            <!-- Hours -->
            <div class="countdown-section">
                <div class="countdown-label">{{__('Hours') }}</div>
                <div id="hours" class="countdown-time">00</div>
            </div>
            <!-- Minutes -->
            <div class="countdown-section">
                <div class="countdown-label">{{__('Minutes') }}</div>
                <div id="minutes" class="countdown-time">00</div>
            </div>
            <!-- Seconds -->
            <div class="countdown-section">
                <div class="countdown-label">{{__('Seconds') }}</div>
                <div id="seconds" class="countdown-time">00</div>
            </div>
        </div>
        @hasPermission('admin.flashSale.product')
        <a href="{{ route('admin.flashSale.product', $flashSale->id) }}" class="btn btn-primary py-2.5 addBtn">
            Add Product
        </a>
        @endhasPermission
    </div>
</div>
@endif
<!-- End Flash Deal Alert -->

<div class="card">
    <div class="card-body">
        <div class="row g-3">
            @if(auth()->user()->role_id != 3)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <a href="{{ route('admin.product.index') }}" class="text-decoration-none d-block text-reset">
                        <div class="dashboard-box item-1">
                            <h2 class="count">{{ $totalProduct }}</h2>
                            <h3 class="title">{{ __('Total Product') }}</h3>
                            <div class="icon">
                                <img src="{{ asset('assets/icons-admin/dashboard-product.svg') }}" alt="icon"
                                    loading="lazy" />
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4 col-xl-3">
                    <a href="{{ route('admin.user-management.index') }}" class="text-decoration-none d-block text-reset">
                        <div class="dashboard-box item-2">
                            <h2 class="count">{{ $totalUser }}</h2>
                            <h3 class="title">{{ __('Total User') }}</h3>
                            <div class="icon">
                                <img src="{{ asset('assets/icons-admin/dashboard-customer.svg') }}" alt="icon"
                                    loading="lazy" />
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4 col-xl-3">
                    <a href="{{ route('admin.user-management.index') }}" class="text-decoration-none d-block text-reset">
                        <div class="dashboard-box item-3">
                            <h2 class="count">{{ $totalCompany }}</h2>
                            <h3 class="title">{{ __('Total User Company') }}</h3>
                            <div class="icon">
                                <img src="{{ asset('assets/icons-admin/dashboard-shop.svg') }}" alt="icon" loading="lazy" />
                            </div>
                        </div>
                    </a>
                </div>
            @endif

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="{{ route('admin.payment_orders.index') }}" class="text-decoration-none d-block text-reset">
                    <div class="dashboard-box item-4">
                        <h2 class="count">{{ $totalPaymentOrder }}</h2>
                        <h3 class="title">{{ __('Total Payment Order') }}</h3>
                        <div class="icon">
                            <img src="{{ asset('assets/icons-admin/dashboard-order.svg') }}" alt="icon"
                                loading="lazy" />
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="{{ route('admin.qr.index') }}" class="text-decoration-none d-block text-reset">
                    <div class="dashboard-box item-1">
                        <h2 class="count">{{ $totalQr }}</h2>
                        <h3 class="title">{{ __('Total Generated QR Code') }}</h3>
                        <div class="icon">
                            <img src="{{ asset('assets/icons-admin/dashboard-product.svg') }}" alt="icon"
                                loading="lazy" />
                        </div>
                    </div>
                </a>
            </div>

            @if(auth()->user()->role_id == 3)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    @if($availableQr == 0)
                        <a href="{{ route('admin.payment_orders.create') }}" class="text-decoration-none d-block text-reset">
                    @else
                            <a href="{{ route('admin.qr.index') }}" class="text-decoration-none d-block text-reset">
                        @endif
                            <div class="dashboard-box item-2">
                                <h2 class="count">{{ $availableQr ?? 0 }}</h2>
                                <h3 class="title">{{ __('Available QR Code') }}</h3>
                                <div class="icon">
                                    <img src="{{ asset('assets/icons-admin/dashboard-product.svg') }}" alt="icon"
                                        loading="lazy" />
                                </div>
                            </div>
                            @if($availableQr == 0)
                                </a>
                            @else
                            </a>
                        @endif
                </div>

                {{-- Wallet Balance Card --}}
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <a href="{{ route('admin.referral.rewards') }}" class="text-decoration-none d-block text-reset">
                        <div class="dashboard-box item-3">
                            <h2 class="count">
                                ₹{{ number_format(auth()->user()->wallet ? auth()->user()->wallet->balance : 0, 2) }}
                            </h2>
                            <h3 class="title">{{ __('Wallet Balance') }}</h3>
                            <div class="icon">
                                <img src="{{ asset('assets/icons-admin/dashboard-customer.svg') }}" alt="icon"
                                    loading="lazy" />
                            </div>
                        </div>
                    </a>
                </div>
            @endif

            <!-- Sell QR Listings Count Widget -->
            <!-- <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="{{ route('admin.qr_transfer.index') }}" class="text-decoration-none d-block text-reset">
                    <div class="dashboard-box item-4">
                        <h2 class="count">{{ $sellQrListingsCount ?? 0 }}</h2>
                        <h3 class="title">{{ __('Active QR Sell Listings') }}</h3>
                        <div class="icon">
                            <img src="{{ asset('assets/icons-admin/dashboard-order.svg') }}" alt="icon"
                                loading="lazy" />
                        </div>
                    </div>
                </a>
            </div> -->
        </div>
    </div>
</div>

<!-- <div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h4 class="card-title m-0">{{ __('Latest Marketplace Listings') }}</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table border-left-right table-responsive-lg">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('Seller') }}</th>
                                <th>{{ __('Quantity') }}</th>
                                <th>{{ __('Price') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestSellListings as $listing)
                                <tr>
                                    <td>{{ $listing->fromCompany->name ?? 'N/A' }}</td>
                                    <td>{{ $listing->quantity }}</td>
                                    <td>{{ $listing->price > 0 ? '$' . number_format($listing->price, 2) : 'Free' }}</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $listing->status == 'completed' ? 'success' : ($listing->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($listing->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $listing->created_at->format('d M, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">{{ __('No listings found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> -->


@endsection

@push('scripts')
    <!-- CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // get the value of --theme-color and --theme-hover-color
        var themeColor = "{{ $generaleSetting?->primary_color ?? '#EE456B' }}";
        var themeHoverColor = "{{ $generaleSetting?->secondary_color ?? '#FEE5E8' }}";

        var currentSitatics = '';
        var date = '';

        $('.statisticsBtn').on('click', function () {
            $('.statisticsBtn').removeClass('active');
            $(this).addClass('active');
            var sitatics = $(this).data('value');

            if (sitatics != currentSitatics) {
                currentSitatics = sitatics;
                fetchOrdersChart();
            }
        });
        $('#dateStatistic').on('change', function () {
            date = $(this).val();
            if (date) {
                fetchOrdersChart();
            }
        });
        $('.resetBtn').on('click', function () {
            date = '';
            $('#dateStatistic').val('');
            fetchOrdersChart();
        });

        const fetchOrdersChart = () => {
            $.ajax({
                url: "{{ route('admin.dashboard.statistics') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    type: currentSitatics,
                    date: date
                },
                success: (response) => {
                    var chartLabels = response.data.labels;
                    var chartData = response.data.values;
                    loadChart(chartLabels, chartData);

                    $('#totalOrder').text(response.data.total);
                }
            });
        }

        fetchOrdersChart();

        var isDarkMode = document.getElementById('appContent').classList.contains('app-theme-dark');
        var chartLabelColor = isDarkMode ? "#fff" : '#24262D';
        var chartBgColor = isDarkMode ? "#5a5a5b63" : themeHoverColor;

        const ctx = document.getElementById('myChart').getContext('2d');
        let myChart;

        function loadChart(chartLabels, chartData) {

            if (myChart) {
                myChart.destroy();
            }

            // Define your chart data
            const data = {
                labels: chartLabels,
                datasets: [{
                    type: 'bar',
                    label: 'Orders',
                    data: chartData,
                    backgroundColor: '#FAA7B5',
                    borderRadius: {
                        topLeft: 12,
                        topRight: 12,
                        bottomLeft: 0,
                        bottomRight: 0
                    },
                    borderColor: themeHoverColor,
                    borderSkipped: false
                },
                {
                    type: 'line',
                    label: 'Orders',
                    data: chartData,
                    borderColor: themeColor,
                    backgroundColor: chartBgColor,
                    fill: true,
                    tension: 0.5,
                    pointBackgroundColor: 'white',
                    pointBorderColor: 'rgba(255, 99, 132, 1)',
                    pointRadius: 5
                }
                ]
            };

            // Chart configuration
            const config = {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            stacked: false,
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                borderDash: [5, 5],
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            };

            // Initialize the chart
            myChart = new Chart(ctx, config);
        }

        const shopType = "{{ $generaleSetting?->shop_type }}";
        const ismultiShop = shopType != 'single' ? true : false;
        const labelsData = ismultiShop ? ["{{ __('Customer') }}", "{{ __('Shop') }}", "{{ __('Rider') }}"] : ["{{ __('Customer') }}", "{{ __('Rider') }}"];
        const chartData = ismultiShop ? ["{{ $totalCustomer }}", "{{ $totalShop }}", "{{ $totalRider }}"] : ["{{ $totalCustomer }}", "{{ $totalRider }}"];
        const chartDataBg = isDarkMode ? ['#EE456B', '#318E55', '#067BFF'] : ['#EE456B', '#067BFF'];

        // customer, shop, rider chart
        const cutOut = document.getElementById('myPieChart').getContext('2d');
        new Chart(cutOut, {
            type: 'doughnut',
            data: {
                labels: labelsData,
                datasets: [{
                    data: chartData,
                    backgroundColor: chartDataBg,
                    hoverOffset: 4,
                    borderWidth: 0,
                }]
            },
            options: {
                cutout: '50%',
                rotation: -90,
                circumference: 180,
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 1.5,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 14,
                            font: {
                                size: 14
                            },
                            color: chartLabelColor,
                            padding: 20
                        }
                    }
                },
            }
        });

        // Hide the alert box after 5 seconds
        const hideAlert = () => {
            setTimeout(() => {
                $('#alertBox').slideUp();
            }, 5000);

            setTimeout(() => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }, 100);
        }
        hideAlert();
    </script>
    @if ($flashSale)
        <script>
            // Set the start and end date/time
            var startDateAndTime = "{{ $flashSale->start_date }}T{{ $flashSale->start_time }}";
            var endDateAndTime = "{{ $flashSale->end_date }}T{{ $flashSale->end_time }}";
            let startDate = new Date(startDateAndTime).getTime();
            let endDate = new Date(endDateAndTime).getTime();

            // Update the countdown every 1 second
            let countdownInterval = setInterval(() => {
                let now = new Date().getTime();

                // If current time is before the start date, show "Deal Coming" message
                if (now < startDate) {
                    let distanceToStart = startDate - now;

                    // Time calculations for days, hours, minutes, and seconds
                    let days = Math.floor(distanceToStart / (1000 * 60 * 60 * 24));
                    let hours = Math.floor((distanceToStart % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    let minutes = Math.floor((distanceToStart % (1000 * 60 * 60)) / (1000 * 60));
                    let seconds = Math.floor((distanceToStart % (1000 * 60)) / 1000);

                    // Display the countdown with a "Deal Coming" message
                    document.getElementById("days").innerHTML = String(days).padStart(2, '0');
                    document.getElementById("hours").innerHTML = String(hours).padStart(2, '0');
                    document.getElementById("minutes").innerHTML = String(minutes).padStart(2, '0');
                    document.getElementById("seconds").innerHTML = String(seconds).padStart(2, '0');
                    return;
                }

                // Once the current time is after the start date and before the end date, show the active countdown
                let distance = endDate - now;

                // If the deal has ended, stop the countdown and show the message
                if (distance < 0) {
                    clearInterval(countdownInterval);
                    document.getElementById("days").innerHTML = "00";
                    document.getElementById("hours").innerHTML = "00";
                    document.getElementById("minutes").innerHTML = "00";
                    document.getElementById("seconds").innerHTML = "00";
                    document.querySelector(".deal-text").innerHTML = "Deal Ended!";
                    return;
                }

                // Time calculations for days, hours, minutes, and seconds
                let days = Math.floor(distance / (1000 * 60 * 60 * 24));
                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                // Display the result
                document.getElementById("days").innerHTML = String(days).padStart(2, '0');
                document.getElementById("hours").innerHTML = String(hours).padStart(2, '0');
                document.getElementById("minutes").innerHTML = String(minutes).padStart(2, '0');
                document.getElementById("seconds").innerHTML = String(seconds).padStart(2, '0');
            }, 1000);
        </script>
    @endif
@endpush
@push('css')
    <style>
        /* Flash Deal Alert Styles */
        .flash-deal-alert {
            background: url("{{ asset('assets/images/flash-sale.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 8px;
            color: white;
            border-radius: 8px;
            padding: 16px 32px;
        }

        .deal-title,
        .deal-text {
            font-size: 24px;
            font-weight: 600;
            color: white;
            margin: 0;
            line-height: 32px;
        }

        /* Countdown Timer Styles */
        .countdown {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }

        .countdown-section {
            text-align: center;
            padding: 4px 8px;
            border-radius: 8px;
            background-color: white;
            min-width: 68px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .countdown-label {
            font-size: 12px;
            color: #000;
        }

        .countdown-time {
            font-size: 20px;
            font-weight: bold;
            color: var(--theme-color);
        }

        .addBtn {
            border-radius: 25px;
            padding: 10px 20px;
        }
    </style>
@endpush