<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'fullname',
        'phone',
        'days',
        'permit',
        'permit_image',
        'etatvoiture_images', // ✅ ضروري
        'car_id',
        'start_date',
        'end_date',
        'description'
    ];
 protected $casts = [
        'etatvoiture_images' => 'array',
    ];
    // Relation avec la voiture
    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
