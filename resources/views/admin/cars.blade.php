<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | Gestion de la Flotte</title>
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
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link-elite {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #6b7280;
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

        .car-card-lux {
            background: #ffffff;
            border-radius: 2.5rem;
            border: 1px solid rgba(255,255,255,1);
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
        }
        .car-card-lux:hover {
            transform: translateY(-12px);
            box-shadow: 0 40px 70px rgba(0,0,0,0.08);
            border-color: #BB1A27;
        }

        .img-container {
            position: relative;
            overflow: hidden;
            border-radius: 2rem;
            margin: 1rem;
            background: #f3f4f6;
        }
        .car-img { transition: transform 0.8s ease; }
        .car-card-lux:hover .car-img { transform: scale(1.1); }

        .checkbox-wrapper {
            background: #f9fafb;
            border-radius: 1.5rem;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }
        .car-card-lux:hover .checkbox-wrapper { background: #fdf2f2; }

        .btn-update-elite {
            background: #111827;
            color: white;
            transition: all 0.4s ease;
            box-shadow: 0 15px 30px rgba(17, 24, 39, 0.2);
        }
        .btn-update-elite:hover {
            background: #BB1A27;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(187, 26, 39, 0.3);
        }

        #openSidebar { box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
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
            <a href="{{ route('admin.cars') }}" class="nav-link-elite flex nav-active items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-car text-lg"></i> Inventaire Flotte
            </a>
            <a href="{{ route('admin.addcars') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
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

    <button id="openSidebar" class="md:hidden fixed top-6 right-6 z-[60] bg-[#111827] text-white h-12 w-12 rounded-2xl flex items-center justify-center">
        <i class="fas fa-bars"></i>
    </button>

    <main class="flex-1 p-6 md:p-16 ml-0 md:ml-80">
        
        <header class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-6">
            <div>
                <span class="text-[10px] font-black text-[#BB1A27] uppercase tracking-[0.6em] mb-2 block italic">Gestion des Actifs Elite</span>
                <h1 class="text-4xl md:text-5xl font-[900] text-[#111827] uppercase tracking-tighter leading-none">
                    Contrôle <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#111827] to-[#BB1A27]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent;">de Flotte</span>
                </h1>
            </div>
            
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 px-6 py-3 rounded-2xl flex items-center gap-3 animate-bounce">
                <i class="fas fa-check-circle text-green-500"></i>
                <span class="text-[9px] font-black uppercase text-green-700 tracking-widest">{{ session('success') }}</span>
            </div>
            @endif
        </header>

        <form action="{{ route('admin.updateAvailability') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">
                @foreach($cars as $car)
                <div class="car-card-lux flex flex-col">
                    <div class="img-container h-48 md:h-56">
                        @if($car->image)
                            <img src="{{ asset('uploads/cars/'.$car->image) }}" class="car-img w-full h-full object-cover" alt="{{ $car->brand }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300 font-black italic text-xs uppercase tracking-widest">No Image Asset</div>
                        @endif
                        <div class="absolute top-4 right-4 bg-black/80 backdrop-blur-md px-4 py-2 rounded-full border border-white/10">
                            <span class="text-[8px] font-black uppercase tracking-widest text-white">{{ $car->category }}</span>
                        </div>
                    </div>

                    <div class="px-8 pb-8 flex-1 flex flex-col">
                        <div class="mb-4">
                            <h3 class="text-xl font-black text-[#111827] uppercase tracking-tighter">
                                {{ $car->brand }} <span class="text-[#BB1A27]">{{ $car->model }}</span>
                            </h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">{{ $car->price_per_day }} MAD / Jour</p>
                        </div>

                        <div class="mt-auto">
                            <label class="checkbox-wrapper flex items-center justify-between p-4 cursor-pointer group">
                                <span class="text-[9px] font-black uppercase tracking-widest text-gray-500 group-hover:text-[#111827]">Disponibilité</span>
                                <div class="flex items-center gap-3">
                                    <span class="text-[8px] font-bold uppercase {{ $car->available ? 'text-green-500' : 'text-red-500' }}">
                                        {{ $car->available ? 'En Stock' : 'Louée' }}
                                    </span>
                                    <input type="checkbox" name="selected_cars[]" value="{{ $car->id }}" 
                                           class="w-5 h-5 accent-[#BB1A27] rounded-lg" 
                                           {{ $car->available ? 'checked' : '' }}>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-16 flex justify-center sticky bottom-10 z-40">
                <button type="submit" class="btn-update-elite px-12 py-5 rounded-full font-black uppercase text-[11px] tracking-[0.3em] flex items-center gap-4">
                    <i class="fas fa-sync-alt"></i> Actualiser la Flotte
                </button>
            </div>
        </form>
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
    </script>
</body>
</html>