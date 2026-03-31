<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>À Propos - Elite Rent</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    
    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Montserrat', sans-serif; }
        
        /* Glow premium effect */
        .glow-red {
            box-shadow: 0 0 20px rgba(187,26,39,0.4);
            transition: all 0.3s ease;
        }
        
        /* شكل الأيقونات العشوائي (Blob Shape) كما في الصورة */
        .blob-icon {
            border-radius: 42% 58% 70% 30% / 45% 45% 55% 55%;
            transition: all 0.4s ease;
        }
        
        .feature-card:hover .blob-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 0 25px rgba(187,26,39,0.6);
        }

        .hover-glow:hover {
            box-shadow: 0 0 25px rgba(187,26,39,0.6);
        }
    </style>
</head>
<body class="bg-white text-gray-800">

@include('components.navbar')
 @include('components.whatsapp')

<section class="py-24 bg-white relative overflow-hidden mt-24">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[#BB1A27]/5 blur-[120px] rounded-full"></div>

    <div class="max-w-7xl mx-auto px-6 relative">
        
        <div class="text-center mb-20">
            <h2 class="text-4xl md:text-6xl font-black text-gray-900 uppercase mb-6 tracking-tighter">
                Bienvenue À <span class="text-[#BB1A27]">Elite Rent</span>
            </h2>
            <p class="text-gray-500 md:text-xl leading-relaxed max-w-3xl mx-auto font-medium">
                Nous offrons des expériences de voyage uniques et authentiques. Elite Rent vous apporte luxe, confort et fiabilité à chaque kilomètre.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 items-center gap-12 lg:gap-4">
            
            <div class="space-y-16">
                <div class="flex items-center gap-6 group feature-card lg:flex-row">
                    <div class="blob-icon bg-[#BB1A27] min-w-[80px] h-[80px] flex items-center justify-center text-white text-3xl shadow-lg">
                        <i class="fas fa-history"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 uppercase">Notre Histoire</h3>
                        <p class="text-gray-500 text-sm leading-snug mt-1">Plus de 10 ans d'activité et des milliers de clients satisfaits.</p>
                    </div>
                </div>

                <div class="flex items-center gap-6 group feature-card lg:flex-row">
                    <div class="blob-icon bg-[#BB1A27] min-w-[80px] h-[80px] flex items-center justify-center text-white text-3xl shadow-lg">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 uppercase">Assistance 24/7</h3>
                        <p class="text-gray-500 text-sm leading-snug mt-1">Une équipe dédiée à votre écoute à tout moment du jour et de la nuit.</p>
                    </div>
                </div>
            </div>

            <div class="relative py-10 lg:py-0">
                <div class="absolute inset-0 bg-[#BB1A27]/10 blur-3xl rounded-full"></div>
                <img src="{{ asset('images/Image 2 (2).png') }}" alt="Elite Car" 
                     class="relative z-10 w-full rounded-4xl max-w-[550px] mx-auto drop-shadow-[0_20px_50px_rgba(0,0,0,0.3)] transform group-hover:scale-105 transition duration-700">
            </div>

            <div class="space-y-16">
                <div class="flex items-center gap-6 group feature-card lg:flex-row-reverse lg:text-right">
                    <div class="blob-icon bg-[#BB1A27] min-w-[80px] h-[80px] flex items-center justify-center text-white text-3xl shadow-lg">
                        <i class="fas fa-award"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 uppercase">Service de Qualité</h3>
                        <p class="text-gray-500 text-sm leading-snug mt-1">Voyagez avec élégance grâce à notre flotte premium sélectionnée.</p>
                    </div>
                </div>

                <div class="flex items-center gap-6 group feature-card lg:flex-row-reverse lg:text-right">
                    <div class="blob-icon bg-[#BB1A27] min-w-[80px] h-[80px] flex items-center justify-center text-white text-3xl shadow-lg">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 uppercase">Prise en Charge</h3>
                        <p class="text-gray-500 text-sm leading-snug mt-1">Livraison gratuite à l'aéroport de Meknès et dans toute la région.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class=" py-16">
    <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-8">
        <div class="text-center md:text-left">
            <h3 class="text-3xl font-black text-black uppercase italic">Besoin d'une voiture rapidement ?</h3>
            <p class="text-gray-400 mt-2 font-medium">Réservez votre véhicule via WhatsApp en un clic.</p>
        </div>
        <a href="https://wa.me/+212645479698" 
           class="bg-[#BB1A27] hover:bg-black hover:text-[#BB1A27] text-white font-black py-5 px-12 rounded-full shadow-2xl transition-all duration-300 flex items-center gap-4 hover-glow group text-lg uppercase tracking-wider">
            <i class="fab fa-whatsapp text-3xl group-hover:scale-125 transition"></i>
            Contactez Elite Rent
        </a>
    </div>
</section>

@include('components.footer')

</body>
</html>