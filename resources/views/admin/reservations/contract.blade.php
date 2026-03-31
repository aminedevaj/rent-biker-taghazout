

@section('content')
<h2>Contrat de réservation</h2>

<form action="{{ route('reservation.print', $reservation->id) }}" method="get" target="_blank">
    <!-- Exemple : afficher certaines données modifiables -->
    <div>
        <label>Nom complet :</label>
        <input type="text" name="fullname" value="{{ $reservation->fullname }}">
    </div>

    

    <!-- Bouton pour générer PDF avec modifications -->
    <button type="submit" class="bg-green-500 text-black px-4 py-2 rounded hover:bg-green-400">
        🖨️ Imprimer
    </button>
</form>
@endsection
