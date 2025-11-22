<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'car_marque',  
        'car_model',          // Nouveau champ ajouté
        'car_immatriculation', // Nouveau champ ajouté
         'pickup_date', 
         'return_date', 
         'actual_return_date',
         'customer_name', 
         'customer_cne',
         'customer_email', 
         'customer_phone',
         'status', 
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
    
}
