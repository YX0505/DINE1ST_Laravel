<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FavouriteRecipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'recipeID',
    ];

    public function favouriteRecipe(){
        return $this->belongsTo('App\Models\FavouriteRecipe');
    }
}
