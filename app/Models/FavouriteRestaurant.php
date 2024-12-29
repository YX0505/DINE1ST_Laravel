<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FavouriteRestaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'restaurantID',
    ];

    public function favouriteRestaurant(){
        return $this->belongsTo('App\Models\FavouriteRestaurant');
    }
}
