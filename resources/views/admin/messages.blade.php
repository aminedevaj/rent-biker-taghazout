<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | Conciergerie</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; color: #111827; overflow-x: hidden; }
        
        /* Sidebar Executive Fixes */
        .sidebar-elite { 
            background: #ffffff; 
            border-right: 1px solid rgba(0,0,0,0.05); 
            box-shadow: 20px 0 40px rgba(0,0,0,0.02); 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        .nav-link-elite { transition: all 0.3s ease; color: #6b7280; font-weight: 700; }
        .nav-link-elite:hover { color: #BB1A27; background: #fdf2f2; transform: translateX(8px); }
        .nav-active { background: #BB1A27 !important; color: white !important; box-shadow: 0 10px 20px rgba(187, 26, 39, 0.2); }

        /* Message Card Responsiveness */
        .message-card { 
            background: white; 
            border-radius: 1rem; 
            border: 1px solid #f1f1f1; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.03); 
            overflow: hidden; 
        }
        
        @media (min-width: 768px) {
            .message-card { border-radius: 2rem; }
        }

        .message-content {
            background: #f9fafb;
            border-left: 3px solid #BB1A27;
            padding: 1rem;
            border-radius: 0 1rem 1rem 0;
            font-size: 11px;
            line-height: 1.6;
            color: #4b5563;
            min-width: 200px;
        }

        .btn-delete {
            background: #fdf2f2;
            color: #BB1A27;
            transition: all 0.3s ease;
        }
        .btn-delete:hover { background: #BB1A27; color: white; transform: translateY(-2px); }

        /* Custom Scrollbar for the table container */
        .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }

        #sidebarOverlay { display: none; transition: opacity 0.3s ease; }
        #sidebarOverlay.active { display: block; }
    </style>
</head>
<body class="flex min-h-screen relative bg-[#f8f9fa]">

    <div id="sidebarOverlay" class="fixed inset-0 bg-black/60 z-40 md:hidden backdrop-blur-sm"></div>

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
            <a href="{{ route('admin.reservations') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-calendar-check text-lg"></i> Réservations
            </a>
                 <a href="{{ route('admin.reservationsairport') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
              <i class="fa-sharp fa-solid fa-plane text-lg"></i> Réservations Airport
            </a>
            <a href="{{ route('admin.messages') }}" class="nav-link-elite  nav-active flex items-center gap-4 px-6 py-4 rounded-2xl">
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

    <main class="flex-1 p-4 sm:p-6 md:p-10 lg:p-12 ml-0 md:ml-72 lg:ml-80 w-full transition-all duration-300">
        
        <header class="mb-8 lg:mb-12 flex flex-row justify-between items-center gap-4">
            <div class="max-w-[70%]">
                <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-[900] text-[#111827] uppercase tracking-tighter leading-none">
                    Support <span class="text-[#BB1A27]">Conciergerie</span>
                </h1>
                <p class="hidden sm:block text-black font-bold uppercase text-[8px] lg:text-[10px] tracking-[0.3em] lg:tracking-[0.4em] mt-2 italic">
                    Gestion des demandes clients
                </p>
            </div>
            
            <div class="flex items-center gap-2 sm:gap-4">
                 <div class="hidden sm:flex text-[9px] lg:text-[10px] font-black bg-white px-4 lg:px-6 py-2 lg:py-3 rounded-full shadow-sm border border-gray-100 uppercase tracking-widest whitespace-nowrap">
                    {{ $messages->count() }} Message(s)
                </div>
                <button id="openSidebar" class="md:hidden bg-[#111827] text-white h-10 w-10 sm:h-12 sm:w-12 rounded-xl shadow-lg flex items-center justify-center">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </header>

        <section class="message-card">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left min-w-[900px]">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="p-4 lg:p-6 text-[9px] lg:text-[10px] font-black uppercase text-black w-20">Réf</th>
                            <th class="p-4 lg:p-6 text-[9px] lg:text-[10px] font-black uppercase text-black">Expéditeur</th>
                            <th class="p-4 lg:p-6 text-[9px] lg:text-[10px] font-black uppercase text-black">Contact</th>
                            <th class="p-4 lg:p-6 text-[9px] lg:text-[10px] font-black uppercase text-black">Détails</th>
                            <th class="p-4 lg:p-6 text-[9px] lg:text-[10px] font-black uppercase text-black">Horodatage</th>
                            <th class="p-4 lg:p-6 text-[9px] lg:text-[10px] font-black uppercase text-black text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($messages as $message)
                        <tr class="hover:bg-gray-50/30 transition-all">
                            <td class="p-4 lg:p-6 font-black text-[#BB1A27]">#{{ $message->id }}</td>
                            <td class="p-4 lg:p-6">
                                <div class="font-bold text-[#111827] uppercase text-[11px] lg:text-xs tracking-tight">{{ $message->name }}</div>
                                <div class="text-[8px] lg:text-[9px] font-black text-[#BB1A27] uppercase tracking-widest mt-1">Client VIP</div>
                            </td>
                            <td class="p-4 lg:p-6">
                                <a href="mailto:{{ $message->email }}" class="text-[10px] lg:text-[11px] font-bold text-gray-500 hover:text-[#BB1A27] transition-colors underline decoration-dotted truncate block max-w-[150px]">
                                    {{ $message->email }}
                                </a>
                            </td>
                            <td class="p-4 lg:p-6">
                                <div class="message-content max-w-xs">
                                    {{ $message->message }}
                                </div>
                            </td>
                            <td class="p-4 lg:p-6">
                                <div class="text-[9px] lg:text-[10px] font-black text-[#111827] uppercase tracking-tighter">
                                    {{ $message->created_at->translatedFormat('d M Y') }}
                                    <span class="block text-gray-400 font-bold mt-1 tracking-widest">{{ $message->created_at->format('H:i') }}</span>
                                </div>
                            </td>
                            <td class="p-4 lg:p-6 text-right">
                                <form action="{{ route('admin.contacts.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Archiver ce message ?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete w-8 h-8 lg:w-10 lg:h-10 rounded-lg lg:rounded-xl flex items-center justify-center border border-red-50">
                                        <i class="fas fa-trash-alt text-[10px] lg:text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-16 lg:p-24 text-center opacity-20">
                                <i class="fas fa-envelope-open text-4xl lg:text-6xl mb-4 text-black"></i>
                                <p class="text-[10px] lg:text-sm font-black uppercase tracking-[0.4em]">Boîte de réception vide</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('active');
            // Prevent body scroll when sidebar is open on mobile
            if(overlay.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        }

        openBtn?.addEventListener('click', toggleSidebar);
        closeBtn?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>
</html>