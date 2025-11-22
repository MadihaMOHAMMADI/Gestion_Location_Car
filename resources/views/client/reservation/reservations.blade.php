@extends('layouts.client')

@section('title','Reservation Data')

@section('content')

<div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title ">reservations Data</h4>
          </div>
          <div class="card-body">
                    @if (session('reservation_mod'))
                        <div class="alert alert-success" role="alert">
                            {{ session('reservation_mod') }}
                        </div>
                    @endif
                    @if (session('not_found'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('not_found') }}
                        </div>
                    @endif
                    @if (session('reservation_destroy'))
                        <div class="alert alert-success" role="alert">
                            {{ session('reservation_destroy') }}
                        </div>
                    @endif
                    @if (session('reservation_annuler'))
                        <div class="alert alert-success" role="alert">
                            {{ session('reservation_annuler') }}
                        </div>
                    @endif
                    @if (session('reservation_accept'))
                        <div class="alert alert-success" role="alert">
                            {{ session('reservation_accept') }}
                        </div>
                    @endif
                    @if (session('reservation_refuse'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('reservation_refuse') }}
                        </div>
                    @endif

            <div class="table-responsive">
              <table class="table" id="myTable">
                <thead class=" text-primary">
                  <th>
                    ID
                  </th>
                  <th>
                   Car_marque
                  </th>
                  <th>
                   Car_model
                  </th>
                  <th>
                   Car_Registration
                  </th>
                  <th>
                   Pickup_date
                  </th>
                  <th>
                    Return_date
                  </th>
                  <th>
                   Customer_name
                  </th>
                  <th>
                   Customer_email
                  </th>
                  <th>
                  Customer_phone
                  </th>
                  <th>
                    Created_At
                  </th>
                  <th>
                    Actions
                  </th>
                </thead>
                <tbody>
               
                @foreach ($reservations as $reservation)
                @if(Auth::check() && Auth::user()->email == $reservation->customer_email)
                  <tr>
                    <td>
                      {{$reservation->id}}
                    </td>
                    <td>
                       {{$reservation->car_marque}}
                    </td>
                    <td>
                       {{$reservation->car_model}}
                    </td>
                    <td>
                       {{$reservation->car_immatriculation}}
                    </td>
                    <td>
                        {{$reservation->pickup_date}}
                    </td>
                    <td>
                        {{$reservation->return_date}}  
                    <td >
                        {{$reservation->customer_name}}
                    </td>
                    <td>
                        {{$reservation->customer_email}}
                    </td>
                    <td>
                         {{$reservation->customer_phone}}
                    </td>
                    <td>
                        {{$reservation->created_at}}
                    </td>
                    <td >
                    
                    
                            <form action="{{url('/reservation/annuler')}}" method="post" class="d-flex" class="d-inline" onSubmit="return confirm('Are you sure !?')">
                                @csrf
                                
                                <input type="hidden" name="reservation_id" value="{{$reservation->id}}" />
                                
                                <a class="btn btn-primary" href="{{url('/reservation/edit',$reservation->id)}}">Edit</a> 
                                <button class="btn btn-danger" type="submit">Cancel</button>
                               
                            </form> 

                    </td>
                  </tr>
                  @endif
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

@endsection
