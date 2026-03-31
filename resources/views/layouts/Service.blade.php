<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Services VIP - Elite Rent</title>
<link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
@vite('resources/css/app.css')

<style>
    body { font-family: 'Montserrat', sans-serif; background-color: #ffffff; color: #1a1a1a; }

    /* كارت الخدمة بخلفية بيضاء وضل ناعم */
    .service-card {
        background: #ffffff;
        border: 1px solid #f0f0f0;
        border-radius: 2rem;
        padding: 3rem 2rem;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    }

    /* تأثير الـ Reflect باللون الأحمر الخفيف عند التحويم */
    .service-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(45deg, transparent, rgba(187, 26, 39, 0.03), transparent);
        transform: translateX(-100%);
        transition: 0.6s;
    }

    .service-card:hover::before { transform: translateX(100%); }

    .service-card:hover {
        transform: translateY(-15px);
        border-color: rgba(187, 26, 39, 0.3);
        box-shadow: 0 20px 40px rgba(187, 26, 39, 0.12);
    }

    /* أيقونة Blob بـ Glow أحمر "Hot" */
    .blob-icon {
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        width: 80px; height: 80px;
        display: flex; align-items: center; justify-content: center;
        background: #BB1A27;
        box-shadow: 0 10px 20px rgba(187, 26, 39, 0.2);
        transition: all 0.5s ease;
    }

    .service-card:hover .blob-icon {
        border-radius: 50%;
        transform: rotate(360deg);
        box-shadow: 0 0 25px rgba(187, 26, 39, 0.4);
        background: #800000;
    }

    /* أرقام خلفية رمادية فاتحة جداً */
    .service-number {
        position: absolute;
        bottom: -10px; right: 10px;
        font-size: 7rem;
        font-weight: 900;
        color: #f7f7f7; /* رمادي خفيف جداً ليناسب الخلفية البيضاء */
        pointer-events: none;
        transition: 0.5s;
        z-index: 0;
    }

    .service-card:hover .service-number {
        transform: translateY(-15px);
        color: rgba(187, 26, 39, 0.05);
    }

    /* تدرج لوني للنص بين الأسود والأحمر */
    .text-hot-gradient {
        background: linear-gradient(to right, #BB1A27 40%, #BB1A27 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
</head>
<body class="bg-white">

@include('components.navbar')
 @include('components.whatsapp')
<section class="py-32 relative overflow-hidden mt-16">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#BB1A27]/5 blur-[120px] rounded-full"></div>

    <div class="max-w-7xl mx-auto px-6 relative text-center mb-20 mt-20">
        <h2 class="text-5xl md:text-6xl font-black uppercase mb-6 tracking-tighter">
            Nos Services <span class="text-hot-gradient">Elite Rent</span>
        </h2>
        <div class="w-24 h-1 bg-[#BB1A27] mx-auto rounded-full"></div>
         <p class="text-gray-500 max-w-2xl mx-auto">
            L'excellence et le luxe à votre service pour une expérience de conduite inégalée au Maroc.
        </p>
    </div>
 

    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @php
        $services = [
            ['num'=>'01','icon'=>'fa-crown','title'=>'Location de Luxe','desc'=>"Une flotte exclusive de véhicules prestigieux pour vos moments d'exception au Maroc."],
            ['num'=>'02','icon'=>'fa-check-double','title'=>'Véhicule Garanti','desc'=>"La transparence totale : le modèle choisi est exactement celui que vous conduirez."],
            ['num'=>'03','icon'=>'fa-calendar-check','title'=>'Annulation Flexible','desc'=>"Modifiez vos plans sans contrainte. La liberté totale pour tous vos déplacements."],
            ['num'=>'04','icon'=>'fa-headset','title'=>'Assistance 24h/24','desc'=>"Un support VIP dédié à chaque instant, pour une sérénité absolue sur la route."],
            ['num'=>'05','icon'=>'fa-tags','title'=>'Tarifs Justes','desc'=>"Le luxe avec une clarté totale. Profitez de nos tarifs premium sans aucun frais caché."],
            ['num'=>'06','icon'=>'fa-shipping-fast','title'=>'Livraison Express','desc'=>"Votre véhicule vous attend à l'aéroport ou à domicile, partout dans le Royaume."]
        ];
        @endphp

        @foreach($services as $s)
        <div class="service-card group">
            <div class="service-number">{{ $s['num'] }}</div>
            
            <div class="relative z-10">
                <div class="blob-icon mb-8">
                    <i class="fas {{ $s['icon'] }} text-white text-3xl"></i>
                </div>
                
                <h3 class="text-2xl font-black mb-4 uppercase tracking-tight group-hover:text-[#BB1A27] transition-colors duration-300">
                    {{ $s['title'] }}
                </h3>
                
                <p class="text-gray-500 text-lg leading-relaxed group-hover:text-gray-800 transition duration-300">
                    {{ $s['desc'] }}
                </p>
                
                <div class="mt-8 flex items-center gap-3 text-[#BB1A27] font-bold text-xs uppercase tracking-[0.2em] opacity-0 group-hover:opacity-100 transition-all transform translate-x-[-10px] group-hover:translate-x-0">
                    Découvrir <span class="h-[1px] w-8 bg-[#BB1A27]"></span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

@include('components.footer')

</body>
</html>