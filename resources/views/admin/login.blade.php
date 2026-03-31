<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Elite Rent</title>
    @vite('resources/css/app.css')
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Montserrat', sans-serif; }

        /* Le fameux bouton Elite (Rouge -> Noir) */
        .btn-elite-admin {
            background: #BB1A27;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-elite-admin::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: #190503;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: -1;
        }

        .btn-elite-admin:hover::before { 
            left: 0; 
        }

        .btn-elite-admin:hover {
            box-shadow: 0 10px 25px rgba(187, 26, 39, 0.2);
            transform: translateY(-2px);
        }

        .input-elite:focus {
            border-color: #BB1A27;
            box-shadow: 0 0 0 2px rgba(187, 26, 39, 0.2);
        }
    </style>
</head>
<body class="text-white flex items-center justify-center min-h-screen bg-[#0b0d12] relative overflow-hidden">
    
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#BB1A27]/10 blur-[120px] rounded-full"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#BB1A27]/5 blur-[120px] rounded-full"></div>

    <div class="bg-[#1a1c24] p-10 rounded-[2.5rem] shadow-2xl max-w-sm w-[90%] border border-white/5 relative z-10">
        
        <div class="flex justify-center mb-8">
            <div class="w-16 h-16 bg-[#BB1A27] rounded-2xl flex items-center justify-center shadow-[0_10px_20px_rgba(187,26,39,0.3)]">
                <i class="fas fa-user-shield text-2xl text-white"></i>
            </div>
        </div>

        <h1 class="text-3xl font-black text-white mb-2 text-center uppercase tracking-tighter">Admin <span class="text-[#BB1A27]">Access</span></h1>
        <p class="text-gray-500 text-center text-xs font-bold uppercase tracking-widest mb-8">Espace Sécurisé Elite Rent</p>

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 text-[11px] p-4 rounded-xl mb-6 font-bold uppercase tracking-wide">
                <ul class="list-none">
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-exclamation-triangle mr-2"></i>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
            @csrf
            <div class="relative group">
                <label for="email" class="block mb-2 text-gray-400 text-[10px] font-black uppercase tracking-widest ml-1 group-focus-within:text-[#BB1A27] transition-colors">Email Address</label>
                <input type="email" name="email" id="email" placeholder="admin@elite.ma"
                    value="{{ old('email') }}"
                    class="w-full px-5 py-4 rounded-2xl bg-[#2a2c34] text-white text-sm border border-transparent outline-none transition-all input-elite" required>
            </div>

            <div class="relative group">
                <label for="password" class="block mb-2 text-gray-400 text-[10px] font-black uppercase tracking-widest ml-1 group-focus-within:text-[#BB1A27] transition-colors">Password</label>
                <input type="password" name="password" id="password" placeholder="••••••••"
                    class="w-full px-5 py-4 rounded-2xl bg-[#2a2c34] text-white text-sm border border-transparent outline-none transition-all input-elite" required>
            </div>

            <button type="submit"
                class="w-full btn-elite-admin text-white font-black py-5 rounded-2xl text-xs uppercase tracking-[0.3em] mt-4">
                <span class="relative z-10">Sign In</span>
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="/" class="text-gray-600 text-[10px] font-black uppercase tracking-widest hover:text-white transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Retour au site
            </a>
        </div>
    </div>
</body>
</html>