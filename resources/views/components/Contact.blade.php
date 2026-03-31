<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - MoumouFrereCar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/2.png') }}">
   
     @vite('resources/css/app.css')
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="text-white bg-[#0b0d12]">

   

    {{-- Contact Section --}}
     <section class="py-24 px-4 text-white">
        <div class="max-w-7xl mx-auto">
            <!-- Titre principal -->
            <h2 class="text-4xl md:text-5xl font-bold text-yellow-400 mb-12 text-center">Contactez-nous</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

                <!-- Formulaire de contact -->
                <div class="bg-[#1a1c24] p-8 rounded-3xl shadow-lg"
                     x-data="{ sending: false, success: '{{ session('success') ?? '' }}' }">

                    <!-- Success Message -->
                    <template x-if="success">
                        <div class="mb-4 p-4 bg-green-500 text-white rounded-lg" x-text="success"></div>
                    </template>

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6"
                          @submit.prevent="sending = true; $el.submit()">
                        @csrf
                        <div class="mb-6">
                            <label for="name" class="block mb-2 font-semibold">Nom</label>
                            <input type="text" id="name" name="name" placeholder="Votre nom" required
                                   class="w-full px-4 py-3 rounded-lg bg-[#2a2c34] text-white focus:outline-none focus:ring-2 focus:ring-[#DAA964]">
                        </div>
                        <div class="mb-6">
                            <label for="email" class="block mb-2 font-semibold">Email</label>
                            <input type="email" id="email" name="email" placeholder="Votre email" required
                                   class="w-full px-4 py-3 rounded-lg bg-[#2a2c34] text-white focus:outline-none focus:ring-2 focus:ring-[#DAA964]">
                        </div>
                        <div class="mb-6">
                            <label for="message" class="block mb-2 font-semibold">Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Votre message" required
                                      class="w-full px-4 py-3 rounded-lg bg-[#2a2c34] text-white focus:outline-none focus:ring-2 focus:ring-[#DAA964]"></textarea>
                        </div>
                        <button type="submit"
                                class="w-full bg-yellow-400 text-[#0b0d12] font-bold px-6 py-3 rounded-xl hover:bg-yellow-600 transition flex items-center justify-center"
                                :disabled="sending">
                            <span x-show="!sending">Envoyer</span>
                            <span x-show="sending" class="flex items-center">
                                <svg class="animate-spin h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                </svg>
                                Envoi...
                            </span>
                        </button>
                    </form>
                </div>

                <!-- Informations de contact -->
                <div class="space-y-8">
                    <!-- Coordonnées -->
                    <div class="bg-[#1a1c24] p-6 rounded-3xl shadow-lg">
                        <h3 class="text-2xl font-semibold text-yellow-400 mb-4">Nos Coordonnées</h3>
                        <p class="text-gray-300 text-lg">
                            📍 Adresse : Maroc, Meknès, Toulal <br>
                            ✉️ Email : contact@moumoufrerecar.ma<br>
                            📞 Téléphone : +212-645-479-698
                        </p>
                    </div>

                    <!-- Horaires -->
                    <div class="bg-[#1a1c24] p-6 rounded-3xl shadow-lg">
                        <h3 class="text-2xl font-semibold text-yellow-400 mb-4">Horaires d'ouverture</h3>
                        <p class="text-gray-300 text-lg">
                            Lundi - Dimanche : 24h/24, 7j/7
                        </p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- WhatsApp -->
    <div class="bg-[#1a1c24] p-6 rounded-3xl shadow-lg text-center">
        <h3 class="text-2xl font-semibold text-yellow-400 mb-4">Chat WhatsApp</h3>
        <a href="https://wa.me/+212645479698" target="_blank"
         class="inline-block bg-gradient-to-r from-green-500 via-green-500 to-green-500 text-white font-bold px-6 py-3 rounded-xl hover:opacity-90 transition text-lg">
            Envoyez un message
        </a>
    </div>

    <!-- Instagram -->
    <div class="bg-[#1a1c24] p-6 rounded-3xl shadow-lg text-center">
        <h3 class="text-2xl font-semibold text-yellow-400 mb-4">Visitez Instagram</h3>
        <a href="https://www.instagram.com/moumoufrerecar/" target="_blank"
           class="inline-block bg-gradient-to-r from-purple-500 via-pink-500 to-yellow-500 text-white font-bold px-6 py-3 rounded-xl hover:opacity-90 transition text-lg">
           Voir Instagram
        </a>
    </div>

    <!-- TikTok -->
    <div class="bg-[#1a1c24] p-6 rounded-3xl shadow-lg text-center">
        <h3 class="text-2xl font-semibold text-yellow-400 mb-4">Visitez TikTok</h3>
        <a href="https://www.tiktok.com/@azizmoumouaziz" target="_blank"
           class="inline-block bg-gradient-to-r from-black via-black to-white-500 text-white font-bold px-6 py-3 rounded-xl hover:opacity-90 transition text-lg">
            Voir <br> TikTok
        </a>
    </div>

</div>


              
                 
                    </div>
                </div>

            </div>
        </div>



        



<!-- Google Maps -->
<div class="mt-16">
    <h3 class="text-3xl font-bold text-yellow-400 mb-6 text-center">Localisation</h3>

    <div class="rounded-3xl overflow-hidden shadow-2xl border-2 border-[#1a1c24] max-w-7xl mx-auto">
        <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d414.0596820663439!2d-5.5992256450137114!3d33.87735529706485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda05b0071ff53e7%3A0xfb5df0075f4f049b!2sMoumoufrerecar!5e0!3m2!1sen!2sma!4v1763727048035!5m2!1sen!2sma"
            width="100%" 
            height="400" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

    </section>


</body>
</html>
