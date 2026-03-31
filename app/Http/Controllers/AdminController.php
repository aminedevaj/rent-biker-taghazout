<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use App\Models\Car;
use App\Models\Reservation;
use App\Models\Contact;
use App\Models\Video;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    /* ==============================
       AUTHENTIFICATION ADMIN
    =============================== */

    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Les informations de connexion sont incorrectes.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $totalUsers = User::count();
        $totalCars = Car::count();
        $totalReservations = Reservation::count();
        $availableCars =Car::where('available', 1)->count();
        $unavailableCars = Car::where('available', 0)->count();
        return view('admin.dashboard',compact('totalUsers','totalCars','totalReservations','availableCars','unavailableCars'));
    }

    public function showRegisterForm()
    {
        return view('admin.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('admin')->login($admin);

        return redirect()->route('admin.dashboard');
    }

    /* ==============================
       GESTION DES UTILISATEURS
    =============================== */

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    /* ==============================
       GESTION DES VOITURES
    =============================== */

    public function addcars()
    {
        $cars = Car::latest()->get();
        return view('admin.addcars', compact('cars'));
    }

    public function updateAvailability(Request $request)
    {
        $selected = $request->input('selected_cars', []);

        // Mettre toutes les voitures indisponibles
        Car::query()->update(['available' => 0]);

        // Mettre les sélectionnées disponibles
        Car::whereIn('id', $selected)->update(['available' => 1]);

        return redirect()->back()->with('success', 'Disponibilité mise à jour !');
    }

   public function storeCar(Request $request)
{
    $request->validate([
        'model' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'brand' => 'required|string|max:255',
        'matriculation' => 'required|string|max:255',
        'fuel_type' => 'required|string|max:255',
        'transmission' => 'required|string|max:255',
        'price_per_day' => 'nullable|numeric',
        'price_10_days' => 'nullable|numeric',
        'price_20_days' => 'nullable|numeric',
        'price_30_days' => 'nullable|numeric',
        'price_60_days' => 'nullable|numeric',
        'features' => 'nullable|array',
        'carimages.*' => 'image|max:4096',
'image' => 'required|image|max:4096',
    ]);

    // Créer dossier si inexistant
    if (!file_exists(public_path('uploads/cars'))) {
        mkdir(public_path('uploads/cars'), 0755, true);
    }

    // Upload thumbnail
    $thumbnailName = time().'_'.$request->file('image')->getClientOriginalName();
    $request->file('image')->move(public_path('uploads/cars'), $thumbnailName);

    // Upload multi-images
    $images = [];
    if($request->hasFile('carimages')){
        foreach($request->file('carimages') as $img){
            $filename = time().'_'.uniqid().'_'.$img->getClientOriginalName();
            $img->move(public_path('uploads/cars'), $filename);
            $images[] = $filename;
        }
    }

    // Save Car
    Car::create([
        'model' => $request->model,
        'category' => $request->category,
        'brand' => $request->brand,
        'matriculation' => $request->matriculation,
        'fuel_type' => $request->fuel_type,
        'transmission' => $request->transmission,
        'price_per_day' => $request->price_per_day,
        'price_10_days' => $request->price_10_days,
        'price_20_days' => $request->price_20_days,
        'price_30_days' => $request->price_30_days,
        'price_60_days' => $request->price_60_days,
        'features' => $request->features ?? [],
        'image' => $thumbnailName,
        'carimages' => $images, // <--- save array JSON
    ]);

    return redirect()->route('admin.addcars')->with('success', 'Voiture ajoutée avec succès 🚗✅');
}


    public function cars()
    {
        $cars = Car::latest()->get();
        return view('admin.cars', compact('cars'));
    }

    public function gestion()
    {
        $cars = Car::all();
        return view('admin.gestion', compact('cars'));
    }

public function updateCar(Request $request, $id)
{
    $car = Car::findOrFail($id);

    // 1. Validation adaptée
    $request->validate([
        'brand' => 'required|string|max:255',
        'model' => 'required|string|max:255',
        'matriculation' => 'required|string|max:50',
        'category' => 'nullable|string|max:100',
        'fuel_type' => 'nullable|string|max:50',
        'transmission' => 'nullable|string|max:50',
        'price_per_day' => 'nullable|numeric',
        'price_10_days' => 'nullable|numeric',
        'price_20_days' => 'nullable|numeric',
        'price_30_days' => 'nullable|numeric',
        'price_60_days' => 'nullable|numeric',
        'features' => 'nullable|array', // Changé en array pour correspondre aux checkboxes
        'thumbnail' => 'nullable|image|max:4096',
        'car_images.*' => 'nullable|image|max:4096',
        'delete_images' => 'nullable|array',
    ]);

    // 2. Mise à jour des champs texte
    $car->brand = $request->brand;
    $car->model = $request->model;
    $car->matriculation = $request->matriculation;
    $car->category = $request->category;
    $car->fuel_type = $request->fuel_type;
    $car->transmission = $request->transmission;
    $car->price_per_day = $request->price_per_day;
    $car->price_10_days = $request->price_10_days;
    $car->price_20_days = $request->price_20_days;
    $car->price_30_days = $request->price_30_days;
    $car->price_60_days = $request->price_60_days;
    
    // Gestion des features (Conversion en array ou JSON selon votre Model)
    $car->features = $request->features ?? []; 

    // 3. Update thumbnail (Image principale)
    if ($request->hasFile('thumbnail')) {
        if ($car->image && file_exists(public_path('uploads/cars/'.$car->image))) {
            unlink(public_path('uploads/cars/'.$car->image));
        }
        $thumbnailName = time().'_'.$request->file('thumbnail')->getClientOriginalName();
        $request->file('thumbnail')->move(public_path('uploads/cars'), $thumbnailName);
        $car->image = $thumbnailName;
    }

    // 4. Gestion de la Galerie (Suppression + Ajout)
    $currentImages = is_array($car->carimages) ? $car->carimages : [];

    // Suppression des images cochées
    if ($request->has('delete_images')) {
        foreach ($request->delete_images as $delImg) {
            $path = public_path('uploads/cars/'.$delImg);
            if (file_exists($path)) unlink($path);
            $currentImages = array_filter($currentImages, fn($i) => $i !== $delImg);
        }
    }

    // Ajout des nouvelles images de galerie
    if ($request->hasFile('car_images')) {
        foreach ($request->file('car_images') as $img) {
            $filename = time().'_'.uniqid().'_'.$img->getClientOriginalName();
            $img->move(public_path('uploads/cars'), $filename);
            $currentImages[] = $filename;
        }
    }

    $car->carimages = array_values($currentImages); // Réindexer le tableau
    $car->save();

    return redirect()->back()->with('success', 'Voiture mise à jour avec succès ✅');
}

    public function destroyCar($id)
    {
        $car = Car::findOrFail($id);
        $car->delete();

        return redirect()->route('admin.gestion')->with('success', 'Voiture supprimée avec succès 🗑️');
    }

    /* ==============================
       GESTION DES RÉSERVATIONS
    =============================== */

 public function reservations()
{
    // 1. Eager Loading bach tjib l-car data m3a l-reservation
    $reservations = Reservation::with('car')->orderBy('created_at', 'desc')->get();

    // 2. Mapping b l-keys (Associative Array) bach l-Blade may-t-p-lanch
    $tableData = $reservations->map(function($res) {
        return [
            'id'           => $res->id,
            'fullname'     => $res->fullname,
            'phone'        => $res->phone,
            // Hna l-farq: optional() k-thmik ila kant chi car_id fiha NULL
            'car_name'     => $res->car ? ($res->car->brand . ' ' . $res->car->model) : 'Véhicule N/A',
            'car_image'    => $res->car ? $res->car->image : null, // Key: car_image
            'start_date'   => $res->start_date,
            'end_date'     => $res->end_date,
            'permit_image' => $res->permit_image,
            'days'         => $res->days,
        ];
    });

    return view('admin.reservations', compact('tableData', 'reservations'));
}
    /* ==============================
       GESTION DES MESSAGES DE SUPPORT
    =============================== */

    public function messages()

    {
        $messages = Contact::latest()->get();
        return view('admin.messages',compact('messages'));
    }
    public function gestionlocation()
    {
        return view('admin.gestionlocation',);
    }

     public function showAddVideo() {
        $videos = Video::all(); // jib tous les vidéos
        return view('admin.addvideo', compact('videos'));
    }

    // Store Video
    public function storeVideo(Request $request) {
        $request->validate([
            'video' => 'required|mimes:mp4,mov,avi|max:102400', // max 20MB
        ]);

        $videoName = time().'_'.$request->video->getClientOriginalName();
        $request->video->move(public_path('uploads/videos'), $videoName);

        Video::create([
            'video' => $videoName,
        ]);

        return redirect()->route('admin.addvideo')->with('success', 'Vidéo ajoutée avec succès!');
    }
      public function deleteVideo($id)
    {
        $video = Video::findOrFail($id);

        // delete file men public/uploads/videos
        if(file_exists(public_path('uploads/videos/'.$video->video))){
            unlink(public_path('uploads/videos/'.$video->video));
        }

        $video->delete();

        return redirect()->route('admin.addvideo')->with('success', 'Vidéo supprimée avec succès!');
    }

    /* ==============================
   DELETE RÉSERVATION
============================== */
public function destroyReservation($id)
{
    $reservation = Reservation::findOrFail($id);
    $reservation->delete();

    return redirect()->back()->with('success', 'Réservation supprimée avec succès ✅');
}


public function updateEtatVoiture(Request $request, $id)
{
    $request->validate([
        'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    $reservation = Reservation::findOrFail($id);

    // Créer dossier si inexistant
    $uploadPath = public_path('uploads/etatvoitures');
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }

    $uploadedImages = [];

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $filename = time().'_'.uniqid().'_'.$file->getClientOriginalName();
            $file->move($uploadPath, $filename);
            $uploadedImages[] = $filename;
        }
    }

    // Merge anciennes et nouvelles images
    $oldImages = $reservation->etatvoiture_images ?? [];
    $reservation->etatvoiture_images = array_merge($oldImages, $uploadedImages);
    $reservation->save();

    return redirect()->back()->with('success', 'Images ajoutées avec succès !');
}


}
