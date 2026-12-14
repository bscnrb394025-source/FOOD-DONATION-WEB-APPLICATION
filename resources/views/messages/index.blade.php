@extends('layouts.app')

@section('content')

@php
    $currentUser = auth()->user();

    $otherUser = $currentUser->user_id == $donorUser->user_id
        ? $recipientUser
        : $donorUser;
@endphp

<div class="container py-4">

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">FoodShare Private Chat</h4>
            <small>Donation #{{ $match->donation_id }}</small>
        </div>

        <div class="card-body">
            <h5 class="mb-3">Contact Information</h5>

            <div class="p-3 rounded bg-light">
                <h6>{{ $otherUser->name }}</h6>

                <p class="mb-1">
                    <strong>Email:</strong>
                    {{ $otherUser->email ?? 'Not provided' }}
                </p>

                <p class="mb-1">
                    <strong>Phone:</strong>
                    {{ $otherUser->phone ?? 'Not provided' }}
                </p>

                <p class="mb-0">
                    <strong>Location:</strong>
                    {{ $otherUser->location ?? 'Not provided' }}
                </p>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Conversation</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div style="height:350px; overflow-y:auto; background:#f8f9fa; padding:15px; border-radius:10px;">

                @forelse($messages as $message)

                    <div class="mb-3 text-{{ $message->sender_user_id == $currentUser->user_id ? 'end' : 'start' }}">

                        <div class="d-inline-block p-3 rounded"
                             style="max-width:80%; background:{{ $message->sender_user_id == $currentUser->user_id ? '#d1e7dd' : '#ffffff' }};">

                            <strong>{{ $message->sender->name ?? 'User' }}</strong>

                            <p class="mb-1">{{ $message->message }}</p>

                            <small class="text-muted">
                                {{ $message->created_at->format('d M Y, h:i A') }}
                            </small>

                        </div>
                    </div>

                @empty

                    <p class="text-center text-muted mt-5">
                        No messages yet. Start your conversation!
                    </p>

                @endforelse

            </div>

            <form action="{{ route('messages.store', $match->match_id) }}"
                  method="POST"
                  class="mt-3">

                @csrf

                <div class="input-group">
                    <input type="text"
                           name="message"
                           class="form-control"
                           placeholder="Type your message..."
                           maxlength="2000"
                           required>

                    <button type="submit" class="btn btn-success">
                        Send
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
