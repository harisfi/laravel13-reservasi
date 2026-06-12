@extends('layouts.app')

@section('title', 'Reservations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Reservations</h2>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">New Reservation</a>
</div>

<form method="GET" action="{{ route('reservations.index') }}" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Filter</button>
        <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Meeting Room</th>
                    <th>Customer</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $i => $reservation)
                <tr>
                    <td>{{ $reservations->firstItem() + $i }}</td>
                    <td>{{ $reservation->meetingRoom->name }}</td>
                    <td>{{ $reservation->customer->name }}</td>
                    <td>{{ $reservation->start_time->format('d M Y H:i') }}</td>
                    <td>{{ $reservation->end_time->format('d M Y H:i') }}</td>
                    <td>{{ Str::limit($reservation->purpose ?? '-', 30) }}</td>
                    <td>
                        <span class="badge {{ $reservation->status === 'confirmed' ? 'bg-success' : ($reservation->status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ ucfirst($reservation->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this reservation?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">No reservations found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $reservations->withQueryString()->links() }}
</div>
@endsection
