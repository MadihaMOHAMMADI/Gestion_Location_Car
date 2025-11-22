@extends('layouts.master_page')

@section('title', 'User Profile')

@section('content')
<div class="container-fluid">
    <div class="row">

        <div class="col-md-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title"> administrator profile</h4>
              </div>
              <div class="card-body">
              @if (session('not_found'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('not_found') }}
                        </div>
                    @endif
                    @if (session('user_destroy'))
                        <div class="alert alert-success" role="alert">
                            {{ session('user_destroy') }}
                        </div>
                    @endif
                    @if (session('user_mod'))
                        <div class="alert alert-success" role="alert">
                            {{ session('user_mod') }}
                        </div>
                    @endif

                    <div class="form-group row">
                        <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

                        <div class="col-md-6">
                            <p>{{$user->name}}</p>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="email" class="col-md-4 col-form-label text-md-right">Email:</label>

                        <div class="col-md-6">
                            <p>{{$user->email}}</p>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="phone" class="col-md-4 col-form-label text-md-right">Phone:</label>

                        <div class="col-md-6">
                            <p>{{$user->phone}}</p>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

                        <div class="col-md-6">
                            <p>{{$user->address}}</p>
                        </div>
                    </div>
                    <input type="hidden" name="user_id" value="{{$user->id}}" />
                                <a class="btn btn-primary" href="{{url('edit-profile',$user->id)}}">Edit</a>

                    <!-- Ajoutez d'autres champs du profil ici -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection