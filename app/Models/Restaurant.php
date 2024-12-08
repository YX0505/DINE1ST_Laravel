<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'ownerID',
        'description',
        'phone',
        'address',
        'offday',
        'opening_hour_start',
        'opening_hour_end',
        'cuisine',
        'ambiance',
        'occasion',
        'requirement',
        'website_link',
        'image',
    ];

    public function restaurant(){
        return $this->belongsTo('App\Models\Restaurant');
    }
}
