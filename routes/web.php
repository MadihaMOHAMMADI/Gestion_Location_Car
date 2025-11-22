<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarControllers\CarController;
use App\Http\Controllers\UserControllers\UserController;
use App\Http\Controllers\FactureControllers\FactureController;
use App\Http\Controllers\AssuranceControllers\AssuranceController;
use App\Http\Controllers\DashboardControllers\DashboardController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\PenaltyController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [App\Http\Controllers\CarControllers\CarController::class,'index'])->name('our-cars');


Route::middleware(['auth', 'auth_user'])->group(function () {

    ///////   Dashboard /////////
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/dashboard', 'show');
        Route::get('/carsreturned', 'index');
    });


    ///////   User /////////
    Route::controller(UserController::class)->group(function () {
        Route::get('/user-profile/{id}','showProfile')->name('user.profile');
        Route::get('/users', 'show');
        // Route::get('/users/new', 'new_user');
        Route::get('/edit-users/{id}', 'edit');
        Route::post('/update/user/{id}', 'update');
        Route::get('/edit-profile/{id}', 'editpro');
        Route::post('/update-profile/{id}', 'updatepro');
        Route::post('/destroy-user', 'delete');
        
        Route::get('/dossiers-clients/{id}', 'showReservations')->name('user.reservations');
    });


    ///////  Assurance ////////
    Route::controller(AssuranceController::class)->group(function () {

        Route::get('/assurances', 'show');
        Route::get('/add-assurance', 'create');
        Route::post('/assurance/store', 'store');
        Route::get('/assurance/edit/{id}', 'edit');
        Route::post('/assurance/update/{id}', 'update');
        Route::post('/assurance/destroy', 'delete');
    });


    ///////   Facture /////////
    Route::controller(FactureController::class)->group(function () {

        Route::get('/factures', 'show');
        Route::get('/add-factures', 'create');
        Route::post('/factures/store', 'store');
        Route::get('/factures/edit/{id}', 'edit');
        Route::post('/factures/update/{id}', 'update');
        Route::post('/factures/delete', 'destroy');
        Route::get('/factures/Pdf/{id}', 'generatePDF');
    });


    ///////   Car /////////
    Route::controller(CarController::class)->group(function () {
    
        Route::get('/cars', 'show');
        Route::get('/cars/create', 'create');
        Route::post('/cars/store', 'store');
        Route::get('/cars/edit/{id}', 'edit');
        Route::post('/cars/update/{id}', 'update');
        Route::post('/cars/destroy', 'delete');
    });

    
    Route::controller(PenaltyController::class)->group(function () {
        Route::get('/penalties','index')->name('penalties.index');
        Route::get('/penalties/{id}', 'show')->name('penalties.show');
        Route::get('/penalties-add', 'create')->name('penalties.create');
        Route::post('/penalties/store', 'store')->name('penalties.store');
        Route::get('/penalties/edit/{id}', 'edit');
        Route::post('/penalties/update/{id}', 'update');
        Route::post('/penalties/delete', 'delete');

        Route::post('/penalties/update-status', 'updateStatus')->name('penalties.updateStatus');
    });
});
    ///////   Reservation  /////////
    Route::controller(ReservationController::class)->group(function () {
        Route::post('/reservation/return', 'saveReturnDate')->name('reservation.return');
        Route::get('/reservation', 'show');
        Route::get('/reservation/index', 'index')->name('reservation.index');
        Route::get('/reservation/create', 'create')->name('reservation.create');
        Route::post('/reservation/store', 'store')->name('reservation.store');
        Route::get('/reservation/edit/{id}', 'edit')->name('reservation.edit');
        Route::post('/reservation/update/{id}', 'update')->name('reservation.update');
        Route::post('/reservation/destroy', 'delete');
        Route::post('/reservation/annuler', 'annuler');
     
       
     });

       ///////   profileClient  /////////
     Route::controller(UserController::class)->group(function () {

        Route::get('/client-profile/{id}','profileclient')->name('client.profile');
        Route::get('/edit-client/{id}', 'editclient')->name('client.edit');
        Route::post('/update-profile-client/{id}', 'updateclient');
    });
     

     Auth::routes();

     Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


 



