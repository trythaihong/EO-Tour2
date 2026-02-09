<?php

namespace App\Http\Controllers;


use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
   public function index(Request $request)
    {
        $query = Tour::query();

        if($request->has('search')){
            $query->where('name','like','%'.$request->search.'%');
        }

        $tours = $query->paginate(5);

        return view('tours.index', compact('tours'));
    }


    public function create() {
        return view('tours.create');
    }
    
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'status' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->all();

    if ($request->hasFile('image')) {
        $imageName = time().'_'.$request->image->getClientOriginalName();
        $request->image->move(public_path('images'), $imageName);
        $data['image'] = $imageName; 
    }

    Tour::create($data);

    return redirect()->route('tours.index')->with('success', 'Tour created successfully.');
}


    public function edit(Tour $tour) {
        return view('tours.edit', compact('tour'));
    }

   public function update(Request $request, Tour $tour)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'status' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->all();

    if ($request->hasFile('image')) {
        $imageName = time().'_'.$request->image->getClientOriginalName();
        $request->image->move(public_path('images'), $imageName);
        $data['image'] = $imageName;
    }

    $tour->update($data);

    return redirect()->route('tours.index')->with('success', 'Tour updated successfully.');
}


    public function destroy(Tour $tour) {
        $tour->delete();
        return redirect()->route('tours.index')->with('success', 'Tour deleted successfully.');
    }
}
