@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <div class="page-header">
        <h1>Citizen Dashboard</h1>
        <p class="text-muted">Welcome, {{ auth()->user()->name }} — find and join plantation events near you</p>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <h5 class="fw-bold">Browse events</h5>
                <p class="text-muted">Filter by city, state, tree type, and planting dates.</p>
                <a href="{{ route('events.index') }}" class="btn btn-greenery">Explore Events</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <h5 class="fw-bold">Your registrations</h5>
                <p class="text-muted">{{ $myParticipations->count() }} event(s) joined</p>
            </div>
        </div>
    </div>
    <h4 class="fw-bold mb-3">Your plantation events</h4>
    @if($myParticipations->isEmpty())
        <div class="empty-state stat-card">
            <i class="bi bi-hand-index-thumb d-block"></i>
            <p>You haven't joined any events yet.</p>
            <a href="{{ route('events.index') }}" class="btn btn-greenery">Find events</a>
        </div>
    @else
        <div class="table-responsive stat-card p-0">
            <table class="table table-hover table-greenery mb-0">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($myParticipations as $participation)
                        @if($participation->event)
                            <tr>
                                <td>{{ $participation->event->title }}</td>
                                <td>{{ $participation->event->city }}, {{ $participation->event->state }}</td>
                                <td>{{ $participation->event->planting_date->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('events.show', $participation->event) }}" class="btn btn-sm btn-outline-greenery">View</a>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
