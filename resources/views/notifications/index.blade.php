@extends('layouts.app')

@section('content')

<style>
    .notifications-header {
        margin-bottom: 28px;
    }

    .notifications-header h2 {
        font-weight: 700;
        margin-bottom: 6px;
    }

    .notifications-header p {
        color: #6c757d;
        margin: 0;
    }

    .notification-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 5px 22px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .notification-item {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        transition: background 0.2s ease;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item:hover {
        background: #f8f9fa;
    }

    .notification-item.unread {
        background: #f0faf5;
    }

    .notification-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        border-radius: 50%;
        background: #e8f7ef;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .notification-message {
        font-weight: 500;
        color: #212529;
        margin-bottom: 5px;
    }

    .notification-date {
        color: #6c757d;
        font-size: 13px;
    }

    .unread-badge {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        background: #198754;
        color: white;
        font-size: 11px;
        font-weight: 600;
        margin-left: 8px;
    }

    .read-button {
        border: none;
        background: transparent;
        color: #198754;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 0;
    }

    .read-button:hover {
        color: #116c43;
        text-decoration: underline;
    }

    .empty-notifications {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }
</style>

<div class="notifications-header">
    <h2>Notifications</h2>
    <p>Stay updated on your donations, requests, and delivery progress.</p>
</div>

<div class="card notification-card">

    @forelse($notifications as $notification)

        <div class="notification-item {{ !$notification->read_status ? 'unread' : '' }}">

            <div class="d-flex align-items-start gap-3">

                <div class="notification-icon">
                    🔔
                </div>

                <div class="flex-grow-1">

                    <div class="notification-message">

                        {{ $notification->message }}

                        @if(!$notification->read_status)
                            <span class="unread-badge">
                                New
                            </span>
                        @endif

                    </div>

                    <div class="notification-date">
                        {{ $notification->date_sent
                            ? $notification->date_sent->format('d M Y, h:i A')
                            : 'Recently' }}
                    </div>

                </div>

                @if(!$notification->read_status)

                    <form method="POST"
                          action="{{ route('notifications.read', $notification) }}">

                        @csrf

                        <button type="submit" class="read-button">
                            Mark as read
                        </button>

                    </form>

                @endif

            </div>

        </div>

    @empty

        <div class="empty-notifications">

            <div class="empty-icon">
                🔔
            </div>

            <h5 class="fw-bold">
                No notifications yet
            </h5>

            <p class="mb-0">
                You will see updates about your donations and requests here.
            </p>

        </div>

    @endforelse

</div>

@endsection
