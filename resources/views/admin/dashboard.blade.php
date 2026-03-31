<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | Tableau de Bord Exécutif</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; color: #111827; }
        
        .sidebar-elite {
            background: #ffffff;
            border-right: 1px solid rgba(0,0,0,0.05);
            box-shadow: 20px 0 40px rgba(0,0,0,0.02);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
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

        .stat-card-lux {
            background: #ffffff;
            border-radius: 2.5rem;
            border: 1px solid rgba(255,255,255,1);
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .stat-card-lux:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.08);
            border-color: #BB1A27;
        }

        .stat-icon-bg {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 5rem;
            opacity: 0.03;
            transform: rotate(-15deg);
            transition: 0.4s;
        }
        .stat-card-lux:hover .stat-icon-bg {
            opacity: 0.08;
            transform: rotate(0deg) scale(1.1);
            color: #BB1A27;
        }

        .card-hot { background: #111827; color: white; }
        .text-gradient {
            background: linear-gradient(to right, #111827, #BB1A27);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        #openSidebar {
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="flex min-h-screen">

    <aside id="sidebar" class="sidebar-elite w-80 p-10 flex flex-col fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-500 z-50">
        <div class="mb-16 text-center">
            <h2 class="text-2xl font-black text-[#111827] uppercase tracking-tighter italic">Elite <span class="text-[#BB1A27]">Rent</span></h2>
            <p class="text-[8px] font-black text-black uppercase tracking-[0.5em] mt-2 italic">Administration de la Flotte</p>
        </div>

        <nav class="flex flex-col gap-3 text-[10px] font-black uppercase tracking-[0.2em]">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-elite nav-active flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-layer-group text-lg"></i> Tableau de bord
            </a>
            <a href="{{ route('admin.cars') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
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
                <span class="text-[10px] font-black text-[#BB1A27] uppercase tracking-[0.6em] mb-2 block italic">Suite Exécutive</span>
                <h1 class="text-4xl md:text-5xl font-[900] text-[#111827] uppercase tracking-tighter leading-none">
                    Ravi de vous revoir,<br>
                    <span class="text-gradient">Manager Elite</span>
                </h1>
            </div>
            
            <div class="bg-white px-8 py-4 rounded-2xl shadow-sm border border-gray-50 flex items-center gap-4">
                <div class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">Services Opérationnels</span>
            </div>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
           

            <div class="stat-card-lux p-8">
                <i class="fas fa-car stat-icon-bg"></i>
                <h2 class="text-black text-[9px] font-black uppercase tracking-[0.3em] mb-4">Flotte</h2>
                <p class="text-4xl font-black tracking-tighter">{{ $totalCars ?? 0 }}</p>
                <div class="mt-4 h-1 w-8 bg-[#BB1A27] rounded-full"></div>
            </div>

            <div class="stat-card-lux p-8">
                <i class="fas fa-key stat-icon-bg"></i>
                <h2 class="text-black text-[9px] font-black uppercase tracking-[0.3em] mb-4">Contrats</h2>
                <p class="text-4xl font-black tracking-tighter">{{ $totalReservations ?? 0 }}</p>
                <div class="mt-4 h-1 w-8 bg-purple-600 rounded-full"></div>
            </div>

            <div class="stat-card-lux p-8 bg-green-50/30 border-green-100">
                <i class="fas fa-check-circle stat-icon-bg text-green-600"></i>
                <h2 class="text-green-600 text-[9px] font-black uppercase tracking-[0.3em] mb-4">Prêts</h2>
                <p class="text-4xl font-black tracking-tighter text-green-700">{{ $availableCars ?? 0 }}</p>
            </div>

            
        </div>

        <div class="mt-12 bg-white rounded-[2.5rem] p-10 border border-gray-100 shadow-sm relative overflow-hidden">
            <div class="flex justify-between items-center mb-10">
                <h3 class="text-xl font-black uppercase tracking-tighter italic text-[#111827]">Logistique <span class="text-[#BB1A27]">Récente</span></h3>
                <a href="{{ route('admin.reservations') }}" class="text-[9px] font-black text-[#BB1A27] uppercase tracking-[0.3em] border-b-2 border-[#BB1A27] pb-1">Voir toutes les réservations</a>
            </div>
            
            <div class="py-12 border-t border-gray-50 flex flex-col items-center justify-center text-center">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-fingerprint text-gray-200 text-2xl"></i>
                </div>
                <p class="text-black italic text-xs font-bold uppercase tracking-widest">Analyse de la base de données... aucune nouvelle alerte.</p>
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
    </script>
</body>
</html>