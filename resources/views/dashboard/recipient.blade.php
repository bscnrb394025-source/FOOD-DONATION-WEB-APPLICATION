@extends('layouts.app')

@section('content')

<style>
    .recipient-dashboard { color: #24352b; }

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

    .stat-card {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 17px;
        padding: 23px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(0,0,0,.035);
        transition: transform .2s ease;
    }

    .stat-card:hover { transform: translateY(-4px); }

    .stat-icon, .food-icon, .empty-icon {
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
    .food-icon { width: 48px; height: 48px; }
    .empty-icon { width: 65px; height: 65px; margin: 0 auto 18px; }

    .stat-card h3 { font-size: 30px; font-weight: 750; margin-bottom: 4px; }
    .stat-card p { color: #778078; margin: 0; }

    .section-card {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 17px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(0,0,0,.035);
    }

    .section-header {
        background: white;
        padding: 22px;
        border-bottom: 1px solid #edf1ed;
    }

    .section-header h5 { font-weight: 750; margin-bottom: 5px; }

    .food-card {
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 22px;
        height: 100%;
        background: white;
        transition: .2s ease;
    }

    .food-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(0,0,0,.07);
        border-color: #cde8d6;
    }

    .food-card h5 { font-weight: 750; margin-bottom: 12px; color: #263b2d; }

    .food-details { color: #778078; font-size: 14px; line-height: 1.9; }
    .food-details strong { color: #39483d; }

    .request-table { margin-bottom: 0; }

    .request-table th {
        padding: 15px 18px;
        background: #f8faf8;
        color: #788078;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-bottom: 1px solid #edf1ed;
        white-space: nowrap;
    }

    .request-table td { padding: 17px 18px; vertical-align: middle; }

    .badge-custom {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .empty-state { padding: 50px 20px; text-align: center; color: #778078; }

    .recipient-dashboard .btn { border-radius: 9px; font-weight: 600; }

    @media (max-width: 576px) {
        .dashboard-header { padding: 24px; }
        .request-table td, .request-table th { padding: 13px; }
    }
</style>

<div class="recipient-dashboard">

    {{-- WELCOME HEADER --}}
    <div class="dashboard-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="small fw-semibold mb-2">
                    FOODSHARE RECIPIENT DASHBOARD
                </div>

                <h2>Welcome, {{ auth()->user()->name }}!</h2>

                <p>
                    Find available food donations and connect surplus food
                    with people and communities who need it.
                </p>
            </div>

            <a href="{{ route('notifications.index') }}" class="btn btn-light">
                Notifications
            </a>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">FOOD</div>
                <h3>{{ $donations->count() }}</h3>
                <p>Available Donations</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">REQUESTS</div>
                <h3>{{ $requests->count() }}</h3>
                <p>My Requests</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">DONE</div>
                <h3>{{ $requests->where('status', 'completed')->count() }}</h3>
                <p>Completed Requests</p>
            </div>
        </div>
    </div>

    {{-- AVAILABLE FOOD DONATIONS --}}
    <div class="card section-card mb-4">
        <div class="section-header">
            <h5>Available Food Donations</h5>
            <small class="text-muted">
                Browse food currently available for your organization or community.
            </small>
        </div>

        <div class="card-body p-4">
            <div class="row g-4">
                @forelse($donations as $d)
                    <div class="col-md-6 col-lg-4">
                        <div class="food-card">
                            <div class="food-icon">FOOD</div>

                            <h5>{{ $d->food_type }}</h5>

                            <div class="food-details">
                                <div>
                                    <strong>Quantity:</strong>
                                    {{ $d->quantity }} {{ $d->unit }}
                                </div>

                                <div>
                                    <strong>Location:</strong>
                                    {{ $d->location }}
                                </div>

                                <div>
                                    <strong>Expires:</strong>
                                    {{ $d->expiry_date
                                        ? \Carbon\Carbon::parse($d->expiry_date)->format('d M Y')
                                        : 'Not specified' }}
                                </div>
                            </div>

                            @if($d->description)
                                <p class="text-muted small mt-3 mb-0">
                                    {{ $d->description }}
                                </p>
                            @endif

                            <a href="{{ route('donations.show', $d) }}"
                               class="btn btn-success w-100 mt-3">
                                View & Request
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <div class="empty-icon">FOOD</div>

                            <h5 class="text-dark fw-bold">
                                No donations available right now
                            </h5>

                            <p>
                                New food donations will appear here when donors post them.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- MY FOOD REQUESTS --}}
    <div class="card section-card">
        <div class="section-header">
            <h5>My Food Requests</h5>
            <small class="text-muted">
                Track requests, communicate with donors and confirm food collection.
            </small>
        </div>

        @if($requests->count())
            <div class="table-responsive">
                <table class="table request-table align-middle">
                    <thead>
                        <tr>
                            <th>Donation</th>
                            <th>Quantity</th>
                            <th>Urgency</th>
                            <th>Request Status</th>
                            <th>Delivery</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($requests as $r)
                            <tr>
                                <td>
                                    <a href="{{ route('donations.show', $r->donation) }}"
                                       class="fw-semibold text-decoration-none text-success">
                                        #{{ $r->donation_id }}
                                        {{ $r->donation->food_type }}
                                    </a>
                                </td>

                                <td>
                                    <strong>{{ $r->quantity_needed }}</strong>
                                </td>

                                <td>
                                    @if($r->urgency_level === 'high')
                                        <span class="badge-custom bg-danger text-white">High</span>
                                    @elseif($r->urgency_level === 'medium')
                                        <span class="badge-custom bg-warning text-dark">Medium</span>
                                    @else
                                        <span class="badge-custom bg-secondary text-white">Low</span>
                                    @endif
                                </td>

                                <td>
                                    @if($r->status === 'completed')
                                        <span class="badge-custom bg-success text-white">Completed</span>
                                    @elseif($r->status === 'matched')
                                        <span class="badge-custom bg-primary text-white">Matched</span>
                                    @elseif($r->status === 'cancelled')
                                        <span class="badge-custom bg-danger text-white">Cancelled</span>
                                    @else
                                        <span class="badge-custom bg-warning text-dark">Pending</span>
                                    @endif
                                </td>

                                <td>
                                    @if($r->match && $r->match->delivery_status)
                                        <span class="badge-custom bg-info text-dark">
                                            {{ ucfirst(str_replace('_', ' ', $r->match->delivery_status)) }}
                                        </span>
                                    @else
                                        <span class="text-muted">Waiting</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('donations.show', $r->donation) }}"
                                           class="btn btn-outline-success btn-sm">
                                            Track
                                        </a>

                                        @if($r->match)

                                            <a href="{{ route('messages.index', $r->match->match_id) }}"
                                               class="btn btn-success btn-sm">
                                                Chat with Donor
                                            </a>

                                            @if($r->match->delivery_status === 'delivered')

                                                @if(!$r->match->recipient_confirmed_at)
                                                    <form method="POST"
                                                          action="{{ route('matches.confirm', $r->match->match_id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-primary btn-sm">
                                                            Confirm Food Received
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="badge bg-info text-dark">
                                                        You Confirmed
                                                    </span>
                                                @endif

                                                @if($r->match->donor_confirmed_at)
                                                    <span class="badge bg-success">
                                                        Both Confirmed
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark">
                                                        Awaiting Donor
                                                    </span>
                                                @endif

                                            @endif

                                            @if($r->match->delivery_status === 'confirmed' && $r->match->receipt)
                                                <a href="{{ route('receipts.show', $r->match->receipt->receipt_id) }}"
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
                <div class="empty-icon">TRACK</div>

                <h5 class="text-dark fw-bold">No requests yet</h5>

                <p>
                    Browse the available donations above and request food
                    that your organization or community needs.
                </p>
            </div>
        @endif
    </div>

</div>

@endsection
