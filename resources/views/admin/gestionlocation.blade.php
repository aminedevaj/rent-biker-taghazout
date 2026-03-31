<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | Suivi des Locations</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; color: #111827; }
        .sidebar-elite { background: #ffffff; border-right: 1px solid rgba(0,0,0,0.05); box-shadow: 20px 0 40px rgba(0,0,0,0.02); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .nav-link-elite { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); color: #6b7280; font-weight: 700; }
        .nav-link-elite:hover { color: #BB1A27; background: #fdf2f2; transform: translateX(8px); }
        .nav-active { background: #BB1A27 !important; color: white !important; box-shadow: 0 10px 20px rgba(187, 26, 39, 0.2); }
        .text-gradient { background: linear-gradient(to right, #111827, #BB1A27); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="flex min-h-screen">

    <aside id="sidebar" class="sidebar-elite w-80 p-10 flex flex-col fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-500 z-50">
        <div class="mb-16 text-center">
            <h2 class="text-2xl font-black text-[#111827] uppercase tracking-tighter italic">Elite <span class="text-[#BB1A27]">Rent</span></h2>
            <p class="text-[8px] font-black text-black uppercase tracking-[0.5em] mt-2 italic">Administration de la Flotte</p>
        </div>

        <nav class="flex flex-col gap-3 text-[10px] font-black uppercase tracking-[0.2em]">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-layer-group text-lg"></i> Tableau de bord
            </a>
            <a href="{{ route('admin.cars') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-car text-lg"></i> Inventaire Flotte
            </a>
            <a href="{{ route('admin.addcars') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-plus-circle text-lg"></i> Nouveau Véhicule
            </a>
            <a href="{{ route('admin.gestion') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-cog text-lg"></i> Gestion Véhicule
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
            <a href="{{ route('admin.gestionlocation') }}" class="nav-link-elite nav-active flex items-center gap-4 px-6 py-4 rounded-2xl">
                <i class="fas fa-road text-lg"></i> Réservations Validées
            </a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto">
            @csrf
            <button class="w-full py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.25em] flex items-center justify-center gap-3 bg-[#BB1A27] text-white hover:bg-[#111827] transition-all">
                <i class="fas fa-power-off"></i> Déconnexion
            </button>
        </form>
    </aside>

    <main class="flex-1 p-6 md:p-16 ml-0 md:ml-80 bg-[#fbfbfb]">
        
        <header class="flex flex-col xl:flex-row justify-between items-start xl:items-end mb-12 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="h-[1px] w-8 bg-[#BB1A27]"></span>
                    <span class="text-[10px] font-black text-[#BB1A27] uppercase tracking-[0.6em] italic">Logistique & Suivi</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-[900] text-[#111827] uppercase tracking-tighter leading-none">
                    Registre des <br>
                    <span class="text-gradient">Locations Actives</span>
                </h1>
            </div>

            <div class="flex gap-4 w-full md:w-auto">
                <div class="bg-white border border-gray-100 px-8 py-4 rounded-[2rem] shadow-sm flex items-center gap-4">
                    <div class="h-10 w-10 bg-[#fdf2f2] rounded-xl flex items-center justify-center text-[#BB1A27]">
                        <i class="fas fa-car-side text-sm"></i>
                    </div>
                    <div>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">En circulation</p>
                        <p class="text-xl font-black text-[#111827]">{{ count($validatedReservations ?? []) }}</p>
                    </div>
                </div>
            </div>
        </header>

  

        <div class="bg-white rounded-[3rem] p-4 md:p-10 border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-4">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">
                            <th class="px-6 py-2">Véhicule</th>
                            <th class="px-6 py-2">Matricule</th>
                            <th class="px-6 py-2">Client</th>
                            <th class="px-6 py-2">Téléphone</th>
                            <th class="px-6 py-2">Dates</th>
                            <th class="px-6 py-2">Durée</th>
                            <th class="px-6 py-2">ID Permis</th>
                            <th class="px-6 py-2">Document</th>
                            <th class="px-6 py-2 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600">
                        @forelse($validatedReservations ?? [] as $reservation)
                        <tr class="group">
                            @php
                                $carData = is_string($reservation->car) ? json_decode($reservation->car, true) : $reservation->car;
                            @endphp

                            <form id="update-form-{{ $reservation->id }}" method="POST" action="{{ route('admin.validated.update', $reservation->id) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="fullname" value="{{ $reservation->fullname }}">
                                <input type="hidden" name="phone" value="{{ $reservation->phone }}">
                            </form>

                            <td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 rounded-l-[2rem] border-y border-l border-gray-50 transition-colors">
                                <div class="flex flex-col">
                                    <span class="text-[9px] font-black text-[#BB1A27] uppercase tracking-widest italic">{{ $carData['brand'] ?? 'Elite' }}</span>
                                    <span class="text-sm font-[900] text-[#111827] uppercase tracking-tighter">{{ $carData['model'] ?? 'Véhicule' }}</span>
                                </div>
                            </td>

                            <td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 border-y border-gray-50 transition-colors">
                                <span class="font-bold text-black uppercase tracking-tighter">{{ $carData['matriculation'] ?? 'N/A' }}</span>
                            </td>

                          <td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 border-y border-gray-50 transition-colors">
    <div class="flex flex-col">
        <p class="text-[8px] font-black text-gray-400 uppercase leading-none mb-1">Nom Complet</p>
        <input type="text" name="fullname" form="update-form-{{ $reservation->id }}" 
               value="{{ $reservation->fullname }}" 
               class="text-sm font-black text-[#111827] tracking-tighter border-b border-transparent focus:border-[#BB1A27] outline-none bg-transparent transition-all w-full">
    </div>
</td>

<td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 border-y border-gray-50 transition-colors">
    <div class="flex flex-col">
        <p class="text-[8px] font-black text-gray-400 uppercase leading-none mb-1">Contact</p>
        <input type="text" name="phone" form="update-form-{{ $reservation->id }}" 
               value="{{ $reservation->phone }}" 
               class="text-black font-bold italic border-b border-transparent focus:border-[#BB1A27] outline-none bg-transparent transition-all w-full">
    </div>
</td>

                            <td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 border-y border-gray-50 transition-colors">
                                <div class="flex flex-col">
                                    <span class="text-[9px] font-black text-green-600 uppercase mb-1">Du {{ $reservation->start_date }}</span>
                                    <input type="date" name="end_date" form="update-form-{{ $reservation->id }}" value="{{ $reservation->end_date }}" 
                                           class="font-black text-[#111827] border-b border-gray-100 focus:border-[#BB1A27] outline-none bg-transparent transition-all">
                                </div>
                            </td>

                            <td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 border-y border-gray-50 transition-colors">
                                <div class="bg-gray-50 px-3 py-2 rounded-xl border border-gray-100 text-center">
                                    <input type="number" name="days" form="update-form-{{ $reservation->id }}" value="{{ $reservation->days }}" 
                                           class="w-12 text-xl bg-transparent text-center font-black text-[#111827] outline-none">
                                    <p class="text-[8px] font-black text-gray-400 uppercase leading-none">Jours</p>
                                </div>
                            </td>
<td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 border-y border-gray-50 transition-colors">
    <div class="flex flex-col">
        <p class="text-[8px] font-black text-gray-400 uppercase leading-none mb-1">N° Permis</p>
        <input type="text" name="permit" form="update-form-{{ $reservation->id }}" 
               value="{{ $reservation->permit }}" 
               class="font-bold text-[#111827] border-b border-transparent focus:border-[#BB1A27] outline-none bg-transparent transition-all w-full uppercase">
    </div>
</td>

                            <td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 border-y border-gray-50 transition-colors">
                                @if($reservation->permit_image)
                                    <div class="relative group/doc w-24 h-12">
                                        <img src="{{ asset('storage/'.$reservation->permit_image) }}" class="w-full h-full object-cover rounded-xl border border-gray-100 shadow-sm">
                                        <a href="{{ asset('storage/'.$reservation->permit_image) }}" download 
                                           class="absolute inset-0 bg-black/60 rounded-xl flex items-center justify-center opacity-0 group-hover/doc:opacity-100 transition-opacity">
                                            <i class="fas fa-download text-white text-xs"></i>
                                        </a>
                                    </div>
                                @endif
                            </td>

                            <td class="bg-white group-hover:bg-gray-50/50 px-6 py-6 rounded-r-[2rem] border-y border-r border-gray-50 transition-colors text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <button type="submit" form="update-form-{{ $reservation->id }}" 
                                            class="flex items-center gap-2 px-3 py-2 rounded-xl bg-[#111827] text-white hover:bg-[#BB1A27] transition-all shadow-sm">
                                        <i class="fas fa-save text-[10px]"></i>
                                        <span class="text-[9px] font-black uppercase tracking-widest">Enregistrer</span>
                                    </button>

                                    <a target="_blank" href="{{ route('admin.validated.print', $reservation->id) }}" 
                                       class="flex items-center gap-2 px-3 py-2 rounded-xl bg-white border border-gray-100 text-[#111827] hover:bg-gray-50 transition-all shadow-sm">
                                        <i class="fas fa-print text-[10px] text-[#BB1A27]"></i>
                                        <span class="text-[9px] font-black uppercase tracking-widest">PDF</span>
                                    </a>

                                    <form action="{{ route('admin.validated.destroy', $reservation->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer définitivement ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="flex items-center gap-2 px-3 py-2 rounded-xl bg-[#fdf2f2] text-[#BB1A27] hover:bg-[#BB1A27] hover:text-white transition-all shadow-sm">
                                            <i class="fas fa-trash-alt text-[10px]"></i>
                                            <span class="text-[9px] font-black uppercase tracking-widest">Suppr.</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="py-24 text-center">
                                <i class="fas fa-file-invoice text-gray-100 text-6xl mb-4"></i>
                                <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.4em]">Aucun contrat actif</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                @if(session('success'))
    <div role="alert" class="alert-success fixed top-10 right-10 z-[100] bg-[#111827] border-l-4 border-[#BB1A27] text-white p-6 shadow-[20px_20px_0px_0px_rgba(187,26,39,0.2)] flex items-center gap-4 animate-in fade-in slide-in-from-right-10 duration-500">
        <div class="h-10 w-10 bg-[#66ff00] rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-check text-white text-sm"></i>
        </div>
        <div>
            <p class="text-[10px] font-black uppercase tracking-[0.2em] leading-none">Système Elite Rent</p>
            <p class="text-xs font-medium text-gray-400 mt-1 italic">{{ session('success') }}</p>
        </div>
    </div>
@endif
            </div>
        </div>
    </main>

    <script>
    setTimeout(function() {
        // On cherche l'élément qui contient le message de succès
        let alert = document.querySelector('.alert-success') || document.querySelector('[role="alert"]');
        if(alert) {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 5000); // On le supprime du DOM après l'animation
        }
    }, 3000); // 3000ms = 3 secondes
</script>
</body>
</html>