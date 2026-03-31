<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MoumouFrereCar</title>
    @vite('resources/css/app.css')
     <link rel="icon" type="image/png" href="{{ asset('images/2.png') }}">
</head>
<body class="text-white flex h-screen">

    <!-- Sidebar -->
    <aside class="bg-[#1a1c24] w-64 p-6 flex flex-col">
        <h2 class="text-2xl font-bold text-yetext-yellow-400 mb-6">Admin Panel</h2>
        <nav class="flex flex-col gap-3">
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded hover:bg-[#2a2c34] transition">Dashboard</a>
            <a href="{{ route('admin.cars') }}" class="px-3 py-2 rounded hover:bg-[#2a2c34] transition"> Voiture Disponible</a>
              <a href="{{ route('admin.addcars') }}" class="px-3 py-2 rounded hover:bg-[#2a2c34] transition">Ajouter une Voiture</a>
            <a href="{{ route('admin.reservations') }}" class="px-3 py-2 rounded hover:bg-[#2a2c34] transition">Les Reservations</a>
            <a href="{{ route('admin.messages') }}" class="px-3 py-2 rounded hover:bg-[#2a2c34] transition">Message Support</a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="w-full bg-red-600 px-3 py-2 rounded hover:bg-red-700 transition cursor-pointer">
                Déconnexion
            </button>
        </form>
    </aside>
  

    
    

</body>
</html>