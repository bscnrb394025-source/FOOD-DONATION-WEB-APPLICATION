@extends('layouts.app')

@section('content')

<style>
    .page-header {
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-header p {
        color: #6c757d;
        margin: 0;
    }

    .main-card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 5px 22px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .food-banner {
        background: linear-gradient(135deg, #198754, #116c43);
        color: white;
        padding: 30px;
    }

    .food-icon-large {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        background: rgba(255,255,255,0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        margin-bottom: 15px;
    }

    .food-banner h2 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .food-banner p {
        margin: 0;
        opacity: 0.9;
    }

    .details-body {
        padding: 30px;
    }

    .detail-item {
        padding: 15px;
        border-radius: 12px;
        background: #f8f9fa;
        height: 100%;
    }

    .detail-label {
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .detail-value {
        font-weight: 600;
        color: #212529;
    }

    .tracking-card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 5px 22px rgba(0,0,0,0.06);
        padding: 25px;
        height: 100%;
    }

    .tracking-card h5 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .tracking-subtitle {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .timeline {
        position: relative;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .timeline-item {
        position: relative;
        display: flex;
        gap: 15px;
        padding-bottom: 25px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 50%;
        background: #e9ecef;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        z-index: 2;
    }

    .timeline-item.active .timeline-icon,
    .timeline-item.completed .timeline-icon {
        background: #198754;
        color: white;
    }

    .timeline-line {
        position: absolute;
        left: 18px;
        top: 38px;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item.completed .timeline-line,
    .timeline-item.active .timeline-line {
        background: #198754;
    }

    .timeline-content h6 {
        margin: 5px 0 3px;
        font-weight: 600;
    }

    .timeline-content small {
        color: #6c757d;
    }

    .current-badge {
        display: inline-block;
        margin-top: 5px;
        padding: 4px 9px;
        background: #e8f7ef;
        color: #198754;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .action-box {
        background: #f8f9fa;
        border-radius: 14px;
        padding: 18px;
        margin-top: 20px;
    }

    .action-box h6 {
        font-weight: 700;
        margin-bottom: 12px;
    }

    .request-box {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 22px;
        margin-top: 25px;
    }

    .request-box h5 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .request-box p {
        color: #6c757d;
        font-size: 14px;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        background: #e8f7ef;
        color: #198754;
        font-weight: 600;
        font-size: 13px;
    }

    .not-matched {
        text-align: center;
        padding: 30px 10px;
        color: #6c757d;
    }

    .not-matched-icon {
        font-size: 40px;
        margin-bottom: 10px;
    }
</style>

<div class="page-header">
    <h2>Donation Details</h2>
    <p>View donation information and track its journey from donation to delivery.</p>
</div>

<div class="row g-4">

    <div class="col-lg-7">

        <div class="card main-card">

            <div class="food-banner">

                <div class="food-icon-large">🍲</div>

                <h2>{{ $donation->food_type }}</h2>

                <p>Donation #{{ $donation->donation_id }}</p>

            </div>

            <div class="details-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Quantity</div>
                            <div class="detail-value">
                                {{ $donation->quantity }} {{ $donation->unit }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Location</div>
                            <div class="detail-value">
                                {{ $donation->location }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Expiry Date</div>
                            <div class="detail-value">
                                {{ $donation->expiry_date->format('d M Y') }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                <span class="status-badge">
                                    {{ ucfirst(str_replace('_', ' ', $donation->status)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                @if($donation->description)
                    <div class="mt-4">
                        <h5 class="fw-bold">About this donation</h5>
                        <p class="text-muted">{{ $donation->description }}</p>
                    </div>
                @endif

                @if(auth()->user()->role === 'donor')

                    <div class="action-box">

                        <h6>Manage Donation</h6>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('donations.edit', $donation) }}"
                               class="btn btn-outline-primary">
                                Edit Donation
                            </a>

                            @if($donation->status === 'pledged')

                                <form method="POST"
                                      action="{{ route('donations.destroy', $donation) }}"
                                      onsubmit="return confirm('Are you sure you want to withdraw this donation?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger">
                                        Withdraw Donation
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                @endif

                @if(in_array(auth()->user()->role, ['recipient', 'ngo'])
                    && $donation->status === 'pledged')

                    <div class="request-box">

                        <h5>Request this donation</h5>

                        <p>
                            Tell us how much food you need and how urgent
                            your request is.
                        </p>

                        <form method="POST"
                              action="{{ route('requests.store', $donation) }}">

                            @csrf

                            <div class="row">

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        Quantity Needed
                                    </label>

                                    <input
                                        name="quantity_needed"
                                        type="number"
                                        min="1"
                                        max="{{ $donation->quantity }}"
                                        value="{{ $donation->quantity }}"
                                        class="form-control"
                                        required
                                    >

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        Urgency
                                    </label>

                                    <select name="urgency_level"
                                            class="form-select"
                                            required>

                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>

                                    </select>

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        Notes
                                    </label>

                                    <input
                                        name="notes"
                                        class="form-control"
                                        placeholder="Optional"
                                    >

                                </div>

                            </div>

                            <button type="submit"
                                    class="btn btn-success">
                                Request Donation
                            </button>

                        </form>

                    </div>

                @endif

            </div>

        </div>

    </div>

    <div class="col-lg-5">

        <div class="tracking-card">

            <h5>Delivery Tracking</h5>

            <div class="tracking-subtitle">
                Follow the donation from matching to confirmation.
            </div>

            @if($donation->match)

                @php
                    $statuses = [
                        'matched',
                        'in_transit',
                        'delivered',
                        'confirmed'
                    ];

                    $currentStatus = $donation->match->delivery_status;

                    $currentIndex = array_search($currentStatus, $statuses);
                @endphp

                <ul class="timeline">

                    @foreach($statuses as $index => $status)

                        <li class="timeline-item
                            {{ $index < $currentIndex ? 'completed' : '' }}
                            {{ $index === $currentIndex ? 'active' : '' }}">

                            @if($index < count($statuses) - 1)
                                <div class="timeline-line"></div>
                            @endif

                            <div class="timeline-icon">

                                @if($index < $currentIndex)
                                    ✓
                                @elseif($index === $currentIndex)
                                    ●
                                @else
                                    ○
                                @endif

                            </div>

                            <div class="timeline-content">

                                <h6>
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </h6>

                                @if($index === $currentIndex)

                                    <span class="current-badge">
                                        Current Status
                                    </span>

                                @elseif($index < $currentIndex)

                                    <small>Completed</small>

                                @else

                                    <small>Waiting</small>

                                @endif

                            </div>

                        </li>

                    @endforeach

                </ul>

                @if(in_array(auth()->user()->role, ['donor', 'recipient', 'admin']))

                    @php
                        $nextStatus = match ($currentStatus) {
                            'matched' => 'in_transit',
                            'in_transit' => 'delivered',
                            default => null,
                        };
                    @endphp

                    @if($nextStatus)

                        <div class="action-box">

                            <h6>Update Delivery</h6>

                            <form method="POST"
                                  action="{{ route('matches.status', $donation->match) }}">

                                @csrf

                                <input type="hidden"
                                       name="delivery_status"
                                       value="{{ $nextStatus }}">

                                <button type="submit"
                                        class="btn btn-primary w-100">

                                    Mark as
                                    {{ ucfirst(str_replace('_', ' ', $nextStatus)) }}

                                </button>

                            </form>

                        </div>

                    @endif

                    @if(
                        $currentStatus === 'delivered' &&
                        $donation->match->request->recipient->user_id
                            === auth()->user()->user_id
                    )

                        <div class="action-box">

                            <h6>Confirm Receipt</h6>

                            <p class="small text-muted">
                                Confirm that your organization has received
                                the donated food.
                            </p>

                            <form method="POST"
                                  action="{{ route('matches.confirm', $donation->match) }}">

                                @csrf

                                <button type="submit"
                                        class="btn btn-success w-100">
                                    ✓ Confirm Receipt
                                </button>

                            </form>

                        </div>

                    @endif

                @endif

            @else

                <div class="not-matched">

                    <div class="not-matched-icon">📦</div>

                    <h6>Waiting for a match</h6>

                    <p>
                        This donation has not been matched with a recipient yet.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
