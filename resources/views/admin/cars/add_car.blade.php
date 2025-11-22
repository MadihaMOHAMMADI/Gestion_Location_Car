@extends('layouts.master_page')

@section('title','Add Car Data')

@section('content')

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title">Add Car</h4>
              </div>
              <div class="card-body">
                <form action="{{ url('/cars/store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                  <div class="row">
                  <div class="col-md-6">
                      <div class="form-group">
                        <label for="image" class="bmd-label-floating">Image</label>
                        <input type="file" class="form-control-file" name="image" id="image">
                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                 
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="marque" class="bmd-label-floating">Car_Marque</label>
                        <input type="text" class="form-control" name="marque" id="marque">
                        @error('marque')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                   
                  </div>
                  <div class="row">
                  <div class="col-md-6">
                      <div class="form-group">
                        <label for="model" class="bmd-label-floating">Car_Model</label>
                        <input type="text" class="form-control" name="model" id="model">
                        @error('model')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="immatriculation" class="bmd-label-floating">Car_Registration</label>
                        <input type="text" class="form-control" name="immatriculation" id="immatriculation">
                        @error('immatriculation')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="year" class="bmd-label-floating">Car_Model_Year</label>
                        <input type="text" class="form-control" name="year" id="year">
                        @error('year')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="color" class="bmd-label-floating">Color</label>
                        <input type="text" class="form-control" name="color" id="color">
                        @error('color')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="immatriculation" class="bmd-label-floating">Price</label>
                        <input type="text" class="form-control" name="prix" id="prix">
                        @error('prix')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="kilometrage" class="bmd-label-floating">Mileage</label>
                        <br>
                        <input type="text" class="form-control" name="kilometrage" id="kilometrage">
                        @error('kilometrage')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="date_assurance" class="bmd-label-floating">Date_Assurance</label>
                        <br>
                        <input type="date" class="form-control" name="date_assurance" id="date_assurance">
                        @error('date_assurance')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                          <label for="etat" class="bmd-label-floating">Status</label>
                          <select class="form-control" name="etat" id="etat">
                              <option>Available</option>
                              <option>Reserved</option>
                          </select>
                          @error('etat')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </div>
                      </div>
                  </div>
                  <button type="submit" class="btn btn-primary pull-right">Add Car</button>
                  <a class="btn btn-danger pull-right" href="{{ url('/cars') }}">Cancel</a>
                  <div class="clearfix"></div>
                </form>
              </div>
            </div>
          </div>

    </div>
  </div>

@endsection
