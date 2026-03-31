<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
body { font-family: 'Inter', sans-serif; }
</style>

<section id="section2" class="bg-gray-50 py-12 md:py-20">

<header class="text-center px-4 mb-12 md:mb-20">
<div class="inline-block">
<h2 class="text-gray-900 text-4xl md:text-6xl font-black italic tracking-tighter uppercase leading-none">
Voitures <span class="text-[#BB1A27]">Liste</span>
</h2>

<div class="w-20 h-1.5 bg-[#BB1A27] mx-auto mt-4 rounded-full"></div>
</div>

<p class="mt-6 text-gray-500 text-sm md:text-lg max-w-2xl mx-auto font-medium leading-relaxed italic">
Explorez notre gamme de véhicules premium. Choisissez l’auto qui vous ressemble pour voyager avec style au Maroc.
</p>
</header>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

@php
$availableCars = $cars->where('available', 1);
@endphp

@if($availableCars->isEmpty())

<div class="text-center py-20 bg-white rounded-[2rem] shadow-sm border border-gray-100">
<i class="fa-solid fa-car-rear text-5xl text-gray-200 mb-4"></i>
<h2 class="text-2xl font-bold text-gray-800 uppercase">Aucun véhicule disponible</h2>
<p class="text-gray-500 mt-2">Revenez très bientôt pour découvrir nos nouveautés.</p>
</div>

@else

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-10">

@foreach($availableCars as $car)

<div class="group bg-white border border-gray-100 rounded-[2.5rem] shadow-sm p-5 md:p-8 relative transition-all duration-500 hover:shadow-2xl bg-[#BB1A27] hover:-translate-y-2 flex flex-col h-full overflow-hidden">
<a href="{{ route('car.detail', $car->id) }}">
@if(isset($car->discount) && $car->discount > 0)
<div class="absolute top-5 right-5 bg-[#BB1A27] text-black text-[10px] font-black px-3 py-1 rounded-full z-10 shadow-lg">
-10{{ $car->discount }}%
</div>
@endif

<div class="text-center mb-4">
<h3 class="text-xl md:text-2xl font-black text-gray-900 uppercase tracking-tight group-hover:text-[#BB1A27] transition-colors">
{{ $car->brand }} {{ $car->model }}
</h3>

<span class="inline-block bg-gray-100 text-gray-500 text-[10px] font-bold px-3 py-1 rounded-md uppercase mt-2 tracking-widest">
{{ $car->category }}
</span>
</div>

<div class="relative flex items-center justify-center py-6 min-h-[160px] md:min-h-[200px]">

@if($car->image)

<img
src="{{ asset('uploads/cars/'.$car->image) }}"
alt="{{ $car->model }}"
class="max-h-[140px] md:max-h-[180px] w-auto object-contain transform group-hover:scale-110 transition duration-700 ease-in-out"
>

@else

<div class="h-32 bg-gray-50 w-full rounded-2xl flex items-center justify-center text-gray-300 italic">
<i class="fa-solid fa-image text-3xl opacity-20"></i>
</div>

@endif

</div>

<div class="w-full h-[1px] bg-gradient-to-r from-transparent via-[#BB1A27]/30 to-transparent mb-6"></div>

<div class="grid grid-cols-3 gap-y-5 gap-x-2 text-[10px] md:text-[11px] font-bold text-gray-800 mb-8">

<div class="flex flex-col items-center gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
<i class="fa-solid fa-gas-pump text-lg  text-[#BB1A27]"></i>
<span>{{ $car->fuel_type ?? 'Diesel' }}</span>
</div>

<div class="flex flex-col items-center gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
<i class="fa-solid fa-suitcase-rolling text-lg text-[#BB1A27]"></i>
<span>{{ $car->luggage ?? '2' }} Bagages</span>
</div>

<div class="flex flex-col items-center gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
<i class="fa-solid fa-users text-lg text-[#BB1A27]"></i>
<span>{{ $car->seats ?? '5' }} Places</span>
</div>

<div class="flex flex-col items-center gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
<i class="fa-solid fa-gear text-lg text-[#BB1A27]"></i>
<span>{{ $car->transmission ?? 'Auto' }}</span>
</div>

<div class="flex flex-col items-center gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
<i class="fa-solid fa-snowflake text-lg text-[#BB1A27]"></i>
<span>{{ $car->ac ? 'Clim' : 'Oui' }}</span>
</div>

<div class="flex flex-col items-center gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
<i class="fa-solid fa-car-side text-lg text-[#BB1A27]"></i>
<span>{{ $car->doors ?? '5' }} Portes</span>
</div>

</div>

<div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">

<div class="flex flex-col">
<span class="text-2xl font-black text-gray-900 leading-none">
{{ $car->price_per_day }} <span class="text-sm">DH</span>
</span>

<span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">
Par Jour
</span>
</div>
</a>
<a href="{{ route('car.detail', $car->id) }}"
class="bg-gray-900 text-white text-xs font-black px-6 py-4 rounded-2xl hover:bg-[#BB1A27] transition-all duration-300 shadow-lg hover:shadow-[#BB1A27]/30 transform active:scale-95 flex items-center gap-2">

RÉSERVER
<i class="fa-solid fa-chevron-right text-[10px]"></i>

</a>

</div>

</div>

@endforeach

</div>

@endif

</div>
</section>