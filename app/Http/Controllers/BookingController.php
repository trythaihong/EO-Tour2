<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('tour')->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $tours = Tour::where('status','active')->get();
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
