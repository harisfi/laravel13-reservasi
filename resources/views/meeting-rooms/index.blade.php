@extends('layouts.app')

@section('title', 'Meeting Rooms')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Meeting Rooms</h2>
    <a href="{{ route('meeting-rooms.create') }}" class="btn btn-primary">Add Meeting Room</a>
</div>

<form method="GET" action="{{ route('meeting-rooms.index') }}" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="type" class="form-select">
            <option value="">All Types</option>
            <option value="standard" {{ request('type') === 'standard' ? 'selected' : '' }}>Standard</option>
            <option value="vip" {{ request('type') === 'vip' ? 'selected' : '' }}>VIP</option>
        </select>
    </div>
    <div class="col-auto">
        <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
            <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Filter</button>
        <a href="{{ route('meeting-rooms.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="row">
    @foreach($meetingRooms as $room)
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            @if($room->image)
                <img src="{{ Storage::url($room->image) }}" class="card-img-top" alt="{{ $room->name }}">
            @else
                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white" style="height:200px;">
                    <span>No Image</span>
                </div>
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $room->name }}</h5>
                <p class="card-text">
                    <span class="badge {{ $room->type === 'vip' ? 'badge-vip' : 'badge-standard' }} me-1">{{ strtoupper($room->type) }}</span>
                    <span class="badge {{ $room->status === 'available' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($room->status) }}</span>
                </p>
                <p class="card-text text-muted">Capacity: {{ $room->capacity }} persons</p>
                <p class="card-text fw-bold">Rp {{ number_format($room->price_per_hour, 0, ',', '.') }}/hour</p>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('meeting-rooms.show', $room) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('meeting-rooms.edit', $room) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('meeting-rooms.destroy', $room) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this meeting room?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="d-flex justify-content-center">
    {{ $meetingRooms->withQueryString()->links() }}
</div>
@endsection
