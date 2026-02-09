@extends('layouts.app')

@section('content')
<h1>Dashboard</h1>

<div class="row mt-4">
    <div class="col-md-4">
        <a href="{{ url('tours') }}" class="text-decoration-none">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Tours</h5>
                    <p class="card-text fs-3">{{ $totalTours }}</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ url('bookings') }}" class="text-decoration-none">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Bookings</h5>
                    <p class="card-text fs-3">{{ $totalBookings }}</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ url('tours') }}" class="text-decoration-none">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Income</h5>
                    <p class="card-text fs-3">${{ number_format($totalIncome, 2) }}</p>
                </div>
            </div>
        </a>
    </div>

</div>
@endsection
