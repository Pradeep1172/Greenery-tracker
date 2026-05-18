@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <div class="page-header">
        <h1>Proposer Dashboard</h1>
        <p class="text-muted">Welcome back, {{ auth()->user()->name }}</p>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card dashboard-stat">
                <h3>{{ $stats['total_events'] }}</h3>
                <p class="text-muted mb-0">Total events</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card dashboard-stat">
                <h3>{{ $stats['upcoming'] }}</h3>
                <p class="text-muted mb-0">Upcoming drives</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card dashboard-stat">
                <h3>{{ $stats['participants'] }}</h3>
                <p class="text-muted mb-0">Total volunteers</p>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Recent events</h4>
        <a href="{{ route('proposer.events.create') }}" class="btn btn-greenery btn-sm">New Event</a>
    </div>
    @if($myEvents->isEmpty())
        <p class="text-muted">No events yet. <a href="{{ route('proposer.events.create') }}">Create one</a>.</p>
    @else
        <div class="row g-4">
            @foreach($myEvents as $event)
                <div class="col-md-4">
                    @include('events.partials.card', ['event' => $event])
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
