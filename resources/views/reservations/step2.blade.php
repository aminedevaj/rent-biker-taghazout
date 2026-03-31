<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | Choisissez Votre Véhicule</title>

    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;800&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Montserrat', sans-serif; scroll-behavior: smooth; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .step-active { border-bottom: 3px solid #BB1A27; }
    </style>
</head>

<body class="bg-[#F3F4F6] text-gray-900 antialiased"> @include('components.navbar')
@include('components.whatsapp')


<br>
<br>
<br>
<div class="pt-32 pb-8 bg-white/80 backdrop-blur-md sticky top-0 z-40 border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-4 flex justify-center items-center gap-12">
        <div class="flex items-center gap-3 group">
            <span class="w-9 h-9 rounded-full bg-[#BB1A27] text-white flex items-center justify-center text-sm font-bold shadow-lg shadow-red-200 ring-4 ring-red-50">1</span>
            <span class="text-xs uppercase font-extrabold tracking-widest text-gray-800">Sélection</span>
        </div>
        
        <div class="h-[2px] w-16 bg-gray-100 rounded-full"></div> <div class="flex items-center gap-3 opacity-50">
            <span class="w-9 h-9 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center text-sm font-bold">2</span>
            <span class="text-xs uppercase font-extrabold tracking-widest text-gray-400">Détails</span>
        </div>
    </div>
</div>

<main class="max-w-7xl mx-auto px-4 py-12">

    @if(isset($location))
    <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-gray-200/50 flex flex-wrap lg:flex-nowrap items-center justify-between gap-8 border border-gray-100 relative overflow-hidden">
        
        <div class="absolute top-0 left-0 w-2 h-full bg-[#BB1A27]"></div>

        <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="flex items-start gap-4">
                <div class="bg-red-50 p-4 rounded-2xl text-[#BB1A27]">
                    <i class="fas fa-location-dot text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-black text-gray-400 tracking-[0.2em] mb-1">Prise en charge</p>
                    <p class="font-bold text-lg text-gray-800">{{ $location }}</p>
                </div>
            </div>

            <div class="flex items-start gap-4 border-x-0 md:border-x border-gray-100 px-0 md:px-8">
                <div class="bg-blue-50 p-4 rounded-2xl text-blue-600">
                    <i class="fas fa-calendar-alt text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-black text-gray-400 tracking-[0.2em] mb-1">Période</p>
                    <p class="font-bold text-gray-800">
                         {{ \Carbon\Carbon::parse($pickup_date)->translatedFormat('d M') }} 
                         <span class="text-[#BB1A27] mx-2">→</span> 
                         {{ \Carbon\Carbon::parse($return_date)->translatedFormat('d M Y') }}
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <div class="bg-orange-50 p-4 rounded-2xl text-orange-500">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-black text-gray-400 tracking-[0.2em] mb-1">Heure</p>
                    <p class="font-bold text-gray-800">{{ $pickup_time }}</p>
                </div>
            </div>
        </div>

        <a href="{{ url('/') }}" class="group bg-gray-900 text-white px-8 py-4 rounded-2xl text-sm font-bold hover:bg-[#BB1A27] transition-all duration-300 shadow-lg flex items-center gap-3">
            <i class="fas fa-sliders h-4 w-4 group-hover:rotate-90 transition-transform"></i>
            Modifier
        </a>
    </div>
    @else
        <div class="bg-white border-2 border-dashed border-red-200 p-10 rounded-[2rem] text-center">
            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-circle text-2xl"></i>
            </div>
            <h3 class="font-bold text-xl text-gray-800">Données manquantes</h3>
            <p class="text-gray-500 mt-2 mb-6">Veuillez sélectionner vos dates pour voir nos véhicules disponibles.</p>
            <a href="{{ url('/') }}" class="inline-flex items-center text-[#BB1A27] font-bold hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Retour à l'accueil
            </a>
        </div>
    @endif

    <div class="mt-16 items-center text-center">
       
        @include('components.carselection')
        </div>

</main>

@include('components.footer')

</body>
</html>