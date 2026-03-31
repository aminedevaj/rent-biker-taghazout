<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>MoumouFrereCar - Nos Engagements</title>
  <link rel="icon" type="image/png" href="{{ asset('images/2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0d12] text-white">

  <!-- Section Présentation -->
  <section class="max-w-6xl mx-auto px-6 py-20 text-center space-y-16">

    <!-- Logo -->
    <div class="flex justify-center mb-16">
      <img src="{{ asset('images/2.png') }}" 
           alt="MoumouFrereCar Logo" 
           class="w-64 sm:w-80 md:w-96 object-contain animate-pulse">
    </div>

    <!-- Grid layout for cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

      <!-- Bloc 1 -->
      <div class="bg-[#1a1c23] p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
        <h2 class="text-3xl sm:text-4xl font-bold text-yellow-400 mb-4 uppercase tracking-wide">
          Location de Voitures de Luxe
        </h2>
        <p class="text-gray-300 text-lg leading-relaxed">
          Découvrez le Maroc avec style grâce à notre flotte exclusive de voitures de luxe.  
          Que ce soit pour un voyage professionnel ou touristique, profitez d’un confort et d’une élégance incomparables à chaque trajet.
        </p>
      </div>

      <!-- Bloc 2 -->
      <div class="bg-[#1a1c23] p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
        <h2 class="text-3xl sm:text-4xl font-bold text-yellow-400 mb-4 uppercase tracking-wide">
          Véhicule Garanti
        </h2>
        <p class="text-gray-300 text-lg leading-relaxed">
          La voiture que vous réservez est exactement celle que vous conduirez.  
          Aucun modèle de remplacement et aucune alternative ne vous seront imposés, pour une expérience totalement transparente.
        </p>
      </div>

      <!-- Bloc 3 -->
      <div class="bg-[#1a1c23] p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
        <h2 class="text-3xl sm:text-4xl font-bold text-yellow-400 mb-4 uppercase tracking-wide">
          Annulation Flexible
        </h2>
        <p class="text-gray-300 text-lg leading-relaxed">
          Planifiez vos voyages en toute sérénité avec notre politique d’annulation gratuite.  
          Changez vos plans facilement sans aucun stress ni frais supplémentaires.
        </p>
      </div>

      <!-- Bloc 4 -->
      <div class="bg-[#1a1c23] p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
        <h2 class="text-3xl sm:text-4xl font-bold text-yellow-400 mb-4 uppercase tracking-wide">
          Assistance 24h/24
        </h2>
        <p class="text-gray-300 text-lg leading-relaxed">
          Notre équipe dédiée est disponible à tout moment pour vous accompagner et résoudre vos soucis sur la route.  
          Profitez d’une location sans interruption ni imprévu.
        </p>
      </div>

      <!-- Bloc 5 -->
      <div class="bg-[#1a1c23] p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
        <h2 class="text-3xl sm:text-4xl font-bold text-yellow-400 mb-4 uppercase tracking-wide">
          Tarifs Compétitifs
        </h2>
        <p class="text-gray-300 text-lg leading-relaxed">
          Louez des voitures de prestige à des prix justes et transparents, sans frais cachés.  
          Profitez d’une expérience haut de gamme tout en respectant votre budget.
        </p>
      </div>

      <!-- Bloc 6 -->
      <div class="bg-[#1a1c23] p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
        <h2 class="text-3xl sm:text-4xl font-bold text-yellow-400 mb-4 uppercase tracking-wide">
          Livraison Partout au Maroc
        </h2>
        <p class="text-gray-300 text-lg leading-relaxed">
          Recevez et retournez votre voiture où vous voulez : à l’aéroport, à votre hôtel ou à toute autre adresse, que vous soyez à Casablanca, Marrakech ou Agadir.  
          Roulez en toute liberté dès votre arrivée.
        </p>
      </div>

    </div>

  </section>

</body>
</html>
