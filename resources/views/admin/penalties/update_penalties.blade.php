@extends('layouts.master_page')

@section('title','Update penalties Data')

@section('content')

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title">Update Penaltie</h4>
              </div>
              <div class="card-body">
                <form action="{{ url('/penalties/update',$penalty->id) }}" method="post">

                    @csrf
                    <input type="hidden" name="penalty_id" value="{{$penalty->id}}" >
                    <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="client_name">Client</label>
                                    <select id="client_name" name="client_name" class="form-control" required>
                                        <option value="">Sélectionnez un client</option>
                                        @foreach($reservations as $reservation)
                                            <option value="{{ $reservation->customer_name }}" data-cne="{{ $reservation->customer_cne }}">
                                                {{ $reservation->customer_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('client_name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="client_cne">CIN Client</label>
                                    <select id="client_cne" name="client_cne" class="form-control" required>
                                        <option value="">Sélectionnez un CNE</option>
                                    </select>
                                    @error('client_cne')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="car_marque">Marque de voiture</label>
                                    <select id="car_marque" name="car_marque" class="form-control" required>
                                        <option value="">Sélectionnez une marque de voiture</option>
                                        @foreach($cars as $car)
                                            <option value="{{ $car->marque }}">{{ $car->marque }}</option>
                                        @endforeach
                                    </select>
                                    @error('car_marque')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="car_model">Modele de voiture</label>
                                    <select id="car_model" name="car_model" class="form-control" required>
                                        <option value="">Sélectionnez une modele de voiture</option>
                                        @foreach($cars as $car)
                                            <option value="{{ $car->model }}">{{ $car->model }}</option>
                                        @endforeach
                                    </select>
                                    @error('car_model')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                         
                        </div>
                        <div class="row">
                        <div class="col-md-6">
                                <div class="form-group">
                                    <label for="car_immatriculation">Immatriculation de voiture</label>
                                    <select id="car_immatriculation" name="car_immatriculation" class="form-control" required>
                                        <option value="">Sélectionnez une immatriculation de voiture</option>
                                        @foreach($cars as $car)
                                            <option value="{{ $car->immatriculation }}">{{ $car->immatriculation }}</option>
                                        @endforeach
                                    </select>
                                    @error('car_immatriculation')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">Montant</label>
                                    <input type="text" id="amount" name="amount" class="form-control" required>
                                    @error('amount')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                        <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reason">Raison</label>
                                    <textarea id="reason" name="reason" class="form-control" required></textarea>
                                    @error('reason')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        <div class="col-md-6">
                        <div class="form-group">
                          <label for="status" class="bmd-label-floating">Status</label>
                          <select class="form-control" name="status" id="status">
                              <option>paid</option>
                              <option>unpaid</option>
                          </select>
                          @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </div>
                      </div>
                      </div>
                  <button type="submit" class="btn btn-primary pull-right">Update penaltie</button>
                  <a class="btn btn-danger pull-right" href="{{url('penalties')}}">Cancel</a>
                  <div class="clearfix"></div>
                </form>
              </div>
            </div>
          </div>

    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
        const clientNameSelect = document.getElementById('client_name');
        const clientCneSelect = document.getElementById('client_cne');

        clientNameSelect.addEventListener('change', function () {
            const selectedOption = clientNameSelect.options[clientNameSelect.selectedIndex];
            const clientCne = selectedOption.getAttribute('data-cne');

            clientCneSelect.innerHTML = ''; // Clear previous options
            if (clientCne) {
                const option = document.createElement('option');
                option.value = clientCne;
                option.text = clientCne;
                clientCneSelect.appendChild(option);
                clientCneSelect.value = clientCne; // Set the CNE to the corresponding value
            } else {
                const option = document.createElement('option');
                option.value = '';
                option.text = 'Sélectionnez un CNE';
                clientCneSelect.appendChild(option);
            }
        });
    });
</script>

@endsection
