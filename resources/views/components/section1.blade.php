<section class="relative min-h-screen w-full overflow-hidden flex items-center justify-center">

  <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover">
    <source src="{{ asset('videos/vi.mp4') }}" type="video/mp4">
  </video>

  <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/40 to-black/80"></div>

  <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 py-10 flex flex-col items-center justify-center text-center">
    
    <h1 class="text-white text-3xl xs:text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black uppercase tracking-tight leading-[1.1] max-w-5xl">
      Location de voitures <br class="hidden md:block">
      <span class="text-[#BB1A27] italic font-serif">premium au Maroc</span>
    </h1>

    <div class="mt-8 md:mt-12 w-full max-w-6xl">
      <div class="backdrop-blur-xl bg-black/30 border border-white/10 rounded-2xl md:rounded-[2rem] shadow-2xl p-4 sm:p-6 md:p-8">
        
        <form action="{{ route('reservation.choose_car') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 md:gap-4">

          <div class="flex flex-col text-left">
            <label class="text-white/60 text-[10px] uppercase font-bold mb-1 ml-1">Lieu de prise</label>
            <select name="location" class="w-full p-3 md:p-4 rounded-xl bg-white border-none focus:ring-2 focus:ring-[#BB1A27] transition text-gray-800 text-sm font-medium outline-none appearance-none">
              <option value="Aéroport de Tanger (TNG)" selected>Aéroport de Tanger (TNG)</option>
              <option value="Aéroport de Casablanca (CMN)">Aéroport de Casablanca (CMN)</option>
              <option value="Aéroport de Marrakech (RAK)">Aéroport de Marrakech (RAK)</option>
              <option value="Aéroport d'Agadir (AGA)">Aéroport d'Agadir (AGA)</option>
            </select>
          </div>

          <div class="flex flex-col text-left">
            <label class="text-white/60 text-[10px] uppercase font-bold mb-1 ml-1">Date Départ</label>
            <input type="date" name="pickup_date" id="pickup_date" 
                   value="{{ date('Y-m-d') }}"
                   class="w-full p-3 md:p-4 rounded-xl bg-white border-none focus:ring-2 focus:ring-[#BB1A27] transition text-gray-800 text-sm outline-none">
          </div>

          <div class="flex flex-col text-left">
            <label class="text-white/60 text-[10px] uppercase font-bold mb-1 ml-1">Date Retour</label>
            <input type="date" name="return_date" id="return_date" 
                   value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                   class="w-full p-3 md:p-4 rounded-xl bg-white border-none focus:ring-2 focus:ring-[#BB1A27] transition text-gray-800 text-sm outline-none">
          </div>

          <div class="flex flex-col text-left">
            <label class="text-white/60 text-[10px] uppercase font-bold mb-1 ml-1">Heure</label>
            <input type="time" name="pickup_time" value="10:00"
                   class="w-full p-3 md:p-4 rounded-xl bg-white border-none focus:ring-2 focus:ring-[#BB1A27] transition text-gray-800 text-sm outline-none">
          </div>

          <div class="flex flex-col justify-end mt-2 sm:mt-0 sm:col-span-2 lg:col-span-1">
            <button type="submit" class="w-full bg-[#BB1A27] text-white font-bold py-3.5 md:py-4 rounded-xl hover:bg-[#8f121c] shadow-lg shadow-[#BB1A27]/30 transition-all transform active:scale-95 flex items-center justify-center gap-2">
              <span class="uppercase tracking-wider text-sm">Réservez Maintenant</span>
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>
</section>