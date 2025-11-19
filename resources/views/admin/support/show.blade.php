@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container">
    <h1>Support Ticket #{{ $ticket->id }}</h1>

    <div class="card mb-4">
        <div class="card-header">
            <strong>Subject:</strong> {{ $ticket->subject }}
            <span class="float-end text-muted">{{ ucfirst($ticket->status) }}</span>
        </div>
        <div class="card-body">
            <p>{{ $ticket->message }}</p>
            <p class="text-muted">Submitted by: {{ $ticket->user->name }} | Created at: {{ $ticket->created_at->format('d-m-Y H:i') }}</p>
        </div>
    </div>

    <h5>Replies</h5>
    @if($messages->isEmpty())
        <p class="text-muted">No replies yet.</p>
    @else
        <ul class="list-group mb-4" style="max-height: 300px; overflow-y: auto;">
            @foreach($messages as $message)
            <li class="list-group-item">
                <strong>{{ $message->user->name }}:</strong> {{ $message->message }}
                <br>
                <small class="text-muted">{{ $message->created_at->diffForHumans() }}</small>
            </li>
            @endforeach
        </ul>
    @endif

    @if($ticket->status != 'closed')
    <!-- Reply Form -->
    <div class="card mb-4">
        <div class="card-header">Reply to Ticket</div>
        <div class="card-body">
            <form action="{{ route('admin.support.reply', $ticket->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="message" class="form-control" rows="4" placeholder="Type your reply here..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Reply</button>
            </form>
        </div>
    </div>

    <!-- Close Ticket Form -->
    <form action="{{ route('admin.support.close', $ticket->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Close Ticket</button>
    </form>
    @endif

    <a href="{{ route('admin.support.index') }}" class="btn btn-secondary mt-3">Back to Tickets</a>
</div>
@endsection
