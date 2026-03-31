<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Elite Rent</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background: #fbfbfb; }

        .card-premium {
            background: white;
            border-radius: 1.5rem;
            border: 1px solid #f1f1f1;
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .input-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #111827;
            margin-bottom: 0.5rem;
            letter-spacing: 0.05em;
        }

        .input-premium {
            width: 100%;
            padding: 1rem;
            background: #f9fafb;
            border: 2px solid #f3f4f6;
            border-radius: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .input-premium:focus {
            outline: none;
            border-color: #BB1A27;
            background: white;
            box-shadow: 0 0 0 4px rgba(187, 26, 39, 0.1);
        }

        .input-readonly {
            background: #f3f4f6;
            cursor: not-allowed;
            color: #6b7280;
        }

        .price-highlight { color: #BB1A27; font-weight: 900; }
    </style>
</head>

<body class="bg-gray-50/50">

<div class="max-w-7xl mx-auto px-4 py-12 md:py-20">

    <header class="text-center mb-16">
        <h1 class="text-3xl md:text-5xl font-black text-gray-900 uppercase tracking-tight">
            Finaliser <span class="text-[#BB1A27]">votre réservation</span>
        </h1>
        <div class="w-20 h-1.5 bg-[#BB1A27] mx-auto mt-6 rounded-full"></div>
    </header>

    @if ($errors->any())
        <div class="max-w-4xl mx-auto mb-8 bg-red-50 border-l-4 border-red-500 p-4 rounded-xl shadow-sm">
            <div class="flex items-center mb-2">
                <i class="fa-solid fa-circle-exclamation text-red-500 mr-2"></i>
                <span class="text-red-800 font-bold uppercase text-sm">Erreur de validation</span>
            </div>
            <ul class="list-disc list-inside text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reservation.storefinal') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @php
            use Carbon\Carbon;
            $days = Carbon::parse($date_start)->diffInDays(Carbon::parse($date_end)) ?: 1;
            $totalPrice = $car->price_per_day * $days;
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <div class="lg:col-span-8 space-y-8">

                <div class="card-premium p-8">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 bg-gray-900 text-white rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <h2 class="text-xl font-black uppercase italic">Informations Client</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="input-group">
                            <label>Nom complet</label>
                            <input type="text" name="fullname" value="{{ old('fullname') }}" placeholder="Ex: Ahmed Alaoui" class="input-premium" required>
                        </div>
                        <div class="input-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="ahmed@mail.com" class="input-premium" required>
                        </div>
                        <div class="input-group">
                            <label>Téléphone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+212 6..." class="input-premium" required>
                        </div>
                        <div class="input-group">
                            <label>Ville</label>
                            <input type="text" name="city" value="{{ old('city') }}" placeholder="Ex: Casablanca" class="input-premium">
                        </div>
                        <div class="input-group">
                            <label>Numéro de permis</label>
                            <input type="text" name="permit" value="{{ old('permit') }}" placeholder="Ex: AA123456" class="input-premium" required>
                        </div>
                        <div class="input-group">
                            <label>Image du permis (Scan/Photo)</label>
                            <input type="file" name="permit_image" class="input-premium" accept="image/*" required>
                        </div>
                    </div>
                </div>

                <div class="card-premium p-8">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 bg-gray-900 text-white rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h2 class="text-xl font-black uppercase italic">Détails du trajet</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="input-group">
                            <label>Lieu de récupération</label>
                            <input type="text" value="{{ $pickup_location }}" class="input-premium input-readonly" readonly>
                        </div>
                        <div class="input-group">
                            <label>Heure</label>
                            <input type="text" value="{{ $time }}" class="input-premium input-readonly" readonly>
                        </div>
                        <div class="input-group">
                            <label>Date de début</label>
                            <input type="text" value="{{ $date_start }}" class="input-premium input-readonly" readonly>
                        </div>
                        <div class="input-group">
                            <label>Date de fin</label>
                            <input type="text" value="{{ $date_end }}" class="input-premium input-readonly" readonly>
                        </div>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-4">
                <div class="sticky top-8 space-y-6">

                    <div class="card-premium overflow-hidden">
                        <div class="bg-gray-900 p-4 text-center">
                            <span class="text-white text-xs font-black tracking-widest uppercase">Résumé de la commande</span>
                        </div>

                        <div class="p-8">
                            <div class="text-center mb-6">
                                <img src="{{ asset('uploads/cars/'.$car->image) }}" class="h-28 mx-auto mb-4 object-contain drop-shadow-lg">
                                <h3 class="text-xl font-black uppercase italic">{{ $car->brand }} {{ $car->model }}</h3>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-tighter">{{ $car->category }}</span>
                            </div>

                            <hr class="border-dashed border-gray-200 mb-6">

                            <div class="space-y-4 mb-8">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500 font-medium italic">Tarif journalier</span>
                                    <span class="font-bold">{{ $car->price_per_day }} DH</span>
                                </div>
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500 font-medium italic">Durée</span>
                                    <span class="bg-gray-100 px-3 py-1 rounded-lg font-bold">{{ $days }} Jours</span>
                                </div>
                                <div class="flex justify-between items-center text-sm border-t border-gray-100 pt-4">
                                    <span class="text-gray-900 font-black italic">TOTAL</span>
                                    <span class="font-black price-highlight text-xl">{{ $totalPrice }} DH</span>
                                </div>
                            </div>

                        </div>
                    </div>

                 @if(session('success'))
<div id="success-alert" class="max-w-4xl mx-auto mb-8 bg-green-50 border-l-4 border-green-500 p-6 rounded-xl shadow-md flex items-center gap-4">
    <div class="w-12 h-12 bg-green-500 text-white rounded-full flex items-center justify-center shrink-0">
        <i class="fa-solid fa-check text-xl"></i>
    </div>
    <div>
        <h3 class="text-green-900 font-black uppercase text-sm italic">Félicitations !</h3>
        <p class="text-green-700 font-medium">{{ session('success') }}</p>
    </div>
</div>

<script>
    // نختفي alert بعد 5 ثواني
    setTimeout(() => {
        const alert = document.getElementById('success-alert');
        if(alert) {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 5000); // نحيدو العنصر من DOM بعد الفيد
        }
    }, 5000);
</script>
@endif
                    <button type="submit" class="w-full bg-gray-900 hover:bg-[#BB1A27] text-white py-5 rounded-2xl font-black text-sm tracking-widest transition-all duration-300 transform hover:-translate-y-1 shadow-xl flex items-center justify-center gap-3">
                        CONFIRMER & RÉSERVER
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </button>
                    <a href="/" class="w-full bg-gray-900 hover:bg-[#BB1A27] text-white py-5 rounded-2xl font-black text-sm tracking-widest transition-all duration-300 transform hover:-translate-y-1 shadow-xl flex items-center justify-center gap-3">
                        <i class="fa-solid fa-arrow-left-long"></i>
                      Retour au Site
                    </a>

                    <p class="text-center text-[10px] text-gray-400 uppercase font-bold tracking-tight">
                        Paiement sécurisé • Annulation gratuite 24h avant
                    </p>

                </div>
            </div>

        </div>

        <input type="hidden" name="car_id" value="{{ $car->id }}">
        <input type="hidden" name="pickup_location" value="{{ $pickup_location }}">
        <input type="hidden" name="start_date" value="{{ $date_start }}">
        <input type="hidden" name="end_date" value="{{ $date_end }}">
        <input type="hidden" name="days" value="{{ $days }}">
        <input type="hidden" name="total_price" value="{{ $totalPrice }}">
        <input type="hidden" name="description" value="Réservation Elite Rent - Site Web">

    </form>
</div>

</body>
</html>