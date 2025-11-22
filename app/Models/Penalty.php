<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penalty extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'client_name',
        'client_cne',
        'car_marque',
        'car_model',
        'car_immatriculation',
        'amount',
        'reason',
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
