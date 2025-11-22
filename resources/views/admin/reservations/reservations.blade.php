@extends('layouts.master_page')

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
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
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
                  Start_contract
                  </th>
                  <th>
                  End_contract
                  </th>
                  <th>
                   Customer_name
                  </th>
                  <th>
                   Customer_cin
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
                    <td >
                        {{$reservation->customer_cne}}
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

                                 <!-- Button trigger modal -->
                                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#returnModal{{ $reservation->id }}">
                                            Return Date
                                        </button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="returnModal{{ $reservation->id }}" tabindex="-1" aria-labelledby="returnModalLabel{{ $reservation->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="returnModalLabel{{ $reservation->id }}">Save Return Date</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="{{ url('/reservation/return') }}" method="post">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                                                            <div class="form-group">
                                                                <label for="actual_return_date">Return Date</label>
                                                                <input type="date" name="actual_return_date" class="form-control" id="actual_return_date{{ $reservation->id }}" required>
                                                                @error('actual_return_date')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                    
     
                            <form action="{{url('/reservation/destroy')}}" method="post" class="d-flex" class="d-inline" onSubmit="return confirm('Are you sure !?')">
                                @csrf
                                
                                <input type="hidden" name="reservation_id" value="{{$reservation->id}}" />
                                <button class="btn btn-danger" type="submit">Cancel</button>
                            </form> 

                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Include Bootstrap JS and jQuery if not already included -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
@endsection
