<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nos Voitures - MoumouFrereCar</title>
    @vite('resources/css/app.css')
    <link rel="icon" type="image/png" href="{{ asset('images/2.png') }}">
</head>
<body class="bg-gray-50 text-gray-900">

    @include('components.navbar')

    <!-- Cars Section -->
    <section class="py-20 px-4">
        <div class="max-w-6xl mx-auto text-center">
            <!-- Title -->
            <h1 class="text-3xl md:text-5xl font-bold text-yellow-500 mb-6">
                TOUTES LES VOITURES SONT DISPONIBLES MAINTENANT
            </h1>

            <!-- Subtitle -->
            <p class="text-gray-700 text-lg md:text-xl mb-12">
                Découvrez notre flotte de voitures disponibles pour votre location à Meknès et dans tout le Maroc. 
                Choisissez la voiture qui correspond à vos besoins et réservez en quelques clics.
            </p>

            <!-- Cars Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach($cars as $car)
                    <!-- Car Card -->
                    <div class="rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-300 bg-white group">
                        @if($car->image)
                            <img src="{{ asset('uploads/cars/'.$car->image) }}" alt="{{ $car->model }}" class="w-full h-60 object-cover group-hover:brightness-110 transition duration-300">
                        @else
                            <div class="w-full h-60 bg-gray-300 flex items-center justify-center text-gray-700 text-xl">
                                Pas d'image
                            </div>
                        @endif
                        <div class="p-5">
                            <h3 class="text-xl font-semibold text-yellow-500 mb-2">{{ $car->model }}</h3>
                            <p class="text-gray-600 mb-4 text-sm md:text-base">{{ $car->description ?? 'Voiture économique parfaite pour la ville et les trajets courts.' }}</p>
                            <div class="flex justify-between items-center mt-4">
                                @if($car->price_per_day)
                                    <span class="text-lg font-bold text-yellow-500">{{ $car->price_per_day }} MAD / jour</span>
                                @endif
                               <a href="{{ route('car.detail', $car->id) }}" class="inline-block bg-yellow-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
    Réserver
</a>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
 @include('components.whatsapp')
    @include('components.footer')

</body>
</html>
