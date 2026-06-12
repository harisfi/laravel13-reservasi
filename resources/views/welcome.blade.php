@extends('layouts.app')

@section('title', config('app.name'))

@section('content')
<div class="py-5 text-center">
    <h1>Meeting Room Reservation System</h1>
    <p class="lead text-muted">Manage meeting rooms, customers, and reservations with ease.</p>
</div>

@guest
<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <p>Please login or register to manage the system.</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register</a>
        </div>
    </div>
</div>
@endguest

@auth
<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <h5 class="card-title">Meeting Rooms</h5>
                <p class="card-text">Manage standard and VIP meeting rooms with image uploads.</p>
                <a href="{{ route('meeting-rooms.index') }}" class="btn btn-primary">Manage Rooms</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <h5 class="card-title">Customers</h5>
                <p class="card-text">Maintain your customer database with contact information.</p>
                <a href="{{ route('customers.index') }}" class="btn btn-primary">Manage Customers</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <h5 class="card-title">Reservations</h5>
                <p class="card-text">Book meeting rooms for customers with conflict checking.</p>
                <a href="{{ route('reservations.index') }}" class="btn btn-primary">Manage Reservations</a>
            </div>
        </div>
    </div>
</div>
@endauth
@endsection
