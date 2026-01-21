<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomFieldController;
use App\Models\Contact;
use App\Http\Controllers\ContactMergeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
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
/**Authentication Area  */
Route::middleware(['auth'])->group(function () {

    // 🔥 ALWAYS put static routes FIRST
    Route::get('/contacts/filter', [ContactController::class,'filter'])
        ->name('contacts.filter');

    Route::post('/contacts/merge', [ContactMergeController::class, 'merge'])
        ->name('contacts.merge');

    Route::get('/contacts/{contact}/merge-history',
        [ContactMergeController::class,'history']);

    // CRUD routes AFTER
    Route::get('/contacts', [ContactController::class, 'index'])
        ->name('contacts.index');

    Route::post('/contacts', [ContactController::class, 'store'])
        ->name('contacts.store');

    Route::get('/contacts/{contact}', [ContactController::class, 'show'])
        ->name('contacts.show');

    Route::put('/contacts/{contact}', [ContactController::class, 'update'])
        ->name('contacts.update');

    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])
        ->name('contacts.destroy');

    // Custom fields
    Route::get('/custom-fields', [CustomFieldController::class,'index']);
    Route::post('/custom-fields', [CustomFieldController::class,'store']);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


/**Authentication Area  */


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
