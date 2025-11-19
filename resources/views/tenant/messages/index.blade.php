@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .message {
        max-width: 70%;
        padding: 10px 15px;
        border-radius: 15px;
        margin-bottom: 10px;
        display: inline-block;
        word-wrap: break-word;
    }
    .message.me {
        background-color: #0d6efd;
        color: white;
        border-bottom-right-radius: 0;
    }
    .message.other {
        background-color: #f1f1f1;
        color: black;
        border-bottom-left-radius: 0;
    }
</style>

<div class="container py-4">
    <h4>Messages with Landlord</h4>

    <div class="card mb-3">
        <div class="card-body" style="max-height:400px; overflow-y:auto;">
            @forelse($messages as $message)
                <div class="d-flex {{ $message->sender_id == auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                    <div class="message {{ $message->sender_id == auth()->id() ? 'me' : 'other' }}">
                        <strong>{{ $message->sender_id == auth()->id() ? 'You' : 'Landlord' }}:</strong>
                        <div>{{ $message->body }}</div>
                        <small class="text-light-emphasis d-block mt-1" style="font-size: 11px;">
                            {{ $message->created_at->format('d M Y H:i') }}
                        </small>
                    </div>
                </div>
            @empty
                <p class="text-muted">No messages yet.</p>
            @endforelse
        </div>
    </div>

    <form action="{{ route('tenant.messages.send') }}" method="POST">
        @csrf
        <input type="hidden" name="receiver_id" value="{{ $landlordId }}">
        <div class="input-group">
            <input type="text" name="body" class="form-control" placeholder="Type your message..." required>
            <button class="btn btn-primary">Send</button>
        </div>
    </form>
</div>
@endsection
