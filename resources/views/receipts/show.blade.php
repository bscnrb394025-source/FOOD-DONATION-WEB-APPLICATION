@extends('layouts.app')

@section('content')

<style>
    .receipt-container {
        max-width: 850px;
        margin: 40px auto;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    }

    .receipt-header {
        text-align: center;
        border-bottom: 3px solid #198754;
        padding-bottom: 25px;
        margin-bottom: 25px;
    }

    .receipt-header h1 {
        color: #198754;
        font-weight: bold;
    }

    .receipt-number {
        background: #e9f7ef;
        padding: 12px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 25px;
    }

    .receipt-details {
        margin-bottom: 25px;
    }

    .receipt-details h4 {
        color: #198754;
        margin-bottom: 15px;
    }

    .receipt-details p {
        margin-bottom: 10px;
    }

    .receipt-footer {
        border-top: 1px solid #ddd;
        padding-top: 20px;
        text-align: center;
        color: #666;
    }

    @media print {
        nav, header, footer, .no-print {
            display: none !important;
        }

        body {
            background: white !important;
        }

        .receipt-container {
            box-shadow: none;
            margin: 0 auto;
        }
    }
</style>

@php
    $match = $receipt->match;
    $donation = $match->donation;
    $recipient = $match->request->recipient;
    $donor = $donation->donor;
@endphp

<div class="container">
    <div class="receipt-container">

        <div class="receipt-header">
            <h1>FOODSHARE</h1>
            <h3>Food Donation Receipt</h3>
            <p>Sharing food, reducing waste, supporting communities.</p>
        </div>

        <div class="receipt-number">
            <strong>Receipt Number:</strong>
            {{ $receipt->receipt_number }}

            <br>

            <strong>Date Issued:</strong>
            {{ $receipt->issued_at->format('d M Y, h:i A') }}
        </div>

        <div class="receipt-details">
            <h4>Donor Information</h4>

            <p>
                <strong>Donor Name:</strong>
                {{ $donor->user->name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $donor->user->email }}
            </p>

            <p>
                <strong>Phone:</strong>
                {{ $donor->user->phone ?? 'Not provided' }}
            </p>
        </div>

        <div class="receipt-details">
            <h4>Recipient Information</h4>

            <p>
                <strong>Recipient Name:</strong>
                {{ $recipient->user->name }}
            </p>

            <p>
                <strong>Organisation:</strong>
                {{ $recipient->organisation_name ?? 'Not provided' }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $recipient->user->email }}
            </p>

            <p>
                <strong>Phone:</strong>
                {{ $recipient->user->phone ?? 'Not provided' }}
            </p>
        </div>

        <div class="receipt-details">
            <h4>Donation Details</h4>

            <p>
                <strong>Food Type:</strong>
                {{ $donation->food_type }}
            </p>

            <p>
                <strong>Quantity:</strong>
                {{ $match->request->quantity_needed }}
                {{ $donation->unit }}
            </p>

            <p>
                <strong>Collection Location:</strong>
                {{ $donation->location }}
            </p>

            <p>
                <strong>Delivery Status:</strong>
                {{ ucfirst($match->delivery_status) }}
            </p>

            <p>
                <strong>Confirmation Date:</strong>
                {{ $match->confirmation_date
                    ? $match->confirmation_date->format('d M Y, h:i A')
                    : 'Not available' }}
            </p>
        </div>

        <div class="receipt-footer">
            <h5>Thank you for supporting FoodShare!</h5>
            <p>This receipt confirms that both donor and recipient have acknowledged the food collection.</p>
            <p><strong>FoodShare – Together Against Food Waste.</strong></p>
        </div>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-success">
                Print Receipt
            </button>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                Back to Dashboard
            </a>
        </div>

    </div>
</div>

@endsection
