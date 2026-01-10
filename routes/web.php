<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [ArticleController::class, 'index'])->name('home');

// UNSECURE
Route::get('/articles/search', [ArticleController::class, 'search'])->name('articles.search');

// SECURE: throttle:5,1
// Route::get('/articles/search', [ArticleController::class, 'search'])
//     ->middleware('throttle:5,1')
//     ->name('articles.search');

Route::middleware(['auth'])->group(function () {

    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');

    // APPUNTI PUNTO 8 INIZIO ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //QUESTA ROTTA NON VA BENE Route::get('/articles/{article}/delete', [ArticleController::class, 'destroy'])->name('articles.destroy');
    // UNSECURE

    // Dobbiamo mettere una rotta DELETE
    // Ora siamo sicuri che non puo eliminare l'Hacker articoli che non sono i suoi
    // Ora ci manca un altro comportamento da sistemare, anche se non sono ADMIN riesco ad accedere alla dashboard
    // Possiamo provare a peggiorare le cose per l'Hacker vedi APPUNTI PUNTO 9
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    // FINE APPUNTI PUNTO 8 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // APPUNTI PUNTO 1 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Qui devo evitare che utenti riescano ad accedere alla pagina di altri utenti, io prendo difatti un parametro id
    // e poi nel metodo show lo uso per cercare l'utente e mostrarlo, ovviamente l'utente lo puo cambiare, e non va bene
    //
    //
    // Route::get('/users/{id}',[UserController::class,'show'])->name('profile'); NON VA BENE!!

    // SECURE
    // Questa è la versione sicura e la chiamo profile, ossia NESSUN parametro in ingresso
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');

    // ovviamente dobbiamo andare sul controller ( UserController ) e modificare la function vedi APPUNTI PUNTO 2

    // FINE APPUNTI PUNTO 1

    ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    Route::patch('/users/{id}/update', [UserController::class, 'update'])->name('users.update');
    Route::post('/users/name/change', [UserController::class, 'changeName'])->name('change.name');
    Route::get('/users/email/change', [UserController::class, 'changeEmail'])->name('change.email');
    Route::post('/users/img/change', [UserController::class, 'changeImg'])->name('change.img');

    Route::get('/download-privacy', [UserController::class, 'download'])->name('download');

    // APPUNTI PUNTO 11 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // APPUNTI PUNTO 11 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // Qui sto anteponendo middleware ad admin e quindi  il gruppo di rotte sotto saranno controllate  dal middleware Admin

    // UNSECURE
    // Route::prefix('dashboard')->group(function () {

    // SECURE
    Route::middleware(['admin'])->prefix('dashboard')->group(function () {

        // FINE APPUNTI PUNTO 11 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // FINE APPUNTI PUNTO 11 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        // APPUNTI PUNTO 9 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // APPUNTI PUNTO 9 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        Route::get('/home', [AdminController::class, 'dashboard'])->name('dashboard');
        // Ci metto dopo lo slash /home cosi viene -->  /dashboard/home, ovviamente non basta per l'Hacker
        // Per bloccare proprio la dashboard dobbiamo creare un middleware dedicato alle operazioni di admin, quindi tramite il comando
        // php artisan make:middleware AdminMiddleware e ora in AdminMiddleware.php VEDI APPUNTI PUNTO 9

        // ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // FINE APPUNTI PUNTO 9 ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        Route::get('/articles', [AdminController::class, 'articles'])->name('admin.articles');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');

        Route::get('/users/{id}/toggle', [AdminController::class, 'toggleUsersAdmin'])->name('admin.users.toggle');
        Route::get('articles/{id}/toggle', [AdminController::class, 'toggleArticleStatus'])->name('admin.articles.toggle');

        // Route::post('/users/{id}/toggle', [AdminController::class,'toggleUsersAdmin'])->name('admin.users.toggle');
        // Route::post('/articles/{id}/toggle',[AdminController::class,'toggleArticleStatus'])->name('admin.articles.toggle');
    });

    // APPUNTI PUNTO 26 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // APPUNTI PUNTO 26 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // UNSECURE
    //QUESTA NON VA BENE Route::post('/articles/{articleId}/comments', [CommentController::class, 'store'])->name('comments.store');

    // SECURE CREIAMO LA ROTTA SUSPICIOUS
     Route::post('/articles/{articleId}/comments', [CommentController::class, 'store'])
        ->middleware(['block_suspicious_ips'])
        ->name('comments.store');
    
    // FINE  APPUNTI PUNTO 26 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // FINE  APPUNTI PUNTO 26 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    
});

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
