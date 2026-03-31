<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $car->brand }} {{ $car->model }} - MoumouFrereCar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        .text-hot-red { color: #BB1A27; }
        .bg-hot-red { background-color: #BB1A27; }
        .premium-shadow { box-shadow: 0 20px 50px rgba(0,0,0,0.05); }
        .input-luxe {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 0.8rem 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .input-luxe:focus {
            border-color: #BB1A27;
            background: white;
            box-shadow: 0 0 0 4px rgba(187,26,39,0.1);
            outline: none;
        }
    </style>
</head>
<body class="bg-[#FBFBFB] text-gray-900 antialiased mt-20"  x-data="{ open: false, showSuccess: @json(session('success') ? true : false) }">

@include('components.navbar')

<div x-show="showSuccess" x-transition x-init="setTimeout(() => showSuccess = false, 5000)" 
     class="fixed top-24 left-1/2 -translate-x-1/2 bg-black text-white px-8 py-4 rounded-2xl shadow-2xl z-[100] flex items-center gap-4 border-l-4 border-[#BB1A27]">
    <i class="fas fa-check-circle text-[#BB1A27] text-xl"></i>
    <span class="font-bold uppercase text-xs tracking-widest">{{ session('success') }}</span>
</div>

<main class="max-w-7xl mx-auto px-6 pt-28 pb-26 ">
    <div class="grid lg:grid-cols-12 gap-10 items-start">

        <div class="lg:col-span-8 space-y-8">
            
            <div class="flex justify-between items-end mb-4">
                <div>
                    <h1 class="text-4xl md:text-6xl font-[900] uppercase italic tracking-tighter text-gray-900 leading-none">
                        {{ $car->brand }} <span class="text-[#BB1A27]">{{ $car->model }}</span>
                    </h1>
                    <p class="mt-2 text-gray-400 font-bold uppercase text-[10px] tracking-[0.3em]">{{ $car->category }} • Elite Collection</p>
                </div>
                
            </div>

            <div class="bg-white rounded-[2.5rem] p-4 premium-shadow border border-gray-100" x-data="{ activeImage: '{{ asset('uploads/cars/'.$car->image ?? 'images/placeholder-car.jpg') }}' }">
                <div class="relative bg-gray-50 rounded-[2rem] overflow-hidden group">
                    <img :src="activeImage" class="w-full h-[500px] object-contain p-8 transform transition duration-1000 group-hover:scale-105">
                    
                    @if($car->available)
                        <span class="absolute top-6 left-6 bg-white/90 backdrop-blur-md px-5 py-2 rounded-full shadow-lg border border-gray-100 flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-[10px] font-black uppercase tracking-widest italic">Disponible</span>
                        </span>
                    @else
                        <span class="absolute top-6 left-6 bg-red-500 text-white px-5 py-2 rounded-full shadow-lg flex items-center gap-2">
                            <i class="fas fa-times-circle text-xs"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest italic">Non disponible</span>
                        </span>
                    @endif
                </div>

                <div class="flex gap-4 p-4 overflow-x-auto">
                    @if($car->image)
                    <img src="{{ asset('uploads/cars/'.$car->image) }}" 
                         @click="activeImage='{{ asset('uploads/cars/'.$car->image) }}'"
                         class="w-24 h-16 object-cover rounded-xl cursor-pointer border-2 transition-all"
                         :class="activeImage === '{{ asset('uploads/cars/'.$car->image) }}' ? 'border-[#BB1A27] scale-105' : 'border-transparent opacity-40 hover:opacity-100'">
                    @endif
                    
                    @if($car->carimages)
                        @foreach($car->carimages as $img)
                            <img src="{{ asset('uploads/cars/'.$img) }}" 
                                 @click="activeImage='{{ asset('uploads/cars/'.$img) }}'"
                                 class="w-24 h-16 object-cover rounded-xl cursor-pointer border-2 transition-all"
                                 :class="activeImage === '{{ asset('uploads/cars/'.$img) }}' ? 'border-[#BB1A27] scale-105' : 'border-transparent opacity-40 hover:opacity-100'">
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-10 premium-shadow border border-gray-100">

                
                <div class="w-full border-t-[3px] border-[#BB1A27] mb-10 rounded-full opacity-20"></div>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-y-10 gap-x-6">
                    <div class="flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center group-hover:bg-red-50 transition-colors">
                            <i class="fa-solid fa-gas-pump text-xl text-gray-700 group-hover:text-[#BB1A27]"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Carburant</span>
                            <span class="text-sm font-bold">{{ $car->fuel_type }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center group-hover:bg-red-50 transition-colors">
                            <i class="fa-solid fa-users text-xl text-gray-700 group-hover:text-[#BB1A27]"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Sièges</span>
                            <span class="text-sm font-bold">{{ $car->seats ?? '5' }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 bg-black rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fa-solid fa-gear text-xl text-[#BB1A27]"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Boîte</span>
                            <span class="text-sm font-bold italic">{{ $car->transmission }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center group-hover:bg-red-50 transition-colors">
                            <i class="fa-solid fa-snowflake text-xl text-gray-700 group-hover:text-[#BB1A27]"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Climat</span>
                            <span class="text-sm font-bold">Oui</span>
                        </div>
                    </div>

                    <div class="flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center group-hover:bg-red-50 transition-colors">
                            <i class="fa-solid fa-car-side text-xl text-gray-700 group-hover:text-[#BB1A27]"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Catégorie</span>
                            <span class="text-sm font-bold">{{ $car->category }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center group-hover:bg-red-50 transition-colors">
                            <i class="fa-solid fa-door-closed text-xl text-gray-700 group-hover:text-[#BB1A27]"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Portes</span>
                            <span class="text-sm font-bold">{{ $car->doors ?? '5' }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-12 pt-8 border-t border-gray-50">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Équipements inclus</p>
                    <div class="flex flex-wrap gap-3">
                        @php
                            $features = $car->features;
                            if (!is_array($features)) {
                                $clean = json_decode(stripcslashes($features), true);
                                $features = is_array($clean) ? $clean : [];
                            }
                        @endphp
                        @foreach($features as $feature)
                            <span class="px-4 py-2 rounded-xl bg-gray-50 border border-gray-100 text-[10px] font-bold text-gray-600 flex items-center gap-2">
                                <i class="fas fa-check text-[#BB1A27]"></i> {{ $feature }}
                            </span>
                        @endforeach
                    </div>

                    <div>

                    </div>


                </div>
            </div>

            <div class="bg-black rounded-[2.5rem] p-12 text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <h3 class="text-2xl font-black italic uppercase tracking-tighter mb-6 text-[#BB1A27]">Description  Complète</h3>
                    <p class="text-gray-400 leading-relaxed font-medium italic">
                        {{ $car->full_description ?? 'Cette voiture offre confort, sécurité et performance. Parfaite pour vos voyages personnels ou professionnels.' }}
                    </p>
                </div>
                <i class="fa-solid fa-crown absolute -bottom-10 -right-10 text-[12rem] text-white/5 group-hover:rotate-6 transition-transform"></i>
            </div>
        </div>

        <aside class="lg:col-span-4 sticky top-28 space-y-6">
            
            <div class="bg-white rounded-[2.5rem] p-8 premium-shadow border border-gray-100">
                <div class="text-center mb-8 pb-8 border-b border-gray-50">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-2">Tarif Journalier</span>
                    <div class="flex items-center justify-center gap-2">
                        <span class="text-5xl font-black italic tracking-tighter text-gray-900">{{ $car->price_per_day }}</span>
                        <span class="text-[#BB1A27] font-black text-xl italic uppercase">MAD</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <a href="https://wa.me/{{ $car->whatsapp ?? '+212700040993' }}" target="_blank" 
                       class="w-full flex items-center justify-center gap-4 bg-[#25D366] text-white font-black py-5 rounded-2xl hover:scale-[1.03] transition-all shadow-xl shadow-green-100 uppercase text-[11px] tracking-widest">
                        <i class="fab fa-whatsapp text-xl"></i> WhatsApp Direct
                    </a>

                    <button @click="open = true" 
                            class="w-full flex items-center justify-center gap-4 bg-black text-white font-black py-5 rounded-2xl hover:bg-[#BB1A27] transition-all shadow-2xl uppercase text-[11px] tracking-[0.2em] italic">
                        <i class="fas fa-calendar-alt text-lg"></i> Réserver En Ligne
                    </button>
                </div>

                <div class="mt-8 pt-8 border-t border-gray-50 space-y-3">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 italic">Remises longue durée</p>
                    <div class="grid grid-cols-1 gap-2">
                        <div class="flex justify-between items-center bg-gray-50 px-4 py-3 rounded-xl">
                            <span class="text-[10px] font-bold text-gray-500 uppercase italic">10 Jours</span>
                            <span class="text-sm font-black text-gray-900">{{ $car->price_10_days }} MAD</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 px-4 py-3 rounded-xl">
                            <span class="text-[10px] font-bold text-gray-500 uppercase italic">20 Jours</span>
                            <span class="text-sm font-black text-gray-900">{{ $car->price_20_days }} MAD</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 px-4 py-3 rounded-xl">
                            <span class="text-[10px] font-bold text-gray-500 uppercase italic">30 Jours</span>
                            <span class="text-sm font-black text-gray-900">{{ $car->price_30_days }} MAD</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 text-[10px] font-bold text-gray-400 bg-gray-50 p-4 rounded-xl space-y-2">
                    <div class="flex items-center gap-2"><i class="fas fa-road text-[#BB1A27]"></i> Kilométrage: {{ $car->mileage_policy ?? 'Illimité' }}</div>
                    <div class="flex items-center gap-2"><i class="fas fa-shield-alt text-[#BB1A27]"></i> Caution: {{ $car->deposit ?? 'À définir' }}</div>
                </div>
            </div>

            <div class="bg-[#BB1A27] rounded-[2rem] p-8 text-white shadow-xl relative overflow-hidden group">
                <div class="relative z-10">
                    <h4 class="text-lg font-black uppercase italic mb-2 tracking-tighter">Besoin d'un chauffeur ?</h4>
                    <p class="text-[10px] font-medium text-white/70 mb-6 italic">Nos chauffeurs professionnels sont à votre service.</p>
                    <a href="tel:{{ $car->phone ?? '+212700040993' }}" class="text-2xl font-black italic block group-hover:underline">+212 7 00 04 09 93</a>
                </div>
                <i class="fa-solid fa-user-tie absolute -bottom-4 -right-4 text-7xl text-black/10 group-hover:scale-110 transition-transform"></i>
            </div>
        </aside>
    </div>
</main>

<div x-show="open" x-cloak class="fixed inset-0 z-[200] flex items-center justify-center p-6">
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" @click="open = false" class="absolute inset-0 bg-black/95 backdrop-blur-md"></div>
    
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-20" 
         class="bg-white w-full max-w-2xl rounded-[3rem] p-10 md:p-14 relative z-10 shadow-2xl overflow-hidden"
         x-data="{ sending: false }">
        
        <button @click="open = false" class="absolute top-8 right-8 text-gray-300 hover:text-[#BB1A27] text-2xl"><i class="fas fa-times"></i></button>

        <h2 class="text-3xl font-black text-gray-900 uppercase italic tracking-tighter mb-8">
            Réservation <span class="text-[#BB1A27]">Express</span>
        </h2>

        <form action="{{ route('reservation.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-4" @submit="sending = true">
            @csrf
            <input type="hidden" name="car_id" value="{{ $car->id }}">

            <div class="grid md:grid-cols-2 gap-4">
                <input type="text" name="fullname" placeholder="NOM COMPLET" required class="input-luxe text-xs uppercase italic tracking-widest">
                <input type="tel" name="phone" placeholder="TÉLÉPHONE" required class="input-luxe text-xs uppercase italic tracking-widest">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <input type="number" name="days" placeholder="NOMBRE DE JOURS" required min="1" class="input-luxe text-xs italic tracking-widest">
                <input type="text" name="permit" placeholder="N° DE PERMIS" required class="input-luxe text-xs uppercase italic tracking-widest">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[9px] font-black text-gray-400 ml-2 uppercase italic tracking-widest">Date début</label>
                    <input type="date" name="start_date" required class="input-luxe w-full text-xs" :min="new Date().toISOString().split('T')[0]">
                </div>
                <div class="space-y-1">
                    <label class="text-[9px] font-black text-gray-400 ml-2 uppercase italic tracking-widest">Date fin</label>
                    <input type="date" name="end_date" required class="input-luxe w-full text-xs" :min="new Date().toISOString().split('T')[0]">
                </div>
            </div>

            <div class="bg-gray-50 p-6 rounded-2xl border-2 border-dashed border-gray-200 group hover:border-[#BB1A27] transition-all text-center">
                <label class="text-[9px] font-black text-[#BB1A27] uppercase tracking-widest block mb-2 italic">Photo du permis (JPG, PNG)</label>
                <input type="file" name="permit_image" accept="image/*" required class="text-[10px] text-gray-400 cursor-pointer">
            </div>

            <textarea name="description" rows="2" placeholder="MESSAGE OU DEMANDE PARTICULIÈRE..." class="input-luxe w-full text-xs uppercase italic tracking-widest"></textarea>

            <button type="submit" :disabled="sending" class="w-full bg-[#BB1A27] text-white font-black py-5 rounded-2xl uppercase tracking-[0.3em] text-[10px] hover:shadow-2xl transition-all disabled:opacity-50 italic mt-4">
                <span x-show="!sending">Confirmer ma demande</span>
                <span x-show="sending" class="flex items-center justify-center gap-2">
                    <i class="fas fa-spinner animate-spin"></i> Envoi en cours...
                </span>
            </button>
        </form>
    </div>
</div>

@include('components.footer')
</body>
</html>