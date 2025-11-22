<?php

namespace App\Http\Controllers\CarControllers;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::paginate(6);
        return view('welcome', compact('cars'));
    }
    public function show()
    {
        $cars = Car::all();

        return view('admin.cars.cars', compact('cars'));
    }
   
   public function create()
    {
        return view('admin.cars.add_car');
    }

    public function store(Request $request)
{
    $this->validate($request, [
        'image' => ['required', 'image', 'max:2048', 'mimes:jpeg,png,jpg,gif'], // Image validation rules
        'marque' => ['required', 'max:255'],
        'model' => ['required', 'max:50'],
        'immatriculation' => ['required', 'max:255'],
        'year' => ['required', 'max:20'],
        'color' => ['required', 'max:255'],
        'prix' => ['required', 'max:255'],
        'kilometrage' => ['required', 'max:255'],
        'date_assurance' => ['required', 'max:255'],
        'etat' => ['required'],
    ]);

    // Handle the file upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension(); // Generate a unique name for the image
        $image->storeAs('public/images', $imageName); // Store the image in the 'public/storage/images' directory
    } else {
        // If the image is not uploaded, handle the case (e.g., set a default image or throw an error)
        return redirect()->back()->withErrors(['image' => 'Please upload an image.']);
    }

    $car = new Car;

    // Save car data
    $car->image = 'storage/images/' . $imageName; // Save the image path in the database
    $car->marque = $request->marque;
    $car->model = $request->model;
    $car->immatriculation = $request->immatriculation;
    $car->year = $request->year;
    $car->color = $request->color;
    $car->prix = $request->prix;
    $car->kilometrage = $request->kilometrage;
    $car->date_assurance = $request->date_assurance;
    $car->etat = $request->etat;

    $car->save();

    return redirect('cars')->with('success', 'Car Created Successfully ^+^');
}

    

    public function edit($id)
    {
        $cars = Car::findOrFail($id);

        if ($cars) {
            return view('admin.cars.update-cars', compact('cars'));
        } else {
            return redirect('cars')->with('not_found', 'This Not Found 404 ^+^');
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'marque' => 'required|max:255',
            'model' => 'required|max:50',
            'immatriculation' => 'required|max:255',
            'year' => 'required|max:20',
            'color' => 'required|max:255',
            'prix' => 'required|max:255',
            'kilometrage' => 'required|max:255',
            'date_assurance' => 'required|max:255',
            'etat' => 'required',
        ]);

        $car = Car::find($id);

        if (!$car) {
            return redirect('cars')->with('not_found', 'This car was not found.');
        }

        // Handle the file upload
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($car->image && Storage::exists($car->image)) {
                Storage::delete($car->image);
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('public/images', $imageName);
            $car->image = 'storage/images/' . $imageName;
        }

        // Update car data
        $car->marque = $request->input('marque');
        $car->model = $request->input('model');
        $car->immatriculation = $request->input('immatriculation');
        $car->year = $request->input('year');
        $car->color = $request->input('color');
        $car->prix = $request->input('prix');
        $car->kilometrage = $request->input('kilometrage');
        $car->date_assurance = $request->input('date_assurance');
        $car->etat = $request->input('etat');

        $car->save();

        return redirect('cars')->with('success', 'Car updated successfully.');
    }

    public function delete(Request $request)
    {
        $car = Car::find($request->input('car_id'));

        if (!$car) {
            return back();
        } else {
            $car->delete();
            return redirect('cars')->with('car_destroy', 'Car Deleted Successfully ^+^');
        }
    }
}