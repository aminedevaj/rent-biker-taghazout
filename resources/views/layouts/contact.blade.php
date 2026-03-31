<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact - Elite Rent</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #ffffff; color: #1a1a1a; scroll-behavior: smooth; }
        
        /* تأثيرات الـ Header الجديد */
        .hero-contact {
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1920'); /* صورة سيارة فاخرة */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* تحسينات الخانات */
        .contact-input {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .contact-input:focus {
            background: #fff;
            border-color: #BB1A27;
            box-shadow: 0 15px 35px rgba(187, 26, 39, 0.15);
            transform: translateY(-4px);
        }

        .info-card {
            background: #fff;
            border: 1px solid #f1f3f5;
            transition: all 0.5s ease;
        }
        .info-card:hover {
            border-color: #BB1A27;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
            transform: translateY(-5px);
        }

        .icon-box {
            background: linear-gradient(135deg, #BB1A27 0%, #751018 100%);
            box-shadow: 0 10px 25px rgba(187, 26, 39, 0.4);
        }

        .btn-hot {
            background: #000;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            z-index: 1;
        }
        .btn-hot:hover {
            color: #fff;
            box-shadow: 0 20px 40px rgba(187, 26, 39, 0.4);
            transform: translateY(-3px);
        }
        .btn-hot::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: #BB1A27;
            transition: all 0.5s ease;
            z-index: -1;
        }
        .btn-hot:hover::before { left: 0; }

        /* Floating Animation */
        .float-anim { animation: floating 3s ease-in-out infinite; }
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="bg-white">

    @include('components.navbar')
 @include('components.whatsapp')
    <section class="hero-contact pt-52 pb-32 relative flex items-center justify-center">
        <div class="max-w-7xl mx-auto px-6 text-center relative z-10">
            <span class="inline-block px-4 py-1 bg-[#BB1A27] text-white text-[10px] font-black uppercase tracking-[0.4em] mb-6 rounded-full animate-pulse">Available 24/7</span>
            <h1 class="text-6xl md:text-8xl font-black text-white uppercase tracking-tighter leading-none mb-6">
                Elite <span class="text-[#BB1A27]">Connect</span>
            </h1>
            <p class="text-gray-300 max-w-xl mx-auto font-medium text-lg leading-relaxed italic opacity-80">
                L'excellence n'attend pas. Contactez notre conciergerie VIP pour une expérience de conduite inégalée.
            </p>
        </div>
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 text-white/30 text-2xl animate-bounce">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <section class="py-32 px-6 relative overflow-hidden bg-white mt-[-50px] rounded-t-[5rem] z-20">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#BB1A27]/5 blur-[120px] rounded-full"></div>
        
        <div class="max-w-7xl mx-auto relative">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-start">

                <div class="bg-white p-10 md:p-16 rounded-[4rem] shadow-[0_50px_100px_rgba(0,0,0,0.08)] border border-gray-50 relative"
                     x-data="{ sending: false, success: '{{ session('success') ?? '' }}' }">
                    
                    <div class="absolute top-10 right-10 opacity-5 text-8xl font-black italic">VIP</div>

                    <div class="mb-12">
                        <h3 class="text-4xl font-black uppercase tracking-tighter text-gray-900 leading-none">
                            Demande de <br><span class="text-[#BB1A27]">Réservation</span>
                        </h3>
                        <p class="text-gray-400 mt-4 font-medium uppercase text-xs tracking-widest italic">Réponse garantie sous 15 minutes</p>
                    </div>

                    <template x-if="success">
                        <div class="mb-8 p-6 bg-green-50 text-green-700 rounded-3xl border border-green-100 font-bold flex items-center gap-4">
                            <i class="fas fa-check-double text-2xl"></i> <span x-text="success"></span>
                        </div>
                    </template>

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-10" @submit="sending = true">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="relative group">
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-3 ml-2 group-hover:text-[#BB1A27] transition-colors">Nom & Prénom</label>
                                <input type="text" name="name" placeholder="M. Mohamed" required
                                       class="w-full px-8 py-6 rounded-3xl contact-input text-gray-900 font-bold outline-none border-none">
                            </div>
                            <div class="relative group">
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-3 ml-2 group-hover:text-[#BB1A27] transition-colors">Votre Email</label>
                                <input type="email" name="email" placeholder="vip@elite.ma" required
                                       class="w-full px-8 py-6 rounded-3xl contact-input text-gray-900 font-bold outline-none border-none">
                            </div>
                        </div>

                        <div class="relative group">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-3 ml-2 group-hover:text-[#BB1A27] transition-colors">Détails de votre demande</label>
                            <textarea name="message" rows="5" placeholder="Quel modèle vous fait rêver ?" required
                                      class="w-full px-8 py-6 rounded-3xl contact-input text-gray-900 font-bold outline-none border-none resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full btn-hot text-white font-black py-7 rounded-3xl flex items-center justify-center gap-5 text-sm uppercase tracking-[0.4em]"
                                :disabled="sending">
                            <span x-show="!sending">Envoyer au Concierge</span>
                            <span x-show="sending" class="flex items-center gap-3">
                                <i class="fas fa-circle-notch animate-spin"></i> Envoi...
                            </span>
                            
                        </button>
                    </form>
                </div>

                <div class="space-y-10 lg:pt-10">
                    
                    <div class="info-card p-10 rounded-[3rem] flex items-center gap-10 group cursor-default">
                        <div class="icon-box min-w-[85px] h-[85px] rounded-[2rem] flex items-center justify-center text-white text-3xl transition-all duration-500 group-hover:scale-110 group-hover:shadow-[0_20px_40px_rgba(187,26,39,0.3)]">
                            <i class="fas fa-map-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-[0.3em] text-[#BB1A27] mb-2 italic">Elite Station</h4>
                            <p class="text-gray-900 font-black text-2xl tracking-tighter">Meknès, Toulal</p>
                            <p class="text-gray-400 font-medium text-sm mt-1">Maroc, 50000</p>
                        </div>
                    </div>

                    <div class="info-card p-10 rounded-[3rem] flex items-center gap-10 group cursor-default">
                        <div class="icon-box min-w-[85px] h-[85px] rounded-[2rem] flex items-center justify-center text-white text-3xl transition-all duration-500 group-hover:scale-110 group-hover:shadow-[0_20px_40px_rgba(187,26,39,0.3)]">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-[0.3em] text-[#BB1A27] mb-2 italic">VIP Hotline</h4>
                            <p class="text-gray-900 font-black text-2xl tracking-tighter">+212 645 479 698</p>
                            <p class="text-gray-400 font-medium text-sm mt-1">Ligne ouverte 24h/24</p>
                        </div>
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-0 bg-[#25D366]/30 blur-[60px] rounded-[3rem] opacity-0 group-hover:opacity-100 transition-all duration-700"></div>
                        <a href="https://wa.me/+212645479698" target="_blank"
                           class="relative flex items-center justify-between bg-black p-10 rounded-[3rem] text-white transition-all duration-700 hover:bg-[#25D366] hover:-translate-y-3 overflow-hidden group">
                            <div class="flex items-center gap-8 relative z-10">
                                <div class="w-20 h-20 bg-white/5 rounded-3xl flex items-center justify-center border border-white/10 group-hover:bg-white group-hover:border-none transition-all duration-500">
                                    <i class="fab fa-whatsapp text-5xl text-[#25D366] group-hover:text-[#25D366] transition-colors"></i>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black uppercase tracking-[0.4em] text-white/50 group-hover:text-white mb-2">Express Booking</h4>
                                    <p class="font-black text-3xl tracking-tighter">WhatsApp <span class="text-[#25D366] group-hover:text-white transition-colors">VIP</span></p>
                                </div>
                            </div>
                            <div class="relative z-10 w-14 h-14 border border-white/10 rounded-full flex items-center justify-center group-hover:bg-white/20 group-hover:scale-110 transition-all">
                                <i class="fas fa-bolt text-xl text-yellow-400"></i>
                            </div>
                        </a>
                    </div>

                    <div class="p-10 rounded-[3rem] bg-gray-50 border-2 border-dashed border-gray-100 flex items-start gap-8 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-red-600/5 -rotate-45 translate-x-10 translate-y-[-10px] group-hover:bg-red-600/10 transition-all"></div>
                        <div class="mt-2 w-4 h-4 bg-red-600 rounded-full animate-pulse shadow-[0_0_15px_rgba(220,38,38,0.8)]"></div>
                        <div class="relative z-10">
                            <p class="text-gray-900 font-black text-lg uppercase tracking-tight mb-2">Service Ininterrompu</p>
                            <p class="text-gray-500 font-medium text-sm leading-relaxed italic">
                                Notre parc automobile et nos chauffeurs sont prêts à intervenir <span class="text-black font-bold underline decoration-[#BB1A27]">partout au Maroc</span>, à n'importe quelle heure du jour ou de la nuit.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    @include('components.footer')

</body>
</html>