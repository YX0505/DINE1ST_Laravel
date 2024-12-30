<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'name',
        'description',
        'category',
        'cuisine',
        'servings',
        'ingredients',
        'directions', 
        'prepTime',
        'cookTime',
        'calories',
        'protein',
        'carbs',
        'fats',  
        'image',
        'video',
    ];

    public function recipe(){
        return $this->belongsTo('App\Models\Recipe');
    }
}
