<?php

namespace App\Http\Controllers\DashboardControllers;

use App\Models\User;
use App\Models\Facture;
use App\Models\Assurance;
use App\Models\Car;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function show()
    {
        $users = User::where('role_as', '!=', 'admin')->get();
        $cars = Car::where('etat', 'Reserved')->get();
        $totcars =Car::where('etat', 'Available')->count();
        $returncars = Car::join('reservations', 'marque', '=', 'reservations.car_marque')
        ->whereDate('reservations.return_date', \Carbon\Carbon::now())
        ->count();
        $factures = Facture::all();
        $assurance = Assurance::all();
        $tot = Facture::whereDate('created_at', \Carbon\Carbon::now())->sum('price');

        return view('admin.dashboard', compact('users' , 'cars' , 'totcars' ,'returncars', 'factures', 'assurance', 'tot'));
    }

    public function index()
    {
        $cars = Car::join('reservations', 'marque', '=', 'reservations.car_marque')
            ->whereDate('reservations.return_date', \Carbon\Carbon::now())
            ->select('cars.*', 'reservations.return_date')
            ->get();
    
        return view('admin.return', compact('cars'));
    }

}
