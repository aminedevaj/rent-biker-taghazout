<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'model',
        'category',
        'image',
        'brand',
         'matriculation', // added here
        'fuel_type',
        'transmission',
        'price_per_day',
        'price_10_days',
        'price_20_days',
        'price_30_days',
        'price_60_days',
        'features',
        'available',
        'carimages'
    ];

    protected $casts = [
        'features' => 'array',    // JSON <-> PHP array
        'available' => 'boolean', // Convert 0/1 to true/false
                'carimages' => 'array', // <--- hna

    ];
}
