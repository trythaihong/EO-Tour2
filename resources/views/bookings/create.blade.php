@extends('layouts.app')

@section('content')
<h1>Add Booking</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('bookings.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Tour</label>
        <select name="tour_id" class="form-control">
            <option value="">Select Tour</option>
            @foreach($tours as $tour)
                <option value="{{ $tour->id }}" {{ old('tour_id')==$tour->id ? 'selected':'' }}>
                    {{ $tour->name }} (Price: {{ $tour->price }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Customer Name</label>
        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}">
    </div>
    <div class="mb-3">
        <label>Customer Email</label>
        <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}">
    </div>
    <div class="mb-3">
        <label>People Count</label>
        <input type="number" name="people_count" class="form-control" min="1" value="{{ old('people_count',1) }}">
    </div>
    <button class="btn btn-primary">Save Booking</button>
</form>
@endsection
