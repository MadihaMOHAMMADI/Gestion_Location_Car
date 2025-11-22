@extends('layouts.master_page')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title">Détails de la Pénalité</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th>ID</th>
                                    <td>{{ $penalty->id }}</td>
                                </tr>
                                <tr>
                                    <th>Client_Name</th>
                                    <td>{{ $penalty->client_name }}</td>
                                </tr>
                                <tr>
                                    <th>Client_CNE</th>
                                    <td>{{ $penalty->client_cne }}</td>
                                </tr>
                                <tr>
                                    <th>Car_Marque</th>
                                    <td>{{ $penalty->car_marque }}</td>
                                </tr>
                                <tr>
                                    <th>Car_Immatriculation</th>
                                    <td>{{ $penalty->car_immatriculation }}</td>
                                </tr>
                                <tr>
                                    <th>Montant</th>
                                    <td>{{ $penalty->amount }}</td>
                                </tr>
                                <tr>
                                    <th>Raison</th>
                                    <td>{{ $penalty->reason }}</td>
                                </tr>
                                <tr>
                                    <th>Date</th>
                                    <td>{{ $penalty->created_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('penalties.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection