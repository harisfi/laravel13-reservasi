@extends('layouts.app')

@section('title', 'Customer Detail')

@section('content')
<h2 class="mb-3">Customer Detail</h2>

<div class="card mb-3">
    <div class="card-body">
        <table class="table">
            <tr><th>Name</th><td>{{ $customer->name }}</td></tr>
            <tr><th>Email</th><td>{{ $customer->email }}</td></tr>
            <tr><th>Phone</th><td>{{ $customer->phone ?? '-' }}</td></tr>
            <tr><th>Address</th><td>{{ $customer->address ?? '-' }}</td></tr>
            <tr><th>Created</th><td>{{ $customer->created_at->format('d M Y H:i') }}</td></tr>
        </table>
    </div>
    <div class="card-footer bg-transparent">
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<h4>Reservation History</h4>
@if($customer->reservations->count())
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Meeting Room</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customer->reservations as $reservation)
                <tr>
                    <td>{{ $reservation->meetingRoom->name }}</td>
                    <td>{{ $reservation->start_time->format('d M Y H:i') }}</td>
                    <td>{{ $reservation->end_time->format('d M Y H:i') }}</td>
                    <td><span class="badge {{ $reservation->status === 'confirmed' ? 'bg-success' : ($reservation->status === 'cancelled' ? 'bg-danger' : 'bg-warning') }}">{{ ucfirst($reservation->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<p class="text-muted">No reservations yet.</p>
@endif
@endsection
