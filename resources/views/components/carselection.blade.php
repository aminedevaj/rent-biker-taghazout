<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

body {
    font-family: 'Inter', sans-serif;
}

/* Selection card */
.car-radio:checked + .car-card {
    border-color: #BB1A27 !important;
    box-shadow: 0 20px 25px -5px rgba(187, 26, 39, 0.2);
    transform: scale(1.02);
}

/* Check icon */
.car-radio:checked + .car-card .check-icon {
    opacity: 1;
}

/* Choisir text */
.car-radio:checked + .car-card .choose-text {
    color: #BB1A27;
}

/* Radio circle */
.car-radio:checked + .car-card .radio-circle {
    background-color: #BB1A27;
    border-color: #BB1A27;
}
</style>

<section class="bg-gray-50 py-12 md:py-20">
<div class="max-w-7xl mx-auto px-4">

<header class="text-center mb-16">
    <h2 class="text-3xl md:text-4xl font-black text-gray-900 uppercase">
        Véhicules disponibles
    </h2>
    <div class="w-20 h-1.5 bg-[#BB1A27] mx-auto mt-4 rounded-full"></div>
</header>

<form action="{{ route('checkout') }}" method="GET">

<input type="hidden" name="pickup_location" value="{{ request('location') }}">
    <input type="hidden" name="date_start" value="{{ request('pickup_date') }}">
    <input type="hidden" name="date_end" value="{{ request('return_date') }}">
    <input type="hidden" name="time" value="{{ request('pickup_time') }}">

@php $availableCars = $cars->where('available', 1); @endphp

@if($availableCars->isEmpty())

<div class="text-center py-20 bg-white rounded-3xl shadow-sm border">
    <i class="fa-solid fa-car text-5xl text-gray-200 mb-4"></i>
    <h2 class="text-2xl font-bold text-gray-800">Aucun véhicule disponible</h2>
</div>

@else

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

@foreach($availableCars as $car)

<div class="relative">

<input type="radio" 
       name="car_id" 
       id="car_{{ $car->id }}" 
       value="{{ $car->id }}" 
       class="car-radio hidden" 
       required>

<label for="car_{{ $car->id }}" 
class="car-card block cursor-pointer bg-white border-2 border-gray-100 rounded-3xl p-6 transition-all duration-300 hover:shadow-xl flex flex-col h-full">

<!-- CHECK ICON -->
<div class="check-icon absolute top-4 right-4 opacity-0 bg-[#BB1A27] text-white p-2 rounded-full">
    <i class="fa-solid fa-check text-xs"></i>
</div>

<!-- TITLE -->
<div class="text-center mb-4">
    <h3 class="text-xl font-black text-gray-900 uppercase">
        {{ $car->brand }} {{ $car->model }}
    </h3>
    <span class="bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded mt-2 inline-block">
        {{ $car->category }}
    </span>
</div>

<!-- IMAGE -->
<div class="flex justify-center py-6">
    <img src="{{ asset('uploads/cars/'.$car->image) }}" 
         class="h-32 object-contain transition-transform duration-300 hover:scale-105">
</div>

<hr class="mb-6">

<!-- SPECS -->
<div class="grid grid-cols-3 text-center text-xs text-gray-600 mb-6 gap-4">

<div><i class="fa-solid fa-gas-pump text-[#BB1A27]"></i><br>{{ $car->fuel_type }}</div>
<div><i class="fa-solid fa-users text-[#BB1A27]"></i><br>{{ $car->seats }} Pl.</div>
<div><i class="fa-solid fa-gear text-[#BB1A27]"></i><br>{{ $car->transmission }}</div>

<div><i class="fa-solid fa-suitcase text-[#BB1A27]"></i><br>{{ $car->luggage }}</div>
<div><i class="fa-solid fa-snowflake text-[#BB1A27]"></i><br>Clim</div>
<div><i class="fa-solid fa-car text-[#BB1A27]"></i><br>{{ $car->doors }}</div>

</div>

<!-- PRICE + SELECT -->
<div class="mt-auto flex justify-between items-center">

<div>
    <p class="text-2xl font-black">{{ $car->price_per_day }} DH</p>
    <span class="text-xs text-gray-400">/jour</span>
</div>

<div class="flex items-center gap-2">

<div class="radio-circle w-5 h-5 border-2 border-gray-300 rounded-full flex items-center justify-center">
    <div class="w-2 h-2 bg-white rounded-full"></div>
</div>

<span class="choose-text text-xs font-bold text-gray-400 uppercase">
    Choisir
</span>

</div>

</div>

</label>
</div>

@endforeach

</div>

<!-- BUTTON -->
<button type="submit" 
class="mt-10 w-full bg-gray-900 text-white py-4 rounded-2xl font-bold hover:bg-[#BB1A27] transition flex items-center justify-center gap-2">
    RÉSERVER MAINTENANT
    <i class="fa-solid fa-arrow-right"></i>
</button>

@endif

</form>
</div>
</section>