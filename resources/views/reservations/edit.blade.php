@extends('layouts.app')

@section('title', 'Edit Reservation')

@section('content')
<h2 class="mb-3">Edit Reservation</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('reservations.update', $reservation) }}" method="POST">
            @csrf @method('PUT')

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="meeting_room_id" class="form-label">Meeting Room</label>
                    <select name="meeting_room_id" id="meeting_room_id" class="form-select @error('meeting_room_id') is-invalid @enderror" required>
                        <option value="">Select a room</option>
                        @foreach($meetingRooms as $room)
                        <option value="{{ $room->id }}" {{ old('meeting_room_id', $reservation->meeting_room_id) == $room->id ? 'selected' : '' }}>
                            {{ $room->name }} ({{ strtoupper($room->type) }}) - Rp {{ number_format($room->price_per_hour, 0, ',', '.') }}/hr
                        </option>
                        @endforeach
                    </select>
                    @error('meeting_room_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="customer_id" class="form-label">Customer</label>
                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Select a customer</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id', $reservation->customer_id) == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->email }})
                        </option>
                        @endforeach
                    </select>
                    @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="start_time" class="form-label">Start Time</label>
                    <input type="datetime-local" name="start_time" id="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', $reservation->start_time->format('Y-m-d\TH:i')) }}" required>
                    @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="end_time" class="form-label">End Time</label>
                    <input type="datetime-local" name="end_time" id="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', $reservation->end_time->format('Y-m-d\TH:i')) }}" required>
                    @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="purpose" class="form-label">Purpose</label>
                <input type="text" name="purpose" id="purpose" class="form-control @error('purpose') is-invalid @enderror" value="{{ old('purpose', $reservation->purpose) }}">
                @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="pending" {{ old('status', $reservation->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status', $reservation->status) === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ old('status', $reservation->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $reservation->notes) }}</textarea>
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
