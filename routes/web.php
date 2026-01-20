<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Admin\{
    DashboardController,
    UserController,
    EventController,
    ActionController as AdminActionController,
    PaymentController,
    InvoiceController,
    AttendanceController,
    PostController,
    MediaController,
    DocumentController,
    PartnerController as AdminPartnerController,
    AxeController,
    ProtocoleController,
    VisiteurController,
    MandateController
};
use App\Http\Controllers\Public\{
    HomeController,
    BlogController,
    ActionController,
    ContactController,
    PartnerController,
    RotaractController,
    ClubController
};
use App\Http\Controllers\Auth\{
    LoginController,
    ForgotPasswordController
};

// ==========================
// Routes publiques
// ==========================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/actions', [ActionController::class, 'index'])->name('actions.index');
Route::get('/actions/{slug}', [ActionController::class, 'show'])->name('actions.show');
Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// ==========================
// Routes Rotaract (pages publiques)
// ==========================
Route::prefix('rotaract')->group(function () {
    Route::get('/', [RotaractController::class, 'index'])->name('rotaract.index'); 
    Route::get('/link', [RotaractController::class, 'link'])->name('rotaract.link'); 
    Route::get('/join', [RotaractController::class, 'join'])->name('rotaract.join'); 
});

// ==========================
// Routes Club (pages publiques)
// ==========================
Route::prefix('club')->name('club.')->group(function () {
    Route::get('/rivedroite', [ClubController::class, 'rivedroite'])->name('rivedroite');
    Route::get('/partners', [ClubController::class, 'partners'])->name('partners');
    Route::get('/members', [ClubController::class, 'members'])->name('members');
    Route::get('/values', [ClubController::class, 'values'])->name('values');
    Route::get('/team', [ClubController::class, 'team'])->name('team');
});

// ==========================
// Routes Auth
// ==========================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// ==========================
// Routes Admin (middleware auth + rôle admin)
// ==========================
Route::middleware(['auth', 'role:admin,super-admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Membres
    Route::get('/users', [UserController::class, 'index'])->name('users.index'); 
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create'); 
    Route::post('/users', [UserController::class, 'store'])->name('users.store'); 
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit'); 
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update'); 
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy'); 
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show'); 

    // Événements
    Route::get('/events', [EventController::class, 'index'])->name('events.index'); 
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create'); 
    Route::post('/events', [EventController::class, 'store'])->name('events.store'); 
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit'); 
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update'); 
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy'); 
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show'); 

    // Actions (Admin)
    Route::get('/actions', [AdminActionController::class, 'index'])->name('actions.index'); 
    Route::get('/actions/create', [AdminActionController::class, 'create'])->name('actions.create'); 
    Route::post('/actions', [AdminActionController::class, 'store'])->name('actions.store'); 
    Route::get('/actions/{action}/edit', [AdminActionController::class, 'edit'])->name('actions.edit'); 
    Route::put('/actions/{action}', [AdminActionController::class, 'update'])->name('actions.update'); 
    Route::delete('/actions/{action}', [AdminActionController::class, 'destroy'])->name('actions.destroy'); 

    // Paiements
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    Route::get('/payments/{user}', [PaymentController::class, 'show'])->name('payments.show');

    // Mandats
    Route::get('/mandates/create', [MandateController::class, 'create'])->name('mandates.create');
    Route::post('/mandates', [MandateController::class, 'store'])->name('mandates.store');
    Route::get('/mandates/{mandate}/edit', [MandateController::class, 'edit'])->name('mandates.edit');
    Route::put('/mandates/{mandate}', [MandateController::class, 'update'])->name('mandates.update');
    Route::delete('/mandates/{mandate}', [MandateController::class, 'destroy'])->name('mandates.destroy');
    Route::get('/mandates/{mandate}', [MandateController::class, 'show'])->name('mandates.show');   


    //Protocoles
    Route::get('/protocoles', [ProtocoleController::class, 'index'])->name('protocoles.index');
    Route::get('/protocoles/create', [ProtocoleController::class, 'create'])->name('protocoles.create');
    Route::post('/protocoles', [ProtocoleController::class, 'store'])->name('protocoles.store');
    Route::get('/protocoles/{protocole}/edit', [ProtocoleController::class, 'edit'])->name('protocoles.edit');
    Route::put('/protocoles/{protocole}', [ProtocoleController::class, 'update'])->name('protocoles.update');
    Route::delete('/protocoles/{protocole}', [ProtocoleController::class, 'destroy'])->name('protocoles.destroy');
    Route::get('/protocoles/{protocole}', [ProtocoleController::class, 'show'])->name('protocoles.show');
    // -------------------- Protocole / Réunions --------------------
    
    // Attendances
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/protocoles/{protocole}/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
    Route::post('protocoles/{protocole}/attendances',[AttendanceController::class, 'store'])->name('attendances.store');
    Route::get('/attendances/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
    Route::put('/attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update');
    Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
    //Route::get('/attendances/{event}', [AttendanceController::class, 'attendanceDetail'])->name('attendances.show');

    // Visiteurs
    Route::get('/visiteurs', [VisiteurController::class, 'index'])->name('visiteurs.index');
    Route::get('/protocoles/{protocole}/visiteurs/create', [VisiteurController::class, 'create'])->name('visiteurs.create');
    Route::post('/protocoles/{protocole}/visiteurs', [VisiteurController::class, 'store'])->name('visiteurs.store');
    Route::get('/visiteurs/{visiteur}/edit', [VisiteurController::class, 'edit'])->name('visiteurs.edit');
    Route::put('/visiteurs/{visiteur}', [VisiteurController::class, 'update'])->name('visiteurs.update');
    Route::delete('/visiteurs/{visiteur}', [VisiteurController::class, 'destroy'])->name('visiteurs.destroy');  
    //Route::get('/visiteurs/{visiteur}', [VisiteurController::class, 'show'])->name('visiteurs.show');

    // Factures (Invoices)
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create'); 
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store'); 
    Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit'); 
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update'); 
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy'); 
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');


    // Blog (Admin)
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

    // Médias
    Route::get('/media', [MediaController::class, 'index'])->name('media.index');
    Route::get('/media/create', [MediaController::class, 'create'])->name('media.create');
    Route::post('/media', [MediaController::class, 'store'])->name('media.store');
    Route::get('/media/{media}/edit', [MediaController::class, 'edit'])->name('media.edit');
    Route::put('/media/{media}', [MediaController::class, 'update'])->name('media.update');
    Route::get('/media/{media}', [MediaController::class, 'show'])->name('media.show');
    Route::post('/media/upload', [MediaController::class, 'store'])->name('media.upload');
    Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

    // Documents
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::post('/documents/upload', [DocumentController::class, 'store'])->name('documents.upload');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');

    // Newsletter
    Route::get('/newsletter', [PostController::class, 'index'])->name('newsletters.index');
    Route::get('/newsletter/create', [PostController::class, 'create'])->name('newsletters.create');
    Route::post('/newsletter', [PostController::class, 'store'])->name('newsletters.store');
    Route::get('/newsletter/{post}', [PostController::class, 'show'])->name('newsletters.show');
    Route::get('/newsletter/{post}/edit', [PostController::class, 'edit'])->name('newsletters.edit');
    Route::put('/newsletter/{post}', [PostController::class, 'update'])->name('newsletters.update');
    Route::delete('/newsletter/{post}', [PostController::class, 'destroy'])->name('newsletters.destroy');
    Route::post('/newsletter/send', [PostController::class, 'sendNewsletter'])->name('newsletters.send');

    // Partenaires et Axes
    Route::get('/partners', [AdminPartnerController::class, 'index'])->name('partners.index'); 
    Route::get('/partners/create', [AdminPartnerController::class, 'create'])->name('partners.create');
    Route::post('/partners', [AdminPartnerController::class, 'store'])->name('partners.store');
    Route::get('/partners/{partner}/edit', [AdminPartnerController::class, 'edit'])->name('partners.edit');
    Route::put('/partners/{partner}', [AdminPartnerController::class, 'update'])->name('partners.update');
    Route::delete('/partners/{partner}', [AdminPartnerController::class, 'destroy'])->name('partners.destroy');

    Route::get('/axes', [AxeController::class, 'index'])->name('axes.index'); 
    Route::get('/axes/create', [AxeController::class, 'create'])->name('axes.create');
    Route::post('/axes', [AxeController::class, 'store'])->name('axes.store');
    Route::get('/axes/{axe}/edit', [AxeController::class, 'edit'])->name('axes.edit');
    Route::put('/axes/{axe}', [AxeController::class, 'update'])->name('axes.update');
    Route::delete('/axes/{axe}', [AxeController::class, 'destroy'])->name('axes.destroy');

});

// ==========================
// Routes Blog publiques
// ==========================
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// ==========================
// Route de debug API
// ==========================
Route::get('/debug-api-routes', function () {
    $routes = collect(App::make('router')->getRoutes()->getIterator())
        ->filter(fn($route) => str_starts_with($route->uri(), 'api/'))
        ->map(fn($route) => [
            'method' => implode('|', $route->methods()),
            'uri' => $route->uri(),
            'name' => $route->getName(),
            'action' => $route->getActionName(),
        ]);

    return view('debug.api-routes', compact('routes'));
});
