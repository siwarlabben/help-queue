@extends('layouts.app')

@section('title', $ticket->name)

@section('content')
    <p><a href="{{ url('/tickets') }}">&larr; Back to the queue</a></p>
    <article class="ticket">
        <h1>{{ $ticket->name }}</h1>
        <p><strong>Topic:</strong> <span class="topic">{{ $ticket->topic }}</span></p>
        <p><strong>Description:</strong> {{ $ticket->description ?: 'No description provided.' }}</p>
        <p><strong>Created:</strong> {{ $ticket->created_at->diffForHumans() }}</p>
    </article>
@endsection
