@extends('layouts.master_page')

@section('title', 'Reservations for ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title">Reservations for {{$user->name}}</h4>
                </div>
                <div class="card-body">
                    @if ($reservations->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No reservations found for this user.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="text-primary">
                                    <th>CIN_Client</th>
                                    <th>Car_Marque</th>
                                    <th>Car_Model</th>
                                    <th>Car_Immatriculation</th>
                                    <th>start_contrat</th>
                                    <th>end_contrat</th>
                                    <th>date_return_car</th>
                                </thead>
                                <tbody>
                                    @foreach ($reservations as $reservation)
                                        <tr>
                                            <td>{{ $reservation->customer_cne }}</td>
                                            <td>{{ $reservation->car_marque }}</td>
                                            <td>{{ $reservation->car_model }}</td>
                                            <td>{{ $reservation->car_immatriculation}}</td>
                                            <td>{{ $reservation->pickup_date }}</td>
                                            <td>{{ $reservation->return_date }}</td>
                                            <td>{{ $reservation->actual_return_date }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title">Penalities for {{$user->name}}</h4>
                </div>
                <div class="card-body">
                    @if ($penalties->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No penalties found for this user.
                        </div>
                        @else
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="text-primary">
                                     <th>Car_Marque</th>
                                     <th>Car_Model</th>
                                    <th>Car_Immatriculation</th>
                                    <th>Montant</th>
                                    <th>Raison</th>
                                    <th>status</th>
                                    <th>Date</th>
                                </thead>
                                <tbody>
                                @foreach($penalties as $penalty)
                                    <tr>
                                        <td>{{ $penalty->car_marque}}</td>
                                        <td>{{ $penalty->car_model}}</td>
                                        <td>{{ $penalty->car_immatriculation}}</td>
                                        <td>{{ $penalty->amount }}</td>
                                        <td>{{ $penalty->reason }}</td>
                                        <td>{{ $penalty->status }}</td>
                                        <td>{{ $penalty->created_at }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

                      
@endsection