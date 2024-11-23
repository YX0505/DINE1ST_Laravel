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
        'opening_hour_start',
        'opening_hour_end',
        'cuisine',
        'website_link',
        'image',
    ];

    public function restaurant(){
        return $this->belongsTo('App\Models\Restaurant');
    }
}
