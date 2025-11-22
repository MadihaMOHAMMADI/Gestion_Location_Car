<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Car;


class ReservationController extends Controller
{

    public function saveReturnDate(Request $request)
{
    $request->validate([
        'reservation_id' => 'required|exists:reservations,id',
        'actual_return_date' => 'required|date',
    ]);

    $reservation = Reservation::find($request->reservation_id);
    $reservation->actual_return_date = $request->actual_return_date;
    $reservation->save();

    return redirect()->back()->with('success', 'Return date saved successfully');
}
    public function checkAndApplyPenalties()
    {
        $reservations = Reservation::where('return_date', '<', Carbon::now())
                                   ->where('status', '!=', 'completed')
                                   ->get();

        foreach ($reservations as $reservation) {
            $daysLate = Carbon::now()->diffInDays($reservation->return_date);
            if ($daysLate > 0) {
                $penaltyAmount = $daysLate * 20; // Par exemple, 20 unités de monnaie par jour de retard

                Penalty::create([
                    'reservation_id' => $reservation->id,
                    'amount' => $penaltyAmount,
                    'reason' => 'Late return'
                ]);

                // Vous pouvez également mettre à jour le statut de la réservation si nécessaire
                $reservation->status = 'penalized';
                $reservation->save();
            }
        }
    }
    public function show()
    {
        $reservations = Reservation::all();
        return view('admin.reservations.reservations', compact('reservations'));
        
    }
    public function index()
    {
        $reservations = Reservation::all();
        return view('client.reservation.reservations', compact('reservations'));
        
    }
    public function create()
    {
        $cars = Car::all();
        return view('reservation', compact('cars'));
    }

    public function store(Request $request)
    {
        // Validation des données du formulaire
        $validatedData = $request->validate([
            'car_marque' => 'required',
            'car_model' => 'required',
            'car_immatriculation' => 'required',
            'pickup_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:pickup_date',
            'customer_name' =>'required',
            'customer_cne' =>'required',
            'customer_email' =>'required|email',
            'customer_phone' =>'required',
            

        ]);

        // Création d'une nouvelle réservation
        Reservation::create([
            'car_marque' => $request->car_marque,
            'car_model' => $request->car_model,
            'car_immatriculation' => $request->car_immatriculation,
            'pickup_date' => $request->pickup_date,
            'return_date' => $request->return_date,
            'customer_name' => $request->customer_name,
            'customer_cne' => $request->customer_cne,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            
            // Vous pouvez ajouter d'autres champs ici comme le nom du client, son adresse email, etc.
        ]);

        // Redirection vers une page de confirmation
        return redirect()->route('reservation.create')->with('success', 'reservation Created Successfully ^+^');
    }
    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);
        $cars = Car::all();

        if ($reservation) {
            return view('client.reservation.Update-reservations', compact('reservation', 'cars'));
        } else {
            return redirect()->route('reservation.edit')->with('not_found', 'This Not Found 404 ^+^');
        }
    }
   
    public function update(Request $request,$id)
    {
        $this->validate($request, [
            'car_marque' => ['required'],
            'car_model' => ['required'],
            'car_immatriculation' => ['required'],
            'pickup_date' => ['required'],
            'return_date' => ['required'],
            'customer_name' => ['required'],
            'customer_email' => ['required'],
            'customer_phone' => ['required'],
        ]);

        $reservation = Reservation::find($request->input('reservation_id'));

        if (!$reservation) {
            return view('client.reservation.reservations')->with('not_found', 'This Not Found 404 ^+^');
        } else {
            $reservation->car_marque = $request->input('car_marque');
            $reservation->car_model = $request->input('car_model');
            $reservation->car_immatriculation = $request->input('car_immatriculation');
            $reservation->pickup_date = $request->input('pickup_date');
            $reservation->return_date = $request->input('return_date');
            $reservation->customer_name= $request->input('customer_name');
            $reservation->customer_email= $request->input('customer_email');
            $reservation->customer_phone= $request->input('customer_phone');

            $reservation->save();

            return redirect()->route('reservation.index')->with('reservation_mod', 'reservation Updated Successfully ^+^');
        }
    }

    public function delete(Request $request)
    {
        $reservation = Reservation::find($request->input('reservation_id'));

        if (!$reservation) {
            return back();
        } else {
            $reservation->delete();
            return redirect('reservation')->with('reservation_destroy', 'reservation Annuled Successfully ^+^');
        }
    }
    public function annuler(Request $request)
    {
        $reservation = Reservation::find($request->input('reservation_id'));

        if (!$reservation) {
            return back();
        } else {
            $reservation->delete();
            return redirect('reservation/index')->with('reservation_annuler', 'reservation annuler Successfully ^+^');
        }
    }
  

   
    
}

    

        
   
   
 


