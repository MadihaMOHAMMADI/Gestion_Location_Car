@extends('layouts.master_page')

@section('title','Cars Data')

@section('content')
<div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title ">Cars returned</h4>
          </div>
          <div class="card-body">
          <div class="table-responsive">
                <table class="table " id="myTable">
                    <thead class=" text-primary">
        @if($cars->isEmpty())
            <p>Aucune voiture n'est prévue pour un retour aujourd'hui.</p>
        @else
        <table class="table " id="myTable">
                    <thead class=" text-primary">
                    <tr>
                    <th>
                        ID
                      </th>
                      <th>
                        Image
                      </th>
                     
                      <th>
                        Marque
                      </th>
                      <th>
                        Model
                      </th>
                      <th>
                        Year
                      </th>
                      <th>
                        Color
                      </th>
                      <th>
                        Registration
                      </th>
                      <th>
                        Mileage
                      </th>
                      <th>
                        Date_Assurance
                      </th>
                      <th>
                        Status
                      </th>
                      <th>
                        Price
                      </th>
                      <th>
                        Created_At
                      </th>
                </thead>
                <tbody>
                        @foreach ($cars as $car)

                            <tr>
                                <td>
                                {{$car->id}}
                                </td>
                              <td>
                                  <img src="{{ asset($car->image) }}" alt="Car Image" title="Car Image" width="120" height="80">
                              </td>
                          
                              <td>
                                    {{$car->marque}}
                                </td>
                                <td>
                                    {{$car->model}}
                                </td>
                                <td>
                                    {{$car->year}}
                                </td>
                                <td >
                                    {{$car->color}}
                                </td>
                                <td>
                                    {{$car->immatriculation}}
                                </td>
                                <td>
                                    {{$car->kilometrage}}
                                </td>
                                <td>
                                    @if ($car->date_assurance == date('Y-m-d') )
                                        <span class="badge badge-danger"> {{$car->date_assurance}}</span>
                                    @else
                                        <span class="badge badge-success"> {{$car->date_assurance}}</span>
                                    @endif

                                </td>
                                <td>
                                    @if ($car->etat == 'Reserved')
                                        <span class="badge badge-danger"> {{$car->etat}}</span>
                                    @else
                                        <span class="badge badge-success"> {{$car->etat}}</span>
                                    @endif

                                </td>
                                <td >
                                    {{$car->prix}}
                                </td>
                                <td >
                                    {{$car->created_at}}
                                </td>
                                </tr>
                                @endforeach

                           </tbody>
            </table>
        @endif
        </div>
          </div>
        </div>
      </div>

    </div>
  </div>

@endsection
