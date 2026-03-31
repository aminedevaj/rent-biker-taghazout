<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register - MoumouFrereCar</title>
    @vite('resources/css/app.css')
</head>
<body class="text-white flex items-center justify-center min-h-screen bg-[#0b0d12]">
    <div class="bg-[#1a1c24] p-8 rounded-2xl shadow-xl max-w-sm w-[80%]">
        <h1 class="text-2xl font-bold text-yetext-yellow-400 mb-6 text-center">Créer un Admin</h1>

        @if ($errors->any())
            <div class="bg-red-500 text-white text-sm p-2 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.register.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block mb-1 text-gray-300 text-sm">Nom</label>
                <input type="text" name="name" id="name" placeholder="Votre nom"
                    value="{{ old('name') }}"
                    class="w-full px-3 py-2 rounded-lg bg-[#2a2c34] text-white text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#DAA964] focus:ring-offset-1 transition" required>
            </div>

            <div>
                <label for="email" class="block mb-1 text-gray-300 text-sm">Email</label>
                <input type="email" name="email" id="email" placeholder="Votre email"
                    value="{{ old('email') }}"
                    class="w-full px-3 py-2 rounded-lg bg-[#2a2c34] text-white text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#DAA964] focus:ring-offset-1 transition" required>
            </div>

            <div>
                <label for="password" class="block mb-1 text-gray-300 text-sm">Mot de passe</label>
                <input type="password" name="password" id="password" placeholder="Votre mot de passe"
                    class="w-full px-3 py-2 rounded-lg bg-[#2a2c34] text-white text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#DAA964] focus:ring-offset-1 transition" required>
            </div>

            <div>
                <label for="password_confirmation" class="block mb-1 text-gray-300 text-sm">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirmez le mot de passe"
                    class="w-full px-3 py-2 rounded-lg bg-[#2a2c34] text-white text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#DAA964] focus:ring-offset-1 transition" required>
            </div>

            <button type="submit"
                class="w-full bg-[#DAA964] text-[#0b0d12] font-bold py-2 rounded-lg hover:bg-yellow-600 transition text-sm">
                Créer un Admin
            </button>
        </form>
    </div>
</body>
</html>
