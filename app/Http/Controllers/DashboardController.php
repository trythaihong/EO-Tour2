<?php



namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTours = Tour::count();
        $totalBookings = Booking::count();
        $totalIncome = Booking::sum('total_price');

        return view('dashboard', compact('totalTours', 'totalBookings', 'totalIncome'));
    }
}
