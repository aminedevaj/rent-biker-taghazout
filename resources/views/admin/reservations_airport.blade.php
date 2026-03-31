<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | Gestion des Réservations</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; color: #111827; overflow-x: hidden; }
        
        /* Sidebar Responsive Fixes */
        .sidebar-elite { 
            background: #ffffff; 
            border-right: 1px solid rgba(0,0,0,0.05); 
            box-shadow: 20px 0 40px rgba(0,0,0,0.02); 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        
        .nav-link-elite { transition: all 0.3s ease; color: #6b7280; font-weight: 700; }
        .nav-link-elite:hover { color: #BB1A27; background: #fdf2f2; transform: translateX(8px); }
        .nav-active { background: #BB1A27 !important; color: white !important; box-shadow: 0 10px 20px rgba(187, 26, 39, 0.2); }

        /* Content Styling */
        .table-container { background: white; border-radius: 1.5rem; md:border-radius: 2.5rem; box-shadow: 0 10px 40px rgba(0,0,0,0.03); border: 1px solid #f1f1f1; overflow: hidden; }
        .search-card { background: white; border-radius: 1.5rem; border: 1px solid #f1f1f1; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        
        .input-elite {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            transition: all 0.3s ease;
            padding: 0.75rem 1.25rem;
            width: 100%;
            color: #111827;
            font-weight: 600;
            font-size: 14px;
        }
        .input-elite:focus { outline: none; border-color: #BB1A27; background: white; box-shadow: 0 0 0 4px rgba(187, 26, 39, 0.05); }

        .btn-action { transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        
        /* Custom Scrollbar for Table */
        .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }

        .badge-vip { background: #111827; color: white; padding: 4px 12px; border-radius: 99px; font-size: 8px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; }
        
        /* Overlay for mobile */
        #sidebarOverlay { display: none; }
        #sidebarOverlay.active { display: block; }
    </style>
</head>
<body class="flex min-h-screen relative">

    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 md:hidden"></div>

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
            <a href="{{ route('admin.addcars') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-plus-circle text-lg"></i> Nouveau Véhicule
            </a>
             <a href="{{ route('admin.gestion') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-plus-circle text-lg"></i> Gestion Véhicule
            </a>
            <a href="{{ route('admin.reservations') }}" class="nav-link-elite  flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-calendar-check text-lg"></i> Réservations
            </a>
             <a href="{{ route('admin.reservationsairport') }}" class="nav-link-elite  nav-active flex items-center gap-4 px-6 py-4 rounded-2xl">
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
<main class="flex-1 md:ml-80 min-h-screen bg-[#f8f9fa]">
    <div class="p-8 md:p-12">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
            <div>
                <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter italic">
                    Réservations <span class="text-[#BB1A27]">Airport & Trajet</span>
                </h1>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mt-2">
                    Gestion des flux et des transferts clients
                </p>
            </div>
            
            <div class="flex gap-4">
                <div class="bg-white px-8 py-5 rounded-[2rem] shadow-sm border border-gray-100 flex items-center gap-5">
                    <div class="w-12 h-12 bg-gray-900 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-gray-200">
                        <i class="fa-solid fa-plane-arrival text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Arrivées</p>
                        <p class="text-2xl font-black text-gray-900 leading-none mt-1">{{ $bookings->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-2xl shadow-gray-200/40 border border-gray-100 rounded-[3rem] overflow-hidden">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/80">
                            <th class="px-8 py-7 text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] border-b border-gray-100">Client Info</th>
                            <th class="px-8 py-7 text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] border-b border-gray-100">Véhicule</th>
                            <th class="px-8 py-7 text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] border-b border-gray-100">Lieu de Prise</th>
                            <th class="px-8 py-7 text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] border-b border-gray-100">Période Location</th>
                            <th class="px-8 py-7 text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] border-b border-gray-100 text-center">Montant Total</th>
                            <th class="px-8 py-7 text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] border-b border-gray-100 text-right">Permis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($bookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition-all duration-400 group">
                            <td class="px-8 py-7">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gray-100 text-gray-900 rounded-2xl flex items-center justify-center font-black text-sm italic border border-gray-200 group-hover:bg-gray-900 group-hover:text-white transition-all duration-300">
                                        {{ strtoupper(substr($booking->fullname, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-black text-gray-900 uppercase text-sm italic tracking-tight">{{ $booking->fullname }}</div>
                                        <div class="text-[10px] text-gray-500 font-bold mt-0.5">{{ $booking->phone }}</div>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-8 py-7">
                                <div class="inline-flex items-center px-4 py-2 rounded-xl bg-gray-900 text-white text-[10px] font-black uppercase italic tracking-widest shadow-md">
                                    {{ $booking->car->brand }} {{ $booking->car->model }}
                                </div>
                            </td>

                            <td class="px-8 py-7">
                                <div class="flex items-center gap-2 text-[#BB1A27]">
                                    <i class="fa-solid fa-location-crosshairs text-xs"></i>
                                    <span class="text-[11px] font-black uppercase italic">{{ $booking->pickup_location }}</span>
                                </div>
                            </td>

                            <td class="px-8 py-7">
                                <div class="text-[11px] font-black text-gray-800 uppercase tracking-tighter mb-1.5 flex items-center gap-2">
                                    <span class="bg-gray-100 px-2 py-1 rounded-md">{{ $booking->start_date }}</span>
                                    <i class="fa-solid fa-arrow-right-long text-gray-300 text-[10px]"></i>
                                    <span class="bg-gray-100 px-2 py-1 rounded-md">{{ $booking->end_date }}</span>
                                </div>
                                <div class="inline-block px-3 py-1 rounded-full bg-red-50 text-[#BB1A27] text-[9px] font-black uppercase tracking-widest border border-red-100">
                                    {{ $booking->days }} JOURS
                                </div>
                            </td>

                            <td class="px-8 py-7 text-center">
                                <div class="text-xl font-black text-gray-900 italic">
                                    {{ number_format($booking->total_price, 0, '.', ' ') }}<span class="text-[10px] ml-1 text-gray-400">DH</span>
                                </div>
                            </td>

                            <td class="px-8 py-7 text-right">
                                <button onclick="openZoom('{{ asset('storage/'.$booking->permit_image) }}')" 
                                    class="bg-white hover:bg-[#BB1A27] text-gray-900 hover:text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest border-2 border-gray-900 hover:border-[#BB1A27] transition-all duration-300 shadow-sm hover:shadow-lg hover:shadow-red-200">
                                    <i class="fa-solid fa-expand mr-2"></i> Voir Permis
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
  

    <script>
        function openZoom(imgSrc) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImg');
    
    modalImg.src = imgSrc;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Animate l-image (Pop-in effect)
    setTimeout(() => {
        modalImg.classList.remove('scale-95');
        modalImg.classList.add('scale-100');
    }, 10);

    document.body.style.overflow = 'hidden'; // Bloki scroll dyal l-page
}

function closeZoom() {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImg');
    
    modalImg.classList.add('scale-95');
    modalImg.classList.remove('scale-100');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 200);

    document.body.style.overflow = 'auto'; // Rejja3 scroll
}

// Ila clicked f ay blassa khawya (ghir l-image), tsedd l-modal
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) closeZoom();
});

// Suport dyal l-bouton "Esc" f l-keyboard
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") closeZoom();
});
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('active');
        }

        openBtn?.addEventListener('click', toggleSidebar);
        closeBtn?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);

        // Gestion automatique du redimensionnement
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('active');
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        });
        setTimeout(() => {
        const alert = document.getElementById('success-alert');
        if (alert) {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.remove(), 500);
        }
    }, 4000);
    </script>
</body>
</html>