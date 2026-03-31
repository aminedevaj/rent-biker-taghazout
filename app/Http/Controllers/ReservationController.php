<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; // make sure this is at the top
use TCPDF;
use App\Models\Booking; // Mat-nsash hada l-foug
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;

class ReservationController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'days' => 'required|integer|min:1',
            'permit' => 'required|string|max:50',
            'permit_image' => 'required|image|max:5120', // 5MB
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ]);

        // Upload image du permis
        $path = $request->hasFile('permit_image') 
            ? $request->file('permit_image')->store('permits', 'public') 
            : null;

        Reservation::create([
            'car_id' => $request->car_id,
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'days' => $request->days,
            'permit' => $request->permit,
            'permit_image' => $path,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Réservation effectuée avec succès !');
    }

    public function adminIndex(Request $request)
{
    $query = Reservation::query()->with('car');

    if ($request->filled('name')) {
        $query->where('fullname', 'like', '%' . $request->name . '%');
    }

    if ($request->filled('date')) {
        $query->whereDate('created_at', $request->date);
    }

    $reservations = $query->latest()->get();

    $tableHeaders = ['ID', 'Nom & Prénom', 'Téléphone', 'Voiture', 'Jours', 'Permis', 'Number Permis', 'Début', 'Fin', 'Message', 'Créé le'];

    $tableData = $reservations->map(function ($r) {
        return [
            'id'            => $r->id,
            'fullname'      => $r->fullname,
            'phone'         => $r->phone,
            // Hna zdna l-keys li khass l-Blade bach may-t-p-lanch
            'car_name'      => $r->car ? $r->car->brand . ' ' . $r->car->model : 'N/A',
            'car_image'     => $r->car ? $r->car->image : null, 
            'days'          => $r->days,
            'permit_image'  => $r->permit_image,
            'permit' => $r->permit,
            'start_date'    => $r->start_date,
            'end_date'      => $r->end_date,
            'message'       => $r->description,
            'created_at'    => $r->created_at->format('Y-m-d H:i'),
        ];
    });

    return view('admin.reservations', compact('tableHeaders', 'tableData'));
}
public function validateReservation($id)
{
    $reservation = Reservation::findOrFail($id);

    // Move data to reservations_valide table
    \DB::table('reservations_valide')->insert([
        'fullname' => $reservation->fullname,
        'phone' => $reservation->phone,
        'car' => $reservation->car,
        'days' => $reservation->days,
        'permit'=>$reservation->permit,
        'permit_image' => $reservation->permit_image,
        'start_date' => $reservation->start_date,
        'end_date' => $reservation->end_date,
        'message' => $reservation->message,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    

    return redirect()->back()->with('success', 'Réservation validée et enregistrée avec succès !');
}
public function showValidatedReservations()
    {
        // Fetch all validated reservations
        $validatedReservations = DB::table('reservations_valide')->get();

        // Return the Blade view
        return view('admin.gestionlocation', compact('validatedReservations'));
    }
  public function updateValidatedReservation(Request $request, $id)
{
   {
        // Validation des données reçues
        $request->validate([
            'fullname' => 'required|string',
            'phone' => 'required',
            'permit'   => 'required|string', // Ajouté pour le numéro de permis
            'end_date' => 'required|date',
            'days' => 'required|integer|min:1',
        ]);

        // Mise à jour de la table (ajuste le nom de la table si nécessaire)
        DB::table('reservations_valide')->where('id', $id)->update([
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'permit'     => $request->permit, // Ajouté ici aussi
            'end_date' => $request->end_date,
            'days' => $request->days,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Contrat mis à jour avec succès');
    }
}

// public function updateValidated(Request $request, $id)
//     {
//         // Validation des données reçues
//         $request->validate([
//             'fullname' => 'required|string',
//             'phone' => 'required',
//             'end_date' => 'required|date',
//             'days' => 'required|integer|min:1',
//         ]);

//         // Mise à jour de la table (ajuste le nom de la table si nécessaire)
//         DB::table('reservations_valide')->where('id', $id)->update([
//             'fullname' => $request->fullname,
//             'phone' => $request->phone,
//             'end_date' => $request->end_date,
//             'days' => $request->days,
//             'updated_at' => now(),
//         ]);

//         return back()->with('success', 'Contrat mis à jour avec succès');
//     }

public function showContract($id)
{
    $reservation = DB::table('reservations_valide')->where('id', $id)->first();
    if (!$reservation) abort(404);

    return view('admin.reservations.contract', compact('reservation'));
}


public function cancel($id)
{
    $reservation = Reservation::findOrFail($id);
    
    // Supprimer le fichier image du permis du stockage pour ne pas encombrer le serveur
    if ($reservation->permit_image) {
        Storage::disk('public')->delete($reservation->permit_image);
    }

    $reservation->delete();

    return redirect()->back()->with('success', 'La réservation a été annulée et supprimée.');
}
public function destroy($id)
{
    // On cherche d'abord la réservation dans la table des validées
    $reservation = DB::table('reservations_valide')->where('id', $id)->first();

    if ($reservation) {
        // Supprimer l'image du permis si elle existe
        if ($reservation->permit_image) {
            Storage::disk('public')->delete($reservation->permit_image);
        }

        // Supprimer les images d'état du véhicule si elles existent
        if ($reservation->etatvoiture_images) {
            $images = json_decode($reservation->etatvoiture_images, true);
            foreach ($images as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        // Suppression finale en base de données
        DB::table('reservations_valide')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Le contrat de location a été supprimé avec succès.');
    }

    return redirect()->back()->with('error', 'Réservation introuvable.');
}









public function print($id)
{
    // 1. Récupérer la réservation
    $reservation = DB::table('reservations_valide')->where('id', $id)->first();
    if (!$reservation) {
        abort(404, 'Réservation introuvable');
    }

    // 2. Nettoyer le nom pour le fichier (ex: "Amine_Ajouihade")
    $cleanName = str_replace(' ', '_', $reservation->fullname);
    $fileName = 'Contrat_Elite_Rent_' . $cleanName . '.pdf';

    // 3. Créer le PDF
    $pdf = new \TCPDF();
    
    // Supprimer les headers/footers par défaut de TCPDF pour avoir un design propre
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    $pdf->SetMargins(10, 10, 10);
    $pdf->AddPage();
    
    // Définir le titre du document (Meta-donnée lue par l'onglet)
    $pdf->SetTitle($fileName); 
    
    $pdf->SetFont('dejavusans', '', 12);

    // 4. Charger le template HTML
    $html = view('admin.reservations.pdf-template', compact('reservation'))->render();
    $pdf->writeHTML($html, true, false, true, false, '');

    // 5. Sortie : 'I' pour afficher, avec le nom de fichier personnalisé
    return response($pdf->Output($fileName, 'I'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="'.$fileName.'"');
}


public function chooseCar(Request $request)
{
    $location = $request->location;
    $pickup_date = $request->pickup_date;
    $return_date = $request->return_date;
    $pickup_time = $request->pickup_time;

    // مثال: تجيب جميع السيارات (ولا دير filter)
    $cars = Car::all();

    return view('reservations.step2', compact(
        'cars',
        'location',
        'pickup_date',
        'return_date',
        'pickup_time'
    ));
}



public function submit1(Request $request)
{
    // 1. Checky had l-asama' wach homa nichen li f l-form
   $request->validate([
        'car_id'          => 'required|exists:cars,id',
        'fullname'        => 'required|string|max:255',
        'phone'           => 'required|string|max:20',
        'permit'          => 'required|string|max:50',
        'permit_image'    => 'required|image|max:5120',
        'start_date'      => 'required|date',
        'end_date'        => 'required|date',
        'days'            => 'required|integer',
        'pickup_location' => 'required|string',
        'total_price'     => 'required'
    ]);

    $path = $request->file('permit_image')->store('permits', 'public');

    // N-stokiw f l-table l-jdida "bookings"
    Booking::create([
        'car_id'          => $request->car_id,
        'fullname'        => $request->fullname,
        'email'           => $request->email,
        'phone'           => $request->phone,
        'permit'          => $request->permit,
        'permit_image'    => $path,
        'pickup_location' => $request->pickup_location,
        'start_date'      => $request->start_date,
        'end_date'        => $request->end_date,
        'days'            => $request->days,
        'total_price'     => $request->total_price,
        'description'     => $request->description,
    ]);

    // Redirection l-client l-nefs l-page b msg d l-fara7
    return redirect()->back()->with('success', 'Votre réservation a été envoyée ! Un agent vous contactera bientôt.');
}


public function checkout(Request $request)
{
    $car = Car::findOrFail($request->car_id);

    // Pass all needed info explicitly
    return view('components.checkout', [
        'car' => $car,
        'pickup_location' => $request->pickup_location,
        'date_start' => $request->date_start,
        'date_end' => $request->date_end,
        'time' => $request->time,
    ]);
}

public function adminAirportIndex()
{
    // Kanghaytou l-Bookings m3a l-car dyalhom
    $bookings = \App\Models\Booking::with('car')->latest()->get();

    return view('admin.reservations_airport', compact('bookings'));
}

}
