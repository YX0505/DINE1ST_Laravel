<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'restaurantID',
        'date',
        'time',
        'numPax',
        'special_requests',
        'status',   
    ];

    public function restaurant(){
        return $this->belongsTo('App\Models\Reservation');
    }
}
