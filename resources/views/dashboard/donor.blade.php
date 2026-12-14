@extends('layouts.app')

@section('content')

<style>
    .donor-dashboard { color: #24352b; }

    .dashboard-header {
        background: linear-gradient(120deg, #176b43, #23945d);
        color: white;
        border-radius: 20px;
        padding: 32px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(25, 135, 84, .13);
    }

    .dashboard-header h2 { font-weight: 750; margin-bottom: 10px; }
    .dashboard-header p { margin: 0; color: rgba(255,255,255,.88); }
    .dashboard-header .btn { border-radius: 10px; padding: 11px 20px; }

    .stat-card, .quick-card {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 17px;
        padding: 23px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(0,0,0,.035);
    }

    .stat-card:hover { transform: translateY(-4px); }
    .stat-icon, .quick-icon, .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #e9f6ee;
        color: #198754;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .stat-icon { width: 48px; height: 48px; }
    .quick-icon { width: 43px; height: 43px; }
    .empty-icon { width: 65px; height: 65px; margin: 0 auto 18px; }

    .stat-card h3 { font-size: 30px; font-weight: 750; margin-bottom: 4px; }
    .stat-card p, .quick-card p { color: #778078; }
    .quick-card p { line-height: 1.7; }

    .donation-card {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 17px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(0,0,0,.035);
    }

    .donation-card .card-header {
        background: white;
        padding: 22px;
        border-bottom: 1px solid #edf1ed;
    }

    .donation-card .card-header h5 { font-weight: 750; margin-bottom: 5px; }

    .table { margin-bottom: 0; }
    .table th {
        padding: 15px 20px;
        background: #f8faf8;
        color: #788078;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 1px solid #edf1ed;
    }

    .table td { padding: 18px 20px; vertical-align: middle; }
    .food-name { font-weight: 700; color: #263b2d; }
    .food-id { color: #89928b; font-size: 12px; margin-top: 3px; }

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .empty-state { text-align: center; padding: 55px 20px; color: #778078; }
    .quick-card h5 { font-weight: 750; margin-bottom: 10px; }
    .donor-dashboard .btn { border-radius: 9px; font-weight: 600; }

    @media (max-width: 576px) {
        .dashboard-header { padding: 24px; }
        .table td, .table th { padding: 13px; }
    }
</style>

<div class="donor-dashboard">

    <div class="dashboard-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="mb-2 small fw-semibold">FOODSHARE DONOR DASHBOARD</div>
                <h2>Welcome, {{ auth()->user()->name }}!</h2>
                <p>Thank you for helping reduce food waste and support communities.</p>
            </div>

            <a href="{{ route('donations.create') }}" class="btn btn-light">
                + Post Donation
            </a>
        </div>
    </div>

    @php
        $totalDonations = $donations->count();

        $completedDonations = $donations->where('status', 'completed')->count();

        $activeDonations = $donations->whereIn('status', [
            'pledged', 'matched', 'in_transit', 'delivered'
        ])->count();
    @endphp

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">TOTAL</div>
                <h3>{{ $totalDonations }}</h3>
                <p>Total Donations</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">ACTIVE</div>
                <h3>{{ $activeDonations }}</h3>
                <p>Active Donations</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">DONE</div>
                <h3>{{ $completedDonations }}</h3>
                <p>Completed Donations</p>
            </div>
        </div>
    </div>

    <div class="card donation-card mb-4">
        <div class="card-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <h5>My Food Donations</h5>
                <small class="text-muted">Manage and track the food you have shared.</small>
            </div>

            <a href="{{ route('donations.create') }}" class="btn btn-success btn-sm">
                + Add Donation
            </a>
        </div>

        @if($donations->count())
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Donation</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($donations as $d)
                            <tr>
                                <td>
                                    <div class="food-name">{{ $d->food_type }}</div>
                                    <div class="food-id">Donation #{{ $d->donation_id }}</div>
                                </td>

                                <td><strong>{{ $d->quantity }} {{ $d->unit }}</strong></td>

                                <td>
                                    {{ $d->expiry_date
                                        ? \Carbon\Carbon::parse($d->expiry_date)->format('d M Y')
                                        : 'Not specified' }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($d->status) {
                                            'completed' => 'bg-success text-white',
                                            'pledged' => 'bg-warning text-dark',
                                            'matched' => 'bg-primary text-white',
                                            'in_transit' => 'bg-info text-dark',
                                            'delivered' => 'bg-secondary text-white',
                                            'withdrawn' => 'bg-danger text-white',
                                            default => 'bg-light text-dark'
                                        };
                                    @endphp

                                    <span class="status-badge {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $d->status)) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('donations.show', $d) }}"
                                           class="btn btn-outline-success btn-sm">
                                            View
                                        </a>

                                        @if($d->match)
                                            <a href="{{ route('messages.index', $d->match->match_id) }}"
                                               class="btn btn-success btn-sm">
                                                Chat
                                            </a>

                                            @if($d->match->delivery_status === 'delivered')
                                                @if(!$d->match->donor_confirmed_at)
                                                    <form method="POST"
                                                          action="{{ route('matches.confirm', $d->match->match_id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-primary btn-sm">
                                                            Confirm Handover
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="badge bg-info text-dark">
                                                        You Confirmed
                                                    </span>
                                                @endif

                                                @if($d->match->recipient_confirmed_at)
                                                    <span class="badge bg-success">
                                                        Both Confirmed
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark">
                                                        Awaiting Recipient
                                                    </span>
                                                @endif
                                            @endif

                                            @if($d->match->delivery_status === 'confirmed' && $d->match->receipt)
                                                <a href="{{ route('receipts.show', $d->match->receipt->receipt_id) }}"
                                                   class="btn btn-dark btn-sm">
                                                    View Receipt
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">FOOD</div>
                <h5 class="text-dark fw-bold">No donations yet</h5>
                <p>Start making a difference by sharing your surplus food.</p>
                <a href="{{ route('donations.create') }}" class="btn btn-success">
                    Post Your First Donation
                </a>
            </div>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="quick-card">
                <div class="quick-icon">IMPACT</div>
                <h5>Make an Impact</h5>
                <p>Your food donation can help provide meals to people and organizations that need them.</p>
                <a href="{{ route('donations.create') }}" class="btn btn-success">
                    Donate Food
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="quick-card">
                <div class="quick-icon">NEWS</div>
                <h5>Stay Updated</h5>
                <p>Check your notifications to see updates about your donations and deliveries.</p>
                <a href="{{ route('notifications.index') }}" class="btn btn-outline-success">
                    View Notifications
                </a>
            </div>
        </div>
    </div>

</div>

@endsection
