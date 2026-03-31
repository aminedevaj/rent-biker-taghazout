<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'car_id', 'fullname', 'email', 'phone', 'permit', 'permit_image', 
    'pickup_location', 'start_date', 'end_date', 'days', 'total_price', 'description'
];

public function car() {
    return $this->belongsTo(Car::class);
}
}
