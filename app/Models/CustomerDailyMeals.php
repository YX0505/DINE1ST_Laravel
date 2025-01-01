<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerDailyMeals extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'restaurantID',
        'menuID',
        'recipeID'
    ];

    public function customerDailyMeals(){
        return $this->belongsTo('App\Models\CustomerDailyMeals');
    }
}
