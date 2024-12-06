<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerData extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'bmi',
        'nutritional_suggestions',
        'calories',
        'protein',
        'carbs',
        'fats',
    ];

    public function customerData(){
        return $this->belongsTo('App\Models\CustomerData');
    }
}
