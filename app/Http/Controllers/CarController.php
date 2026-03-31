<?php

namespace App\Http\Controllers;
use App\Models\Car; 

use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        return view('home'); // Assurez-vous d'avoir resources/views/home.blade.php
    }
      public function show($id)
    {
        $car = Car::findOrFail($id);
        return view('components.details', compact('car'));
    }
}
