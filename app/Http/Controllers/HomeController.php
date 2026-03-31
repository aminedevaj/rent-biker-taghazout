<?php

namespace App\Http\Controllers;
use App\Models\Car; 

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
     $cars = Car::all();
    $categories = $cars->pluck('category')->unique();

   

        return view('layouts.home',compact('cars','categories')); 
    }
    public function reservation(){
         $cars = Car::all();
         
          return view('layouts.reservation', compact('cars'));
    }

  

    public function cars()
    {
         $cars = Car::all();
             $categories = $cars->pluck('category')->unique();

        return view('layouts.cars', compact('cars','categories'));

    }
     public function carDetail($id)
    {
        $car = Car::findOrFail($id);
        return view('components.details', compact('car'));
    }

    public function service()
    {
        return view('layouts.Service');
    }

    public function about()
    {
        return view('layouts.About');
    }

    // public function reservation()
    // {
    //     return view('layouts.reservation');
    // }

    public function contact()
    {
        return view('layouts.contact');
    }
}
