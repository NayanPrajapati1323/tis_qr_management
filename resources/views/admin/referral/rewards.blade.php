@extends('layouts.app')

@section('header-title', __('Referral Rewards'))

@section('content')
    <div class="row">
        @if(auth()->user()->role_id == 3)
            <div class="col-md-12 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('Total Earnings') }}</h5>
                        <h2>₹{{ number_format($totalEarned, 2) }}</h2>
                        <p class="mb-0">{{ __('Your wallet balance: ') }}
                            ₹{{ number_format(auth()->user()->wallet ? auth()->user()->wallet->balance : 0, 2) }}</p>
                        <p class="mb-0 mt-2"><strong>{{ __('Your Referral Code: ') }}</strong> <span
                                class="badge bg-light text-dark">{{ auth()->user()->referral_code }}</span></p>
                    </div>
                </div>

            </div>

            {{-- Referred Users List --}}
            @if(isset($referredUsers) && $referredUsers->count() > 0)
                <div class="col-md-12 mb-3">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">{{ __('Users Who Used Your Referral Code') }} ({{ $referredUsers->count() }})</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table border table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Email') }}</th>
                                            <th>{{ __('Company') }}</th>
                                            <th>{{ __('Joined Date') }}</th>
                                            <th>{{ __('Total Commission Earned') }}</th>
                                            <th>{{ __('Sub-Referrals') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($referredUsers as $referredUser)
                                            <tr>
                                                <td>{{ $referredUser->name }}</td>
                                                <td>{{ $referredUser->email }}</td>
                                                <td>{{ $referredUser->company->name ?? 'N/A' }}</td>
                                                <td>{{ $referredUser->created_at->format('Y-m-d') }}</td>
                                                <td class="text-success fw-bold">
                                                    ₹{{ number_format($referredUser->total_commission, 2) }}</td>
                                                <td>{{ $referredUser->referrals_count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif

        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ __('Rewards History') }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table border table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('Date') }}</th>
                                    @if(auth()->user()->role_id != 3)
                                        <th>{{ __('User') }}</th>
                                    @endif
                                    <th>{{ __('Referred User') }}</th>
                                    <th>{{ __('Purchase Amount') }}</th>
                                    <th>{{ __('Reward Amount') }}</th>
                                    <th>{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rewards as $reward)
                                    <tr>
                                        <td>{{ $reward->created_at->format('Y-m-d H:i') }}</td>
                                        @if(auth()->user()->role_id != 3)
                                            <td>{{ $reward->user->name ?? 'N/A' }}</td>
                                        @endif
                                        <td>{{ $reward->sourceUser->name ?? 'N/A' }}</td>
                                        <td>₹{{ number_format($reward->purchase_amount, 2) }}</td>
                                        <td class="text-success fw-bold">+₹{{ number_format($reward->amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ ucfirst($reward->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role_id != 3 ? 6 : 5 }}" class="text-center">
                                            <div class="alert alert-info mb-0"></div>{{ __('No rewards found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $rewards->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection