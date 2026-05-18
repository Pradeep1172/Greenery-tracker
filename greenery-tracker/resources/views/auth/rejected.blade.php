@extends('layouts.app')

@section('title', 'Account Rejected')

@section('content')
<div class="container py-5">
    <div class="auth-card text-center">
        <i class="bi bi-x-octagon text-danger fs-1 mb-3"></i>
        <h2 class="fw-bold">Registration not approved</h2>
        <p class="text-muted">We're unable to approve your account at this time.</p>
        @if($user->rejection_reason)
            <div class="alert alert-light border text-start mt-3">
                <strong>Reason:</strong> {{ $user->rejection_reason }}
            </div>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">Log out</button>
        </form>
    </div>
</div>
@endsection
