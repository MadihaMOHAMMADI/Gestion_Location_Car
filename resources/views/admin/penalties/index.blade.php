@extends('layouts.master_page')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title">Pénalties Data</h4>
                    <a class="btn btn-success pull-right" href="{{ url('/penalties-add')}}">Add pénaltie</a>
                </div>
                <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('penaltite_destroy'))
                    <div class="alert alert-success" role="alert">
                        {{ session('penaltite_destroy') }}
                    </div>
                    @endif
                   
                    <div class="table-responsive">
                        <table class="table" id="myTable">
                            <thead class="text-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Customer_Name</th>
                                    <th>Customer_CIN</th>
                                    <th>Car_Marque</th>
                                    <th>Car_Model</th>
                                    <th>Car_Registration</th>
                                    <th>amount</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penalties as $penalty)
                                    <tr>
                                        <td>{{ $penalty->id }}</td>
                                        <td>{{ $penalty->client_name }}</td>
                                        <td>{{ $penalty->client_cne}}</td>
                                        <td>{{ $penalty->car_marque}}</td>
                                        <td>{{ $penalty->car_model}}</td>
                                        <td>{{ $penalty->car_immatriculation}}</td>
                                        <td>{{ $penalty->amount }}</td>
                                        <td>{{ $penalty->reason }}</td>
                                        <td>{{ $penalty->status }}</td>
                                        <td>{{ $penalty->created_at }}</td>
                                        <td>
                                              <!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#statusModal{{ $penalty->id }}">
    Change Status
</button>

<!-- Modal -->
<div class="modal fade" id="statusModal{{ $penalty->id }}" tabindex="-1" aria-labelledby="statusModalLabel{{ $penalty->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel{{ $penalty->id }}">Change Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/penalties/update-status') }}" method="post">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="penalty_id" value="{{ $penalty->id }}">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" class="form-control" id="status{{ $penalty->id }}" required>
                            <option value="paid">Paid</option>
                            <option value="unpaid">Unpaid</option>
                        </select>
                        @error('status')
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

                                            <form action="{{url('/penalties/delete')}}" method="post" class="d-flex" onSubmit="return confirm('Are you sure !?')">

                                                 @csrf
                                            <input type="hidden" name="penalty_id" value="{{$penalty->id}}">
                                            <!-- <a href="{{ route('penalties.show', $penalty->id) }}" class="btn btn-info">Voir</a>
                                            <a class="btn btn-primary" href="{{url('/penalties/edit',$penalty->id)}}">Edit</a> -->
                                             <button class="btn btn-danger"  type="submit" >Delete</button>

                                                </form>
                                            <!-- Ajouter d'autres actions si nécessaire -->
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
@endsection