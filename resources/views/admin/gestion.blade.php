<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | Gestion Flotte</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f3f4f6; color: #1f2937; overflow-x: hidden; }
        
        /* Sidebar Responsive */
        .sidebar-elite { 
            background: white; 
            border-right: 1px solid #e5e7eb; 
            box-shadow: 10px 0 30px rgba(0,0,0,0.03); 
            z-index: 100;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-link-elite { transition: all 0.2s; color: #6b7280; font-weight: 700; font-size: 11px; letter-spacing: 0.05em; border-radius: 12px; }
        .nav-link-elite:hover { color: #BB1A27; background: #fff1f2; transform: translateX(5px); }
        .nav-active { background: #BB1A27 !important; color: white !important; box-shadow: 0 10px 15px -3px rgba(187, 26, 39, 0.3); }

        /* Table & Inputs */
        .table-wrapper { background: white; border-radius: 24px; border: 1px solid #e5e7eb; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); }
        .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
        
        .input-table { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 8px 12px; font-size: 12px; transition: all 0.2s; }
        .input-table:focus { background: white; border-color: #BB1A27; outline: none; box-shadow: 0 0 0 3px rgba(187,26,39,0.1); }

        /* Sticky Columns Logic */
        .sticky-id { position: sticky; left: 0; background: white; z-index: 20; border-right: 1px solid #eee; }
        .sticky-actions { position: sticky; right: 0; background: white; z-index: 20; border-left: 1px solid #eee; }
        tr:hover .sticky-id, tr:hover .sticky-actions { background: #fafafa; }

        #sidebarOverlay.active { display: block; }
    </style>
</head>
<body class="flex min-h-screen relative">

    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-[90] hidden md:hidden backdrop-blur-sm"></div>

    <aside id="sidebar" class="sidebar-elite w-80 p-10 flex flex-col fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0">
        <div class="mb-16 text-center">
            <h2 class="text-2xl font-black text-[#111827] uppercase tracking-tighter italic">Elite <span class="text-[#BB1A27]">Rent</span></h2>
            <p class="text-[8px] font-black text-black uppercase tracking-[0.5em] mt-2 italic">Administration de la Flotte</p>
        </div>

        <nav class="flex flex-col gap-3 text-[10px] font-black uppercase tracking-[0.2em]">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4">
                <i class="fas fa-layer-group text-lg"></i> Tableau de bord
            </a>
            <a href="{{ route('admin.cars') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4">
                <i class="fas fa-car text-lg"></i> Inventaire Flotte
            </a>
            <a href="{{ route('admin.addcars') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4">
                <i class="fas fa-plus-circle text-lg"></i> Nouveau Véhicule
            </a>
            <a href="{{ route('admin.gestion') }}" class="nav-link-elite nav-active flex items-center gap-4 px-6 py-4">
                <i class="fas fa-tasks text-lg"></i> Gestion Véhicule
            </a>
            <a href="{{ route('admin.reservations') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4">
                <i class="fas fa-calendar-check text-lg"></i> Réservations
            </a>
                 <a href="{{ route('admin.reservationsairport') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4 rounded-2xl">
              <i class="fa-sharp fa-solid fa-plane text-lg"></i> Réservations Airport
            </a>
            <a href="{{ route('admin.messages') }}" class="nav-link-elite flex items-center gap-4 px-6 py-4">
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

    <main class="flex-1 md:ml-80 p-4 sm:p-6 md:p-10 w-full transition-all duration-300">
        
        <header class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 uppercase tracking-tight">Console de <span class="text-[#BB1A27]">Gestion</span></h1>
                <p class="text-[10px] text-gray-500 font-semibold uppercase tracking-widest mt-1">Mise à jour directe de la flotte</p>
            </div>
            <button id="mobileMenuBtn" class="md:hidden bg-white p-3 rounded-xl shadow-sm border border-gray-200">
                <i class="fas fa-bars text-[#BB1A27]"></i>
            </button>
        </header>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-green-600 text-white text-sm font-bold shadow-lg flex justify-between items-center animate-bounce-short">
                <span><i class="fas fa-check-circle mr-2"></i> {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-white text-xl leading-none">&times;</button>
            </div>
        @endif

        <div class="table-wrapper">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left min-w-[1800px] border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400 sticky-id">ID</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400">Marque & Modèle</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400">Matricule</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400">Catégorie</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400">Technique</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400">Prix / Jour</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400">Paliers de prix</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400">Options</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400">Médias</th>
                            <th class="p-5 text-[10px] font-black uppercase text-gray-400 sticky-actions text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($cars as $car)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-4 sticky-id font-bold text-gray-400 text-xs">#{{ $car->id }}</td>

                            <form action="{{ route('admin.cars.update', $car->id) }}" id="form-update-{{ $car->id }}" method="POST" enctype="multipart/form-data">
                                @csrf @method('PUT')
                                
                                <td class="p-4">
                                    <div class="flex gap-2 w-56">
                                        <input type="text" name="brand" value="{{ $car->brand }}" class="input-table font-bold w-1/2" required>
                                        <input type="text" name="model" value="{{ $car->model }}" class="input-table w-1/2" required>
                                    </div>
                                </td>

                                <td class="p-4">
                                    <input type="text" name="matriculation" value="{{ $car->matriculation }}" class="input-table font-mono text-red-600 font-bold uppercase w-32" required>
                                </td>

                                <td class="p-4">
                                    <select name="category" class="input-table w-32 font-bold">
                                        <option value="Luxe" {{ $car->category == 'Luxe' ? 'selected' : '' }}>Luxe</option>
                                        <option value="SUV" {{ $car->category == 'SUV' ? 'selected' : '' }}>SUV</option>
                                        <option value="Sport" {{ $car->category == 'Sport' ? 'selected' : '' }}>Sport</option>
                                        <option value="Économique" {{ $car->category == 'Économique' ? 'selected' : '' }}>Économique</option>
                                    </select>
                                </td>

                                <td class="p-4">
                                    <div class="flex flex-col gap-2 w-40">
                                        <select name="fuel_type" class="input-table text-[10px] font-bold" required>
                                            <option value="Diesel" {{ $car->fuel_type == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                                            <option value="Essence" {{ $car->fuel_type == 'Essence' ? 'selected' : '' }}>Essence</option>
                                            <option value="Hybride" {{ $car->fuel_type == 'Hybride' ? 'selected' : '' }}>Hybride</option>
                                        </select>
                                        <select name="transmission" class="input-table text-[10px] font-bold" required>
                                            <option value="Automatique" {{ $car->transmission == 'Automatique' ? 'selected' : '' }}>Automatique</option>
                                            <option value="Manuelle" {{ $car->transmission == 'Manuelle' ? 'selected' : '' }}>Manuelle</option>
                                        </select>
                                    </div>
                                </td>

                                <td class="p-4">
                                    <input type="number" name="price_per_day" value="{{ $car->price_per_day }}" class="input-table w-24 font-black text-center">
                                </td>

                                <td class="p-4">
                                    <div class="grid grid-cols-2 gap-2 w-56">
                                        @foreach(['10','20','30','60'] as $days)
                                            <div class="flex flex-col">
                                                <label class="text-[8px] font-black uppercase text-gray-400 ml-1">{{ $days }} Jours</label>
                                                <input type="number" name="price_{{ $days }}_days" value="{{ $car->{'price_'.$days.'_days'} }}" class="input-table py-1">
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="p-4">
                                    <div class="h-32 overflow-y-auto custom-scrollbar bg-gray-50 p-3 rounded-xl border border-gray-100 w-60">
                                        <div class="grid grid-cols-1 gap-1 text-[10px] font-bold">
                                            @php $opts = ['Climatisation', 'GPS', 'Bluetooth', 'Caméra de recul', 'Radar de recul', 'Sièges cuir', 'Apple CarPlay', 'Android Auto']; @endphp
                                            @foreach($opts as $opt)
                                                <label class="flex items-center gap-2 hover:text-[#BB1A27] cursor-pointer">
                                                    <input type="checkbox" name="features[]" value="{{ $opt }}" {{ is_array($car->features) && in_array($opt, $car->features) ? 'checked' : '' }} class="rounded text-[#BB1A27] focus:ring-[#BB1A27]"> {{ $opt }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4">
                                    <div class="flex flex-col gap-3 w-72">
                                        <div class="flex items-center gap-3 bg-gray-50 p-2 rounded-lg border border-gray-200">
                                            <img src="{{ asset('uploads/cars/'.$car->image) }}" class="w-12 h-10 object-cover rounded shadow-sm bg-white">
                                            <input type="file" name="thumbnail" class="text-[9px] w-full">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-[9px] font-black text-gray-400 uppercase">Galerie (+)</label>
                                            <input type="file" name="car_images[]" multiple class="text-[9px]">
                                            <div class="flex flex-wrap gap-1 mt-2">
                                                @if(is_array($car->carimages))
                                                    @foreach($car->carimages as $img)
                                                        <div class="relative group w-10 h-8">
                                                            <img src="{{ asset('uploads/cars/'.$img) }}" class="w-full h-full object-cover rounded border">
                                                            <input type="checkbox" name="delete_images[]" value="{{ $img }}" class="absolute -top-1 -right-1 h-3 w-3 accent-red-600">
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4 sticky-actions">
                                    <div class="flex flex-col gap-2 w-32">
                                        <button type="submit" class="bg-gray-900 text-white py-2.5 px-4 rounded-xl text-[10px] font-black hover:bg-[#BB1A27] transition shadow-lg shadow-gray-200">
                                            <i class="fas fa-save mr-1"></i> MAJ
                                        </button>
                            </form> <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-full bg-red-50 text-red-600 py-2 rounded-xl text-[10px] font-black hover:bg-red-600 hover:text-white transition">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const menuBtn = document.getElementById('mobileMenuBtn');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        menuBtn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>
</html>