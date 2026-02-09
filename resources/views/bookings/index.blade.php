@extends('layouts.app')

@section('content')
<h1>Bookings</h1>

<form method="GET" action="{{ route('bookings.index') }}" class="mb-3 row g-2">
    <div class="col-md-3">
        <input type="text" name="customer_name" class="form-control" placeholder="Customer Name" value="{{ request('customer_name') }}">
    </div>
    <div class="col-md-3">
        <input type="email" name="customer_email" class="form-control" placeholder="Customer Email" value="{{ request('customer_email') }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="tour_name" class="form-control" placeholder="Tour Name" value="{{ request('tour_name') }}">
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('bookings.create') }}" class="btn btn-primary mb-3">Add Booking</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th class="text-center">Tour</th>
            <th class="text-center">Customer Name</th>
            <th class="text-center">Email</th>
            <th class="text-center">People Count</th>
            <th class="text-center">Total Price</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $booking)
        <tr>
            <td class="text-center">{{ $booking->tour->name }}</td>
            <td class="text-center">{{ $booking->customer_name }}</td>
            <td class="text-center">{{ $booking->customer_email }}</td>
            <td class="text-center">{{ $booking->people_count }}</td>
            <td class="text-center">{{ $booking->total_price }}</td>
            <td class="text-center">
                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this booking?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
