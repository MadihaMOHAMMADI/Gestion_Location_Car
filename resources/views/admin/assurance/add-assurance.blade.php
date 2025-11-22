@extends('layouts.master_page')

@section('title','Assurance Data')

@section('content')

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title">Add Assurance</h4>
              </div>
              <div class="card-body">
                <form action="{{url('/assurance/store')}}" method="post">
                    @csrf
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Car_Marque</label>
                        <input type="text" name="marque" class="form-control">
                        @error('marque')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Car_Model</label>
                        <input type="text" name="model" class="form-control">
                        @error('model')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Registration</label>
                        <input type="text" name="immatriculation" class="form-control">
                        @error('immatriculation')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label class="bmd-label-floating">Car_Model_Year</label>
                        <input type="text" name="year" class="form-control">
                        @error('year')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label class="bmd-label-floating">Color</label>
                        <input type="text" name="color" class="form-control">
                        @error('color')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Date_Start_Assurance</label>
                        <br>
                        <input type="date" id="date_assurance_debut" name="date_assurance_debut" class="form-control" onchange="calculatePeriod()">
                        @error('date_assurance_debut')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Date_Expire_Assurance</label>
                        <br>
                        <input type="date" id="date_assurance_fin" name="date_assurance_fin" class="form-control" onchange="calculatePeriod()">
                        @error('date_assurance_fin')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Assurance_Price</label>
                        <input type="text" name="price" class="form-control">
                        @error('price')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Period ( Month )</label>
                        <input type="text" id="period" name="period" class="form-control" readonly>
                        @error('period')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Assurance_Type</label>
                        <select class="form-control" name="type_assurance">
                            <option>Tout Risque</option>
                            <option>Medium Risque</option>
                            <option>Basic Risque</option>
                        </select>
                        @error('type_assurance')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Status</label>
                          <select class="form-control" name="etat">
                              <option>On</option>
                              <option>Off</option>
                          </select>
                          @error('etat')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                        </div>
                      </div>
                  </div>
                  <button type="submit" class="btn btn-primary pull-right">Add Assurance</button>
                  <a type="submit" class="btn btn-danger pull-right" href="{{url('/assurances')}}" >Cancel</a>
                  <div class="clearfix"></div>
                </form>
              </div>
            </div>
          </div>

    </div>
  </div>
  <script>
  function calculatePeriod() {
    var startDate = document.getElementById('date_assurance_debut').value;
    var endDate = document.getElementById('date_assurance_fin').value;

    if (startDate && endDate) {
      var start = new Date(startDate);
      var end = new Date(endDate);

      var years = end.getFullYear() - start.getFullYear();
      var months = (years * 12) + (end.getMonth() - start.getMonth());

      document.getElementById('period').value = months;
    }
  }
</script>

@endsection
