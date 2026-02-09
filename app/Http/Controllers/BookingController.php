<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('tour');

        // Search filters
        if ($request->filled('customer_name')) {
            $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
        }

        if ($request->filled('customer_email')) {
            $query->where('customer_email', 'like', '%' . $request->customer_email . '%');
        }

        if ($request->filled('tour_name')) {
            $query->whereHas('tour', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->tour_name . '%');
            });
        }

        $bookings = $query->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $tours = Tour::where('status', 'active')->get();
        return view('bookings.create', compact('tours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'customer_name' => 'required',
            'customer_email' => 'required|email',
            'people_count' => 'required|integer|min:1',
        ]);

        $tour = Tour::find($request->tour_id);
        $total_price = $tour->price * $request->people_count;

        Booking::create([
            'tour_id' => $request->tour_id,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'people_count' => $request->people_count,
            'total_price' => $total_price,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
