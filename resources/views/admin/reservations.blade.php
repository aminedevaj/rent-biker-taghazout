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
            <a href="{{ route('admin.reservations') }}" class="nav-link-elite nav-active flex items-center gap-4 px-6 py-4 rounded-2xl">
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
    <main class="flex-1 p-4 md:p-12 ml-0 md:ml-80 w-full">
        
        <header class="mb-8 md:mb-12 flex flex-row justify-between items-center md:items-end gap-4">
            <div>
                <h1 class="text-2xl md:text-4xl font-[900] text-[#111827] uppercase tracking-tighter leading-none">Gestion <span class="text-[#BB1A27]">Réservations</span></h1>
                <p class="hidden md:block text-black font-bold uppercase text-[10px] tracking-[0.4em] mt-2 italic">Suivi des demandes clients VIP</p>
            </div>
            
            <div class="flex items-center gap-3">
                 <div class="hidden lg:block text-[9px] font-black bg-white px-5 py-2.5 rounded-full shadow-sm border border-gray-100 uppercase tracking-widest">
                    Live Status <span class="text-green-500 ml-1 animate-pulse">●</span>
                </div>
                <button id="openSidebar" class="md:hidden bg-[#111827] text-white h-12 w-12 rounded-xl shadow-lg flex items-center justify-center">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </header>

        <section class="search-card p-6 md:p-8 mb-8">
            <form action="{{ route('admin.reservations') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 items-end">
                <div class="flex flex-col gap-2">
                    <label class="text-[9px] font-black uppercase tracking-widest text-gray-400">Nom du Client</label>
                    <input type="text" name="name" value="{{ request('name') }}" placeholder="Rechercher..." class="input-elite">
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-[9px] font-black uppercase tracking-widest text-gray-400">Date de début</label>
                    <input type="date" name="date" value="{{ request('date') }}" class="input-elite">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-[#111827] text-white py-3.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-[#BB1A27] transition-all">
                        Filtrer
                    </button>
                    <a href="{{ route('admin.reservations') }}" class="w-12 bg-gray-100 text-black rounded-xl flex items-center justify-center hover:bg-gray-200 transition-all">
                        <i class="fas fa-sync-alt"></i>
                    </a>
                </div>
            </form>
        </section>

        <section class="table-container">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left min-w-[900px]">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100 text-[9px] md:text-[10px] font-black uppercase text-black">
                            
                            <th class="p-4 md:p-6">Véhicule</th>
                            <th class="p-4 md:p-6">Nom  &  Prénom </th>
                            <th class="p-4 md:p-6">Contact</th>

                            <th class="p-4 md:p-6">Nombre Days</th>

                            <th class="p-4 md:p-6">Période</th>
                            <th class="p-4 md:p-6">Id Permit</th>

                            <th class="p-4 md:p-6">Docs</th>
                            <th class="p-4 md:p-6">Description</th>

                            <th class="p-4 md:p-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
    @forelse($tableData as $row)
    <tr class="hover:bg-gray-50/30 transition-all text-sm">
<td class="p-4 md:p-6">
            <div class="flex items-center gap-3">
                @if($row['car_image'])
                    <div class="w-14 h-10 rounded-lg overflow-hidden border border-gray-100 shadow-sm flex-shrink-0">
                        <img src="{{ asset('uploads/cars/' . $row['car_image']) }}" 
                             class="w-full h-full object-cover">
                    </div>
                @endif
                <div>
                    <span class="text-[11px] font-black  uppercase leading-none block">
                        {{ $row['car_name'] }}
                    </span>
                </div>
            </div>
        </td>
        <td class="p-4 md:p-6">
            <div class="font-bold text-[#111827]">{{ $row['fullname'] }}</div>
            
        </td>
        <td class="p-4 md:p-6">
            <div class="font-bold text-[#111827]">
                {{ $row['phone'] }}
            </div>
            
        </td>
        <td class="p-4 md:p-6">
            <div class="font-bold text-[#BB1A27]">
                {{ $row['days'] }}
            </div>
            
        </td>

        

        <td class="p-4 md:p-6 text-[10px] font-bold text-black uppercase">
            <span class="text-green-500">Du</span> {{ $row['start_date'] }}<br>
            <span class="text-red-500">Au</span> {{ $row['end_date'] }}
        </td>



        <td class="p-4 md:p-6">
            <div class="font-bold text-[#111827]">
                {{ $row['permit'] }}
            </div>
            
        </td>

   <td class="p-4 md:p-6">
    @if(!empty($row['permit_image']))
        <div class="flex items-center gap-3">
            <div onclick="openZoom('{{ asset('storage/' . $row['permit_image']) }}')" 
                 class="group relative w-12 h-8 rounded-lg overflow-hidden border-2 border-gray-100 shadow-sm cursor-pointer hover:border-[#BB1A27] transition-all">
                
                <img src="{{ asset('storage/' . $row['permit_image']) }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform"
                     alt="Permis">
                
                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <i class="fas fa-search-plus text-white text-[10px]"></i>
                </div>
            </div>
            
            <a href="{{ asset('storage/' . $row['permit_image']) }}" download class="text-gray-400 hover:text-[#BB1A27] transition-colors">
                <i class="fas fa-cloud-download-alt"></i>
            </a>
        </div>
    @else
        <span class="text-[9px] font-black text-gray-300 italic uppercase">Aucun Doc</span>
    @endif
</td>
<td class="p-4 md:p-6">
            <div class="font-bold text-[#111827]">
                {{ $row['message'] }}
            </div>
            
        </td>


        <td class="p-4 md:p-6">
                                <div class="flex justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.reservation.validate', $row['id']) }}">
                                        @csrf
                                        <button class="btn-action bg-green-500 text-white w-9 h-9 md:w-auto md:px-4 rounded-lg flex items-center justify-center hover:bg-green-600">
                                            <i class="fas fa-check"></i> <span class="hidden md:inline ml-2 text-[9px] font-black uppercase">Valider</span>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.reservations.cancel', $row['id']) }}" method="POST">
    @csrf 
    @method('DELETE')
    <button onclick="return confirm('Voulez-vous vraiment supprimer cette réservation ?')" 
            class="btn-action bg-[#BB1A27] text-white w-9 h-9 md:w-auto md:px-4 rounded-lg flex items-center justify-center hover:bg-black">
        <i class="fas fa-times"></i> 
        <span class="hidden md:inline ml-2 text-[9px] font-black uppercase">Annuler</span>
    </button>
</form>
                                </div>
                            </td>

       
    </tr>

    @if(session('success'))
    <div id="success-alert" class="fixed top-6 right-6 z-[100] animate-fade-in-down">
        <div class="bg-[#111827] border-l-4 border-green-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 min-w-[300px]">
            <div class="bg-green-500/20 p-2 rounded-full">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Système Elite</p>
                <p class="text-sm font-bold">{{ session('success') }}</p>
            </div>
            <button onclick="document.getElementById('success-alert').remove()" class="ml-auto text-gray-500 hover:text-white transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
@endif
    @empty
    @endforelse
    <div id="imageModal" class="fixed inset-0 z-[100] hidden bg-[#111827]/95 backdrop-blur-md flex items-center justify-center p-4 transition-all duration-300">
    <button onclick="closeZoom()" class="absolute top-6 right-6 w-12 h-12 bg-white/10 hover:bg-[#BB1A27] text-white rounded-full flex items-center justify-center transition-all group">
        <i class="fas fa-times text-xl group-hover:rotate-90 transition-transform"></i>
    </button>
    
    <div class="relative max-w-5xl w-full flex justify-center">
        <img id="modalImg" src="" 
             class="max-w-full max-h-[85vh] rounded-2xl shadow-[0_0_50px_rgba(0,0,0,0.5)] border-4 border-white/5 object-contain scale-95 transition-transform duration-300" 
             alt="Zoom Permis">
    </div>
</div>
</tbody>
                </table>
            </div>
        </section>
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