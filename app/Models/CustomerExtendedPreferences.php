<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerExtendedPreferences extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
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
        return $this->belongsTo('App\Models\CustomerExtendedPreferences');
    }
}
