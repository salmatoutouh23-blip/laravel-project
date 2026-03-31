<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\MedecinWebController;
use App\Http\Controllers\PatientWebController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AiController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes - TechMedico (MERGED)
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC ROUTES
// ==========================================
Route::get('/', function () {
    return view('welcome');
})->name('index');

Route::get('/search/results', [SearchController::class, 'index'])->name('search.results');
Route::post('/ai/chat', [AiController::class, 'chat'])->name('ai.chat');

// Test
Route::get('/test-medecin', function() {
    return 'TEST MÉDECIN FONCTIONNE !';
});


// ==========================================
// 2. AUTH ROUTES (Login / Register)
// ==========================================
Auth::routes(['verify' => true]);

Route::get('register/{role?}', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])
    ->name('register.role');


// ==========================================
// 3. PROTECTED ROUTES (auth + verified)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {

    // Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // ------------------------------------------
    // ADMIN
    // ------------------------------------------
    Route::get('/admin/dashboard', function () {
        if (Auth::user()->email !== 'admin@techmedico.com') {
            return redirect('/home')->with('error', 'Accès refusé.');
        }
        $users = User::where('email', '!=', 'admin@techmedico.com')
                     ->orderBy('created_at', 'desc')
                     ->get();
        $countTotal   = User::count();
        $countMedecins = User::where('role', 'medecin')->count();
        $countPatients = User::where('role', 'patient')->count();

        return view('admin.dashboard', compact('users', 'countTotal', 'countMedecins', 'countPatients'));
    })->name('admin.dashboard');

    Route::delete('/admin/user/{id}', function ($id) {
        if (Auth::user()->email !== 'admin@techmedico.com') {
            return abort(403);
        }
        User::findOrFail($id)->delete();
        return back()->with('success', 'Utilisateur supprimé avec succès');
    })->name('admin.user.delete');

    // ------------------------------------------
    // PATIENT ROUTES
    // ------------------------------------------
    Route::prefix('patient')->name('patient.')->group(function () {
        Route::get('/dashboard', [PatientWebController::class, 'dashboard'])->name('dashboard');
        Route::get('/medecins', [PatientWebController::class, 'medecins'])->name('medecins');
        Route::get('/medecins/{id}', [PatientWebController::class, 'showMedecin'])->name('medecins.show');

        // Rendez-vous
        Route::get('/mes-rendezvous', [PatientWebController::class, 'mesRendezVous'])->name('rendezvous');
        Route::post('/rendezvous', [PatientWebController::class, 'storeRendezVous'])->name('rendezvous.store');
        Route::delete('/rendezvous/{id}', [PatientWebController::class, 'cancelRendezVous'])->name('rendezvous.cancel');

        // Messages
        Route::get('/messages', [PatientWebController::class, 'messages'])->name('messages');
        Route::get('/messages/{medecinId}', [PatientWebController::class, 'conversation'])->name('messages.conversation');
        Route::post('/messages', [PatientWebController::class, 'sendMessage'])->name('messages.send');

        // Documents
        Route::get('/documents', [PatientWebController::class, 'documents'])->name('documents');
        Route::post('/documents', [PatientWebController::class, 'storeDocument'])->name('documents.store');
        Route::delete('/documents/{id}', [PatientWebController::class, 'destroyDocument'])->name('documents.destroy');

        // Avis
        Route::get('/mes-avis', [PatientWebController::class, 'mesAvis'])->name('avis');
        Route::post('/avis', [PatientWebController::class, 'storeAvis'])->name('avis.store');
        Route::delete('/avis/{id}', [PatientWebController::class, 'destroyAvis'])->name('avis.destroy');
    });

    // ------------------------------------------
    // MÉDECIN ROUTES
    // ------------------------------------------
    Route::prefix('medecin')->name('medecin.')->group(function () {
        Route::get('/dashboard', [MedecinWebController::class, 'dashboard'])->name('dashboard');
        Route::get('/patients', [MedecinWebController::class, 'patients'])->name('patients');
        Route::get('/rendezvous', [MedecinWebController::class, 'rendezvous'])->name('rendezvous');
        Route::put('/rendezvous/{id}/statut', [MedecinWebController::class, 'updateRendezVousStatut'])->name('rendezvous.updateStatut');
        Route::get('/avis', [MedecinWebController::class, 'avis'])->name('avis');
        Route::get('/profil', [MedecinWebController::class, 'profil'])->name('profil');

        // Matériel
        Route::get('/materiels', [MedecinWebController::class, 'materiels'])->name('materiels');
        Route::post('/materiels', [MedecinWebController::class, 'storeMateriel'])->name('materiels.store');
        Route::put('/materiels/{id}', [MedecinWebController::class, 'updateMateriel'])->name('materiels.update');
        Route::delete('/materiels/{id}', [MedecinWebController::class, 'destroyMateriel'])->name('materiels.destroy');

        // Messages
        Route::get('/messages', [MedecinWebController::class, 'messages'])->name('messages');
        Route::get('/messages/{patientId}', [MedecinWebController::class, 'conversation'])->name('messages.conversation');
        Route::post('/messages', [MedecinWebController::class, 'sendMessage'])->name('messages.send');
    });

});

