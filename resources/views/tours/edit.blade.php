@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Edit Tour</h3>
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

            <form action="{{ route('tours.update', $tour->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Name & Price --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tour Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter tour name" value="{{ old('name', $tour->name) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Price</label>
                        <input type="number" name="price" class="form-control" placeholder="Enter price" step="0.01" value="{{ old('price', $tour->price) }}">
                    </div>
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="5" placeholder="Enter tour description">{{ old('description', $tour->description) }}</textarea>
                </div>

                {{-- Start & End Dates --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $tour->start_date) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">End Date</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $tour->end_date) }}">
                    </div>
                </div>

                {{-- Image Upload with Preview --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Tour Image</label>
                    <input type="file" name="image" class="form-control" onchange="previewImage(event)">
                    @if($tour->image)
                        <img src="{{ asset('storage/' . $tour->image) }}" alt="Current Image" id="imagePreview" class="img-fluid mt-2" style="max-height: 200px;">
                    @else
                        <img id="imagePreview" class="img-fluid mt-2" style="max-height: 200px; display:none;">
                    @endif
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ old('status', $tour->status)=='active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $tour->status)=='inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end">
                    <a href="{{ route('tours.index') }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Tour</button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- Image Preview Script --}}
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('imagePreview');
    if(input.files && input.files[0]){
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';
    }
}
</script>
@endsection
