@extends('layouts.client')

@section('title','Update User Data')

@section('content')

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title">Update Profile</h4>
              </div>
              <div class="card-body">
                <form action="{{url('/update-profile-client',$users->id)}}" method="post">
                    @csrf

                    <input type="hidden" name="user_id" value="{{$users->id}}" />
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Full Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{$users->name}}" >
                        @error('name')
                            <span class="text-danger mt-1 mb-1">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Email</label>
                        <input type="email" class="form-control" name="email" value="{{$users->email}}">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="bmd-label-floating">Phone</label>
                        <input type="text" class="form-control" name="phone" value="{{$users->phone}}">
                       </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="bmd-label-floating">Address</label>
                        <input type="text" class="form-control" name="address" value="{{$users->address}}">
                      </div>
                    </div>
                  </div>
                  
                  
                  <button type="submit" class="btn btn-primary pull-right">Update profile</button>
                  <a  class="btn btn-danger pull-right" href="{{ route('client.profile', ['id' => Auth::id()]) }}" >Cancel</a>
                  <div class="clearfix"></div>
                </form>
              </div>
            </div>
          </div>

    </div>
  </div>

@endsection
