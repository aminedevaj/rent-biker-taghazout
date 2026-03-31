<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent  -Voitures Liste</title>
        <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite('resources/css/app.css')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        .car-card-premium {
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        }
        .car-card-premium:hover {
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.08);
            transform: translateY(-10px);
        }
        /* تأثير لمعان خفيف عند التمرير */
        .btn-reserve-lux {
            background: #BB1A27;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }
        .btn-reserve-lux:hover {
            box-shadow: 0 10px 20px rgba(187, 26, 39, 0.4);
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

    @include('components.navbar')
 @include('components.whatsapp')
    <section id="section2" class="pt-28">
        <header class="py-16 text-center">
            <div class="mb-8">
                <span class="text-[#BB1A27] font-black uppercase tracking-[0.4em] text-[11px]">Vivez l'expérience Elite</span>
                <h2 class="text-gray-900 text-5xl md:text-6xl font-black mt-4 italic tracking-tight uppercase">
                    Voitures <span class="text-[#BB1A27]">Liste</span>
                </h2>
                <div class="w-24 h-1.5 bg-[#BB1A27] mx-auto mt-6 rounded-full"></div>
            </div>
            <p class="mt-6 text-gray-500 text-lg sm:text-xl max-w-2xl mx-auto font-medium italic">
                Explorez notre gamme de véhicules. Choisissez l’auto qui vous ressemble pour voyager avec confort, sécurité et style.
            </p>
        </header>

        <section class="max-w-7xl mx-auto px-6 py-20 bg-white rounded-t-[4rem] shadow-[0_-20px_60px_rgba(0,0,0,0.03)] relative z-10">
            
            @php
                $availableCars = $cars->where('available', 1);
            @endphp

            @if($availableCars->isEmpty())
                <div class="text-center py-24">
                    <div class="mb-6 text-gray-200">
                        <i class="fas fa-car-side text-8xl"></i>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">
                        Aucune voiture disponible
                    </h2>
                    <p class="text-gray-500 mt-4 text-lg font-medium">Revenez très bientôt pour nos nouveautés.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
                    @foreach($availableCars as $car)
                        <div class="car-card-premium bg-white border border-gray-100 rounded-[3rem] p-10 relative flex flex-col h-full group">
                            
                            <a href="{{ route('car.detail', $car->id) }}">
                            @if(isset($car->discount) && $car->discount > 0)
                                <div class="absolute top-8 right-8 bg-black text-white text-[10px] font-black px-4 py-2 rounded-full z-10 shadow-xl border border-white/10">
                                    OFFRE -{{ $car->discount }}%
                                </div>
                            @endif

                            <div class="mb-4 text-center">
                                <h3 class="text-2xl font-black text-gray-900 uppercase leading-none tracking-tighter">
                                    {{ $car->brand }} {{ $car->model }}
                                </h3>
                                <p class="text-[#BB1A27] text-[11px] font-black uppercase tracking-[0.3em] mt-3 bg-red-50 inline-block px-3 py-1 rounded-md">
                                    {{ $car->category ?? 'Premium' }}
                                </p>
                            </div>

                            <div class="flex-grow flex items-center justify-center py-10 min-h-[220px] relative">
                                <div class="absolute bottom-10 w-3/4 h-4 bg-black/5 blur-xl rounded-[100%]"></div>
                                
                                @if($car->image)
                                    <img 
                                        src="{{ asset('uploads/cars/'.$car->image) }}" 
                                        alt="{{ $car->model }}" 
                                        class="max-h-[170px] w-auto object-contain transform group-hover:scale-110 transition duration-700 ease-out z-10"
                                    >
                                @else
                                    <div class="h-32 bg-gray-50 w-full rounded-3xl flex items-center justify-center text-gray-300 italic">
                                        Pas d'image
                                    </div>
                                @endif
                            </div>

                            <div class="w-full border-t-[5px] border-[#BB1A27] mb-10 rounded-full shadow-[0_4px_10px_rgba(187,26,39,0.2)]"></div>

                            <div class="grid grid-cols-3 gap-y-8 gap-x-2 text-[10px] font-black text-gray-900 mb-12">
                                <div class="flex flex-col items-center gap-2 text-center group/spec">
                                    <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center group-hover/spec:bg-red-50 transition-colors">
                                        <i class="fa-solid fa-gas-pump text-base text-gray-400 group-hover/spec:text-[#BB1A27]"></i>
                                    </div>
                                    <span class="uppercase tracking-widest">{{ $car->fuel_type ?? 'Diesel' }}</span>
                                </div>

                                <div class="flex flex-col items-center gap-2 text-center group/spec">
                                    <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center group-hover/spec:bg-red-50 transition-colors">
                                        <i class="fa-solid fa-suitcase-rolling text-base text-gray-400 group-hover/spec:text-[#BB1A27]"></i>
                                    </div>
                                    <span class="uppercase tracking-widest">{{ $car->luggage ?? 'Large' }}</span>
                                </div>

                                <div class="flex flex-col items-center gap-2 text-center group/spec">
                                    <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center group-hover/spec:bg-red-50 transition-colors">
                                        <i class="fa-solid fa-users text-base text-gray-400 group-hover/spec:text-[#BB1A27]"></i>
                                    </div>
                                    <span class="uppercase tracking-widest">{{ $car->seats ?? '5' }} PLACES</span>
                                </div>

                                <div class="flex flex-col items-center gap-2 text-center group/spec">
                                    <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center group-hover/spec:bg-red-50 transition-colors">
                                        <i class="fa-solid fa-gear text-base text-gray-400 group-hover/spec:text-[#BB1A27]"></i>
                                    </div>
                                    <span class="uppercase tracking-widest">{{ $car->transmission ?? 'Auto' }}</span>
                                </div>

                                <div class="flex flex-col items-center gap-2 text-center group/spec">
                                    <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center group-hover/spec:bg-red-50 transition-colors">
                                        <i class="fa-solid fa-snowflake text-base text-gray-400 group-hover/spec:text-[#BB1A27]"></i>
                                    </div>
                                    <span class="uppercase tracking-widest">{{ $car->ac ? 'Climatisation' : 'No A/C' }}</span>
                                </div>

                                <div class="flex flex-col items-center gap-2 text-center group/spec">
                                    <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center group-hover/spec:bg-red-50 transition-colors">
                                        <i class="fa-solid fa-car-side text-base text-gray-400 group-hover/spec:text-[#BB1A27]"></i>
                                    </div>
                                    <span class="uppercase tracking-widest">{{ $car->doors ?? '5' }} PORTES</span>
                                </div>
                            </div>

                            <div class="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                                <div class="flex flex-col">
                                    <span class="text-3xl font-black text-gray-900 tracking-tighter">
                                        {{ $car->price_per_day }} <span class="text-sm">DH</span>
                                    </span>
                                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Par Jour</span>
                                </div>
</a>
                                <a href="{{ route('car.detail', $car->id) }}"
                                   class="btn-reserve-lux text-white font-black px-8 py-4 rounded-2xl text-[11px] uppercase tracking-widest flex items-center gap-3">
                                    Réserver
                                    <i class="fas fa-chevron-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </section>

    @include('components.footer')

</body>
</html>