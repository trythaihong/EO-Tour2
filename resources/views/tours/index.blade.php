@extends('layouts.app')

@section('content')
<h1>Tours</h1>

<form method="GET" class="mb-3">
    <input type="text" name="search" placeholder="Search Tour" class="form-control" value="{{ request('search') }}">
</form>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('tours.create') }}" class="btn btn-primary mb-3">Add Tour</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th class="text-center">Image</th>
            <th class="text-center">Name</th>
            <th class="text-center">Price</th>
            <th class="text-center">Start Date</th>
            <th class="text-center">End Date</th>
            <th class="text-center">Status</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tours as $tour)
        <tr>
            <td class="text-center">
                @if($tour->image)
                    <img src="{{ asset('images/'.$tour->image) }}" width="80">

                    
                @endif
                
            </td>
            <td class="text-center">{{ $tour->name }}</td>
            <td class="text-center">{{ $tour->price }}</td>
            <td class="text-center">{{ $tour->start_date }}</td>
            <td class="text-center">{{ $tour->end_date }}</td>
            <td class="text-center">{{ $tour->status }}</td>
            <td class="text-center">
                <a href="{{ route('tours.edit', $tour->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('tours.destroy', $tour->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this tour?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination links -->
<br>
<div class="text-center">

    {{ $tours->links() }}
</div>
<br>
@endsection
