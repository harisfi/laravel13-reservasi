@extends('layouts.app')

@section('title', 'Meeting Room Detail')

@section('content')
<h2 class="mb-3">Meeting Room Detail</h2>

<div class="card">
    <div class="card-body">
        <div class="row">
            @if($meetingRoom->image)
            <div class="col-md-4 mb-3">
                <img src="{{ Storage::url($meetingRoom->image) }}" class="img-fluid rounded" alt="{{ $meetingRoom->name }}">
            </div>
            @endif
            <div class="col-md-8">
                <table class="table">
                    <tr><th>Name</th><td>{{ $meetingRoom->name }}</td></tr>
                    <tr><th>Type</th><td><span class="badge {{ $meetingRoom->type === 'vip' ? 'badge-vip' : 'badge-standard' }}">{{ strtoupper($meetingRoom->type) }}</span></td></tr>
                    <tr><th>Capacity</th><td>{{ $meetingRoom->capacity }} persons</td></tr>
                    <tr><th>Price Per Hour</th><td>Rp {{ number_format($meetingRoom->price_per_hour, 0, ',', '.') }}</td></tr>
                    <tr><th>Status</th><td><span class="badge {{ $meetingRoom->status === 'available' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($meetingRoom->status) }}</span></td></tr>
                    <tr><th>Description</th><td>{{ $meetingRoom->description ?? '-' }}</td></tr>
                    <tr><th>Created</th><td>{{ $meetingRoom->created_at->format('d M Y H:i') }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        <a href="{{ route('meeting-rooms.edit', $meetingRoom) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('meeting-rooms.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
