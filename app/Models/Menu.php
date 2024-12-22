<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'restaurantID',
        'description',
        'cuisine',
        'category',
        'price',
        'diet_restriction',
        'ingredients',
        'calories',
        'protein',
        'carbs',
        'fats',
        'image',
    ];

    public function menu(){
        return $this->belongsTo('App\Models\Menu');
    }
}
