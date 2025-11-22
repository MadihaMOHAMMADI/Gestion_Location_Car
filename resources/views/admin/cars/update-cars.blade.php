@extends('layouts.master_page')

@section('title','Update Car Data')

@section('content')

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title">Update Car</h4>
              </div>
              <div class="card-body">
                <form action="{{url('/cars/update',$cars->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="car_id" value="{{$cars->id}}" >
                  <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                            <label for="image">Image</label>
                            @if($cars->image)
                                <div>
                                    <img src="{{ asset($cars->image) }}" alt="Car Image" width="200">
                                </div>
                            @endif
                            <input type="file" id="image" name="image" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Car_Marque</label>
                        <input type="text" class="form-control" name="marque" value="{{$cars->marque}}" >
                        @error('marque')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Car_Model</label>
                        <input type="text" class="form-control" name="model" value="{{$cars->model}}" >
                        @error('model')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Registration</label>
                        <input type="text" class="form-control" name="immatriculation" value="{{$cars->immatriculation}}" >
                        @error('immatriculation')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                   
                    <div class="col-md-3">
                      <div class="form-group">
                        <label class="bmd-label-floating">Car_Model_Year</label>
                        <input type="text" class="form-control" name="year" value="{{$cars->year}}" >
                        @error('year')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label class="bmd-label-floating">Color</label>
                        <input type="text" class="form-control" name="color" value="{{$cars->color}}" >
                        @error('color')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label class="bmd-label-floating">Price</label>
                        <input type="text" class="form-control" name="prix" value="{{$cars->prix}}" >
                        @error('prix')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Mileage</label>
                        <br>
                        <input type="text" class="form-control" name="kilometrage" value="{{$cars->kilometrage}}" >
                        @error('kilometrage')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Date_Assurance</label>
                        <br>
                        <input type="date" class="form-control" name="date_assurance" value="{{$cars->date_assurance}}" >
                        @error('date_assurance')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                          <label class="bmd-label-floating">Status</label>
                          <select class="form-control" name="etat" value="{{$cars->etat}}" >
                              <option>Available</option>
                              <option>Reserved</option>
                          </select>
                          @error('etat')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                        </div>
                      </div>
                  </div>
                  <button type="submit" class="btn btn-primary pull-right">Update Car</button>
                  <a class="btn btn-danger pull-right" href="{{url('/cars')}}" >Cancel</a>
                  <div class="clearfix"></div>
                </form>
              </div>
            </div>
          </div>

    </div>
  </div>

@endsection
