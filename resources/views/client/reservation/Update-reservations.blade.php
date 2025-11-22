@extends('layouts.client')

@section('title','Update reservation Data')

@section('content')

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title">Update reservation</h4>
              </div>
              <div class="card-body">
                <form action="{{url('/reservation/update',$reservation->id)}}" method="post">
                    @csrf

                <input type="hidden" name="reservation_id" value="{{$reservation->id}}" />
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                                <label class="bmd-label-floating">Car_Marque</label>
                                <select class="form-control @error('car_marque') is-invalid @enderror" name="car_marque">
                                    @foreach($cars as $car)
                                        <option value="{{ $car->marque }}" {{ $reservation->car_marque == $car->marque ? 'selected' : '' }}>
                                            {{ $car->marque }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_marque')
                                    <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                                @enderror
                       </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                                <label class="bmd-label-floating">Car_Model</label>
                                <select class="form-control @error('car_model') is-invalid @enderror" name="car_model">
                                    @foreach($cars as $car)
                                        <option value="{{ $car->model }}" {{ $reservation->car_model == $car->model ? 'selected' : '' }}>
                                            {{ $car->model }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_marque')
                                    <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                                @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                            <div class="form-group">
                                <label class="bmd-label-floating">Car_Registration</label>
                                <select class="form-control @error('car_immatriculation') is-invalid @enderror" name="car_immatriculation">
                                    @foreach($cars as $car)
                                        <option value="{{ $car->immatriculation }}" {{ $reservation->car_immatriculation == $car->immatriculation ? 'selected' : '' }}>
                                            {{ $car->immatriculation }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_immatriculation')
                                    <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                                @enderror
                            </div>
                    </div>
        
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Pickup_date</label>
                        <input type="date" class="form-control" name="pickup_date" value="{{$reservation->pickup_date}}">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Return_date</label>
                        <input type="date" class="form-control" name="return_date" value="{{$reservation->return_date}}">
                      </div>
                    </div>
                  
                 
                    <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Customer_name</label>
                          <input type="text" class="form-control" name="customer_name" value="{{$reservation->customer_name}}">
                        </div>

                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Customer_email</label>
                          <input type="email" class="form-control" name="customer_email" value="{{$reservation->customer_email}}">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Customer_phone</label>
                          <input type="text" class="form-control" name="customer_phone" value="{{$reservation->customer_phone}}">
                        </div>
                      </div>
                  </div>
                  <button type="submit" class="btn btn-primary pull-right">Update reservation</button>
                  <a  class="btn btn-danger pull-right" href="{{url('/reservation/index')}}" >Cancel</a>
                  <div class="clearfix"></div>
                </form>
              </div>
            </div>
          </div>

    </div>
  </div>

@endsection
