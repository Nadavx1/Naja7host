<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProjetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HistoriqueProgressionController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\DomaineController;
use App\Http\Controllers\HebergementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ClientDashboardController;



Route::get('/', function () {
    return view('welcome');
});



Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');


Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth', 'role:admin']);


Route::get('/employe/dashboard', function () {
    return view('employe.dashboard');
})
    ->middleware(['auth', 'role:employe'])
    ->name('employe.dashboard');



Route::get('/projets', [ProjetController::class, 'index'])
    ->middleware(['auth', 'role:admin,employe'])
    ->name('projets.index');


Route::get('/projets/create', [ProjetController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('projets.create');


Route::post('/projets', [ProjetController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('projets.store');


Route::get('/projets/{id}/edit', [ProjetController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('projets.edit');


Route::put('/projets/{id}', [ProjetController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('projets.update');



Route::delete('/projets/{id}', [ProjetController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('projets.destroy');


Route::post(
    '/projets/{id}/valider-etude',
    [ProjetController::class, 'validerEtude']
)
    ->middleware(['auth', 'role:admin'])
    ->name('projets.validerEtude');


Route::post(
    '/projets/{id}/refuser-etude',
    [ProjetController::class, 'refuserEtude']
)
    ->middleware(['auth', 'role:admin'])
    ->name('projets.refuserEtude');

Route::put(
    '/projets/{id}/progression',
    [ProjetController::class, 'updateProgression']
)
    ->middleware(['auth', 'role:admin,employe'])
    ->name('projets.progression');

Route::get(
    '/projets/{id}/historique',
    [HistoriqueProgressionController::class, 'index']
)
    ->middleware(['auth', 'role:admin,employe'])
    ->name('projets.historique');


Route::get(
    '/client/dashboard',
    [ClientDashboardController::class, 'index']
)
    ->middleware(['auth', 'role:client'])
    ->name('client.dashboard');


Route::get('/clients', [ClientController::class, 'index'])
    ->middleware(['auth', 'role:admin,employe'])
    ->name('clients.index');

Route::get('/clients/create', [ClientController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('clients.create');


Route::post('/clients', [ClientController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('clients.store');


Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('clients.edit');


Route::put('/clients/{id}', [ClientController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('clients.update');


Route::delete('/clients/{id}', [ClientController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('clients.destroy');


Route::get('/users', [UserController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('users.index');


Route::get('/users/create', [UserController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('users.create');


Route::post('/users', [UserController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('users.store');

Route::get('/users/{id}/edit', [UserController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('users.edit');


Route::put('/users/{id}', [UserController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('users.update');


Route::delete('/users/{id}', [UserController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('users.destroy');



Route::get('/domaines', [DomaineController::class, 'index'])
    ->name('domaines.index');

Route::get('/domaines/create', [DomaineController::class, 'create'])
    ->name('domaines.create');

Route::post('/domaines', [DomaineController::class, 'store'])
    ->name('domaines.store');

Route::get('/domaines/{id}/edit', [DomaineController::class, 'edit'])
    ->name('domaines.edit');

Route::put('/domaines/{id}', [DomaineController::class, 'update'])
    ->name('domaines.update');

Route::post(
    '/domaines/{id}/renouveler',
    [DomaineController::class, 'renouveler']
)
    ->name('domaines.renouveler');

Route::delete('/domaines/{id}', [DomaineController::class, 'destroy'])
    ->name('domaines.destroy');


Route::get('/hebergements', [HebergementController::class, 'index'])
    ->name('hebergements.index');

Route::get('/hebergements/create', [HebergementController::class, 'create'])
    ->name('hebergements.create');

Route::post('/hebergements', [HebergementController::class, 'store'])
    ->name('hebergements.store');

Route::get('/hebergements/{id}/edit', [HebergementController::class, 'edit'])
    ->name('hebergements.edit');

Route::put('/hebergements/{id}', [HebergementController::class, 'update'])
    ->name('hebergements.update');

Route::post(
    '/hebergements/{id}/suspendre',
    [HebergementController::class, 'suspendre']
)
    ->name('hebergements.suspendre');

Route::post(
    '/hebergements/{id}/activer',
    [HebergementController::class, 'activer']
)
    ->name('hebergements.activer');

Route::delete(
    '/hebergements/{id}',
    [HebergementController::class, 'destroy']
)
    ->name('hebergements.destroy');


Route::get('/notifications', [NotificationController::class, 'index'])
    ->middleware('auth')
    ->name('notifications.index');

Route::get('/notifications/create', [NotificationController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('notifications.create');

Route::post('/notifications', [NotificationController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('notifications.store');

Route::post(
    '/notifications/{id}/lue',
    [NotificationController::class, 'marquerCommeLue']
)
    ->middleware('auth')
    ->name('notifications.lue');


Route::get('/commentaires', [CommentaireController::class, 'index'])
    ->name('commentaires.index');

Route::get('/commentaires/create', [CommentaireController::class, 'create'])
    ->name('commentaires.create');

Route::post('/commentaires', [CommentaireController::class, 'store'])
    ->name('commentaires.store');

Route::get('/commentaires/{id}/edit', [CommentaireController::class, 'edit'])
    ->name('commentaires.edit');

Route::put('/commentaires/{id}', [CommentaireController::class, 'update'])
    ->name('commentaires.update');

Route::delete('/commentaires/{id}', [CommentaireController::class, 'destroy'])
    ->name('commentaires.destroy');