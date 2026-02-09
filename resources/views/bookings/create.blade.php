@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Add Booking</h3>
        </div>

        <div class="card-body">
            {{-- Validation Errors --}}
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf

                {{-- Tour Selection --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Tour</label>
                    <select name="tour_id" class="form-select">
                        <option value="">-- Choose a Tour --</option>
                        @foreach($tours as $tour)
                            <option value="{{ $tour->id }}" {{ old('tour_id') == $tour->id ? 'selected' : '' }}>
                                {{ $tour->name }} (Price: ${{ $tour->price }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Customer Name & Email --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Customer Name</label>
                        <input type="text" name="customer_name" class="form-control" placeholder="Enter customer name" value="{{ old('customer_name') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Customer Email</label>
                        <input type="email" name="customer_email" class="form-control" placeholder="Enter customer email" value="{{ old('customer_email') }}">
                    </div>
                </div>

                {{-- People Count --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Number of People</label>
                    <input type="number" name="people_count" class="form-control" min="1" value="{{ old('people_count',1) }}">
                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end">
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
