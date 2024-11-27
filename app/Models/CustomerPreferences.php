<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerPreferences extends Model{
    protected $fillable = [
        'customerID',
        'gender',
        'age',
        'weight_(kg)',
        'height_(m)',
        'occupation',
        'meal_times_in_a_day',
        'activity_levels',
        'goal',
        'preferred_flavour',
        'preferred_flavour_level',
        'favourite_cuisine1',
        'favourite_cuisine2',
        'favourite_cuisine3',
        'favourite_food',
        'diet_restrictions',
        'allergies',
        'social_dining_preference',
        'dining_option1',
        'dining_option2',
        'dining_option3',
        'preferred_dining_location',
        'occasion',
        'ambiance',
        'specific_requirements',
        'acceptable_price_range',
        'interested_recipe',
        'cooking_skills',
        'cooking_goals',
        'unwanted_ingredients',
        'kitchen_tools'
    ];

    public function menu(){
        return $this->belongsTo('App\Models\CustomerPreferences');
    }
}
