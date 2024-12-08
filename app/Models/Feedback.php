<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerID',
        'improvement',
        'bugs',
        'rating',
        'status'
    ];

    public function feedback(){
        return $this->belongsTo('App\Models\Feedback');
    }
}
