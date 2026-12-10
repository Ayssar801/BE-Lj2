<?php

use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/overzicht-allergenen', [AllergeenController::class, 'index'])
        ->name('allergenen.index');
    Route::get('/overzicht-leverancier/{productId}', [AllergeenController::class, 'leverancier'])
        ->whereNumber('productId')
        ->name('allergenen.leverancier');
});

// Magazijnpagina's zijn alleen toegankelijk voor ingelogde medewerkers en managers.
Route::get('/magazijn', [MagazijnController::class, 'index'])
    ->middleware(['auth', 'role:manager,magazijnmedewerker'])
    ->name('magazijn.index');

// Leveranciers bekijken en nieuwe leveringen registreren.
Route::middleware(['auth', 'role:manager,magazijnmedewerker'])->group(function () {
    Route::get('/leveranciers', [LeverancierController::class, 'index'])
        ->name('leveranciers.index');
    Route::get('/leveranciers/wijzigen', [LeverancierController::class, 'wijzigenIndex'])
        ->name('leveranciers.wijzigen.index');
    Route::get('/leveranciers/{leverancierId}', [LeverancierController::class, 'show'])
        ->whereNumber('leverancierId')
        ->name('leveranciers.show');
    Route::get('/leveranciers/{leverancierId}/wijzigen', [LeverancierController::class, 'edit'])
        ->whereNumber('leverancierId')
        ->name('leveranciers.edit');
    Route::patch('/leveranciers/{leverancierId}', [LeverancierController::class, 'update'])
        ->whereNumber('leverancierId')
        ->name('leveranciers.update');
    Route::get('/leveranciers/{leverancierId}/producten', [LeverancierController::class, 'producten'])
        ->whereNumber('leverancierId')
        ->name('leveranciers.producten');
    Route::get('/leveranciers/{leverancierId}/producten/{productId}/levering', [LeverancierController::class, 'createLevering'])
        ->whereNumber('leverancierId')
        ->whereNumber('productId')
        ->name('leveranciers.levering.create');
    Route::post('/leveranciers/{leverancierId}/producten/{productId}/levering', [LeverancierController::class, 'storeLevering'])
        ->whereNumber('leverancierId')
        ->whereNumber('productId')
        ->name('leveranciers.levering.store');
});

// Extra productinformatie vanuit het magazijnoverzicht.
Route::get('/leverantie/{productId}', [MagazijnController::class, 'leverantie'])
    ->middleware(['auth', 'role:manager,magazijnmedewerker'])
    ->name('leverantie.show');

Route::get('/allergenen/{productId}', [MagazijnController::class, 'allergenen'])
    ->middleware(['auth', 'role:manager,magazijnmedewerker'])
    ->name('allergenen.show');

// Alleen managers mogen gebruikersrollen beheren; profielroutes zijn voor iedere ingelogde gebruiker.
Route::middleware('auth')->group(function () {
    Route::get('/users', [UserRoleController::class, 'index'])
        ->middleware('role:manager')
        ->name('users.index');
    Route::patch('/users/{user}/role', [UserRoleController::class, 'update'])
        ->middleware('role:manager')
        ->name('users.role.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
