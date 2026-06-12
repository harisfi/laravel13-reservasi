@extends('layouts.app')

@section('title', 'Reservation Detail')

@section('content')
<h2 class="mb-3">Reservation Detail</h2>

<div class="card">
    <div class="card-body">
        <table class="table">
            <tr><th>Meeting Room</th><td>{{ $reservation->meetingRoom->name }} ({{ strtoupper($reservation->meetingRoom->type) }})</td></tr>
            <tr><th>Customer</th><td>{{ $reservation->customer->name }} ({{ $reservation->customer->email }})</td></tr>
            <tr><th>Start Time</th><td>{{ $reservation->start_time->format('d M Y H:i') }}</td></tr>
            <tr><th>End Time</th><td>{{ $reservation->end_time->format('d M Y H:i') }}</td></tr>
            <tr><th>Duration</th><td>{{ $reservation->start_time->diffInHours($reservation->end_time) }} hour(s)</td></tr>
            <tr><th>Purpose</th><td>{{ $reservation->purpose ?? '-' }}</td></tr>
            <tr><th>Status</th><td><span class="badge {{ $reservation->status === 'confirmed' ? 'bg-success' : ($reservation->status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ ucfirst($reservation->status) }}</span></td></tr>
            <tr><th>Notes</th><td>{{ $reservation->notes ?? '-' }}</td></tr>
            <tr><th>Created</th><td>{{ $reservation->created_at->format('d M Y H:i') }}</td></tr>
        </table>
    </div>
    <div class="card-footer bg-transparent">
        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
