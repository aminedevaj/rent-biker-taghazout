<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | Ajouter Un Véhicule</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; color: #111827; overflow-x: hidden; }
        
        .sidebar-elite {
            background: #ffffff;
            border-right: 1px solid rgba(0,0,0,0.05);
            box-shadow: 20px 0 40px rgba(0,0,0,0.02);
            transition: all 0.4s ease;
        }

        .nav-link-elite {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #6b7280;
            font-weight: 700;
        }
        .nav-link-elite:hover {
            color: #BB1A27;
            background: #fdf2f2;
            transform: translateX(8px);
        }
        .nav-active {
            background: #BB1A27 !important;
            color: white !important;
            box-shadow: 0 10px 20px rgba(187, 26, 39, 0.2);
        }

        .form-card { 
            background: white; 
            border-radius: 2.5rem; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.03); 
            border: 1px solid #f1f1f1; 
        }
        
        .input-elite {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 1.25rem;
            transition: all 0.3s ease;
            padding: 0.85rem 1.25rem;
            width: 100%;
            color: #111827;
            font-weight: 600;
            font-size: 13px;
        }
        .input-elite:focus { 
            outline: none; 
            border-color: #BB1A27; 
            background: white; 
            box-shadow: 0 0 0 4px rgba(187, 26, 39, 0.08); 
        }

        .feature-item { 
            transition: all 0.2s; 
            border: 1px solid #f3f4f6; 
            cursor: pointer; 
            background: #f9fafb;
        }
        .feature-item:hover { border-color: #BB1A27; background: #fdf2f2; }
        .feature-item input:checked + span { color: #BB1A27; font-weight: 900; }

        .btn-elite-main {
            background: #111827;
            color: white;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 15px 30px rgba(17, 24, 39, 0.2);
            width: 100%;
            padding: 1.25rem;
            border-radius: 1.5rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.2em;
        }
        .btn-elite-main:hover { 
            background: #BB1A27; 
            transform: translateY(-5px); 
            box-shadow: 0 20px 40px rgba(187, 26, 39, 0.3);
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    </style>
</head>

<body class="flex min-h-screen">

     <aside id="sidebar" class="sidebar-elite w-80 p-10 flex flex-col fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-500 z-50">
        <div class="mb-16 text-center">
            <h2 class="text-2xl font-black text-[#111827] uppercase tracking-tighter italic">Elite <span class="text-[#BB1A27]">Rent</span></h2>
            <p class="text-[8px] font-black text-black uppercase tracking-[0.5em] mt-2 italic">Administration de la Flotte</p>
        </div>

        <nav class="flex flex-col gap-3 text-[10px] font-black uppercase tracking-[0.2em]">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-elite  flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-layer-group text-lg"></i> Tableau de bord
            </a>
            <a href="{{ route('admin.cars') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-car text-lg"></i> Inventaire Flotte
            </a>
            <a href="{{ route('admin.addcars') }}" class="nav-link-elite nav-active flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-plus-circle text-lg"></i> Nouveau Véhicule
            </a>
             <a href="{{ route('admin.gestion') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-plus-circle text-lg"></i> Gestion Véhicule
            </a>
            <a href="{{ route('admin.reservations') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-calendar-check text-lg"></i> Réservations
            </a>
                 <a href="{{ route('admin.reservationsairport') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
              <i class="fa-sharp fa-solid fa-plane text-lg"></i> Réservations Airport
            </a>
            <a href="{{ route('admin.messages') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-comment-dots text-lg"></i> Messages
            </a>
             <a href="{{ route('admin.gestionlocation') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-road text-lg"></i> Les reservation valide
            </a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto">
            @csrf
            <button class="w-full py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.25em] flex items-center justify-center gap-3 bg-[#BB1A27] text-white hover:bg-[#111827] transition-all">
                <i class="fas fa-power-off"></i> Déconnexion
            </button>
        </form>
    </aside>

    <!-- MOBILE MENU BUTTON -->
    <button id="openSidebar" class="md:hidden fixed top-6 right-6 z-[60] bg-[#111827] text-white h-12 w-12 rounded-2xl flex items-center justify-center shadow-lg">
        <i class="fas fa-bars"></i>
    </button>

    <main class="flex-1 p-6 md:p-12 ml-0 md:ml-80">
        
        <header class="mb-12">
            <span class="text-[10px] font-black text-[#BB1A27] uppercase tracking-[0.6em] mb-2 block italic">Système d'Enregistrement</span>
            <h1 class="text-4xl md:text-5xl font-[900] text-[#111827] uppercase tracking-tighter leading-none">
                Extension <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#111827] to-[#BB1A27]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent;">de la Flotte</span>
            </h1>
        </header>

        <div class="flex flex-col xl:flex-row gap-10">
            
            <div class="w-full xl:w-2/3">
                @if(session('success'))
                <div class="mb-8 p-6 rounded-3xl bg-green-500 text-white font-black uppercase text-[10px] tracking-widest flex items-center gap-4 shadow-lg shadow-green-200 animate-pulse">
                    <i class="fas fa-check-circle text-xl"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

               <form action="{{ route('admin.storecar') }}" method="POST" enctype="multipart/form-data" class="form-card p-8 md:p-12 space-y-10">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="flex flex-col gap-2">
            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Marque</label>
            <input type="text" name="brand" class="input-elite" placeholder="ex: Range Rover" required>
        </div>
        <div class="flex flex-col gap-2">
            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Modèle</label>
            <input type="text" name="model" class="input-elite" placeholder="ex: Sport SVR" required>
        </div>
        <div class="flex flex-col gap-2">
            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Matricule</label>
            <input type="text" name="matriculation" class="input-elite" placeholder="ex: 12345-A-6" required>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="flex flex-col gap-2">
            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Catégorie</label>
            <select name="category" class="input-elite" required>
                <option value="Luxe">Luxe</option>
                <option value="SUV">SUV</option>
                <option value="Sport">Sport</option>
                <option value="Économique">Économique</option>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Carburant</label>
            <select name="fuel_type" class="input-elite" required>
                <option value="Diesel">Diesel</option>
                <option value="Essence">Essence</option>
                <option value="Hybride">Hybride</option>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Transmission</label>
            <select name="transmission" class="input-elite" required>
                <option value="Automatique">Automatique</option>
                <option value="Manuelle">Manuelle</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-y border-gray-50 py-8">
        <div class="flex flex-col gap-3">
            <label class="text-[10px] font-black uppercase tracking-widest text-[#BB1A27]">Image Principale (image)</label>
            <input type="file" name="image" class="input-elite py-2" required>
        </div>
        <div class="flex flex-col gap-3">
            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Galerie Photos (carimages)</label>
            <input type="file" name="carimages[]" multiple class="input-elite py-2">
        </div>
    </div>
<div>
    <div class="flex items-center justify-between mb-4">
        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 block">Options & Features (JSON)</label>
        
        <button type="button" id="selectAllFeatures" class="text-[9px] font-black uppercase tracking-widest bg-gray-100 hover:bg-[#BB1A27] hover:text-white px-3 py-1.5 rounded-lg transition-all border border-gray-200">
            <i class="fas fa-check-double mr-1"></i> Tout Sélectionner
        </button>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach([
            'Climatisation', 'GPS', 'Bluetooth', 'Caméra de recul', 
            'Radar de recul', 'Régulateur de vitesse', 'Sièges cuir', 
            'Écran tactile', 'Apple CarPlay', 'Android Auto', 
            'Détecteur de pluie', 'Feux LED'
        ] as $feature)
        <label class="feature-item p-3 rounded-xl flex items-center gap-3">
            <input type="checkbox" name="features[]" value="{{ $feature }}" class="feature-checkbox accent-[#BB1A27]">
            <span class="text-[10px] font-bold uppercase">{{ $feature }}</span>
        </label>
        @endforeach
    </div>
</div>
    

    <div class=" p-8 rounded-[2rem] shadow-xl">
        <h4 class="text-[10px] font-black uppercase tracking-widest text-[#BB1A27] mb-6">Grille Tarifaire (MAD)</h4>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="flex flex-col gap-2">
                <label class="text-[8px] text-gray-500 uppercase font-bold">Standard / Jour</label>
                <input type="number" name="price_per_day" placeholder="600 dh" class="bg-white/5 border border-black rounded-lg p-3 text-black focus:border-[#BB1A27] outline-none" required>
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-[8px] text-gray-500 uppercase font-bold">Pack 10 Jours</label>
                <input type="number" name="price_10_days" placeholder="600 dh" class="bg-white/5 border border-black  rounded-lg p-3 text-black">
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-[8px] text-gray-500 uppercase font-bold">Pack 20 Jours</label>
                <input type="number" name="price_20_days" placeholder="600 dh" class="bg-white/5 border border-black  rounded-lg p-3 text-black">
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-[8px] text-gray-500 uppercase font-bold">Pack 30 Jours</label>
                <input type="number" name="price_30_days" placeholder="600 dh" class="bg-white/5 border border-black  rounded-lg p-3 text-black">
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-[8px] text-gray-500 uppercase font-bold">Pack 60 Jours</label>
                <input type="number" name="price_60_days" placeholder="600 dh" class="bg-white/5 border border-black  rounded-lg p-3 text-black">
            </div>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Statut initial :</label>
        <select name="available" class="input-elite w-40">
            <option value="1">Disponible</option>
            <option value="0">Indisponible</option>
        </select>
    </div>

    <button type="submit" class="btn-elite-main">
        Confirmer l'ajout <i class="fas fa-plus-circle ml-2"></i>
    </button>
</form>
            </div>

            <div class="w-full xl:w-1/3 space-y-8">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                    <h3 class="text-[11px] font-black uppercase tracking-[0.2em] mb-6 border-b pb-4 italic">Dernières <span class="text-[#BB1A27]">Acquisitions</span></h3>
                    <div class="space-y-4 max-h-[600px] overflow-y-auto custom-scrollbar pr-2">
                        @foreach($cars->take(5) as $car)
                        <div class="flex items-center gap-4 p-3 rounded-2xl hover:bg-gray-50 transition-colors group">
                            <div class="w-20 h-14 rounded-xl bg-gray-100 overflow-hidden">
                                <img src="{{ asset('uploads/cars/'.$car->image) }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all">
                            </div>
                            <div>
                                <h4 class="text-[10px] font-black uppercase tracking-tighter">{{ $car->brand }}</h4>
                                <p class="text-[9px] text-[#BB1A27] font-bold">{{ $car->price_per_day }} MAD/J</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </main>

<script>
const sidebar = document.getElementById('sidebar');
const openBtn = document.getElementById('openSidebar');

openBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    sidebar.classList.toggle('-translate-x-full');
});

document.addEventListener('click', (e) => {
    if (window.innerWidth < 768 && !sidebar.contains(e.target) && !openBtn.contains(e.target)) {
        sidebar.classList.add('-translate-x-full');
    }
});
// Gestion du bouton "Tout Sélectionner"
const selectAllBtn = document.getElementById('selectAllFeatures');
const featureCheckboxes = document.querySelectorAll('.feature-checkbox');

selectAllBtn.addEventListener('click', function() {
    // On vérifie si tout est déjà coché
    const allChecked = Array.from(featureCheckboxes).every(cb => cb.checked);
    
    featureCheckboxes.forEach(checkbox => {
        // Si tout est coché, on décoche tout, sinon on coche tout
        checkbox.checked = !allChecked;
    });

    // Optionnel : Changer le texte du bouton dynamiquement
    this.innerHTML = !allChecked 
        ? '<i class="fas fa-times mr-1"></i> Tout Décocher' 
        : '<i class="fas fa-check-double mr-1"></i> Tout Sélectionner';
});
</script>

</body>
</html>