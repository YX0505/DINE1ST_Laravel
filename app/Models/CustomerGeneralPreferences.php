<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerGeneralPreferences extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'gender',
        'age',
        'weight_(kg)',
        'height_(m)',
        'occupation',
        'goal',
        'activity_levels',
        'meal_times_in_a_day',
        'social_dining_preference',
        'preferred_flavour',
        'preferred_flavour_level',
        'favourite_cuisine1',
        'favourite_cuisine2',
        'favourite_cuisine3',
        'favourite_food',
        'diet_restrictions',
        'allergies',
    ];

    public function customerGeneralPreferences(){
        return $this->belongsTo('App\Models\CustomerGeneralPreferences');
    }
}
