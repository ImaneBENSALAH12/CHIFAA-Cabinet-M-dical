<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Medecin;
use App\Models\RendezVous;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ─── Accueil ───────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('pageAccueil');
})->name('home');
Route::get('/service', function () {
    return view('services');
})->name('services');
Route::get('/specialites', function () {
    return view('specialites');
})->name('specialites');
Route::get('/tarifs', function () {
    return view('tarifs');
})->name('tarifs');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/rdv', function () {
    return view('rdv');
})->name('rdv');

Route::get('/admin', function () {
    return view('admin');
})->name('admin');

// ─── Authentification ──────────────────────────────────────────────────────

// Afficher la page (login + choix du rôle)
Route::get('/login', function () {
    $medecins = Medecin::all();
    return view('login', compact('medecins'));
})->name('login');

// Traitement CONNEXION
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        // Redirection selon le rôle stocké dans la table users
        $role = Auth::user()->role ?? 'patient';

        return match($role) {
            'medecin'    => redirect()->route('medecin.dashboard'),
            'secretaire' => redirect()->route('secretaire.dashboard'), // adapter si tu as un dashboard secrétaire
            default      => redirect()->route('patient.dashboard'),
        };
    }

    return back()
        ->withErrors(['email' => 'Ces identifiants ne correspondent pas.'])
        ->withInput($request->only('email', 'role', '_onglet'));
})->name('login.post');

// Afficher la page d'inscription (même vue login, onglet register actif)
Route::get('/register', function () {
    $medecins = Medecin::all();
    return view('login', compact('medecins'));
})->name('register');

// Traitement INSCRIPTION
Route::post('/register', function (Request $request) {
    $request->validate([
        'prenom'                => ['required', 'string', 'max:255'],
        'nom'                   => ['required', 'string', 'max:255'],
        'email'                 => ['required', 'email', 'unique:users,email'],
        'password'              => ['required', 'string', 'min:8', 'confirmed'],
        'role'                  => ['required', 'in:medecin,secretaire,patient'],
    ]);

    $user = \App\Models\User::create([
        'name'     => $request->prenom . ' ' . $request->nom,
        'email'    => $request->email,
        'password' => bcrypt($request->password),
        'role'     => $request->role,
    ]);

    if ($request->role === 'medecin') {
        Medecin::create([
            'nom'        => $request->nom,
            'prenom'     => $request->prenom,
            'email'      => $request->email,
            'specialite' => $request->input('specialite'),
            'telephone'  => $request->input('telephone'),
        ]);
    }

    Auth::login($user);
    $request->session()->regenerate();

    return match($request->role) {
        'medecin'    => redirect()->route('medecin.dashboard'),
        'secretaire' => redirect()->route('secretaire.dashboard'),
        default      => redirect()->route('patient.dashboard'),
    };
})->name('register.post');

// Déconnexion
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');


// ─── Dashboards (protégés) ─────────────────────────────────────────────────
Route::get('/medecin', function () {
    $medecin = Auth::user();
    $patients = Patient::all();
    $rendezVous = RendezVous::all();
    return view('medecin', compact('medecin', 'patients', 'rendezVous'));
})->name('medecin.dashboard')->middleware('auth');

Route::get('/medecin/patients', function () {
    $medecin = Auth::user();
    $patients = Patient::all();
    return view('medecin.patients', compact('medecin', 'patients'));
})->name('medecin.patients')->middleware('auth');

Route::get('/medecin/consultations', function () {
    $medecin = Auth::user();
    $consultations = RendezVous::with(['patient', 'medecin'])->get();
    return view('medecin.consultations', compact('medecin', 'consultations'));
})->name('medecin.consultations')->middleware('auth');

Route::get('/medecin/statistics', function () {
    $medecin = Auth::user();
    $patients = Patient::all();
    $consultations = RendezVous::all();
    $stats = [
        'totalPatients' => $patients->count(),
        'totalConsultations' => $consultations->count(),
    ];
    return view('medecin.statistics', compact('medecin', 'stats'));
})->name('medecin.statistics')->middleware('auth');

Route::get('/secretaire', function () {
    return view('secretaire');
})->name('secretaire.dashboard')->middleware('auth');

Route::get('/patient', function () {
      $patient = Auth::user();
    $medecins = Medecin::all();
    return view('patient', compact('patient', 'medecins'));
})->name('patient.dashboard')->middleware('auth');


// ─── Données ───────────────────────────────────────────────────────────────
Route::get('/patients', function () {
    return view('ListePatient', ['patients' => Patient::all()]);
})->name('patients');

Route::get('/medecins', function () {
    return view('ListeMedecins', ['medecins' => Medecin::all()]);
})->name('medecins');

Route::get('/rendezvous', function () {
    $rdvs = RendezVous::with(['patient', 'medecin'])->get();
    return view('listeRendezVous', ['rdvs' => $rdvs]);
})->name('rendezvous');