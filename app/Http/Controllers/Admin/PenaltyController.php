<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Penalty;
use App\Models\User;
use App\Models\Car;
use App\Models\Reservation;
use Illuminate\Http\Request;


class PenaltyController extends Controller
{

    public function updateStatus(Request $request)
    {
        // Valider les données du formulaire
        $request->validate([
            'penalty_id' => 'required|exists:penalties,id',
            'status' => 'required|in:paid,unpaid',
        ]);

        // Récupérer la réservation à partir de l'ID fourni
        $penalty = Penalty::findOrFail($request->penalty_id);

        // Mettre à jour le statut de la réservation
        $penalty->status = $request->status;
        $penalty->save();

        // Rediriger avec un message de succès
        return redirect()->back()->with('success', 'Statut de la penalties mis à jour avec succès.');
    }
    public function index()
    {
        $penalties = Penalty::all();
        $users = User::all();

        return view('admin.penalties.index', compact('penalties', 'users'));
    }

    public function show($id)
{
    $penalty = Penalty::findOrFail($id);
    return view('admin.penalties.show', compact('penalty'));
}

    public function create()
    {
        $users = User::all();
        $cars = Car::all();
        $reservations = Reservation::all();

        return view('admin.penalties.add_penalite', compact('users', 'cars','reservations'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'client_name' => 'required|string',
            'client_cne' => 'required|string',
            'car_marque' => 'required|string',
            'car_model' => 'required|string',
            'car_immatriculation' => 'required|string',
            'amount' => 'required|numeric',
            'reason' => 'required|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $penalty = new Penalty();
        $penalty->client_name = $request->client_name;
        $penalty->client_cne = $request->client_cne;
        $penalty->car_marque = $request->car_marque;
        $penalty->car_model = $request->car_model;
        $penalty->car_immatriculation = $request->car_immatriculation;
        $penalty->amount = $request->amount;
        $penalty->reason = $request->reason;
        $penalty->status = $request->status;
        $penalty->save();

        return redirect()->route('penalties.index')->with('success', 'Pénalité ajoutée avec succès');
    }


    public function edit($id)
    {
        $penalty = Penalty::findOrFail($id);
        $users = User::all();
        $cars = Car::all();
        $reservations = Reservation::all();

        if ($penalty) {
            return view('admin.penalties.update_penalties', compact('penalty','users','cars','reservations'));
        } else {
            return redirect('penalties')->with('not_found', 'This Not Found 404 ^+^');
        }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'client_name' => 'required|string',
            'client_cne' => 'required|string',
            'car_marque' => 'required|string',
            'car_model' => 'required|string',
            'car_immatriculation' => 'required|string',
            'amount' => 'required|numeric',
            'reason' => 'required|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $penalty = Penalty::findOrFail($request->input('penalty_id'));

        if ($penalty) {
            $penalty->client_name = $request->client_name;
            $penalty->client_cne = $request->client_cne;
            $penalty->car_marque = $request->car_marque;
            $penalty->car_model = $request->car_model;
            $penalty->car_immatriculation = $request->car_immatriculation;
            $penalty->amount = $request->amount;
            $penalty->reason = $request->reason;
            $penalty->status = $request->status;
            $penalty->save();

            return redirect('penalties')->with('success', 'Penaltie Updated Successfully ^+^');
        } else {
            return redirect('penalties')->with('not_found', 'This Not Found 404 ^+^');
        }
    }

    public function delete(Request $request)
    {
        $penalty = Penalty::find($request->input('penalty_id'));

        if (!$penalty) {
            return back();
        } else {
            $penalty->delete();
            return redirect('penalties')->with('penaltite_destroy', 'penalite Deleted Successfully ^+^');
        }
    }
}