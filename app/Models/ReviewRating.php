<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'restaurantID',
        'review',
        'image',
        'rating',
    ];

    public function reviewRating(){
        return $this->belongsTo('App\Models\ReviewRating');
    }
}
