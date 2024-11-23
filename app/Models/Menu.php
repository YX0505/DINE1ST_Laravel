<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'cuisine',
        'category',
        'price',
        'nutrition',
        'diet_restriction',
        'image',
    ];

    public function menu(){
        return $this->belongsTo('App\Models\Menu');
    }
}
