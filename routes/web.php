<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PmeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\VisitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/recherche', [HomeController::class, 'search'])->name('recherche');
Route::get('/pme/{pme}', [PmeController::class, 'show'])->name('pme.show');
Route::get('/comment-ca-marche', fn () => view('comment-ca-marche'))->name('comment');
Route::get('/charte', fn () => view('charte'))->name('charte');

/*
|--------------------------------------------------------------------------
| Authentification
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/inscription/client', [AuthController::class, 'registerClient'])->name('register.client');
    Route::post('/inscription/pme', [AuthController::class, 'registerPme'])->name('register.pme');

    Route::get('/connexion', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.submit');

    // Récupération de mot de passe (mécanisme natif Laravel)
    Route::get('/mot-de-passe-oublie', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/mot-de-passe-oublie', [PasswordResetController::class, 'sendResetCode'])->name('password.email');
    Route::get('/verification-code', [PasswordResetController::class, 'showVerifyCodeForm'])->name('password.verify');
    Route::post('/verification-code', [PasswordResetController::class, 'verifyResetCode'])->name('password.verify.post');
    Route::get('/reinitialiser-mot-de-passe', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reinitialiser-mot-de-passe', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/tout-marquer-lu', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    Route::get('/notifications/{id}/ouvrir', [NotificationController::class, 'readAndRedirect'])->name('notifications.readAndRedirect');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/mark-read', [AdminController::class, 'markNotificationsRead'])->name('notifications.markRead');
    Route::post('/signalements', [ReportController::class, 'store'])->name('reports.store');
});

/*
|--------------------------------------------------------------------------
| Espace CLIENT (authentifié + non suspendu)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'suspended'])->group(function () {
    Route::get('/dashboard-client', [DashboardController::class, 'client'])->name('dashboard.client');
    Route::get('/dashboard-client/profil', [DashboardController::class, 'profilePage'])->name('client.profile');
    Route::put('/dashboard-client/profil', [DashboardController::class, 'updateProfile'])->name('client.profile.update');
    Route::put('/dashboard-client/mot-de-passe', [DashboardController::class, 'updatePassword'])->name('client.password.update');

    // Demandes de service côté client
    Route::post('/demandes-service', [ServiceRequestController::class, 'store'])->name('service-requests.store');
    Route::get('/mes-demandes', [ServiceRequestController::class, 'clientIndex'])->name('client.requests');
    Route::patch('/mes-demandes/{serviceRequest}/annuler', [ServiceRequestController::class, 'cancel'])->name('client.requests.cancel');

    Route::post('/pme/{pme}/avis', [ReviewController::class, 'store'])->name('review.store');
    Route::post('/pme/{pme}/favori', [FavoriteController::class, 'toggle'])->name('favorite.toggle');
    Route::get('/mes-favoris', [FavoriteController::class, 'index'])->name('favorites.index');

    Route::get('/pme-consultees', [VisitController::class, 'index'])->name('visits.index');
    Route::delete('/pme-consultees/{visit}', [VisitController::class, 'destroy'])->name('visits.destroy');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
});

/*
|--------------------------------------------------------------------------
| Espace PME (authentifié + rôle pme + non suspendu)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'suspended', 'pme'])->group(function () {
    Route::get('/dashboard-pme', [PmeController::class, 'dashboard'])->name('dashboard.pme');
    Route::get('/dashboard-pme/profil', [PmeController::class, 'profilePage'])->name('pme.profile');
    Route::get('/dashboard-pme/profil/modifier', [PmeController::class, 'editProfile'])->name('pme.profile.edit');
    Route::put('/dashboard-pme/profil', [PmeController::class, 'updateProfile'])->name('pme.profile.update');
    Route::post('/dashboard-pme/profil/galerie/supprimer', [PmeController::class, 'removeGalleryImage'])->name('pme.gallery.remove');
    Route::get('/dashboard-pme/profil/horaires', [PmeController::class, 'editOpeningHours'])->name('pme.profile.edit.opening');
    Route::get('/dashboard-pme/profil/galerie', [PmeController::class, 'editGallery'])->name('pme.profile.edit.gallery');
    Route::get('/dashboard-pme/profil/reseaux', [PmeController::class, 'editSocialLinks'])->name('pme.profile.edit.social');
    Route::get('/dashboard-pme/services', [PmeController::class, 'servicesPage'])->name('pme.services');
    Route::get('/dashboard-pme/avis', [PmeController::class, 'reviewsPage'])->name('pme.reviews');

    // Demandes de service reçues par la PME
    Route::get('/dashboard-pme/demandes', [ServiceRequestController::class, 'pmeIndex'])->name('pme.requests');
    Route::patch('/dashboard-pme/demandes/{serviceRequest}/statut', [ServiceRequestController::class, 'updateStatus'])->name('pme.requests.updateStatus');

    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::post('/services/{service}/dupliquer', [ServiceController::class, 'duplicate'])->name('services.duplicate');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::post('/avis/{review}/repondre', [ReviewController::class, 'reply'])->name('reviews.reply');
});

/*
|--------------------------------------------------------------------------
| Espace ADMINISTRATION (authentifié + rôle admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pme', [AdminController::class, 'pmes'])->name('pmes');
    Route::get('/clients', [AdminController::class, 'clients'])->name('clients');
    Route::patch('/utilisateurs/{user}/approuver', [AdminController::class, 'approve'])->name('users.approve');
    Route::post('/utilisateurs/{user}/refuser', [AdminController::class, 'reject'])->name('users.reject');
    Route::patch('/utilisateurs/{user}/suspendre', [AdminController::class, 'suspend'])->name('users.suspend');
    Route::delete('/utilisateurs/{user}', [AdminController::class, 'destroy'])->name('users.destroy');

    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::delete('/services/{service}', [AdminController::class, 'deleteService'])->name('services.destroy');
    Route::patch('/services/{service}/disponibilite', [AdminController::class, 'toggleServiceAvailability'])->name('services.toggleAvailability');

    Route::get('/avis', [AdminController::class, 'reviews'])->name('reviews');
    Route::delete('/avis/{review}', [AdminController::class, 'deleteReview'])->name('reviews.destroy');

    // Modération et signalements
    Route::get('/signalements', [AdminController::class, 'reports'])->name('reports');
    Route::patch('/signalements/{report}/statut', [AdminController::class, 'updateReportStatus'])->name('reports.updateStatus');
    Route::delete('/signalements/{report}/supprimer-contenu', [AdminController::class, 'deleteReportedContent'])->name('reports.deleteContent');
    Route::patch('/signalements/{report}/suspendre-auteur', [AdminController::class, 'suspendReportedUser'])->name('reports.suspendUser');
});
