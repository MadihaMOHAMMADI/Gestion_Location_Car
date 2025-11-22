<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
         
        'image',
        'marque',
        'model',
        'year',
        'color',
        'prix',
        'immatriculation',
        'kilometrage',
        'date_assurance',
        'etat',
        'created_at'
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function penalties()
{
    return $this->hasMany(Penalty::class);
}
}
