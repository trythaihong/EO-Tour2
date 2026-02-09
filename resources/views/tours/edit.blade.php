@extends('layouts.app')

@section('content')
<h1>Edit Tour</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('tours.update', $tour->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $tour->name) }}">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description', $tour->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $tour->price) }}">
    </div>
    <div class="mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $tour->start_date) }}">
    </div>
    <div class="mb-3">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $tour->end_date) }}">
    </div>
    <div class="mb-3">
    <label>Tour Image</label>
    <input type="file" name="image" class="form-control">
</div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="active" {{ old('status', $tour->status)=='active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $tour->status)=='inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
