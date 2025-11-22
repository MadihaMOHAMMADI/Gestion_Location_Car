<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
      
        <title>Car Rental Agency</title>

        <link rel="shortcut icon" href="./assets/home/assets/img/icon.jpg">

        <!-- Fonts -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
  <!-- CSS Files -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
  <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="/assets/admin/css/material-dashboard.css?v=2.1.2" rel="stylesheet" />
    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link href="/assets/admin/demo/demo.css" rel="stylesheet" />

    <!-- Styles -->
     <link href="{{ asset('css/app.css') }}" rel="stylesheet">

        <style>
            body {
                font-family: 'Nunito', sans-serif;
            }

            label {
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            font-size: 16px;
            color: #333;
        }
        </style>
    </head>
    <body class="antialiased">
    <nav class="navbar navbar-expand-lg navbar-dark  bg-dark fixed-top" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="#page-top">AutoLoc</a>
                <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars"></i>
                </button>
        </div>
        <div class="sidebar-wrapper">
              <ul class="nav">
                  <li class="nav-item ">
                    <a class="nav-link" href="{{ url("/")}}">
                      <i class="material-icons">arrow_back</i>
            
                    </a>
                  </li>
        </ul>
        </div>
        </nav>
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <section class="projects-section bg-light" id="projects">
        <div class="card-body">
         @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
        </div>
    <div class="container">
        <h1 align="center">Reserve a Car</h1>
        <form method="POST" action="{{ route('reservation.store') }}">
            @csrf
    <div class="form-group">
        <label for="car_marque">Car_Marque :</label>
        <select name="car_marque" id="car_marque" class="form-control">
            @foreach ($cars as $car)
                <option value="{{ $car->marque }}">{{ $car->marque }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="car_model">Car_Model :</label>
        <select name="car_model" id="car_model" class="form-control">
            @foreach ($cars as $car)
                <option value="{{ $car->model }}">{{ $car->model }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="car_immatriculation">Car_Registration :</label>
        <select name="car_immatriculation" id="car_immatriculation" class="form-control">
            @foreach ($cars as $car)
                <option value="{{ $car->immatriculation }}">{{ $car->immatriculation }}</option>
            @endforeach
        </select>
    </div>
            
            <div class="form-group">
                <label for="pickup_date">pickup_date:</label>
                <input type="date" name="pickup_date" id="pickup_date" class="form-control">
            </div>
            <div class="form-group">
                <label for="return_date">return_date:</label>
                <input type="date" name="return_date" id="return_date" class="form-control">
            </div>
            <div class="form-group">
                <label for="customer_name">customer_name :</label>
                <input type="text" name="customer_name" id="customer_name" class="form-control">
            </div>
            <div class="form-group">
                <label for="customer_cne">customer_cin :</label>
                <input type="text" name="customer_cne" id="customer_cne" class="form-control">
            </div>
            <div class="form-group">
                <label for="customer_email">customer_email :</label>
                <input type="email" name="customer_email" id="customer_email" class="form-control">
            </div>
            <div class="form-group">
                <label for="customer_phone">customer_phone:</label>
                <input type="text" name="customer_phone" id="customer_phone" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Reserve</button>
         
        </form>
        
    </div>
   
        </section>
        
  
        </body>
        </html>